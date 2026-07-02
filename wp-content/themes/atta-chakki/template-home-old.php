<?php
/**
 * Template Name: Home Page
 * Description: Home page template with hero, about, products, and testimonials sections
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Hero Section -->
    <!-- <div class="hero-logo-wrapper">
        <?php
        if ( has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Group-1.png" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
        }
        ?>
    </div> -->
    
    <section class="hero">
        <div class="container hero-container">
            <div class="row">
                <div class="col-lg-6 hero-content">
                    <h1><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_hero_title', 'Freshly Ground Atta Crafted with Tradition & Purity' ) ); ?></h1>
                    <p><?php echo wp_kses_post( get_theme_mod( 'atta_chakki_hero_subtitle', 'Premium quality wheat, hygienically processed and traditionally milled for authentic taste and everyday nutrition.' ) ); ?></p>
                    <a href="<?php echo site_url('/contact-us'); ?>" class="btn">
                        <?php esc_html_e( 'Get in Touch', 'atta-chakki' ); ?>
                    </a>
                    <div class="hero-wheat-decoration">
                        <img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/image-1436.png" alt="Wheat" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6 hero-image">
                    <?php
                    $hero_image = get_theme_mod( 'atta_chakki_hero_image' );
                    if ( $hero_image ) {
                        echo '<img src="' . esc_url( $hero_image ) . '" alt="Flour Mill" class="img-fluid">';
                    } else {
                        echo '<img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/image-1433-1.png" alt="Flour Mill" class="img-fluid">';
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="wheat-decoration">
            <i class="fas fa-leaf"></i>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <h2><?php esc_html_e( 'About Us', 'atta-chakki' ); ?></h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="about-card-image card_col">
                        <img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group.png" alt="Owner" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-card card_col">
                        <h3><?php esc_html_e( 'Welcome to Harish Flour Mill', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'At Harish Flour Mill, we are committed to producing premium quality atta using carefully selected wheat and advanced milling practices. Our process preserves the natural freshness, texture, and nutritional value of every grain to deliver authentic taste in every meal.   With a strong focus on purity, hygiene, and consistency, we have built lasting trust among families who value quality food products.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-card card_col">
                        <h3><?php esc_html_e( '15+ Years of Experience', 'atta-chakki' ); ?></h3>
                        <p><?php esc_html_e( 'For over a decade, Harish Flour Mill has been dedicated to providing reliable flour products crafted with quality and precision. Our experience, modern infrastructure, and customer-first approach help us maintain high standards across every stage of production. We continuously work towards delivering freshness, maintaining hygiene, ensuring customer satisfaction through trusted milling expertise.', 'atta-chakki' ); ?></p>
                    </div>
                </div>
            </div>    
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="about-card-logo">
                        <img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Group-14.png" alt="Owner" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

   

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <h2><?php esc_html_e( 'Products', 'atta-chakki' ); ?></h2>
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
                        // Dummy products data
                        $dummy_products = array(
                            array(
                                'name' => 'ATTA',
                                'description' => 'Freshly milled whole wheat atta made from premium quality grains for soft rotis, rich taste, and everyday nutrition. Processed under hygienic conditions to maintain natural freshness and authentic texture.',
                                'image' => 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png'
                            ),
                            array(
                                'name' => 'BESAN',
                                'description' => 'Pure and finely ground besan prepared from selected quality chana dal. Perfect for traditional recipes, snacks, sweets, and healthy cooking with rich flavor and smooth consistency.',
                                'image' => 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png'
                            ),
                            array(
                                'name' => 'MAKKI KA ATTA',
                                'description' => 'Stone-ground makki ka atta crafted from carefully selected maize grains for authentic taste and texture. Ideal for preparing traditional makki ki roti with natural freshness and wholesome nutrition.',
                                'image' => 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png'
                            ),
                            array(
                                'name' => 'MULTIGRAIN ATTA',
                                'description' => 'Nutritious multigrain atta blended with high-quality grains for balanced taste and daily wellness. A healthy choice packed with fiber, nutrition, and rich natural goodness.',
                                'image' => 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png'
                            ),
                            array(
                                'name' => 'MP ATTA',
                                'description' => 'Premium MP atta produced using superior quality wheat sourced for its rich flavor and softness. Perfect for fluffy rotis and consistent everyday cooking performance.',
                                'image' => 'http://localhost/atta-chakki/wp-content/uploads/2026/05/Mask-group-1.png'
                            )
                            
                        );
                        
                        foreach ( $dummy_products as $index => $product ) {
                            ?>
                            <div class="product-item">
                                <div class="product-list-item" onclick="toggleProductDetails(<?php echo $index; ?>)">
                                    <h5><?php echo esc_html( $product['name'] ); ?></h5>
                                </div>
                                <div class="product-details-collapsible" id="details-<?php echo $index; ?>" style="display: none;">
                                    <div class="product-details-content">
                                        <p><?php echo esc_html( $product['description'] ); ?></p>
                                        <a href="#" class="btn btn-view-more" onclick="return false;">
                                            <?php esc_html_e( 'View More', 'atta-chakki' ); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store product data for JavaScript -->
        <script>
            const productsData = <?php echo json_encode( $dummy_products ); ?>;
            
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
