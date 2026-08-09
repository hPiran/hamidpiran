<?php
/**
 * The header template
 */

if (!defined('ABSPATH')) {
    exit;
}

$header_layout = get_theme_mod('news_ai_pro_header_layout', 'centered');
$header_bg_color = get_theme_mod('news_ai_pro_header_bg_color', '#ffffff');
$header_text_color = get_theme_mod('news_ai_pro_header_text_color', '#333333');
$sticky_header = get_theme_mod('news_ai_pro_sticky_header', true);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'news-ai-pro'); ?></a>
    
    <header id="masthead" class="site-header <?php echo $sticky_header ? 'sticky-header' : ''; ?>" style="background-color: <?php echo esc_attr($header_bg_color); ?>; color: <?php echo esc_attr($header_text_color); ?>;">
        <div class="header-container">
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <div class="site-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <h1 class="site-title">
                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                            <?php bloginfo('name'); ?>
                        </a>
                    </h1>
                    <p class="site-description"><?php bloginfo('description'); ?></p>
                <?php endif; ?>
            </div>
            
            <?php if (has_nav_menu('primary')) : ?>
                <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e('Primary Menu', 'news-ai-pro'); ?>">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                        <span><?php esc_html_e('Menu', 'news-ai-pro'); ?></span>
                    </button>
                    
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'menu_class'     => 'primary-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
            <?php endif; ?>
            
            <div class="header-actions">
                <button class="search-toggle" aria-label="<?php esc_attr_e('Search', 'news-ai-pro'); ?>">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        
        <!-- Search Box -->
        <div class="header-search-box">
            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <label>
                    <span class="screen-reader-text"><?php esc_html_e('Search for:', 'news-ai-pro'); ?></span>
                    <input type="search" class="search-field" placeholder="<?php esc_attr_e('Search &hellip;', 'news-ai-pro'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                </label>
                <button type="submit" class="search-submit">
                    <i class="fas fa-search"></i>
                </button>
                <button type="button" class="search-close" aria-label="<?php esc_attr_e('Close search', 'news-ai-pro'); ?>">
                    <i class="fas fa-times"></i>
                </button>
            </form>
        </div>
    </header>
    
    <style>
    .site-header {
        transition: all 0.3s ease;
    }
    
    .sticky-header {
        position: sticky;
        top: 40px; /* Account for top bar */
        z-index: 9998;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .header-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    
    .site-branding {
        flex-shrink: 0;
    }
    
    .site-title {
        margin: 0;
        font-size: 24px;
    }
    
    .site-title a {
        text-decoration: none;
        color: inherit;
    }
    
    .site-description {
        margin: 5px 0 0;
        font-size: 14px;
        opacity: 0.8;
    }
    
    .main-navigation ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        gap: 20px;
    }
    
    .main-navigation a {
        text-decoration: none;
        color: inherit;
        padding: 10px 15px;
        display: block;
        transition: all 0.3s;
    }
    
    .main-navigation a:hover {
        background: rgba(0,0,0,0.05);
        border-radius: 5px;
    }
    
    .menu-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 10px;
        color: inherit;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
    }
    
    .search-toggle,
    .search-submit,
    .search-close {
        background: none;
        border: none;
        cursor: pointer;
        padding: 10px;
        color: inherit;
        font-size: 18px;
    }
    
    .header-search-box {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: inherit;
        padding: 20px;
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .header-search-box.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
    }
    
    .search-form {
        max-width: 600px;
        margin: 0 auto;
        display: flex;
        gap: 10px;
    }
    
    .search-field {
        flex: 1;
        padding: 12px 20px;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 25px;
        font-size: 16px;
    }
    
    .search-submit {
        background: #1e73be;
        color: white;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .search-close {
        display: none;
    }
    
    /* RTL Support */
    body.rtl .header-container {
        direction: rtl;
    }
    
    body.rtl .main-navigation ul {
        flex-direction: row-reverse;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .menu-toggle {
            display: block;
        }
        
        .main-navigation ul {
            display: none;
            flex-direction: column;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: inherit;
            padding: 20px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        .main-navigation ul.active {
            display: flex;
        }
        
        .header-container {
            flex-wrap: wrap;
        }
    }
    </style>
