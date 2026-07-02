<?php
/**
 * The header for our theme
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="main_header">
        <div class="container">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top navbar-custom p-0"> 
            <!-- Navbar Toggle -->
            <button class="navbar-toggler order-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex w-100 align-items-center justify-content-lg-between justify-content-end
 navbar-wrapper">
                
                <!-- Navigation Menu (Left) -->
                <div class="collapse navbar-collapse order-3 order-lg-1" id="navbarNav">
                    <ul class="navbar-nav">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_class'     => '',
                            'fallback_cb'    => 'wp_page_menu',
                            'container'      => false,
                            'depth'          => 2,
                            'link_before'    => '',
                            'link_after'     => '',
                            'items_wrap'     => '%3$s',
                            'echo'           => true,
                        ) );
                        ?>
                    </ul>
                </div>

                <!-- Brand/Logo (CENTER) -->
                <a class="navbar-brand navbar-brand-center order-1 order-lg-2" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        echo '<img src="http://localhost/atta-chakki/wp-content/uploads/2026/05/Group-1.png" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" >';
                    }
                    ?>
                </a>

                <!-- Phone Button (Right) -->
                <a href="tel:<?php echo esc_attr( str_replace( ' ', '', get_option( 'atta_chakki_phone', '+91 840-0539-967' ) ) ); ?>" class="phone-btn order-4">
                    <i class="fas fa-phone"></i>
                    <?php echo esc_html( get_option( 'atta_chakki_phone', '+91 840-0539-967' ) ); ?>
                </a>
            </div> 
    </nav>
</div>
</header>
