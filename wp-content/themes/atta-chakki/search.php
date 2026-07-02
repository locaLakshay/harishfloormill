<?php
/**
 * The template for displaying search results pages
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Search Header -->
    <section class="hero" style="padding: 40px 0; min-height: auto;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 hero-content">
                    <h1>
                        <?php
                        /* translators: %s: search query. */
                        printf( esc_html__( 'Search Results for: %s', 'atta-chakki' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
                        ?>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-9">
                <?php
                if ( have_posts() ) {
                    while ( have_posts() ) {
                        the_post();
                        get_template_part( 'template-parts/content', 'search' );
                    }

                    the_posts_pagination( array(
                        'prev_text' => esc_html__( 'Previous', 'atta-chakki' ),
                        'next_text' => esc_html__( 'Next', 'atta-chakki' ),
                    ) );
                } else {
                    get_template_part( 'template-parts/content', 'none' );
                }
                ?>
            </div>

            <div class="col-lg-3">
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
