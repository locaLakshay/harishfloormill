<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

?>

<section class="no-results not-found">
    <div class="page-content">
        <?php
        if ( is_home() && current_user_can( 'publish_posts' ) ) {
            printf(
                '<p>' . wp_kses_post( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'atta-chakki' ) ) . '</p>',
                esc_url( admin_url( 'post-new.php' ) )
            );
        } elseif ( is_search() ) {
            ?>
            <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'atta-chakki' ); ?></p>
            <?php
            get_search_form();
        } else {
            ?>
            <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'atta-chakki' ); ?></p>
            <?php
            get_search_form();
        }
        ?>
    </div>
</section>
