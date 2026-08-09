<?php
/**
 * AI Integration for Content Generation
 */

if (!defined('ABSPATH')) {
    exit;
}

class News_AI_Pro_AI_Integration {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function __construct() {
        add_action('admin_post_news_ai_pro_generate_article', array($this, 'generate_article'));
        add_action('wp_ajax_news_ai_pro_generate_article', array($this, 'ajax_generate_article'));
        add_action('wp_ajax_news_ai_pro_generate_image', array($this, 'generate_image'));
    }
    
    /**
     * Generate article content using AI
     */
    public function generate_article($topic, $keywords = '', $length = 'medium') {
        $local_ai_enabled = get_option('news_ai_pro_local_ai_enabled', 0);
        $omniroute_enabled = get_option('news_ai_pro_omniroute_enabled', 0);
        
        if ($local_ai_enabled) {
            return $this->generate_with_local_ai($topic, $keywords, $length);
        } elseif ($omniroute_enabled) {
            return $this->generate_with_omniroute($topic, $keywords, $length);
        } else {
            return new WP_Error('no_ai', __('No AI service is enabled', 'news-ai-pro'));
        }
    }
    
    /**
     * Generate content using Local AI (Ollama, LM Studio, etc.)
     */
    private function generate_with_local_ai($topic, $keywords, $length) {
        $local_ai_url = get_option('news_ai_pro_local_ai_url', 'http://localhost:11434');
        $model = get_option('news_ai_pro_ai_model', 'llama2');
        
        $prompt = $this->build_article_prompt($topic, $keywords, $length);
        
        $response = wp_remote_post($local_ai_url . '/api/generate', array(
            'body' => json_encode(array(
                'model' => $model,
                'prompt' => $prompt,
                'stream' => false,
            )),
            'headers' => array(
                'Content-Type' => 'application/json',
            ),
            'timeout' => 60,
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['response'])) {
            return array(
                'success' => true,
                'content' => $body['response'],
                'source' => 'local_ai',
            );
        }
        
        return new WP_Error('ai_error', __('Failed to generate content', 'news-ai-pro'));
    }
    
    /**
     * Generate content using OmniRoute
     */
    private function generate_with_omniroute($topic, $keywords, $length) {
        $api_key = get_option('news_ai_pro_omniroute_api_key', '');
        $endpoint = get_option('news_ai_pro_omniroute_endpoint', 'https://api.omniroute.ai/v1');
        $model = get_option('news_ai_pro_ai_model', 'gpt-3.5-turbo');
        
        $prompt = $this->build_article_prompt($topic, $keywords, $length);
        
        $response = wp_remote_post($endpoint . '/chat/completions', array(
            'body' => json_encode(array(
                'model' => $model,
                'messages' => array(
                    array(
                        'role' => 'system',
                        'content' => 'You are a professional news writer. Write engaging, informative articles in Persian/Arabic with proper RTL formatting.',
                    ),
                    array(
                        'role' => 'user',
                        'content' => $prompt,
                    ),
                ),
                'max_tokens' => $this->get_max_tokens($length),
            )),
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ),
            'timeout' => 60,
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['choices'][0]['message']['content'])) {
            return array(
                'success' => true,
                'content' => $body['choices'][0]['message']['content'],
                'source' => 'omniroute',
            );
        }
        
