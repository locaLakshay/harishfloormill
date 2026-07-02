<?php
/**
 * The template for displaying comments
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area my-5">
    <?php
    if ( have_comments() ) {
        ?>
        <h3 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            if ( '1' === $comment_count ) {
                esc_html_e( '1 Comment', 'atta-chakki' );
            } else {
                echo esc_html( number_format_i18n( $comment_count ) ) . ' ' . esc_html__( 'Comments', 'atta-chakki' );
            }
            ?>
        </h3>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'callback'   => 'atta_chakki_comment_callback',
            ) );
            ?>
        </ol>

        <?php
        the_comments_pagination( array(
            'prev_text' => esc_html__( 'Previous Comments', 'atta-chakki' ),
            'next_text' => esc_html__( 'Next Comments', 'atta-chakki' ),
        ) );
    }

    if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) {
        ?>
        <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'atta-chakki' ); ?></p>
        <?php
    }

    comment_form();
    ?>
</div>
