<?php
/**
 * Template part for displaying posts
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-4' ); ?>>
    <div class="post-header mb-3">
        <h2 class="post-title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>
        <div class="post-meta text-muted small">
            <span><?php echo esc_html( get_the_date() ); ?></span>
            <span> | <?php esc_html_e( 'By', 'atta-chakki' ); ?> <?php the_author(); ?></span>
        </div>
    </div>

    <?php
    if ( has_post_thumbnail() ) {
        ?>
        <div class="post-thumbnail mb-3">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
            </a>
        </div>
        <?php
    }
    ?>

    <div class="post-content">
        <?php
        if ( is_singular( get_post_type() ) ) {
            the_content();
            wp_link_pages( array(
                'before'         => '<div class="page-links">' . esc_html__( 'Pages:', 'atta-chakki' ),
                'after'          => '</div>',
                'link_before'    => '<span class="page-number">',
                'link_after'     => '</span>',
            ) );
        } else {
            the_excerpt();
        }
        ?>
    </div>

    <?php
    if ( ! is_singular( get_post_type() ) ) {
        ?>
        <div class="post-footer mt-3">
            <a href="<?php the_permalink(); ?>" class="btn btn-sm" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white;">
                <?php esc_html_e( 'Read More', 'atta-chakki' ); ?>
            </a>
        </div>
        <?php
    }
    ?>
</article>
