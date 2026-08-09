<?php
/**
 * Template tags for News AI Pro Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display author bio box
 */
function news_ai_pro_author_bio() {
    $author_id = get_the_author_meta('ID');
    $author_description = get_the_author_meta('description');
    
    if (empty($author_description)) {
        return;
    }
    ?>
    <div class="author-bio">
        <div class="author-avatar">
            <?php echo get_avatar($author_id, 80); ?>
        </div>
        <div class="author-info">
            <h3 class="author-name"><?php the_author(); ?></h3>
            <p class="author-description"><?php echo esc_html($author_description); ?></p>
            <?php news_ai_pro_author_social_links($author_id); ?>
        </div>
    </div>
    <?php
}

/**
 * Display post navigation
 */
function news_ai_pro_post_navigation() {
    the_post_navigation(array(
        'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'news-ai-pro') . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'news-ai-pro') . '</span> <span class="nav-title">%title</span>',
    ));
}

/**
 * Display related posts
 */
function news_ai_pro_related_posts() {
    $related = news_ai_pro_get_related_posts(get_the_ID(), 3);
    
    if (!$related->have_posts()) {
        return;
    }
    ?>
    <section class="related-posts">
        <h2 class="related-title"><?php esc_html_e('Related Articles', 'news-ai-pro'); ?></h2>
        
        <div class="related-posts-grid">
            <?php while ($related->have_posts()) : $related->the_post(); ?>
                <article class="related-post-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="related-thumbnail">
                            <?php the_post_thumbnail('news-ai-small', array(
                                'loading' => 'lazy',
                                'alt' => get_the_title(),
                            )); ?>
                        </a>
                    <?php endif; ?>
                    
                    <div class="related-content">
                        <h3 class="related-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <div class="related-meta">
                            <span class="related-date">
                                <i class="far fa-calendar"></i>
                                <?php echo get_the_date(); ?>
                            </span>
                        </div>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php
}

/**
 * Display comments template with custom styling
 */
function news_ai_pro_comments_template() {
    if (comments_open() || get_comments_number()) {
        comments_template();
    }
}

/**
 * Check if theme is in RTL mode
 */
function news_ai_pro_is_rtl() {
    return is_rtl();
}

/**
 * Get theme option with default
 */
function news_ai_pro_get_option($option_name, $default = '') {
    $value = get_theme_mod($option_name, $default);
    return $value;
}

/**
 * Display featured image with overlay
 */
function news_ai_pro_featured_image_overlay($size = 'large') {
    if (!has_post_thumbnail()) {
        return;
    }
    ?>
    <div class="featured-image-overlay">
        <?php the_post_thumbnail($size, array(
            'loading' => 'lazy',
            'alt' => get_the_title(),
        )); ?>
        <div class="overlay-gradient"></div>
    </div>
    <?php
}

/**
 * Display category list with count
 */
function news_ai_pro_category_list($args = array()) {
    $defaults = array(
        'show_count'   => true,
        'hide_empty'   => false,
        'orderby'      => 'name',
        'order'        => 'ASC',
        'number'       => 10,
    );
    
    $args = wp_parse_args($args, $defaults);
    
    $categories = get_categories($args);
    
    if (empty($categories)) {
        return;
    }
    
    echo '<ul class="category-list">';
    foreach ($categories as $category) {
        echo '<li>';
        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">';
        echo esc_html($category->name);
        if ($args['show_count']) {
            echo ' <span class="category-count">(' . $category->count . ')</span>';
        }
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
}

/**
 * Display tag cloud with custom styling
 */
function news_ai_pro_tag_cloud($args = array()) {
    $defaults = array(
        'smallest' => 10,
        'largest'  => 22,
        'unit'     => 'px',
        'number'   => 30,
        'orderby'  => 'count',
        'order'    => 'DESC',
    );
    
    $args = wp_parse_args($args, $defaults);
    
    echo '<div class="tag-cloud">';
    wp_tag_cloud($args);
    echo '</div>';
}

/**
 * Get first image from post content
 */
function news_ai_pro_get_first_image() {
    global $post;
    
    $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
    
    if (isset($matches[1][0])) {
        return $matches[1][0];
    }
    
    return false;
}

/**
 * Display video thumbnail or featured image
 */
function news_ai_pro_video_thumbnail($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    // Check for featured image first
    if (has_post_thumbnail($post_id)) {
        the_post_thumbnail('news-ai-large');
        return;
    }
    
    // Try to get first image from content
    $first_image = news_ai_pro_get_first_image();
    if ($first_image) {
        echo '<img src="' . esc_url($first_image) . '" alt="' . esc_attr(get_the_title($post_id)) . '" />';
        return;
    }
    
    // Default placeholder
    echo '<div class="video-placeholder">';
    echo '<i class="fas fa-play-circle"></i>';
    echo '</div>';
}

/**
 * Display post format icon
 */
function news_ai_pro_post_format_icon() {
    $format = get_post_format();
    
    $icons = array(
        'standard' => 'fa-file-alt',
        'aside'    => 'fa-sticky-note',
        'gallery'  => 'fa-images',
        'link'     => 'fa-link',
        'image'    => 'fa-image',
        'quote'    => 'fa-quote-right',
        'status'   => 'fa-share-alt',
        'video'    => 'fa-video',
        'audio'    => 'fa-music',
        'chat'     => 'fa-comments',
    );
    
    $icon_class = isset($icons[$format]) ? $icons[$format] : $icons['standard'];
    
    echo '<i class="fas ' . esc_attr($icon_class) . '"></i>';
}
