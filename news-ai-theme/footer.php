<?php
/**
 * The footer template
 */

if (!defined('ABSPATH')) {
    exit;
}

$footer_text = get_theme_mod('news_ai_pro_footer_text', __('© 2024 News AI Pro. All rights reserved.', 'news-ai-pro'));
$footer_bg_color = get_theme_mod('news_ai_pro_footer_bg_color', '#2c3e50');
$footer_text_color = get_theme_mod('news_ai_pro_footer_text_color', '#ffffff');
$show_footer_social = get_theme_mod('news_ai_pro_show_footer_social', true);
?>

<footer id="colophon" class="site-footer" style="background-color: <?php echo esc_attr($footer_bg_color); ?>; color: <?php echo esc_attr($footer_text_color); ?>;">
    <div class="footer-container">
        <!-- Footer Widgets -->
        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
            <div class="footer-widgets">
                <?php if (is_active_sidebar('footer-1')) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar('footer-1'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (is_active_sidebar('footer-2')) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar('footer-2'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (is_active_sidebar('footer-3')) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar('footer-3'); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Social Icons -->
        <?php if ($show_footer_social && has_nav_menu('social')) : ?>
            <div class="footer-social">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'social',
                    'menu_class'     => 'social-menu',
                    'container'      => false,
                    'depth'          => 1,
                    'link_before'    => '<i class="fab ',
                    'link_after'     => '"></i>',
                ));
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Copyright -->
        <div class="footer-copyright">
            <p><?php echo wp_kses_post($footer_text); ?></p>
            
            <?php if (has_nav_menu('footer')) : ?>
                <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Menu', 'news-ai-pro'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                    ));
                    ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</footer>

<style>
.site-footer {
    padding: 60px 0 20px;
    margin-top: 60px;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-widgets {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 40px;
}

.footer-widget-area .widget {
    margin-bottom: 20px;
}

.footer-widget-area .widget-title {
    font-size: 18px;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}

.footer-widget-area .widget-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 50px;
    height: 2px;
    background: currentColor;
}

.social-menu {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 30px;
}

.social-menu a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    color: inherit;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-menu a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-3px);
}

.footer-copyright {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.footer-copyright p {
    margin: 0 0 15px;
}

.footer-menu {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.footer-menu a {
    color: inherit;
    text-decoration: none;
    opacity: 0.8;
    transition: opacity 0.3s;
}

.footer-menu a:hover {
    opacity: 1;
}

/* RTL Support */
body.rtl .footer-widget-area .widget-title::after {
    right: auto;
    left: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-widgets {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .site-footer {
        padding: 40px 0 20px;
    }
}
</style>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
