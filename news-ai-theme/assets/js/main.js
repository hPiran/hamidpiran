/**
 * Main JavaScript for News AI Pro Theme
 */

(function($) {
    'use strict';

    // Document Ready
    $(document).ready(function() {
        
        // Mobile Menu Toggle
        $('.menu-toggle').on('click', function() {
            $('#primary-menu').toggleClass('active');
            $(this).attr('aria-expanded', function(i, attr) {
                return attr == 'true' ? 'false' : 'true';
            });
        });
        
        // Search Toggle
        $('.search-toggle').on('click', function() {
            $('.header-search-box').addClass('active');
            $('.search-field').focus();
        });
        
        $('.search-close').on('click', function() {
            $('.header-search-box').removeClass('active');
        });
        
        // Close search on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.header-search-box, .search-toggle').length) {
                $('.header-search-box').removeClass('active');
            }
        });
        
        // Sticky Header
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 100) {
                $('.sticky-header').addClass('scrolled');
            } else {
                $('.sticky-header').removeClass('scrolled');
            }
        });
        
        // Smooth Scroll for Anchor Links
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });
        
        // Animate Elements on Scroll
        const animateOnScroll = function() {
            $('.animate__animated').each(function() {
                var elementTop = $(this).offset().top;
                var windowBottom = $(window).scrollTop() + $(window).height();
                
                if (windowBottom > elementTop + 50) {
                    $(this).addClass('animate__fadeInUp');
                }
            });
        };
        
        $(window).on('scroll', animateOnScroll);
        animateOnScroll(); // Check on page load
        
        // Lazy Loading Images
        const lazyLoadImages = function() {
            $('img[loading="lazy"]').each(function() {
                var img = $(this);
                var imgTop = img.offset().top;
                var windowBottom = $(window).scrollTop() + $(window).height();
                
                if (windowBottom > imgTop + 100) {
                    img.attr('src', img.data('src'));
                    img.removeAttr('data-src');
                }
            });
        };
        
        $(window).on('scroll', lazyLoadImages);
        lazyLoadImages(); // Check on page load
        
        // Back to Top Button
        if ($('.back-to-top').length) {
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 300) {
                    $('.back-to-top').addClass('visible');
                } else {
                    $('.back-to-top').removeClass('visible');
                }
            });
            
            $('.back-to-top').on('click', function(e) {
                e.preventDefault();
                $('html, body').animate({ scrollTop: 0 }, 800);
            });
        }
        
        // Related Posts Slider (if exists)
        if ($('.related-posts-slider').length) {
            $('.related-posts-slider').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: true,
                dots: true,
                rtl: $('body').hasClass('rtl'),
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        }
        
        // Copy Link to Clipboard
        $('.copy-link-btn').on('click', function(e) {
            e.preventDefault();
            var $temp = $('<input>');
            $('body').append($temp);
            $temp.val(window.location.href).select();
            document.execCommand('copy');
            $temp.remove();
            
            $(this).text('Copied!');
            setTimeout(() => {
                $(this).text('Copy Link');
            }, 2000);
        });
        
        // Reading Progress Bar
        if ($('.reading-progress').length) {
            $(window).on('scroll', function() {
                var winScroll = $(window).scrollTop();
                var height = $(document).height() - $(window).height();
                var scrolled = (winScroll / height) * 100;
                $('.reading-progress').css('width', scrolled + '%');
            });
        }
        
        // Font Size Adjuster
        $('.font-increase').on('click', function() {
            var currentSize = parseFloat($('body').css('font-size'));
            $('body').css('font-size', (currentSize + 1) + 'px');
        });
        
        $('.font-decrease').on('click', function() {
            var currentSize = parseFloat($('body').css('font-size'));
            if (currentSize > 12) {
                $('body').css('font-size', (currentSize - 1) + 'px');
            }
        });
        
        // Dark Mode Toggle (if implemented)
        $('.dark-mode-toggle').on('click', function() {
            $('body').toggleClass('dark-mode');
            localStorage.setItem('darkMode', $('body').hasClass('dark-mode'));
        });
        
        // Load saved dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            $('body').addClass('dark-mode');
        }
        
        // Share Count Animation
        $('.share-count').each(function() {
            var count = $(this).data('count');
            $(this).prop('Counter', 0).animate({
                Counter: count
            }, {
                duration: 2000,
                easing: 'swing',
                step: function(now) {
                    $(this).text(Math.ceil(now));
                }
            });
        });
        
    });
    
    // Window Load
    $(window).on('load', function() {
        // Remove Preloader
        $('.site-preloader').fadeOut();
        
        // Masonry Layout (if exists)
        if ($('.posts-grid.masonry').length) {
            $('.posts-grid.masonry').masonry({
                itemSelector: '.post-card',
                columnWidth: '.post-card',
                percentPosition: true
            });
        }
    });
    
})(jQuery);
