<?php
/**
 * Template part for displaying content when no posts are found
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="no-results not-found">
    <header class="page-header">
        <h1 class="page-title"><?php esc_html_e('Nothing Found', 'news-ai-pro'); ?></h1>
    </header>

    <div class="page-content">
        <?php if (is_search()) : ?>
            <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'news-ai-pro'); ?></p>
            
            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <label>
                    <span class="screen-reader-text"><?php esc_html_e('Search for:', 'news-ai-pro'); ?></span>
                    <input type="search" class="search-field" placeholder="<?php esc_attr_e('Search &hellip;', 'news-ai-pro'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                </label>
                <button type="submit" class="search-submit">
                    <i class="fas fa-search"></i>
                    <span><?php esc_html_e('Search', 'news-ai-pro'); ?></span>
                </button>
            </form>
        <?php else : ?>
            <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'news-ai-pro'); ?></p>
            
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">
                <?php esc_html_e('Back to Home', 'news-ai-pro'); ?>
            </a>
        <?php endif; ?>
    </div>
</section>

<style>
.no-results {
    text-align: center;
    padding: 80px 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.no-results .page-title {
    font-size: 32px;
    margin-bottom: 20px;
    color: #2c3e50;
}

.no-results .page-content {
    max-width: 600px;
    margin: 0 auto;
}

.no-results p {
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 30px;
}

.no-results .search-form {
    max-width: 500px;
    margin: 0 auto;
}
</style>
