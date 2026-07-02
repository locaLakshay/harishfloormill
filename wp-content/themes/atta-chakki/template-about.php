<?php
/**
 * Template Name: About Us Page
 * Description: About Us page template with mission, vision, and team sections
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Logo Section -->
    <section class="about-logo-section">
        <div class="container">
            <div class="logo-container">
                <?php
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    echo '<img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Group-1.png" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_about_title', 'About' ) ); ?></h1>
            <p><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_about_subtitle', 'Freshly Ground Flour. Pure Taste. Trusted by Families.' ) ); ?></p>
        </div>
    </section>

    <!-- Owner/Mission Section -->
    <section class="owner-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Owner Image -->
                <div class="col-lg-5">
                    <div class="owner-image">
                        <img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group.png" alt="Owner" class="img-fluid">
                    </div>
                </div>
                
                <!-- Owner Content -->
                <div class="col-lg-7">
                    <h2><?php esc_html_e( 'Pure Flour, Pure Health', 'atta-chakki' ); ?></h2>
                    <p><?php esc_html_e( 'For years, Harish Flour Mill has been serving families with fresh atta prepared with care, cleanliness, and traditional grinding values. Our focus is simple: provide flour that tastes natural, feels fresh, and supports everyday home cooking. We use quality grains, maintain hygienic processing, and avoid unnecessary additives so you get flour you can trust for rotis, parathas, puris, and daily meals.', 'atta-chakki' ); ?></p>
                    
                    <ul class="owner-benefits">
                        <li><?php esc_html_e( 'Freshly Ground Flour – Made with care for better taste and texture.', 'atta-chakki' ); ?></li>
                        <li><?php esc_html_e( 'No Unnecessary Additives – Simple, clean, and family-friendly flour.', 'atta-chakki' ); ?></li>
                        <li><?php esc_html_e( 'Traditional Grinding Care – Helps retain natural aroma and nutrition.', 'atta-chakki' ); ?></li>
                        <li><?php esc_html_e( ' Quality Grains Only – Carefully selected for freshness and consistency.', 'atta-chakki' ); ?></li>

                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section (Green Background) -->
    <section class="core-values-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <h3><?php esc_html_e( 'WHO WE ARE', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'We are a local flour mill committed to delivering fresh, hygienic, and reliable flour to every home. Our work is built on trust, quality, and the belief that daily food should always be pure.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <h3><?php esc_html_e( 'OUR MISSION', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'Our mission is to make fresh and wholesome flour easily available for families who care about quality, taste, and hygiene in everyday meals.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <h3><?php esc_html_e( 'OUR PROMISE', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'We promise purity, freshness, and honest quality in every batch we grind. From grain selection to packing, every step is handled with care.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <h3><?php esc_html_e( 'FOR A BETTER YOU', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'Better food begins with better flour. We help families enjoy cleaner, fresher, and more satisfying meals every day.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="testimonials-wave"></div>
        <div class="container">
            <h2><?php esc_html_e( 'Testimonials', 'atta-chakki' ); ?></h2>
            
            <div class="testimonials-slider-wrapper">
                <div class="testimonials-slider" id="testimonialSlider">
                    <?php
                    // Dummy testimonials data
                    $dummy_testimonials = array(
                        array(
                            'name' => 'Rahul Sharma',
                            'location' => 'Kurali',
                            'message' => 'Fresh flour, great taste, and very good service. The quality feels natural and perfect for daily home cooking.'
                        ),
                        array(
                            'name' => 'Amandeep Kaur',
                            'location' => 'Kurali',
                            'message' => 'Soft rotis, fresh aroma, and reliable quality every time. Harish Flour Mill has become our family’s trusted choice.'
                        ),
                        array(
                            'name' => 'Baljeet Singh',
                            'location' => 'Punjab',
                            'message' => 'Good flour makes a real difference in food taste. Their atta is fresh, clean, and worth recommending.'
                        )
                    );
                    
                    foreach ( $dummy_testimonials as $index => $testimonial ) {
                        ?>
                        <div class="testimonial-slide" data-index="<?php echo $index; ?>">
                            <div class="testimonial-card">
                                <div class="testimonial-text">
                                    <?php echo esc_html( $testimonial['message'] ); ?>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-avatar">
                                        <img src="http://localhost/atta-chakki/wp-content/uploads/2026/06/dummy.png" alt="<?php echo esc_attr( $testimonial['name'] ); ?>">
                                    </div>
                                    <div class="author-info">
                                        <h5><?php echo esc_html( $testimonial['name'] ); ?></h5>
                                        <p><?php echo esc_html( $testimonial['location'] ); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <div class="testimonial-nav">
                    <button class="testimonial-nav-btn prev" onclick="moveTestimonial(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="testimonial-nav-btn next" onclick="moveTestimonial(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <script>
            let currentTestimonialIndex = 0;
            const testimonials = document.querySelectorAll('.testimonial-slide');

            function showTestimonial(index) {
                // Ensure index is within bounds
                if (index < 0) {
                    currentTestimonialIndex = testimonials.length - 1;
                } else if (index >= testimonials.length) {
                    currentTestimonialIndex = 0;
                } else {
                    currentTestimonialIndex = index;
                }

                // Hide all testimonials
                testimonials.forEach(slide => {
                    slide.style.display = 'none';
                    slide.classList.remove('active');
                });

                // Show current testimonial
                testimonials[currentTestimonialIndex].style.display = 'block';
                testimonials[currentTestimonialIndex].classList.add('active');
            }

            function moveTestimonial(direction) {
                showTestimonial(currentTestimonialIndex + direction);
            }

            // Initialize - show first testimonial
            showTestimonial(0);
        </script>
    </section>
    
</main>
<?php
get_footer();
