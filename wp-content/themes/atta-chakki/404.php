<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- 404 Header -->
    <section class="hero" style="padding: 60px 0; min-height: 400px; display: flex; align-items: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content text-center">
                    <h1 style="font-size: 5rem; color: white;">404</h1>
                    <p style="font-size: 1.5rem; color: #f0f0f0; margin-bottom: 30px;">
                        <?php esc_html_e( 'Oops! Page Not Found', 'atta-chakki' ); ?>
                    </p>
                    <p style="color: #f0f0f0; margin-bottom: 30px;">
                        <?php esc_html_e( 'The page you are looking for might have been removed or is temporarily unavailable.', 'atta-chakki' ); ?>
                    </p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn">
                        <i class="fas fa-home"></i> <?php esc_html_e( 'Go to Home', 'atta-chakki' ); ?>
                    </a>
                </div>
                <div class="col-lg-6 hero-image">
                    <img src="https://via.placeholder.com/400x400?text=404+Error" alt="404 Error" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Suggestions Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="text-center mb-5"><?php esc_html_e( 'What would you like to do?', 'atta-chakki' ); ?></h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4><?php esc_html_e( 'Back to Home', 'atta-chakki' ); ?></h4>
                        <p>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none;">
                                <?php esc_html_e( 'Home', 'atta-chakki' ); ?>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h4><?php esc_html_e( 'Browse Products', 'atta-chakki' ); ?></h4>
                        <p>
                            <a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>" class="btn" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none;">
                                <?php esc_html_e( 'Products', 'atta-chakki' ); ?>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-blog"></i>
                        </div>
                        <h4><?php esc_html_e( 'Read Blog', 'atta-chakki' ); ?></h4>
                        <p>
                            <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="btn" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none;">
                                <?php esc_html_e( 'Blog', 'atta-chakki' ); ?>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4><?php esc_html_e( 'Contact Us', 'atta-chakki' ); ?></h4>
                        <p>
                            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none;">
                                <?php esc_html_e( 'Contact', 'atta-chakki' ); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
