<?php
/**
 * The footer for our theme
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

?>
    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <h2><?php esc_html_e( 'Be Awesome & Subscribe for Updates!', 'atta-chakki' ); ?></h2>
            <p><?php esc_html_e( 'If you talk about food just as much as you eat it.', 'atta-chakki' ); ?></p>
            <?php
            if ( function_exists( 'mc4wp_show_form' ) ) {
                mc4wp_show_form();
            } else {
                ?>
                <form class="newsletter-form" method="POST" action="#">
                    <input type="email" placeholder="<?php esc_attr_e( 'Type your email address', 'atta-chakki' ); ?>" required>
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                <?php
            }
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <!-- Footer Top Row -->
            <div class="footer-top-row">
                <!-- Quick Links -->
                <div class="footer-links-section">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atta-chakki' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/products' ) ); ?>"><?php esc_html_e( 'Products', 'atta-chakki' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'atta-chakki' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Us', 'atta-chakki' ); ?></a>
                </div>

                <!-- Contact Info -->
                <div class="footer-contact-section">
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php esc_html_e( 'NA, STATION MANDI, KURALI', 'atta-chakki' ); ?></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php esc_html_e( 'harishflourmill67@gmail.com', 'atta-chakki' ); ?></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <a href="tel:+919127952694">
                            <?php esc_html_e( '+(91) 781-4170-697', 'atta-chakki' ); ?>
                        </a>
                    </div>
                </div>

                <!-- Social Icons -->
                <div class="footer-socials-section">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <!-- <a href="https://api.whatsapp.com/send/?phone=%2B918727952694&text&type=phone_number&app_absent=0" target="_blank" rel="noopener noreferrer" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a> -->
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p><?php echo sprintf( esc_html__( 'Copyright © %d, %s. All Rights Reserved.', 'atta-chakki' ), date( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://api.whatsapp.com/send/?phone=%2B918727952694&text&type=phone_number&app_absent=0" class="floating-whatsapp-btn" target="_blank" rel="noopener noreferrer" title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <?php wp_footer(); ?>
</body>
</html>
