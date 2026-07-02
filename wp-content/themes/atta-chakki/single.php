<?php
/**
 * The template for displaying a single post
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Post Header -->
    <section class="hero" style="padding: 40px 0; min-height: auto;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 hero-content">
                    <h1><?php the_title(); ?></h1>
                    <p class="text-white">
                        <i class="fas fa-calendar"></i> <?php echo esc_html( get_the_date() ); ?>
                        <i class="fas fa-user ms-3"></i> <?php esc_html_e( 'By', 'atta-chakki' ); ?> <?php the_author(); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <?php
                while ( have_posts() ) {
                    the_post();

                    if ( has_post_thumbnail() ) {
                        ?>
                        <div class="mb-4">
                            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
                        </div>
                        <?php
                    }
                    ?>

                    <div class="post-content mb-4">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before'         => '<div class="page-links">' . esc_html__( 'Pages:', 'atta-chakki' ),
                            'after'          => '</div>',
                            'link_before'    => '<span class="page-number">',
                            'link_after'     => '</span>',
                        ) );
                        ?>
                    </div>

                    <?php
                    // Display tags
                    $tags = get_the_tags();
                    if ( $tags ) {
                        ?>
                        <div class="post-tags mb-4">
                            <strong><?php esc_html_e( 'Tags:', 'atta-chakki' ); ?></strong>
                            <?php
                            foreach ( $tags as $tag ) {
                                echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '" class="badge" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white; margin: 5px 5px 5px 0;">' . esc_html( $tag->name ) . '</a>';
                            }
                            ?>
                        </div>
                        <?php
                    }

                    // Comments
                    if ( comments_open() || get_comments_number() ) {
                        comments_template();
                    }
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
