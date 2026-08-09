<?php
/**
 * Template part for featured posts
 */

if (!defined('ABSPATH')) {
    exit;
}

$featured_title = get_theme_mod('news_ai_pro_featured_posts_title', __('Featured Articles', 'news-ai-pro'));

// Get featured posts (sticky posts or specific category)
$args = array(
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'meta_key'       => '_thumbnail_id',
);

$featured_query = new WP_Query($args);

if ($featured_query->have_posts()) :
?>
<section class="featured-posts-section animate__animated animate__fadeIn">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($featured_title); ?></h2>
        
        <div class="featured-posts-grid">
            <?php 
            $post_index = 0;
            while ($featured_query->have_posts()) : 
                $featured_query->the_post();
                $post_index++;
            ?>
                <article class="featured-post-card <?php echo $post_index === 1 ? 'featured-large' : ''; ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="featured-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php 
                                if ($post_index === 1) {
                                    the_post_thumbnail('news-ai-large', array(
                                        'loading' => 'lazy',
                                        'alt' => get_the_title(),
                                    ));
                                } else {
                                    the_post_thumbnail('news-ai-medium', array(
                                        'loading' => 'lazy',
                                        'alt' => get_the_title(),
                                    ));
                                }
                                ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="featured-content">
                        <span class="featured-category">
                            <?php 
                            $categories = get_the_category();
                            if (!empty($categories)) {
                                echo esc_html($categories[0]->name);
                            }
                            ?>
                        </span>
                        
                        <h3 class="featured-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <div class="featured-meta">
                            <span class="featured-date">
                                <i class="far fa-calendar"></i>
                                <?php echo get_the_date(); ?>
                            </span>
                        </div>
                        
                        <?php if ($post_index === 1) : ?>
                            <p class="featured-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<style>
.featured-posts-section {
    padding: 60px 0;
    background: #f8f9fa;
    margin-bottom: 60px;
}

.section-title {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
    position: relative;
    padding-bottom: 15px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: #ff6b6b;
}

.featured-posts-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.featured-post-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.featured-post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.featured-large {
    grid-column: span 2;
    grid-row: span 2;
}

.featured-thumbnail {
    overflow: hidden;
    height: 200px;
}

.featured-large .featured-thumbnail {
    height: 400px;
}

.featured-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.featured-post-card:hover .featured-thumbnail img {
    transform: scale(1.1);
}

.featured-content {
    padding: 20px;
}

.featured-category {
    background: #1e73be;
    color: #fff;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 12px;
}

.featured-title {
    margin: 0 0 12px;
    font-size: 18px;
    line-height: 1.4;
}

.featured-large .featured-title {
    font-size: 24px;
}

.featured-title a {
    text-decoration: none;
    color: #2c3e50;
    transition: color 0.3s;
}

.featured-title a:hover {
    color: #1e73be;
}

.featured-meta {
    font-size: 13px;
    color: #7f8c8d;
    margin-bottom: 12px;
}

.featured-date {
    display: flex;
    align-items: center;
    gap: 5px;
}

.featured-date i {
    color: #1e73be;
}

.featured-excerpt {
    color: #555;
    line-height: 1.8;
    margin: 0;
}

/* RTL Support */
body.rtl .section-title::after {
    left: auto;
    transform: translateX(50%);
}

/* Responsive */
@media (max-width: 1024px) {
    .featured-posts-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .featured-large {
        grid-column: span 1;
        grid-row: span 1;
    }
    
    .featured-large .featured-thumbnail {
        height: 200px;
    }
}

@media (max-width: 768px) {
    .featured-posts-grid {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 26px;
    }
}
</style>
<?php endif; ?>
