<?php
/**
 * Atta Chakki Theme Functions
 *
 * @package Atta_Chakki
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Set up theme defaults and register support for various WordPress features.
 */
function atta_chakki_setup() {
    // Load text domain
    load_theme_textdomain( 'atta-chakki', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Add support for title tag
    add_theme_support( 'title-tag' );

    // Add support for post thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 800, true );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 100,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register main navigation menu
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'atta-chakki' ),
        'footer'  => esc_html__( 'Footer Menu', 'atta-chakki' ),
    ) );
}
add_action( 'after_setup_theme', 'atta_chakki_setup' );

/**
 * Enqueue scripts and styles
 */
function atta_chakki_scripts() {
    // Bootstrap CSS
    wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', array(), '5.3.0' );

    // Font Awesome CSS
    wp_enqueue_style( 'fontawesome-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Google Fonts - Montaga
    wp_enqueue_style( 'montaga-font', 'https://fonts.googleapis.com/css2?family=Montaga&display=swap', array(), null );

    // Theme stylesheet
    wp_enqueue_style( 'atta-chakki-style', get_stylesheet_uri(), array(), filemtime( get_template_directory() . '/style.css' ) );
    wp_enqueue_style('atta-chakki-responsive',get_template_directory_uri() . '/responsive.css',array('atta-chakki-style'),filemtime(get_template_directory() . '/responsive.css'));

    // Bootstrap JS
    wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true );

    // Theme custom JS
    wp_enqueue_script( 'atta-chakki-script', get_template_directory_uri() . '/js/main.js', array( 'jquery' ), filemtime( get_template_directory() . '/js/main.js' ), true );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'atta_chakki_scripts' );

/**
 * Register widget areas
 */
function atta_chakki_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Primary Sidebar', 'atta-chakki' ),
        'id'            => 'primary-sidebar',
        'description'   => esc_html__( 'Primary widget area', 'atta-chakki' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 1', 'atta-chakki' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Footer widget area 1', 'atta-chakki' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 2', 'atta-chakki' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Footer widget area 2', 'atta-chakki' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 3', 'atta-chakki' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Footer widget area 3', 'atta-chakki' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 4', 'atta-chakki' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Footer widget area 4', 'atta-chakki' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );
}
add_action( 'widgets_init', 'atta_chakki_widgets_init' );

/**
 * Custom logo function
 */
function atta_chakki_custom_logo() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $html            = sprintf(
        '<a href="%1$s" class="custom-logo-link" rel="home">%2$s</a>',
        esc_url( home_url( '/' ) ),
        wp_get_attachment_image( $custom_logo_id, 'full' )
    );
    return $html;
}

/**
 * Get theme phone number
 */
function atta_chakki_get_phone() {
    return apply_filters( 'atta_chakki_phone_number', '+91 9027 982 084' );
}

/**
 * Excerpt length
 */
function atta_chakki_excerpt_length() {
    return 25;
}
add_filter( 'excerpt_length', 'atta_chakki_excerpt_length' );

/**
 * Excerpt more
 */
function atta_chakki_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'atta_chakki_excerpt_more' );

/**
 * Content width
 */
if ( ! isset( $content_width ) ) {
    $content_width = 1200;
}

/**
 * Register custom post types
 */
function atta_chakki_register_post_types() {
    // Products Post Type
    register_post_type( 'product', array(
        'labels'             => array(
            'name'                  => _x( 'Products', 'Post Type General Name', 'atta-chakki' ),
            'singular_name'         => _x( 'Product', 'Post Type Singular Name', 'atta-chakki' ),
            'menu_name'             => __( 'Products', 'atta-chakki' ),
            'all_items'             => __( 'All Products', 'atta-chakki' ),
            'add_new'               => __( 'Add New Product', 'atta-chakki' ),
            'add_new_item'          => __( 'Add New Product', 'atta-chakki' ),
            'edit_item'             => __( 'Edit Product', 'atta-chakki' ),
        ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'products' ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'menu_icon'          => 'dashicons-store',
    ) );

    // Testimonials Post Type
    register_post_type( 'testimonial', array(
        'labels'             => array(
            'name'                  => _x( 'Testimonials', 'Post Type General Name', 'atta-chakki' ),
            'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'atta-chakki' ),
            'menu_name'             => __( 'Testimonials', 'atta-chakki' ),
            'all_items'             => __( 'All Testimonials', 'atta-chakki' ),
            'add_new'               => __( 'Add New Testimonial', 'atta-chakki' ),
            'add_new_item'          => __( 'Add New Testimonial', 'atta-chakki' ),
            'edit_item'             => __( 'Edit Testimonial', 'atta-chakki' ),
        ),
        'public'             => false,
        'show_ui'            => true,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'          => 'dashicons-format-quote',
    ) );
}
add_action( 'init', 'atta_chakki_register_post_types' );

/**
 * Register custom taxonomies
 */
function atta_chakki_register_taxonomies() {
    // Product Categories
    register_taxonomy( 'product_category', 'product', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'          => _x( 'Product Categories', 'taxonomy general name', 'atta-chakki' ),
            'singular_name' => _x( 'Product Category', 'taxonomy singular name', 'atta-chakki' ),
            'add_new_item'  => __( 'Add New Product Category', 'atta-chakki' ),
        ),
        'rewrite'           => array( 'slug' => 'product-category' ),
    ) );
}
add_action( 'init', 'atta_chakki_register_taxonomies' );

