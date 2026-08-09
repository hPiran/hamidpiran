<?php
/**
 * Template functions for News AI Pro Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display reading time for a post
 */
function news_ai_pro_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed: 200 words per minute
    
    if ($reading_time < 1) {
        $reading_time = 1;
    }
    
    printf(
        _n('%d min read', '%d mins read', $reading_time, 'news-ai-pro'),
        $reading_time
    );
}

/**
 * Get related posts
 */
function news_ai_pro_get_related_posts($post_id = null, $limit = 3) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $categories = wp_get_post_categories($post_id);
    
    if (empty($categories)) {
        return array();
    }
    
    $args = array(
        'category__in'   => $categories,
        'post__not_in'   => array($post_id),
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Get post views count
 */
function news_ai_pro_get_post_views($post_id) {
    $count_key = 'post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    
    if ($count == '') {
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
        return '0';
    }
    
    return $count;
}

/**
 * Set post views count
 */
function news_ai_pro_set_post_views($post_id) {
    $count_key = 'post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    
    if ($count == '') {
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
    } else {
        $count++;
        update_post_meta($post_id, $count_key, $count);
    }
}

/**
 * Display post views
 */
function news_ai_pro_display_post_views($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $views = news_ai_pro_get_post_views($post_id);
    
    printf(
        _n('%d view', '%d views', $views, 'news-ai-pro'),
        $views
    );
}

/**
 * Get author social links
 */
function news_ai_pro_author_social_links($author_id = null) {
    if (!$author_id) {
        $author_id = get_the_author_meta('ID');
    }
    
    $social_links = array(
        'facebook'  => get_the_author_meta('facebook_url', $author_id),
        'twitter'   => get_the_author_meta('twitter_username', $author_id),
        'linkedin'  => get_the_author_meta('linkedin_url', $author_id),
        'instagram' => get_the_author_meta('instagram_url', $author_id),
    );
    
    $has_links = false;
    foreach ($social_links as $link) {
        if (!empty($link)) {
            $has_links = true;
            break;
        }
    }
    
    if (!$has_links) {
        return;
    }
    
    ?>
    <div class="author-social-links">
        <?php if (!empty($social_links['facebook'])) : ?>
            <a href="<?php echo esc_url($social_links['facebook']); ?>" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-facebook"></i>
            </a>
        <?php endif; ?>
        
        <?php if (!empty($social_links['twitter'])) : ?>
            <a href="https://twitter.com/<?php echo esc_attr(str_replace('@', '', $social_links['twitter'])); ?>" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-twitter"></i>
            </a>
        <?php endif; ?>
        
        <?php if (!empty($social_links['linkedin'])) : ?>
            <a href="<?php echo esc_url($social_links['linkedin']); ?>" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-linkedin"></i>
            </a>
        <?php endif; ?>
        
        <?php if (!empty($social_links['instagram'])) : ?>
            <a href="<?php echo esc_url($social_links['instagram']); ?>" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-instagram"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Breadcrumb navigation
 */
function news_ai_pro_breadcrumb() {
    if (is_front_page()) {
        return;
    }
    
    echo '<nav class="breadcrumb" aria-label="' . esc_attr__('Breadcrumb', 'news-ai-pro') . '">';
    echo '<ol>';
    
    // Home
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'news-ai-pro') . '</a></li>';
    
    // Posts page
    if (is_home()) {
        echo '<li>' . esc_html__('Blog', 'news-ai-pro') . '</li>';
    }
    
    // Category archive
    elseif (is_category()) {
        echo '<li>' . single_cat_title('', false) . '</li>';
    }
    
    // Tag archive
    elseif (is_tag()) {
        echo '<li>' . single_tag_title('', false) . '</li>';
    }
    
    // Author archive
    elseif (is_author()) {
        echo '<li>' . get_the_author() . '</li>';
    }
    
    // Single post
    elseif (is_singular('post')) {
        $categories = get_the_category();
        if (!empty($categories)) {
            echo '<li><a href="' . esc_url(get_category_link($categories[0]->term_id)) . '">' . esc_html($categories[0]->name) . '</a></li>';
        }
        echo '<li>' . get_the_title() . '</li>';
    }
    
    // Page
    elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            $ancestors = get_post_ancestors($post->ID);
            $ancestors = array_reverse($ancestors);
            
            foreach ($ancestors as $ancestor) {
                echo '<li><a href="' . esc_url(get_permalink($ancestor)) . '">' . esc_html(get_the_title($ancestor)) . '</a></li>';
            }
        }
        echo '<li>' . get_the_title() . '</li>';
    }
    
    echo '</ol>';
    echo '</nav>';
}

/**
 * Schema.org markup for article
 */
function news_ai_pro_article_schema() {
    if (!is_singular('post')) {
        return;
    }
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => get_the_title(),
        'image' => get_the_post_thumbnail_url(get_the_ID(), 'large'),
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c'),
        'author' => array(
            '@type' => 'Person',
            'name' => get_the_author(),
        ),
        'publisher' => array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : '',
            ),
        ),
        'description' => get_the_excerpt(),
    );
    
    echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
}
add_action('wp_head', 'news_ai_pro_article_schema');
