<?php
/**
 * Social Sharing Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

function news_ai_pro_social_sharing_buttons($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $enable_sharing = get_option('news_ai_pro_enable_social_sharing', 1);
    
    if (!$enable_sharing) {
        return;
    }
    
    $show_facebook = get_option('news_ai_pro_show_facebook', 1);
    $show_twitter = get_option('news_ai_pro_show_twitter', 1);
    $show_linkedin = get_option('news_ai_pro_show_linkedin', 1);
    $show_telegram = get_option('news_ai_pro_show_telegram', 1);
    $show_whatsapp = get_option('news_ai_pro_show_whatsapp', 1);
    $twitter_username = get_option('news_ai_pro_twitter_username', '');
    
    $post_url = get_permalink($post_id);
    $post_title = get_the_title($post_id);
    $post_title_encoded = urlencode($post_title);
    $post_url_encoded = urlencode($post_url);
    
    $via_parameter = !empty($twitter_username) ? '&via=' . urlencode(str_replace('@', '', $twitter_username)) : '';
    
    ?>
    <div class="news-ai-social-sharing">
        <h4 class="news-ai-social-title"><?php esc_html_e('Share this article:', 'news-ai-pro'); ?></h4>
        <div class="news-ai-social-buttons">
            <?php if ($show_facebook) : ?>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url_encoded; ?>" 
                   class="news-ai-social-btn facebook" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   aria-label="<?php esc_attr_e('Share on Facebook', 'news-ai-pro'); ?>">
                    <i class="fab fa-facebook-f"></i>
                    <span><?php esc_html_e('Facebook', 'news-ai-pro'); ?></span>
                </a>
            <?php endif; ?>
            
            <?php if ($show_twitter) : ?>
                <a href="https://twitter.com/intent/tweet?url=<?php echo $post_url_encoded; ?>&text=<?php echo $post_title_encoded; ?><?php echo $via_parameter; ?>" 
                   class="news-ai-social-btn twitter" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   aria-label="<?php esc_attr_e('Share on Twitter', 'news-ai-pro'); ?>">
                    <i class="fab fa-twitter"></i>
                    <span><?php esc_html_e('Twitter', 'news-ai-pro'); ?></span>
                </a>
            <?php endif; ?>
            
            <?php if ($show_linkedin) : ?>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $post_url_encoded; ?>&title=<?php echo $post_title_encoded; ?>" 
                   class="news-ai-social-btn linkedin" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   aria-label="<?php esc_attr_e('Share on LinkedIn', 'news-ai-pro'); ?>">
                    <i class="fab fa-linkedin-in"></i>
                    <span><?php esc_html_e('LinkedIn', 'news-ai-pro'); ?></span>
                </a>
            <?php endif; ?>
            
            <?php if ($show_telegram) : ?>
                <a href="https://t.me/share/url?url=<?php echo $post_url_encoded; ?>&text=<?php echo $post_title_encoded; ?>" 
                   class="news-ai-social-btn telegram" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   aria-label="<?php esc_attr_e('Share on Telegram', 'news-ai-pro'); ?>">
                    <i class="fab fa-telegram-plane"></i>
                    <span><?php esc_html_e('Telegram', 'news-ai-pro'); ?></span>
                </a>
            <?php endif; ?>
            
            <?php if ($show_whatsapp) : ?>
                <a href="https://wa.me/?text=<?php echo $post_title_encoded; ?>%20<?php echo $post_url_encoded; ?>" 
                   class="news-ai-social-btn whatsapp" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   aria-label="<?php esc_attr_e('Share on WhatsApp', 'news-ai-pro'); ?>">
                    <i class="fab fa-whatsapp"></i>
                    <span><?php esc_html_e('WhatsApp', 'news-ai-pro'); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

// Add social sharing after post content
function news_ai_pro_add_social_sharing_to_content($content) {
    if (is_single() && in_array(get_post_type(), array('post'))) {
        $content .= news_ai_pro_get_social_sharing_html();
    }
    return $content;
}
add_filter('the_content', 'news_ai_pro_add_social_sharing_to_content');

function news_ai_pro_get_social_sharing_html() {
    ob_start();
    news_ai_pro_social_sharing_buttons();
    return ob_get_clean();
}

// Add social sharing meta box
function news_ai_pro_add_social_meta_box() {
    add_meta_box(
        'news_ai_pro_social_share',
        esc_html__('Social Sharing Preview', 'news-ai-pro'),
        'news_ai_pro_social_meta_box_callback',
        'post',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'news_ai_pro_add_social_meta_box');

function news_ai_pro_social_meta_box_callback($post) {
    wp_nonce_field('news_ai_pro_social_meta', 'news_ai_pro_social_meta_nonce');
    
    $custom_share_text = get_post_meta($post->ID, '_news_ai_pro_custom_share_text', true);
    ?>
    <p>
        <label for="news_ai_pro_custom_share_text"><?php esc_html_e('Custom Share Text:', 'news-ai-pro'); ?></label>
        <textarea id="news_ai_pro_custom_share_text" name="news_ai_pro_custom_share_text" rows="3" class="widefat"><?php echo esc_textarea($custom_share_text); ?></textarea>
        <small><?php esc_html_e('Optional: Override default share text for this post', 'news-ai-pro'); ?></small>
    </p>
    <?php
}

function news_ai_pro_save_social_meta($post_id) {
    if (!isset($_POST['news_ai_pro_social_meta_nonce']) || !wp_verify_nonce($_POST['news_ai_pro_social_meta_nonce'], 'news_ai_pro_social_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['news_ai_pro_custom_share_text'])) {
        update_post_meta($post_id, '_news_ai_pro_custom_share_text', sanitize_text_field($_POST['news_ai_pro_custom_share_text']));
    }
}
add_action('save_post', 'news_ai_pro_save_social_meta');

// Open Graph meta tags
function news_ai_pro_opengraph_meta() {
    if (is_singular()) {
        global $post;
        
        $site_name = get_bloginfo('name');
        $title = get_the_title();
        $permalink = get_permalink();
        $logo = get_theme_mod('custom_logo');
        $logo_url = $logo ? wp_get_attachment_image_url($logo, 'full') : '';
        
        ?>
        <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>" />
        <meta property="og:title" content="<?php echo esc_attr($title); ?>" />
        <meta property="og:type" content="article" />
        <meta property="og:url" content="<?php echo esc_url($permalink); ?>" />
        <?php if ($logo_url) : ?>
            <meta property="og:image" content="<?php echo esc_url($logo_url); ?>" />
        <?php endif; ?>
        <?php
    }
}
add_action('wp_head', 'news_ai_pro_opengraph_meta');

// Twitter Card meta tags
function news_ai_pro_twitter_card_meta() {
    if (is_singular()) {
        global $post;
        
        $title = get_the_title();
        $permalink = get_permalink();
        $twitter_username = get_option('news_ai_pro_twitter_username', '');
        
        ?>
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="<?php echo esc_attr($title); ?>" />
        <meta name="twitter:url" content="<?php echo esc_url($permalink); ?>" />
        <?php if (!empty($twitter_username)) : ?>
            <meta name="twitter:site" content="@<?php echo esc_attr(str_replace('@', '', $twitter_username)); ?>" />
        <?php endif; ?>
        <?php
    }
}
add_action('wp_head', 'news_ai_pro_twitter_card_meta');
