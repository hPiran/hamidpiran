<?php
/**
 * Typewriter Effect for Top Bar
 */

if (!defined('ABSPATH')) {
    exit;
}

function news_ai_pro_typewriter_output() {
    $show_topbar = get_theme_mod('news_ai_pro_show_topbar', true);
    
    if (!$show_topbar) {
        return;
    }
    
    $typewriter_text = get_theme_mod('news_ai_pro_typewriter_text', __('Welcome to our News Blog | Latest Updates | Breaking News | Stay Informed', 'news-ai-pro'));
    $typewriter_speed = get_theme_mod('news_ai_pro_typewriter_speed', 100);
    $topbar_bg_color = get_theme_mod('news_ai_pro_topbar_bg_color', '#1e73be');
    $topbar_text_color = get_theme_mod('news_ai_pro_topbar_text_color', '#ffffff');
    
    // Split text by | delimiter
    $texts = array_map('trim', explode('|', $typewriter_text));
    
    ?>
    <div id="news-ai-top-bar" class="news-ai-top-bar" style="background-color: <?php echo esc_attr($topbar_bg_color); ?>; color: <?php echo esc_attr($topbar_text_color); ?>;">
        <div class="news-ai-top-bar-container">
            <div class="news-ai-typewriter-wrapper">
                <span class="news-ai-typewriter-prefix"><?php esc_html_e('Breaking:', 'news-ai-pro'); ?></span>
                <span id="news-ai-typewriter-text" class="news-ai-typewriter-text"></span>
                <span class="news-ai-typewriter-cursor">|</span>
            </div>
            <?php if (has_nav_menu('top-bar')) : ?>
                <nav class="news-ai-top-bar-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'top-bar',
                        'menu_class'     => 'top-bar-menu',
                        'container'      => false,
                        'depth'          => 1,
                    ));
                    ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const typewriterTexts = <?php echo json_encode($texts); ?>;
        const typewriterSpeed = <?php echo absint($typewriter_speed); ?>;
        const typewriterElement = document.getElementById('news-ai-typewriter-text');
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        
        function type() {
            const currentText = typewriterTexts[textIndex];
            
            if (isDeleting) {
                typewriterElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typewriterElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }
            
            let typeSpeed = typewriterSpeed;
            
            if (isDeleting) {
                typeSpeed /= 2;
            }
            
            if (!isDeleting && charIndex === currentText.length) {
                // Pause at end of text
                typeSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % typewriterTexts.length;
                typeSpeed = 500;
            }
            
            setTimeout(type, typeSpeed);
        }
        
        // Start typewriter effect
        setTimeout(type, 1000);
    });
    </script>
    
    <style>
    .news-ai-top-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 9999;
        padding: 10px 0;
        font-size: 14px;
        direction: rtl;
    }
    
    .news-ai-top-bar-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .news-ai-typewriter-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .news-ai-typewriter-prefix {
        font-weight: bold;
        color: #ff6b6b;
    }
    
    .news-ai-typewriter-text {
        font-weight: 500;
    }
    
    .news-ai-typewriter-cursor {
        animation: blink 1s infinite;
        font-weight: bold;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
    
    .news-ai-top-bar-menu ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        gap: 15px;
    }
    
    .news-ai-top-bar-menu a {
        color: inherit;
        text-decoration: none;
        transition: opacity 0.3s;
    }
    
    .news-ai-top-bar-menu a:hover {
        opacity: 0.8;
    }
    
    /* RTL Support */
    body.rtl .news-ai-top-bar {
        direction: rtl;
        text-align: right;
    }
    
    body.rtl .news-ai-top-bar-menu ul {
        flex-direction: row-reverse;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .news-ai-top-bar-container {
            flex-direction: column;
            gap: 10px;
        }
        
        .news-ai-top-bar-menu ul {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
    </style>
    <?php
}
add_action('wp_body_open', 'news_ai_pro_typewriter_output');