/**
 * Add theme options page
 */
function atta_chakki_add_admin_menu() {
    add_theme_page(
        __( 'Atta Chakki Theme Settings', 'atta-chakki' ),
        __( 'Theme Settings', 'atta-chakki' ),
        'manage_options',
        'atta-chakki-settings',
        'atta_chakki_options_page'
    );
}
add_action( 'admin_menu', 'atta_chakki_add_admin_menu' );

/**
 * Theme options page callback
 */
function atta_chakki_options_page() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields( 'atta_chakki_settings_group' );
            do_settings_sections( 'atta-chakki-settings' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * Register theme settings
 */
function atta_chakki_register_settings() {
    register_setting( 'atta_chakki_settings_group', 'atta_chakki_phone' );
    register_setting( 'atta_chakki_settings_group', 'atta_chakki_email' );
    register_setting( 'atta_chakki_settings_group', 'atta_chakki_address' );
    register_setting( 'atta_chakki_settings_group', 'atta_chakki_contact_email' );
    register_setting( 'atta_chakki_settings_group', 'atta_chakki_from_email' );

    add_settings_section(
        'atta_chakki_contact_section',
        __( 'Contact Information', 'atta-chakki' ),
        'atta_chakki_contact_section_callback',
        'atta-chakki-settings'
    );

    add_settings_field(
        'atta_chakki_phone',
        __( 'Phone Number', 'atta-chakki' ),
        'atta_chakki_phone_callback',
        'atta-chakki-settings',
        'atta_chakki_contact_section'
    );

    add_settings_field(
        'atta_chakki_email',
        __( 'Email Address', 'atta-chakki' ),
        'atta_chakki_email_callback',
        'atta-chakki-settings',
        'atta_chakki_contact_section'
    );

    add_settings_field(
        'atta_chakki_address',
        __( 'Business Address', 'atta-chakki' ),
        'atta_chakki_address_callback',
        'atta-chakki-settings',
        'atta_chakki_contact_section'
    );

    add_settings_section(
        'atta_chakki_email_section',
        __( 'Contact Form Email Settings', 'atta-chakki' ),
        'atta_chakki_email_section_callback',
        'atta-chakki-settings'
    );

    add_settings_field(
        'atta_chakki_contact_email',
        __( 'Contact Form To Email', 'atta-chakki' ),
        'atta_chakki_contact_email_callback',
        'atta-chakki-settings',
        'atta_chakki_email_section'
    );

    add_settings_field(
        'atta_chakki_from_email',
        __( 'Contact Form From Email (SMTP)', 'atta-chakki' ),
        'atta_chakki_from_email_callback',
        'atta-chakki-settings',
        'atta_chakki_email_section'
    );
}
add_action( 'admin_init', 'atta_chakki_register_settings' );

function atta_chakki_contact_section_callback() {
    echo wp_kses_post( __( 'Update your business contact information', 'atta-chakki' ) );
}

function atta_chakki_phone_callback() {
    $phone = get_option( 'atta_chakki_phone' );
    echo sprintf(
        '<input type="text" name="atta_chakki_phone" value="%s" />',
        esc_attr( $phone )
    );
}

function atta_chakki_email_callback() {
    $email = get_option( 'atta_chakki_email' );
    echo sprintf(
        '<input type="email" name="atta_chakki_email" value="%s" />',
        esc_attr( $email )
    );
}

function atta_chakki_address_callback() {
    $address = get_option( 'atta_chakki_address' );
    echo sprintf(
        '<textarea name="atta_chakki_address" rows="4">%s</textarea>',
        esc_textarea( $address )
    );
}

function atta_chakki_email_section_callback() {
    echo wp_kses_post( __( 'Configure email settings for contact form submissions', 'atta-chakki' ) );
}

function atta_chakki_contact_email_callback() {
    $contact_email = get_option( 'atta_chakki_contact_email', 'lakshay@peregrineinfotech.com' );
    echo sprintf(
        '<input type="email" name="atta_chakki_contact_email" value="%s" required />
        <p class="description">' . __( 'Email address where contact form submissions will be sent', 'atta-chakki' ) . '</p>',
        esc_attr( $contact_email )
    );
}

function atta_chakki_from_email_callback() {
    $from_email = get_option( 'atta_chakki_from_email', 'noreply@peregrineinfotech.com' );
    echo sprintf(
        '<input type="email" name="atta_chakki_from_email" value="%s" required />
        <p class="description">' . __( 'SMTP "From" email address for sending contact form emails', 'atta-chakki' ) . '</p>',
        esc_attr( $from_email )
    );
}

/**
 * Create custom database table for user details
 */
function atta_chakki_create_user_details_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'user_details';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message LONGTEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY created_at (created_at)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}

