<?php
/**
 * Template Name: Products Page
 * Description: Products page template with product grid and testimonials
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Products Hero Section -->
    <section class="products-hero">
        <div class="container">
            <h1><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_products_title', 'Products' ) ); ?></h1>
            <p><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_products_subtitle', 'Lorem Ipsum is simply dummy text of the printing' ) ); ?></p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <h2><?php esc_html_e( 'Our Products', 'atta-chakki' ); ?></h2>
            <p><?php esc_html_e( 'It is a long established fact that a reader will be distracted.', 'atta-chakki' ); ?></p>
            <div class="row">
                <!-- Product Image - Left Side -->
                <div class="col-lg-6">
                    <div class="product-image-container">
                        <img id="productDisplayImage" src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png" alt="Product" class="img-fluid">
                    </div>
                </div>

                <!-- Product Details & List - Right Side -->
                <div class="col-lg-6">
                    <!-- Product List with Collapsible Details -->
                    <div class="product-list">
                        <?php
                        // Query dynamic products from custom post type
                        $products_query = new WP_Query( array(
                            'post_type'      => 'product',
                            'posts_per_page' => -1,
                            'orderby'        => 'date',
                            'order'          => 'DESC'
                        ) );
                        
                        $products_data = array();
                        $index = 0;
                        
                        if ( $products_query->have_posts() ) {
                            while ( $products_query->have_posts() ) {
                                $products_query->the_post();
                                
                                $image_url = 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png';
                                if ( has_post_thumbnail() ) {
                                    $image_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
                                }
                                
                                $products_data[] = array(
                                    'name'        => get_the_title(),
                                    'description' => get_the_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 20 ),
                                    'image'       => $image_url,
                                    'url'         => get_the_permalink()
                                );
                                
                                ?>
                                <div class="product-item">
                                    <div class="product-list-item" onclick="toggleProductDetails(<?php echo $index; ?>)">
                                        <h5><?php the_title(); ?></h5>
                                    </div>
                                    <div class="product-details-collapsible" id="details-<?php echo $index; ?>" style="display: none;">
                                        <div class="product-details-content">
                                            <p><?php echo esc_html( $products_data[ $index ]['description'] ); ?></p>
                                            <a href="<?php echo esc_url( get_the_permalink() ); ?>" class="btn btn-view-more">
                                                <?php esc_html_e( 'View More', 'atta-chakki' ); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $index++;
                            }
                            wp_reset_postdata();
                        } else {
                            echo '<p>' . esc_html__( 'No products found.', 'atta-chakki' ) . '</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store product data for JavaScript -->
        <script>
            const productsData = <?php echo json_encode( $products_data ); ?>;
            
            function toggleProductDetails(index) {
                if (index < productsData.length) {
                    const product = productsData[index];
                    const detailsElement = document.getElementById('details-' + index);
                    
                    // Close all other open details
                    const allDetails = document.querySelectorAll('.product-details-collapsible');
                    allDetails.forEach(detail => {
                        if (detail.id !== 'details-' + index) {
                            detail.style.display = 'none';
                        }
                    });
                    
                    // Toggle current details
                    if (detailsElement.style.display === 'none') {
                        detailsElement.style.display = 'block';
                        document.getElementById('productDisplayImage').src = product.image;
                        
                        // Update active state
                        const items = document.querySelectorAll('.product-list-item');
                        items.forEach(item => item.classList.remove('active'));
                        event.target.closest('.product-list-item').classList.add('active');
                    } else {
                        detailsElement.style.display = 'none';
                        document.getElementById('productDisplayImage').src = productsData[0].image;
                        event.target.closest('.product-list-item').classList.remove('active');
                    }
                }
            }
        </script>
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