        return new WP_Error('ai_error', __('Failed to generate content', 'news-ai-pro'));
    }
    
    /**
     * Build article prompt
     */
    private function build_article_prompt($topic, $keywords, $length) {
        $lengths = array(
            'short' => '300-500 words',
            'medium' => '800-1200 words',
            'long' => '1500-2000 words',
        );
        
        $word_count = isset($lengths[$length]) ? $lengths[$length] : $lengths['medium'];
        
        return sprintf(
            "Write a professional news article about: %s\n\nKeywords: %s\nLength: %s\n\nRequirements:\n- Use engaging headline\n- Include introduction, body paragraphs, and conclusion\n- Write in formal journalistic style\n- Use proper RTL formatting for Persian/Arabic text\n- Include relevant subheadings\n- Make it SEO-friendly",
            $topic,
            $keywords,
            $word_count
        );
    }
    
    /**
     * Get max tokens based on length
     */
    private function get_max_tokens($length) {
        $tokens = array(
            'short' => 1000,
            'medium' => 2000,
            'long' => 3000,
        );
        
        return isset($tokens[$length]) ? $tokens[$length] : 2000;
    }
    
    /**
     * Generate image for article
     */
    public function generate_image($prompt, $size = 'large') {
        $image_gen_enabled = get_option('news_ai_pro_image_generation_enabled', 0);
        
        if (!$image_gen_enabled) {
            return new WP_Error('disabled', __('Image generation is disabled', 'news-ai-pro'));
        }
        
        $model = get_option('news_ai_pro_image_model', 'stable-diffusion');
        
        switch ($model) {
            case 'dall-e-3':
                return $this->generate_with_dalle($prompt, $size);
            case 'stable-diffusion':
                return $this->generate_with_stable_diffusion($prompt, $size);
            default:
                return new WP_Error('invalid_model', __('Invalid image model', 'news-ai-pro'));
        }
    }
    
    /**
     * Generate image with DALL-E 3
     */
    private function generate_with_dalle($prompt, $size) {
        $api_key = get_option('news_ai_pro_omniroute_api_key', '');
        $endpoint = get_option('news_ai_pro_omniroute_endpoint', 'https://api.omniroute.ai/v1');
        
        $sizes = array(
            'small' => '1024x1024',
            'medium' => '1024x1024',
            'large' => '1792x1024',
        );
        
        $response = wp_remote_post($endpoint . '/images/generations', array(
            'body' => json_encode(array(
                'model' => 'dall-e-3',
                'prompt' => $prompt,
                'n' => 1,
                'size' => $sizes[$size],
            )),
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ),
            'timeout' => 120,
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['data'][0]['url'])) {
            return array(
                'success' => true,
                'url' => $body['data'][0]['url'],
                'source' => 'dall-e-3',
            );
        }
        
        return new WP_Error('image_error', __('Failed to generate image', 'news-ai-pro'));
    }
    
    /**
     * Generate image with Stable Diffusion
     */
    private function generate_with_stable_diffusion($prompt, $size) {
        // Implementation for Stable Diffusion API
        // This would depend on the specific API being used
        return new WP_Error('not_implemented', __('Stable Diffusion integration not implemented', 'news-ai-pro'));
    }
    
    /**
     * AJAX handler for generating article
     */
    public function ajax_generate_article() {
        check_ajax_referer('news_ai_pro_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'news-ai-pro')));
        }
        
        $topic = sanitize_text_field($_POST['topic'] ?? '');
        $keywords = sanitize_text_field($_POST['keywords'] ?? '');
        $length = sanitize_text_field($_POST['length'] ?? 'medium');
        
        if (empty($topic)) {
            wp_send_json_error(array('message' => __('Topic is required', 'news-ai-pro')));
        }
        
        $result = $this->generate_article($topic, $keywords, $length);
        
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }
        
        wp_send_json_success($result);
    }
    
    /**
     * AJAX handler for generating image
     */
    public function generate_image($prompt = '', $size = 'large') {
        check_ajax_referer('news_ai_pro_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'news-ai-pro')));
        }
        
        $prompt = sanitize_text_field($_POST['prompt'] ?? '');
        $size = sanitize_text_field($_POST['size'] ?? 'large');
        
        if (empty($prompt)) {
            wp_send_json_error(array('message' => __('Prompt is required', 'news-ai-pro')));
        }
        
        $result = $this->generate_image($prompt, $size);
        
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }
        
        wp_send_json_success($result);
    }
}

// Initialize AI Integration
News_AI_Pro_AI_Integration::get_instance();