// Create table on theme activation
add_action( 'after_switch_theme', 'atta_chakki_create_user_details_table' );

// Also create on theme init if not exists
add_action( 'init', function() {
    if ( get_option( 'atta_chakki_db_version' ) !== '1.0' ) {
        atta_chakki_create_user_details_table();
        update_option( 'atta_chakki_db_version', '1.0' );
    }
});

/**
 * Handle contact form submission
 */
function atta_chakki_handle_contact_form() {
    // Verify nonce
    if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( $_POST['_wpnonce'], 'atta_chakki_contact_form' ) ) {
        wp_send_json_error( array( 'message' => __( 'Security check failed', 'atta-chakki' ) ) );
    }

    // Get and sanitize form data
    $name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $phone = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
    $email = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

    // Validate required fields
    if ( empty( $name ) || empty( $phone ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => __( 'Please fill in all required fields', 'atta-chakki' ) ) );
    }

    // Validate email
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'Please enter a valid email address', 'atta-chakki' ) ) );
    }

    // Insert into database
    global $wpdb;
    $table_name = $wpdb->prefix . 'user_details';

    $result = $wpdb->insert(
        $table_name,
        array(
            'name'    => $name,
            'phone'   => $phone,
            'email'   => $email,
            'message' => $message,
        ),
        array( '%s', '%s', '%s', '%s' )
    );

    if ( $result ) {
        // Send email notification
        $email_sent = atta_chakki_send_contact_email( $name, $phone, $email, $message );
        
        wp_send_json_success( array( 
            'message' => __( 'Thank you! Your message has been saved. We will contact you soon.', 'atta-chakki' ) 
        ) );
    } else {
        wp_send_json_error( array( 
            'message' => __( 'There was an error saving your message. Please try again.', 'atta-chakki' ) 
        ) );
    }
}
add_action( 'wp_ajax_atta_chakki_contact_form', 'atta_chakki_handle_contact_form' );
add_action( 'wp_ajax_nopriv_atta_chakki_contact_form', 'atta_chakki_handle_contact_form' );

/**
 * Send contact form email notification
 */
function atta_chakki_send_contact_email( $name, $phone, $email, $message ) {
    // Email recipient
    $to = get_option( 'atta_chakki_contact_email', 'lakshay@peregrineinfotech.com' );
    
    // Email from address
    $from_email = get_option( 'atta_chakki_from_email', 'noreply@peregrineinfotech.com' );
    
    // Subject
    $subject = __( 'Interested Clients', 'atta-chakki' );
    
    // Email headers
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $from_email
    );
    
    // Build email body
    $body = '<html><body>';
    $body .= '<h2>' . __( 'Interested Clients Details', 'atta-chakki' ) . '</h2>';
    $body .= '<p><strong>' . __( 'Name:', 'atta-chakki' ) . '</strong> ' . esc_html( $name ) . '</p>';
    $body .= '<p><strong>' . __( 'Contact Number:', 'atta-chakki' ) . '</strong> ' . esc_html( $phone ) . '</p>';
    $body .= '<p><strong>' . __( 'Email Address:', 'atta-chakki' ) . '</strong> ' . esc_html( $email ) . '</p>';
    $body .= '<p><strong>' . __( 'Message:', 'atta-chakki' ) . '</strong></p>';
    $body .= '<p>' . nl2br( esc_html( $message ) ) . '</p>';
    $body .= '</body></html>';
    
    // Send email
    $email_sent = wp_mail( $to, $subject, $body, $headers );
    
    return $email_sent;
}

/**
 * SMTP configuration for wp_mail using PHPMailer
 */
add_action( 'phpmailer_init', function( $phpmailer ) {
    $phpmailer->isSMTP();
    $phpmailer->Host = 'mail.peregrineinfotech.com'; // SMTP server
    $phpmailer->SMTPAuth = true;
    $phpmailer->Port = 465; // or 587 for TLS
    $phpmailer->Username = 'noreply@peregrineinfotech.com'; // SMTP username
    $phpmailer->Password = 'Testing@007.!'; // SMTP password
    $phpmailer->SMTPSecure = 'ssl'; // or 'tls' for port 587
    $phpmailer->From = 'noreply@peregrineinfotech.com';
    $phpmailer->FromName = 'Peregrine Website';
} );
