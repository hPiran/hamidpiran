<?php
/**
 * Template part for hero slider
 */

if (!defined('ABSPATH')) {
    exit;
}

$slider_category = get_theme_mod('news_ai_pro_slider_category', '');
$slider_posts_count = get_theme_mod('news_ai_pro_slider_posts_count', 5);

$args = array(
    'posts_per_page' => $slider_posts_count,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if (!empty($slider_category)) {
    $args['category__in'] = array_map('intval', explode(',', $slider_category));
}

$slider_query = new WP_Query($args);

if ($slider_query->have_posts()) :
?>
<section class="hero-slider-section">
    <div class="hero-slider">
        <?php 
        $slide_index = 0;
        while ($slider_query->have_posts()) : 
            $slider_query->the_post();
            $slide_index++;
        ?>
            <div class="hero-slide <?php echo $slide_index === 1 ? 'active' : ''; ?>" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'news-ai-large'); ?>');">
                <div class="hero-slide-overlay"></div>
                <div class="hero-slide-content container">
                    <span class="hero-category">
                        <?php 
                        $categories = get_the_category();
                        if (!empty($categories)) {
                            echo esc_html($categories[0]->name);
                        }
                        ?>
                    </span>
                    <h2 class="hero-title">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <p class="hero-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    <a href="<?php the_permalink(); ?>" class="btn-hero">
                        <?php esc_html_e('Read More', 'news-ai-pro'); ?>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
    
    <!-- Slider Navigation -->
    <button class="slider-prev" aria-label="<?php esc_attr_e('Previous Slide', 'news-ai-pro'); ?>">
        <i class="fas fa-chevron-right"></i>
    </button>
    <button class="slider-next" aria-label="<?php esc_attr_e('Next Slide', 'news-ai-pro'); ?>">
        <i class="fas fa-chevron-left"></i>
    </button>
    
    <!-- Slider Dots -->
    <div class="slider-dots">
        <?php for ($i = 0; $i < $slider_query->post_count; $i++) : ?>
            <button class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>" aria-label="<?php printf(esc_attr__('Go to slide %d', 'news-ai-pro'), $i + 1); ?>"></button>
        <?php endfor; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.querySelector('.slider-prev');
    const nextBtn = document.querySelector('.slider-next');
    let currentSlide = 0;
    let slideInterval;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            dots[i].classList.remove('active');
        });
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }
    
    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }
    
    function prevSlide() {
        let prev = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prev);
    }
    
    function startAutoPlay() {
        slideInterval = setInterval(nextSlide, 5000);
    }
    
    function stopAutoPlay() {
        clearInterval(slideInterval);
    }
    
    // Event listeners
    nextBtn.addEventListener('click', function() {
        stopAutoPlay();
        nextSlide();
        startAutoPlay();
    });
    
    prevBtn.addEventListener('click', function() {
        stopAutoPlay();
        prevSlide();
        startAutoPlay();
    });
    
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            stopAutoPlay();
            showSlide(index);
            startAutoPlay();
        });
    });
    
    // Start autoplay
    startAutoPlay();
});
</script>

<style>
.hero-slider-section {
    position: relative;
    margin-bottom: 60px;
    overflow: hidden;
}

.hero-slider {
    position: relative;
    height: 600px;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1s ease;
}

.hero-slide.active {
    opacity: 1;
}

.hero-slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.8));
}

.hero-slide-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding-bottom: 100px;
    color: #fff;
}

.hero-category {
    background: #ff6b6b;
    color: #fff;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 20px;
    align-self: flex-start;
}

.hero-title {
    font-size: 42px;
    margin: 0 0 20px;
    line-height: 1.3;
}

.hero-title a {
    color: #fff;
    text-decoration: none;
    transition: opacity 0.3s;
}

.hero-title a:hover {
    opacity: 0.9;
}

.hero-excerpt {
    font-size: 18px;
    max-width: 600px;
    margin-bottom: 30px;
    opacity: 0.9;
}

.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 30px;
    background: #1e73be;
    color: #fff;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: all 0.3s;
    align-self: flex-start;
}

.btn-hero:hover {
    background: #ff6b6b;
    transform: translateX(-10px);
}

.slider-prev,
.slider-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s;
    font-size: 20px;
}

.slider-prev:hover,
.slider-next:hover {
    background: rgba(255,255,255,0.4);
}

.slider-prev {
    right: 30px;
}

.slider-next {
    left: 30px;
}

.slider-dots {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.slider-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    background: transparent;
    cursor: pointer;
    transition: all 0.3s;
}

.slider-dot.active {
    background: #fff;
}

/* RTL Support */
body.rtl .btn-hero:hover {
    transform: translateX(10px);
}

body.rtl .slider-prev {
    right: auto;
    left: 30px;
}

body.rtl .slider-next {
    left: auto;
    right: 30px;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-slider {
        height: 400px;
    }
    
    .hero-title {
        font-size: 28px;
    }
    
    .hero-excerpt {
        font-size: 16px;
    }
    
    .slider-prev,
    .slider-next {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>
<?php endif; ?>
