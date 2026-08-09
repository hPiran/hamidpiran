<?php
/**
 * Template part for displaying posts
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-card animate__animated animate__fadeInUp'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('news-ai-medium', array(
                    'loading' => 'lazy',
                    'alt' => get_the_title(),
                )); ?>
            </a>
            
            <?php
            // Display category badge
            $categories = get_the_category();
            if (!empty($categories)) :
            ?>
                <span class="category-badge">
                    <?php echo esc_html($categories[0]->name); ?>
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div class="post-content">
        <header class="entry-header">
            <?php if (is_singular()) : ?>
                <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php else : ?>
                <h2 class="entry-title">
                    <a href="<?php the_permalink(); ?>" rel="bookmark">
                        <?php the_title(); ?>
                    </a>
                </h2>
            <?php endif; ?>
            
            <div class="entry-meta">
                <span class="posted-on">
                    <i class="far fa-calendar"></i>
                    <time datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date(); ?>
                    </time>
                </span>
                
                <span class="byline">
                    <i class="far fa-user"></i>
                    <?php the_author_posts_link(); ?>
                </span>
                
                <?php if (comments_open()) : ?>
                    <span class="comments-link">
                        <i class="far fa-comment"></i>
                        <?php comments_popup_link(__('0 Comments', 'news-ai-pro'), __('1 Comment', 'news-ai-pro'), __('% Comments', 'news-ai-pro')); ?>
                    </span>
                <?php endif; ?>
            </div>
        </header>
        
        <div class="entry-summary">
            <?php if (is_search() || is_archive() || is_home()) : ?>
                <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
            <?php else : ?>
                <?php the_content(); ?>
            <?php endif; ?>
        </div>
        
        <?php if (is_singular()) : ?>
            <footer class="entry-footer">
                <?php
                // Tags
                $tags = get_the_tags();
                if ($tags) :
                ?>
                    <div class="post-tags">
                        <strong><?php esc_html_e('Tags:', 'news-ai-pro'); ?></strong>
                        <?php
                        foreach ($tags as $tag) {
                            echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <!-- Social Sharing -->
                <?php news_ai_pro_social_sharing_buttons(); ?>
            </footer>
        <?php else : ?>
            <div class="read-more">
                <a href="<?php the_permalink(); ?>" class="btn-read-more">
                    <?php esc_html_e('Read More', 'news-ai-pro'); ?>
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</article>

<style>
.post-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
}

.post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.post-thumbnail {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.post-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.post-card:hover .post-thumbnail img {
    transform: scale(1.1);
}

.category-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ff6b6b;
    color: #fff;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    z-index: 1;
}

.post-content {
    padding: 25px;
}

.entry-title {
    margin: 0 0 15px;
    font-size: 22px;
    line-height: 1.4;
}

.entry-title a {
    text-decoration: none;
    color: #2c3e50;
    transition: color 0.3s;
}

.entry-title a:hover {
    color: #1e73be;
}

.entry-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    font-size: 14px;
    color: #7f8c8d;
}

.entry-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.entry-meta i {
    color: #1e73be;
}

.entry-summary {
    margin-bottom: 20px;
    line-height: 1.8;
    color: #555;
}

.read-more .btn-read-more {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #1e73be;
    color: #fff;
    text-decoration: none;
    border-radius: 25px;
    transition: all 0.3s;
}

.read-more .btn-read-more:hover {
    background: #2c3e50;
    transform: translateX(-5px);
}

/* RTL Support */
body.rtl .category-badge {
    right: auto;
    left: 15px;
}

body.rtl .read-more .btn-read-more:hover {
    transform: translateX(5px);
}

/* Responsive */
@media (max-width: 768px) {
    .post-thumbnail {
        height: 200px;
    }
    
    .entry-title {
        font-size: 18px;
    }
}
</style>
