<?php
/**
 * The main template file
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        
        <?php if (is_home() && !is_paged()) : ?>
            
            <!-- Hero Slider -->
            <?php 
            $show_slider = get_theme_mod('news_ai_pro_show_hero_slider', true);
            if ($show_slider) :
                get_template_part('template-parts/hero-slider');
            endif;
            ?>
            
            <!-- Featured Posts -->
            <?php 
            $show_featured = get_theme_mod('news_ai_pro_show_featured_posts', true);
            if ($show_featured) :
                get_template_part('template-parts/featured-posts');
            endif;
            ?>
            
        <?php endif; ?>
        
        <!-- Latest Posts -->
        <section class="latest-posts-section animate__animated animate__fadeIn">
            <div class="container">
                <h2 class="section-title"><?php esc_html_e('Latest Articles', 'news-ai-pro'); ?></h2>
                
                <div class="posts-grid <?php echo esc_attr(get_theme_mod('news_ai_pro_post_layout', 'grid')); ?>">
                    <?php
                    if (have_posts()) :
                        while (have_posts()) :
                            the_post();
                            get_template_part('template-parts/content', get_post_type());
                        endwhile;
                        
                        the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => '<i class="fas fa-chevron-right"></i>',
                            'next_text' => '<i class="fas fa-chevron-left"></i>',
                        ));
                    else :
                        get_template_part('template-parts/content', 'none');
                    endif;
                    ?>
                </div>
            </div>
        </section>
        
    </main>
</div>

<?php
get_sidebar();
get_footer();
