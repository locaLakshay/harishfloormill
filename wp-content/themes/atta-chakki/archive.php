<?php
/**
 * The template for displaying archive pages
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Archive Header -->
    <section class="product-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    if ( function_exists( 'is_product_category' ) && is_product_category() ) {

                            echo '<h1>' . esc_html( single_cat_title( '', false ) ) . '</h1>';

                            $category_description = term_description();

                            if ( ! empty( $category_description ) ) {
                                echo '<p class="text-white">' . wp_kses_post( $category_description ) . '</p>';
                            }

                        } elseif ( is_post_type_archive( 'product' ) ) {

                            echo '<h1 class="text-center pt-3">' . esc_html__( 'Products', 'atta-chakki' ) . '</h1>';

                        } elseif ( is_post_type_archive( 'testimonial' ) ) {

                            echo '<h1>' . esc_html__( 'Customer Testimonials', 'atta-chakki' ) . '</h1>';

                        } else {

                            the_archive_title( '<h1>', '</h1>' );
                            the_archive_description( '<p class="text-white">', '</p>' );

                        }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
            <div class="<?php echo is_post_type_archive( 'product' ) ? 'col-lg-12' : 'col-lg-9'; ?>">
                <?php
                if ( have_posts() ) {
                    echo '<div class="row">';
                    while ( have_posts() ) {
                        the_post();
                        ?>
                        <div class="col-lg-4 mb-4">
                            <div class="product-card" style="height: 100%;">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    ?>
                                    <div class="product-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid' ) ); ?>
                                        </a>
                                    </div>
                                    <?php
                                }
                                ?>
                                <div class="product-info">
                                    <h4>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h4>
                                    <p><?php the_excerpt(); ?></p>
                                    <a href="<?php the_permalink(); ?>" class="btn phone-btn">
                                        <?php esc_html_e( 'View More', 'atta-chakki' ); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div>';

                    // Pagination
                    the_posts_pagination( array(
                        'prev_text' => esc_html__( 'Previous', 'atta-chakki' ),
                        'next_text' => esc_html__( 'Next', 'atta-chakki' ),
                    ) );
                } else {
                    get_template_part( 'template-parts/content', 'none' );
                }
                ?>
            </div>

            <?php if ( ! is_post_type_archive( 'product' ) ) { ?>
            <div class="col-lg-3">
                <?php
                if ( is_active_sidebar( 'primary-sidebar' ) ) {
                    dynamic_sidebar( 'primary-sidebar' );
                }
                ?>
            </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php
get_footer();
