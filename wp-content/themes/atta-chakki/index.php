<?php
/**
 * The main template file
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <?php
    if ( is_home() && ! is_front_page() ) {
        ?>
        <section class="hero" style="padding: 40px 0; min-height: auto;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 hero-content">
                        <h1><?php single_post_title(); ?></h1>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
    ?>

    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php
                if ( have_posts() ) {
                    while ( have_posts() ) {
                        the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                    }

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

            <div class="col-lg-4">
                <?php
                if ( is_active_sidebar( 'primary-sidebar' ) ) {
                    dynamic_sidebar( 'primary-sidebar' );
                }
                ?>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
