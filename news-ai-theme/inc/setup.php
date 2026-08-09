<?php
/**
 * Theme Setup
 */

if (!defined('ABSPATH')) {
    exit;
}

function news_ai_pro_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Add custom image sizes
    add_image_size('news-ai-large', 1200, 600, true);
    add_image_size('news-ai-medium', 800, 400, true);
    add_image_size('news-ai-small', 400, 300, true);
    add_image_size('news-ai-thumbnail', 150, 150, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'news-ai-pro'),
        'top-bar' => esc_html__('Top Bar Menu', 'news-ai-pro'),
        'footer' => esc_html__('Footer Menu', 'news-ai-pro'),
        'social' => esc_html__('Social Menu', 'news-ai-pro'),
    ));

    // Switch default core markup for various elements to HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for core custom logo
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Add support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));

    // Add support for custom header
    add_theme_support('custom-header', array(
        'default-image'      => '',
        'width'              => 1920,
        'height'             => 400,
        'flex-width'         => true,
        'flex-height'        => true,
    ));

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for wide alignment
    add_theme_support('align-wide');

    // Add support for custom color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary Color', 'news-ai-pro'),
            'slug'  => 'primary',
            'color' => '#1e73be',
        ),
        array(
            'name'  => esc_html__('Secondary Color', 'news-ai-pro'),
            'slug'  => 'secondary',
            'color' => '#f0f0f0',
        ),
        array(
            'name'  => esc_html__('Accent Color', 'news-ai-pro'),
            'slug'  => 'accent',
            'color' => '#ff6b6b',
        ),
    ));

    // Load text domain
    load_theme_textdomain('news-ai-pro', NEWS_AI_PRO_DIR . '/languages');
}
add_action('after_setup_theme', 'news_ai_pro_setup', 15);

/**
 * Set the content width in pixels
 */
function news_ai_pro_content_width() {
    $GLOBALS['content_width'] = apply_filters('news_ai_pro_content_width', 1200);
}
add_action('after_setup_theme', 'news_ai_pro_content_width', 0);

/**
 * Register widget areas
 */
function news_ai_pro_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'news-ai-pro'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'news-ai-pro'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 1', 'news-ai-pro'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here.', 'news-ai-pro'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 2', 'news-ai-pro'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here.', 'news-ai-pro'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 3', 'news-ai-pro'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Add widgets here.', 'news-ai-pro'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'news_ai_pro_widgets_init');

/**
 * Enqueue scripts and styles
 */
function news_ai_pro_scripts() {
    // Main stylesheet
    wp_enqueue_style('news-ai-pro-style', get_stylesheet_uri(), array(), NEWS_AI_PRO_VERSION);
    
    // RTL support
    if (is_rtl()) {
        wp_enqueue_style('news-ai-pro-rtl', NEWS_AI_PRO_URI . '/assets/css/rtl.css', array(), NEWS_AI_PRO_VERSION);
    }
    
    // Animate.css for animations
    wp_enqueue_style('animate-css', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css', array(), '4.1.1');
    
    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Custom CSS
    wp_enqueue_style('news-ai-pro-custom', NEWS_AI_PRO_URI . '/assets/css/custom.css', array(), NEWS_AI_PRO_VERSION);
    
    // jQuery
    wp_enqueue_script('jquery');
    
    // Main JavaScript
    wp_enqueue_script('news-ai-pro-main', NEWS_AI_PRO_URI . '/assets/js/main.js', array('jquery'), NEWS_AI_PRO_VERSION, true);
    
    // Typewriter effect script
    wp_enqueue_script('news-ai-pro-typewriter', NEWS_AI_PRO_URI . '/assets/js/typewriter.js', array('jquery'), NEWS_AI_PRO_VERSION, true);
    
    // Localize script with AJAX URL
    wp_localize_script('news-ai-pro-main', 'newsAiProAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('news_ai_pro_nonce'),
    ));
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'news_ai_pro_scripts');

/**
 * Add custom body classes
 */
function news_ai_pro_body_classes($classes) {
    // Add class if sidebar is active
    if (is_active_sidebar('sidebar-1')) {
        $classes[] = 'has-sidebar';
    }
    
    // Add class for RTL
    if (is_rtl()) {
        $classes[] = 'rtl';
    }
    
    return $classes;
}
add_filter('body_class', 'news_ai_pro_body_classes');
