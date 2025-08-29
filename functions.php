<?php
/**
 * The Meta Future WordPress Theme Functions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function tmf_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    
    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 48,
        'width'       => 216,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'tmf'),
        'footer'  => esc_html__('Footer Menu', 'tmf'),
    ));
}
add_action('after_setup_theme', 'tmf_theme_setup');

/**
 * Enqueue scripts and styles
 */
function tmf_scripts() {
    // Enqueue Inter font from Google Fonts
    wp_enqueue_style(
        'inter-font',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );
    
    // Enqueue local Tailwind CSS build
    wp_enqueue_style(
        'tailwind-css',
        get_template_directory_uri() . '/assets/css/tailwind-output.css',
        array('inter-font'),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue theme stylesheet for any additional custom styles
    wp_enqueue_style(
        'tmf-style',
        get_stylesheet_uri(),
        array('tailwind-css'),
        wp_get_theme()->get('Version')
    );

    // Enqueue Lucide Icons
    wp_enqueue_script(
        'lucide-icons',
        'https://unpkg.com/lucide@latest/dist/umd/lucide.js',
        array(),
        'latest',
        true
    );

    // Enqueue theme JavaScript
    wp_enqueue_script(
        'tmf-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array('lucide-icons'),
        wp_get_theme()->get('Version'),
        true
    );

    // Localize script for AJAX
    wp_localize_script('tmf-script', 'tmf_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('tmf_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'tmf_scripts');

/**
 * Custom post types and taxonomies
 */
function tmf_custom_post_types() {
    // Services post type
    register_post_type('service', array(
        'labels' => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new' => 'Add New Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service',
            'new_item' => 'New Service',
            'view_item' => 'View Service',
            'search_items' => 'Search Services',
            'not_found' => 'No services found',
            'not_found_in_trash' => 'No services found in Trash',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'services'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-admin-tools',
    ));

    // Portfolio/Case Studies post type
    register_post_type('portfolio', array(
        'labels' => array(
            'name' => 'Portfolio',
            'singular_name' => 'Portfolio Item',
            'add_new' => 'Add New Portfolio Item',
            'add_new_item' => 'Add New Portfolio Item',
            'edit_item' => 'Edit Portfolio Item',
            'new_item' => 'New Portfolio Item',
            'view_item' => 'View Portfolio Item',
            'search_items' => 'Search Portfolio',
            'not_found' => 'No portfolio items found',
            'not_found_in_trash' => 'No portfolio items found in Trash',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'portfolio'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-portfolio',
    ));

    // Testimonials post type
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new' => 'Add New Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
            'not_found' => 'No testimonials found',
            'not_found_in_trash' => 'No testimonials found in Trash',
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-format-quote',
    ));
}
add_action('init', 'tmf_custom_post_types');

/**
 * Widget areas
 */
function tmf_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area', 'tmf'),
        'id'            => 'footer-widget-area',
        'description'   => esc_html__('Add widgets here to appear in your footer.', 'tmf'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-6 text-white">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'tmf_widgets_init');

/**
 * Custom excerpt length
 */
function tmf_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'tmf_excerpt_length');

/**
 * Newsletter subscription AJAX handler
 */
function tmf_newsletter_subscription() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'tmf_nonce')) {
        wp_die('Security check failed');
    }

    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error('Invalid email address');
        return;
    }

    // Here you can integrate with your email service provider
    // For now, we'll just store it as a custom post type or option
    
    // Store in WordPress options or send to external service
    $subscribers = get_option('tmf_newsletter_subscribers', array());
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('tmf_newsletter_subscribers', $subscribers);
        wp_send_json_success('Successfully subscribed!');
    } else {
        wp_send_json_error('Email already subscribed');
    }
}
add_action('wp_ajax_tmf_newsletter_subscription', 'tmf_newsletter_subscription');
add_action('wp_ajax_nopriv_tmf_newsletter_subscription', 'tmf_newsletter_subscription');

/**
 * Contact form AJAX handler
 */
function tmf_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'tmf_nonce')) {
        wp_die('Security check failed');
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $company = sanitize_text_field($_POST['company']);
    $message = sanitize_textarea_field($_POST['message']);
    $services = isset($_POST['services']) ? array_map('sanitize_text_field', $_POST['services']) : array();

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error('Please fill in all required fields');
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error('Invalid email address');
        return;
    }

    // Send email
    $to = get_option('admin_email');
    $subject = 'New Contact Form Submission from ' . $name;
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Company: $company\n";
    $body .= "Services: " . implode(', ', $services) . "\n\n";
    $body .= "Message:\n$message";

    $headers = array('Content-Type: text/plain; charset=UTF-8');

    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success('Message sent successfully!');
    } else {
        wp_send_json_error('Failed to send message. Please try again.');
    }
}
add_action('wp_ajax_tmf_contact_form', 'tmf_contact_form');
add_action('wp_ajax_nopriv_tmf_contact_form', 'tmf_contact_form');

/**
 * Customizer settings
 */
function tmf_customize_register($wp_customize) {
    // Add a section for theme options
    $wp_customize->add_section('tmf_theme_options', array(
        'title'    => __('Theme Options', 'tmf'),
        'priority' => 30,
    ));

    // Add setting for company phone
    $wp_customize->add_setting('tmf_phone', array(
        'default'           => '+1 (555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('tmf_phone', array(
        'label'   => __('Phone Number', 'tmf'),
        'section' => 'tmf_theme_options',
        'type'    => 'text',
    ));

    // Add setting for company email
    $wp_customize->add_setting('tmf_email', array(
        'default'           => 'hello@themetafuture.com',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_control('tmf_email', array(
        'label'   => __('Email Address', 'tmf'),
        'section' => 'tmf_theme_options',
        'type'    => 'email',
    ));

    // Add setting for company address
    $wp_customize->add_setting('tmf_address', array(
        'default'           => '123 Business Ave, Suite 100, City, State 12345',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('tmf_address', array(
        'label'   => __('Address', 'tmf'),
        'section' => 'tmf_theme_options',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'tmf_customize_register');

/**
 * Helper function to get theme option
 */
function tmf_get_option($option, $default = '') {
    return get_theme_mod($option, $default);
}

/**
 * Helper function for estimated reading time
 */
if (!function_exists('estimated_reading_time')) {
    function estimated_reading_time($content) {
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // Average reading speed
        return max(1, $reading_time); // Minimum 1 minute
    }
}
