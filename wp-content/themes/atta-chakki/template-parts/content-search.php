<?php
/**
 * Template part for displaying search results content
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-4 p-3 border rounded' ); ?>>
    <div class="row">
        <?php
        if ( has_post_thumbnail() ) {
            ?>
            <div class="col-md-3">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid rounded' ) ); ?>
                </a>
            </div>
            <div class="col-md-9">
            <?php
        } else {
            ?>
            <div class="col-md-12">
            <?php
        }
        ?>
                <h3 class="mb-2">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h3>
                <div class="search-meta text-muted small mb-2">
                    <span><?php echo esc_html( get_the_date() ); ?></span>
                    <span class="ms-2">
                        <i class="fas fa-folder"></i>
                        <?php the_category( ', ' ); ?>
                    </span>
                </div>
                <p class="search-excerpt">
                    <?php the_excerpt(); ?>
                </p>
                <a href="<?php the_permalink(); ?>" class="btn btn-sm" style="background: linear-gradient(135deg, #E69316, #D66C07); color: white;">
                    <?php esc_html_e( 'Read More', 'atta-chakki' ); ?>
                </a>
            </div>
        </div>
</article>
