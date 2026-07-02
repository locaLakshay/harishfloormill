<?php
/**
 * Template Name: Contact Us Page
 * Description: Contact Us page template with contact form and appointment booking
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

    <!-- Contact Us Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <h1><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_contact_title', 'Contact Us' ) ); ?></h1>
            <p><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_contact_subtitle', 'Have a question, need freshly ground flour, or want to place a bulk order? Get in touch with Harish Flour Mill and we’ll be happy to help.' ) ); ?></p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container-fluid">
            <div class="row">
                <!-- Left Side - Image -->
                <div class="col-lg-6 contact-image-col">
                    <img src="<?php echo esc_url( 'http://localhost/atta-chakki/wp-content/uploads/2026/05/contact.png' ); ?>" alt="Contact Illustration" class="contact-image">
                </div>

                <!-- Right Side - Form -->
                <div class="col-lg-6 contact-form-col">
                    <div class="contact-form-wrapper">
                        <h2><?php esc_html_e( 'MAKE AN APPOINTMENT', 'atta-chakki' ); ?></h2>
                        <p class="form-subtitle">
                            <?php esc_html_e( 'Fill out the form below to book a visit, place an order, or ask about our flour grinding services. We will get back to you as soon as possible.', 'atta-chakki' ); ?>
                        </p>

                        <!-- Contact Form -->
                        <div id="contact-form-section">
                            <form class="contact-form" id="contact-form" method="POST" action="#">
                                <?php wp_nonce_field( 'atta_chakki_contact_form' ); ?>
                                
                                <!-- Name -->
                                <div class="form-group">
                                    <label for="contact-name"><?php esc_html_e( 'NAME', 'atta-chakki' ); ?></label>
                                    <input type="text" id="contact-name" name="name" placeholder="John Doe" required>
                                </div>

                                <!-- Phone -->
                                <div class="form-group">
                                    <label for="contact-phone"><?php esc_html_e( 'PHONE', 'atta-chakki' ); ?></label>
                                    <input type="tel" id="contact-phone" name="phone" placeholder="+91-xxxxxxxxxx" required>
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label for="contact-email"><?php esc_html_e( 'EMAIL', 'atta-chakki' ); ?></label>
                                    <input type="email" id="contact-email" name="email" placeholder="John@example.com" required>
                                </div>

                                <!-- Message -->
                                <div class="form-group">
                                    <label for="contact-message"><?php esc_html_e( 'MESSAGE', 'atta-chakki' ); ?></label>
                                    <textarea id="contact-message" name="message" placeholder="Type Your Message" rows="4"></textarea>
                                </div>

                                <!-- Form Message -->
                                <div id="contact-form-message" class="alert alert-info" style="display: none; margin-bottom: 1rem;"></div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn-submit phone-btn" id="contact-submit-btn">
                                    <?php esc_html_e( 'Submit Now', 'atta-chakki' ); ?>
                                </button>
                            </form>
                        </div>

                        <!-- Thank You Message -->
                        <div id="contact-thank-you-section" style="display: none; text-align: center;">
                            <div class="thank-you-content">
                                <div class="thank-you-icon" style="margin-bottom: 2rem;">
                                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                                </div>
                                <h2 style="color: #28a745; margin-bottom: 1rem;">
                                    <?php esc_html_e( 'Thank You!', 'atta-chakki' ); ?>
                                </h2>
                                <p style="font-size: 1.1rem; color: #555; margin-bottom: 1.5rem;">
                                    <?php esc_html_e( 'Your message has been received successfully. Our team will review your inquiry and get back to you as soon as possible.', 'atta-chakki' ); ?>
                                </p>
                                <p style="color: #777; margin-bottom: 2rem;">
                                    <?php esc_html_e( 'We appreciate your interest in Harish Flour Mill!', 'atta-chakki' ); ?>
                                </p>
                                <button id="contact-submit-another" class="btn-submit phone-btn">
                                    <?php esc_html_e( 'Submit Another Message', 'atta-chakki' ); ?>
                                </button>
                            </div>
                        </div>
                        
                        <script>
                        jQuery(document).ready(function($) {
                            $('#contact-form').on('submit', function(e) {
                                e.preventDefault();
                                
                                var form = $(this);
                                var submitBtn = $('#contact-submit-btn');
                                var messageDiv = $('#contact-form-message');
                                var originalBtnText = submitBtn.text();
                                
                                // Disable submit button
                                submitBtn.prop('disabled', true).text('Submitting...');
                                messageDiv.hide();
                                
                                $.ajax({
                                    url: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
                                    type: 'POST',
                                    data: {
                                        action: 'atta_chakki_contact_form',
                                        _wpnonce: form.find('input[name="_wpnonce"]').val(),
                                        name: form.find('#contact-name').val(),
                                        phone: form.find('#contact-phone').val(),
                                        email: form.find('#contact-email').val(),
                                        message: form.find('#contact-message').val()
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            // Hide form and show thank you message
                                            $('#contact-form-section').fadeOut(300, function() {
                                                $('#contact-thank-you-section').fadeIn(300);
                                            });
                                        } else {
                                            messageDiv.removeClass('alert-success').addClass('alert-danger');
                                            messageDiv.text(response.data.message).show();
                                        }
                                    },
                                    error: function() {
                                        messageDiv.removeClass('alert-success').addClass('alert-danger');
                                        messageDiv.text('An error occurred. Please try again.').show();
                                    },
                                    complete: function() {
                                        submitBtn.prop('disabled', false).text(originalBtnText);
                                    }
                                });
                            });

                            // Submit another message button
                            $('#contact-submit-another').on('click', function() {
                                $('#contact-thank-you-section').fadeOut(300, function() {
                                    $('#contact-form-section').fadeIn(300);
                                    form.trigger('reset');
                                    $('html, body').animate({
                                        scrollTop: $('#contact-form').offset().top - 100
                                    }, 500);
                                });
                            });
                        });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2><?php esc_html_e( 'Find Us Here', 'atta-chakki' ); ?></h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3419.2547886689563!2d76.25671157347227!3d30.63333926859359!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390f6b3c6b3c6b3d%3A0x6b3c6b3c6b3c6b3c!2sStation%20Mandi%2C%20Kurali%2C%20Punjab!5e0!3m2!1sen!2sin!4v1700000000000" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="map-info">
                <h5><i class="fas fa-map-marker-alt"></i> <?php esc_html_e( 'Our Location', 'atta-chakki' ); ?></h5>
                <p><strong><?php esc_html_e( 'Station Mandi, Kurali, Punjab, India', 'atta-chakki' ); ?></strong></p>
                <p><?php esc_html_e( 'Visit us to experience the finest quality atta and flour products', 'atta-chakki' ); ?></p>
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
?>
