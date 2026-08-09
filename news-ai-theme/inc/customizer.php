<?php
/**
 * Customizer Settings
 */

if (!defined('ABSPATH')) {
    exit;
}

function news_ai_pro_customize_register($wp_customize) {
    
    // ===========================
    // Top Bar Settings Panel
    // ===========================
    $wp_customize->add_panel('news_ai_pro_topbar_panel', array(
        'title'       => esc_html__('Top Bar Settings', 'news-ai-pro'),
        'description' => esc_html__('Customize top bar appearance and behavior', 'news-ai-pro'),
        'priority'    => 30,
    ));
    
    // Top Bar Section
    $wp_customize->add_section('news_ai_pro_topbar_section', array(
        'title'       => esc_html__('Top Bar Configuration', 'news-ai-pro'),
        'panel'       => 'news_ai_pro_topbar_panel',
        'priority'    => 10,
    ));
    
    // Typewriter Effect Text
    $wp_customize->add_setting('news_ai_pro_typewriter_text', array(
        'default'           => __('Welcome to our News Blog | Latest Updates | Breaking News | Stay Informed', 'news-ai-pro'),
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_typewriter_text', array(
        'label'       => esc_html__('Typewriter Effect Text', 'news-ai-pro'),
        'description' => esc_html__('Enter text separated by | for typewriter effect', 'news-ai-pro'),
        'section'     => 'news_ai_pro_topbar_section',
        'type'        => 'text',
        'priority'    => 10,
    ));
    
    // Typewriter Speed
    $wp_customize->add_setting('news_ai_pro_typewriter_speed', array(
        'default'           => 100,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_typewriter_speed', array(
        'label'       => esc_html__('Typewriter Speed (ms)', 'news-ai-pro'),
        'description' => esc_html__('Lower is faster', 'news-ai-pro'),
        'section'     => 'news_ai_pro_topbar_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 50,
            'max'  => 500,
            'step' => 10,
        ),
        'priority'    => 20,
    ));
    
    // Top Bar Background Color
    $wp_customize->add_setting('news_ai_pro_topbar_bg_color', array(
        'default'           => '#1e73be',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_topbar_bg_color', array(
        'label'    => esc_html__('Top Bar Background Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_topbar_section',
        'priority' => 30,
    )));
    
    // Top Bar Text Color
    $wp_customize->add_setting('news_ai_pro_topbar_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_topbar_text_color', array(
        'label'    => esc_html__('Top Bar Text Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_topbar_section',
        'priority' => 40,
    )));
    
    // Show/Hide Top Bar
    $wp_customize->add_setting('news_ai_pro_show_topbar', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_show_topbar', array(
        'label'    => esc_html__('Show Top Bar', 'news-ai-pro'),
        'section'  => 'news_ai_pro_topbar_section',
        'type'     => 'checkbox',
        'priority' => 50,
    ));
    
    // ===========================
    // Header Settings Panel
    // ===========================
    $wp_customize->add_panel('news_ai_pro_header_panel', array(
        'title'       => esc_html__('Header Settings', 'news-ai-pro'),
        'description' => esc_html__('Customize header appearance', 'news-ai-pro'),
        'priority'    => 31,
    ));
    
    // Header Section
    $wp_customize->add_section('news_ai_pro_header_section', array(
        'title'       => esc_html__('Header Configuration', 'news-ai-pro'),
        'panel'       => 'news_ai_pro_header_panel',
        'priority'    => 10,
    ));
    
    // Header Layout
    $wp_customize->add_setting('news_ai_pro_header_layout', array(
        'default'           => 'centered',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_header_layout', array(
        'label'   => esc_html__('Header Layout', 'news-ai-pro'),
        'section' => 'news_ai_pro_header_section',
        'type'    => 'select',
        'choices' => array(
            'left'      => esc_html__('Logo Left', 'news-ai-pro'),
            'centered'  => esc_html__('Centered', 'news-ai-pro'),
            'right'     => esc_html__('Logo Right', 'news-ai-pro'),
        ),
        'priority' => 10,
    ));
    
    // Header Background Color
    $wp_customize->add_setting('news_ai_pro_header_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_header_bg_color', array(
        'label'    => esc_html__('Header Background Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_header_section',
        'priority' => 20,
    )));
    
    // Header Text Color
    $wp_customize->add_setting('news_ai_pro_header_text_color', array(
        'default'           => '#333333',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_header_text_color', array(
        'label'    => esc_html__('Header Text Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_header_section',
        'priority' => 30,
    )));
    
    // Sticky Header
    $wp_customize->add_setting('news_ai_pro_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_sticky_header', array(
        'label'    => esc_html__('Enable Sticky Header', 'news-ai-pro'),
        'section'  => 'news_ai_pro_header_section',
        'type'     => 'checkbox',
        'priority' => 40,
    ));
    
    // ===========================
    // Color Settings Panel
    // ===========================
    $wp_customize->add_panel('news_ai_pro_colors_panel', array(
        'title'       => esc_html__('Color Settings', 'news-ai-pro'),
        'description' => esc_html__('Customize theme colors', 'news-ai-pro'),
        'priority'    => 32,
    ));
    
    // Primary Colors Section
    $wp_customize->add_section('news_ai_pro_primary_colors', array(
        'title'    => esc_html__('Primary Colors', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_colors_panel',
        'priority' => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_primary_color', array(
        'default'           => '#1e73be',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_primary_color', array(
        'label'    => esc_html__('Primary Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_primary_colors',
        'priority' => 10,
    )));
    
    $wp_customize->add_setting('news_ai_pro_secondary_color', array(
        'default'           => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_secondary_color', array(
        'label'    => esc_html__('Secondary Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_primary_colors',
        'priority' => 20,
    )));
    
    $wp_customize->add_setting('news_ai_pro_accent_color', array(
        'default'           => '#ff6b6b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_accent_color', array(
        'label'    => esc_html__('Accent Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_primary_colors',
        'priority' => 30,
    )));
    
    // Typography Section
    $wp_customize->add_section('news_ai_pro_typography', array(
        'title'    => esc_html__('Typography', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_colors_panel',
        'priority' => 20,
    ));
    
    // Body Font Family
    $wp_customize->add_setting('news_ai_pro_body_font', array(
        'default'           => 'Tahoma, Arial, sans-serif',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_body_font', array(
        'label'   => esc_html__('Body Font Family', 'news-ai-pro'),
        'section' => 'news_ai_pro_typography',
        'type'    => 'select',
        'choices' => array(
            'Tahoma, Arial, sans-serif' => esc_html__('Tahoma/Arial', 'news-ai-pro'),
            'Georgia, serif'            => esc_html__('Georgia', 'news-ai-pro'),
            'Courier New, monospace'    => esc_html__('Courier New', 'news-ai-pro'),
            'Verdana, sans-serif'       => esc_html__('Verdana', 'news-ai-pro'),
        ),
        'priority' => 10,
    ));
    
    // Heading Font Family
    $wp_customize->add_setting('news_ai_pro_heading_font', array(
        'default'           => 'Georgia, serif',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_heading_font', array(
        'label'   => esc_html__('Heading Font Family', 'news-ai-pro'),
        'section' => 'news_ai_pro_typography',
        'type'    => 'select',
        'choices' => array(
            'Georgia, serif'         => esc_html__('Georgia', 'news-ai-pro'),
            'Arial, sans-serif'      => esc_html__('Arial', 'news-ai-pro'),
            'Times New Roman, serif' => esc_html__('Times New Roman', 'news-ai-pro'),
            'Verdana, sans-serif'    => esc_html__('Verdana', 'news-ai-pro'),
        ),
        'priority' => 20,
    ));
    
    // ===========================
    // Homepage Settings Panel
    // ===========================
    $wp_customize->add_panel('news_ai_pro_homepage_panel', array(
        'title'       => esc_html__('Homepage Settings', 'news-ai-pro'),
        'description' => esc_html__('Customize homepage layout and sections', 'news-ai-pro'),
        'priority'    => 33,
    ));
    
    // Hero Slider Section
    $wp_customize->add_section('news_ai_pro_hero_slider', array(
        'title'    => esc_html__('Hero Slider', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_homepage_panel',
        'priority' => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_show_hero_slider', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_show_hero_slider', array(
        'label'    => esc_html__('Show Hero Slider', 'news-ai-pro'),
        'section'  => 'news_ai_pro_hero_slider',
        'type'     => 'checkbox',
        'priority' => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_slider_category', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_slider_category', array(
        'label'       => esc_html__('Slider Category ID', 'news-ai-pro'),
        'description' => esc_html__('Enter category ID to show posts from this category in slider', 'news-ai-pro'),
        'section'     => 'news_ai_pro_hero_slider',
        'type'        => 'text',
        'priority'    => 20,
    ));
    
    $wp_customize->add_setting('news_ai_pro_slider_posts_count', array(
        'default'           => 5,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_slider_posts_count', array(
        'label'       => esc_html__('Number of Posts in Slider', 'news-ai-pro'),
        'section'     => 'news_ai_pro_hero_slider',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 1,
            'max'  => 10,
            'step' => 1,
        ),
        'priority'    => 30,
    ));
    
    // Featured Posts Section
    $wp_customize->add_section('news_ai_pro_featured_posts', array(
        'title'    => esc_html__('Featured Posts', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_homepage_panel',
        'priority' => 20,
    ));
    
    $wp_customize->add_setting('news_ai_pro_show_featured_posts', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_show_featured_posts', array(
        'label'    => esc_html__('Show Featured Posts', 'news-ai-pro'),
        'section'  => 'news_ai_pro_featured_posts',
        'type'     => 'checkbox',
        'priority' => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_featured_posts_title', array(
        'default'           => __('Featured Articles', 'news-ai-pro'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_featured_posts_title', array(
        'label'    => esc_html__('Featured Section Title', 'news-ai-pro'),
        'section'  => 'news_ai_pro_featured_posts',
        'type'     => 'text',
        'priority' => 20,
    ));
    
    // Latest Posts Section
    $wp_customize->add_section('news_ai_pro_latest_posts', array(
        'title'    => esc_html__('Latest Posts', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_homepage_panel',
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('news_ai_pro_posts_per_page', array(
        'default'           => 10,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_posts_per_page', array(
        'label'       => esc_html__('Posts Per Page', 'news-ai-pro'),
        'section'     => 'news_ai_pro_latest_posts',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 1,
            'max'  => 20,
            'step' => 1,
        ),
        'priority'    => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_post_layout', array(
        'default'           => 'grid',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_post_layout', array(
        'label'   => esc_html__('Post Layout', 'news-ai-pro'),
        'section' => 'news_ai_pro_latest_posts',
        'type'    => 'select',
        'choices' => array(
            'grid'   => esc_html__('Grid', 'news-ai-pro'),
            'list'   => esc_html__('List', 'news-ai-pro'),
            'masonry'=> esc_html__('Masonry', 'news-ai-pro'),
        ),
        'priority' => 20,
    ));
    
    // Footer Section
    $wp_customize->add_section('news_ai_pro_footer_section', array(
        'title'    => esc_html__('Footer Settings', 'news-ai-pro'),
        'panel'    => 'news_ai_pro_homepage_panel',
        'priority' => 40,
    ));
    
    $wp_customize->add_setting('news_ai_pro_footer_text', array(
        'default'           => __('© 2024 News AI Pro. All rights reserved.', 'news-ai-pro'),
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_footer_text', array(
        'label'    => esc_html__('Footer Text', 'news-ai-pro'),
        'section'  => 'news_ai_pro_footer_section',
        'type'     => 'textarea',
        'priority' => 10,
    ));
    
    $wp_customize->add_setting('news_ai_pro_footer_bg_color', array(
        'default'           => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_footer_bg_color', array(
        'label'    => esc_html__('Footer Background Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_footer_section',
        'priority' => 20,
    )));
    
    $wp_customize->add_setting('news_ai_pro_footer_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'news_ai_pro_footer_text_color', array(
        'label'    => esc_html__('Footer Text Color', 'news-ai-pro'),
        'section'  => 'news_ai_pro_footer_section',
        'priority' => 30,
    )));
    
    // Show social icons in footer
    $wp_customize->add_setting('news_ai_pro_show_footer_social', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('news_ai_pro_show_footer_social', array(
        'label'    => esc_html__('Show Social Icons in Footer', 'news-ai-pro'),
        'section'  => 'news_ai_pro_footer_section',
        'type'     => 'checkbox',
        'priority' => 40,
    ));
}
add_action('customize_register', 'news_ai_pro_customize_register');
