/**
 * Atta Chakki Theme - Main JavaScript
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

(function( $ ) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            var target = $(this.getAttribute('href'));
            if(target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });

        // Close navbar on link click
        $('.navbar-nav a').on('click', function() {
            $('.navbar-collapse').collapse('hide');
        });

        // Add active class to current nav link
        var currentLocation = location.pathname;
        $('.navbar-nav a').each(function() {
            var href = $(this).attr('href');
            if (href === currentLocation) {
                $(this).addClass('active');
            }
        });

        // Testimonial carousel
        var currentTestimonial = 0;
        var testimonials = $('.testimonial-card');
        var totalTestimonials = testimonials.length;

        if (totalTestimonials > 1) {
            $('.testimonial-nav a:last').on('click', function(e) {
                e.preventDefault();
                currentTestimonial = (currentTestimonial + 1) % totalTestimonials;
                updateTestimonial();
            });

            $('.testimonial-nav a:first').on('click', function(e) {
                e.preventDefault();
                currentTestimonial = (currentTestimonial - 1 + totalTestimonials) % totalTestimonials;
                updateTestimonial();
            });
        }

        function updateTestimonial() {
            testimonials.fadeOut(300, function() {
                testimonials.eq(currentTestimonial).fadeIn(300);
            });
        }

        // Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    });

    // Sticky header background on scroll
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 100) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }
    });

})( jQuery );
