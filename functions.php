<?php
/**
 * Coconella Theme Functions
 */

// =============================================
// THEME SETUP
// =============================================
function coconella_setup() {
    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    add_image_size('project-feature', 1200, 800, true);
    add_image_size('project-thumb', 600, 400, true);

    // Title tag
    add_theme_support( 'title-tag' );

    // HTML5 markup
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ] );

    // Navigation menus
    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'coconella' ),
        'footer'  => __( 'Footer Navigation', 'coconella' ),
    ] );

    // Wide/full alignment
    add_theme_support( 'align-wide' );

    // Editor styles
    add_theme_support( 'editor-styles' );
}
add_action( 'after_setup_theme', 'coconella_setup' );


// =============================================
// ENQUEUE STYLES & SCRIPTS
// =============================================
function coconella_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'coconella-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get( 'Version' )
    );

    // Google Fonts (body font - swap FF Cocon for display via @font-face in style.css)
    wp_enqueue_style(
        'coconella-fonts',
        'https://fonts.googleapis.com/css2?family=Syne:wght@400;500;700;800&display=swap',
        [],
        null
    );

    // Main JS
    wp_enqueue_script(
        'coconella-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get( 'Version' ),
        true
    );

    // Pass data to JS
    wp_localize_script( 'coconella-main', 'coconella', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'coconella_nonce' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'coconella_enqueue_assets' );


// =============================================
// REGISTER CUSTOM POST TYPE: PROJECTS
// =============================================
function coconella_register_post_types() {
    register_post_type( 'project', [
        'labels' => [
            'name'               => __( 'Projects', 'coconella' ),
            'singular_name'      => __( 'Project', 'coconella' ),
            'add_new'            => __( 'Add New Project', 'coconella' ),
            'add_new_item'       => __( 'Add New Project', 'coconella' ),
            'edit_item'          => __( 'Edit Project', 'coconella' ),
            'new_item'           => __( 'New Project', 'coconella' ),
            'view_item'          => __( 'View Project', 'coconella' ),
            'search_items'       => __( 'Search Projects', 'coconella' ),
            'not_found'          => __( 'No projects found', 'coconella' ),
            'not_found_in_trash' => __( 'No projects found in trash', 'coconella' ),
        ],
        'public'            => true,
        'show_in_rest'      => true,
        'supports'          => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'has_archive'       => true,
        'rewrite'           => [ 'slug' => 'work' ],
        'menu_icon'         => 'dashicons-portfolio',
        'menu_position'     => 5,
    ] );
}
add_action( 'init', 'coconella_register_post_types' );


// =============================================
// REGISTER TAXONOMY: PROJECT CATEGORIES
// =============================================
function coconella_register_taxonomies() {
    register_taxonomy( 'project_category', 'project', [
        'labels' => [
            'name'          => __( 'Project Categories', 'coconella' ),
            'singular_name' => __( 'Project Category', 'coconella' ),
            'search_items'  => __( 'Search Categories', 'coconella' ),
            'all_items'     => __( 'All Categories', 'coconella' ),
            'edit_item'     => __( 'Edit Category', 'coconella' ),
            'add_new_item'  => __( 'Add New Category', 'coconella' ),
        ],
        'hierarchical'  => true,
        'show_in_rest'  => true,
        'rewrite'       => [ 'slug' => 'work-category' ],
        'show_admin_column' => true,
    ] );
}
add_action( 'init', 'coconella_register_taxonomies' );


// =============================================
// ACF: REGISTER FIELD GROUPS (programmatic)
// =============================================
// Alternatively, export these from ACF UI and paste the JSON in /acf-json/
// This is the programmatic version for version control.

function coconella_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    // --- Project Fields ---
    acf_add_local_field_group( [
        'key'    => 'group_project',
        'title'  => 'Project Details',
        'fields' => [
            [
                'key'   => 'field_project_subtitle',
                'label' => 'Subtitle / Tagline',
                'name'  => 'project_subtitle',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_project_year',
                'label' => 'Year',
                'name'  => 'project_year',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_project_client',
                'label' => 'Client',
                'name'  => 'project_client',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_project_services',
                'label' => 'Services',
                'name'  => 'project_services',
                'type'  => 'textarea',
                'instructions' => 'One service per line',
                'rows'  => 3,
            ],
            [
                'key'   => 'field_project_url',
                'label' => 'Live URL',
                'name'  => 'project_url',
                'type'  => 'url',
            ],
            [
                'key'   => 'field_project_gallery',
                'label' => 'Project Gallery',
                'name'  => 'project_gallery',
                'type'  => 'gallery',
                'mime_types' => 'jpg,jpeg,png,webp',
            ],
            [
                'key'   => 'field_project_featured_home',
                'label' => 'Feature on Homepage',
                'name'  => 'project_featured_home',
                'type'  => 'true_false',
                'ui'    => 1,
            ],
        ],
        'location' => [
            [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'project' ] ],
        ],
        'menu_order' => 0,
    ] );

    // --- Homepage Options ---
    acf_add_local_field_group( [
        'key'    => 'group_homepage_options',
        'title'  => 'Homepage Settings',
        'fields' => [
            [
                'key'   => 'field_hero_headline',
                'label' => 'Hero Headline',
                'name'  => 'hero_headline',
                'type'  => 'text',
                'default_value' => 'Coco Nella',
            ],
            [
                'key'   => 'field_hero_subtext',
                'label' => 'Hero Subtext',
                'name'  => 'hero_subtext',
                'type'  => 'textarea',
                'rows'  => 2,
            ],
            [
                'key'   => 'field_hero_cta_label',
                'label' => 'Hero CTA Label',
                'name'  => 'hero_cta_label',
                'type'  => 'text',
                'default_value' => 'View Work',
            ],
            [
                'key'   => 'field_hero_image_main',
                'label' => 'Hero Image (Main)',
                'name'  => 'hero_image_main',
                'type'  => 'image',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_hero_image_secondary',
                'label' => 'Hero Image (Secondary)',
                'name'  => 'hero_image_secondary',
                'type'  => 'image',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_about_heading',
                'label' => 'About Heading',
                'name'  => 'about_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_about_text',
                'label' => 'About Text',
                'name'  => 'about_text',
                'type'  => 'wysiwyg',
                'toolbar' => 'basic',
            ],
            [
                'key'   => 'field_about_image',
                'label' => 'About Image',
                'name'  => 'about_image',
                'type'  => 'image',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_marquee_items',
                'label' => 'Marquee / Client Names',
                'name'  => 'marquee_items',
                'type'  => 'repeater',
                'button_label' => 'Add Item',
                'sub_fields' => [
                    [
                        'key'   => 'field_marquee_label',
                        'label' => 'Label',
                        'name'  => 'label',
                        'type'  => 'text',
                    ],
                ],
            ],
            [
                'key'   => 'field_testimonial_quote',
                'label' => 'Testimonial Quote',
                'name'  => 'testimonial_quote',
                'type'  => 'textarea',
            ],
            [
                'key'   => 'field_testimonial_author',
                'label' => 'Testimonial Author',
                'name'  => 'testimonial_author',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_cta_text',
                'label' => 'CTA / Contact Prompt',
                'name'  => 'cta_text',
                'type'  => 'text',
                'default_value' => 'Inspired by my work? Want to book a call or have questions?',
            ],
        ],
        'location' => [
            [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'front-page.php' ] ],
            [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
        ],
    ] );

    // --- About Page Fields ---
    acf_add_local_field_group( [
        'key'    => 'group_about_page',
        'title'  => 'About Page',
        'fields' => [
            [
                'key'   => 'field_about_page_image',
                'label' => 'Profile Photo',
                'name'  => 'about_page_image',
                'type'  => 'image',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_about_page_bio',
                'label' => 'Full Bio',
                'name'  => 'about_page_bio',
                'type'  => 'wysiwyg',
            ],
            [
                'key'   => 'field_skills',
                'label' => 'Skills',
                'name'  => 'skills',
                'type'  => 'repeater',
                'button_label' => 'Add Skill',
                'sub_fields' => [
                    [
                        'key'   => 'field_skill_name',
                        'label' => 'Skill',
                        'name'  => 'skill_name',
                        'type'  => 'text',
                    ],
                ],
            ],
        ],
        'location' => [
            [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'page-about.php' ] ],
        ],
    ] );
}
add_action( 'acf/init', 'coconella_acf_fields' );


// =============================================
// ACF JSON SAVE PATH (for version control)
// =============================================
function coconella_acf_json_save_path( $path ) {
    return get_template_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'coconella_acf_json_save_path' );

function coconella_acf_json_load_paths( $paths ) {
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
}
add_filter( 'acf/settings/load_json', 'coconella_acf_json_load_paths' );


// =============================================
// IMAGE SIZES
// =============================================
function coconella_image_sizes() {
    add_image_size( 'project-thumb',   800, 600, true );
    add_image_size( 'project-feature', 1600, 700, true );
    add_image_size( 'project-gallery', 1200, 900, true );
    add_image_size( 'about-portrait',  760, 1000, true );
}
add_action( 'after_setup_theme', 'coconella_image_sizes' );


// =============================================
// HELPERS
// =============================================

/**
 * Get template part with variables.
 */
function coconella_get_template_part( $slug, $name = null, $args = [] ) {
    if ( ! empty( $args ) ) {
        extract( $args );
    }
    get_template_part( $slug, $name );
}

/**
 * Render featured projects for homepage grid.
 * Returns WP_Query of featured projects.
 */
function coconella_get_featured_projects( $count = 5 ) {
    return new WP_Query( [
        'post_type'      => 'project',
        'posts_per_page' => $count,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'meta_query'     => [
            [
                'key'   => 'project_featured_home',
                'value' => '1',
            ],
        ],
    ] );
}

/**
 * Output inline SVG from file.
 */
function coconella_svg( $filename ) {
    $path = get_template_directory() . '/assets/svg/' . $filename . '.svg';
    if ( file_exists( $path ) ) {
        echo file_get_contents( $path );
    }
}


// =============================================
// CONTACT FORM HANDLER (AJAX)
// =============================================
// function coconella_handle_contact_form() {
//     check_ajax_referer( 'coconella_nonce', 'nonce' );

//     $name    = sanitize_text_field( $_POST['name'] ?? '' );
//     $email   = sanitize_email( $_POST['email'] ?? '' );
//     $message = sanitize_textarea_field( $_POST['message'] ?? '' );

//     if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
//         wp_send_json_error( [ 'message' => 'Please fill in all fields.' ] );
//     }

//     if ( ! is_email( $email ) ) {
//         wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
//     }

//     $to      = get_option( 'admin_email' );
//     $subject = 'New contact from ' . $name;
//     $body    = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
//     $headers = [ 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>" ];

//     $sent = wp_mail( $to, $subject, $body, $headers );

//     if ( $sent ) {
//         wp_send_json_success( [ 'message' => 'Message sent! I\'ll be in touch soon.' ] );
//     } else {
//         wp_send_json_error( [ 'message' => 'Something went wrong. Please try again.' ] );
//     }
// }
// add_action( 'wp_ajax_coconella_contact',        'coconella_handle_contact_form' );
// add_action( 'wp_ajax_nopriv_coconella_contact', 'coconella_handle_contact_form' );


// =============================================
// CLEAN UP WP HEAD
// =============================================
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Contact Form
add_action( 'admin_post_nopriv_coconella_contact_form', 'coconella_handle_contact_form' );
add_action( 'admin_post_coconella_contact_form',        'coconella_handle_contact_form' );

function coconella_handle_contact_form() {

    // Verify nonce
    if ( ! isset( $_POST['coconella_contact_nonce'] )
        || ! wp_verify_nonce( $_POST['coconella_contact_nonce'], 'coconella_contact' ) ) {
        wp_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
        exit;
    }

    // Sanitize
    $first_name   = sanitize_text_field( $_POST['first_name']   ?? '' );
    $last_name    = sanitize_text_field( $_POST['last_name']    ?? '' );
    $email        = sanitize_email(      $_POST['email']        ?? '' );
    $phone        = sanitize_text_field( $_POST['phone']        ?? '' );
    $subject      = sanitize_text_field( $_POST['subject']      ?? '' );
    $message      = sanitize_textarea_field( $_POST['message']  ?? '' );
    $service_type = sanitize_text_field( $_POST['service_type'] ?? '' );
    $mural_size   = sanitize_text_field( $_POST['mural_size']   ?? '' );
    $project_for  = sanitize_text_field( $_POST['project_for']  ?? '' );
    $has_deadline = sanitize_text_field( $_POST['has_deadline'] ?? '' );
    $budget       = sanitize_textarea_field( $_POST['budget']   ?? '' );
    $referral     = sanitize_text_field( $_POST['referral']     ?? '' );

    // Basic validation
    if ( empty( $first_name ) || empty( $email ) || ! is_email( $email )
        || empty( $phone ) || empty( $message ) ) {
        wp_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
        exit;
    }

    $to      = 'corinne.pulsinelle@gmail.com';
    $subject_line = "New quote request: {$subject}";

    $body  = "Name:          {$first_name} {$last_name}\n";
    $body .= "Email:         {$email}\n";
    $body .= "Phone:         {$phone}\n";
    $body .= "Subject:       {$subject}\n\n";
    $body .= "Project:\n{$message}\n\n";
    $body .= "Service type:  {$service_type}\n";
    $body .= "Mural size:    {$mural_size}\n";
    $body .= "Project for:   {$project_for}\n";
    $body .= "Has deadline:  {$has_deadline}\n";
    $body .= "Budget:        {$budget}\n";
    $body .= "Referral:      {$referral}\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: {$first_name} {$last_name} <{$email}>",
    ];

    $sent = wp_mail( $to, $subject_line, $body, $headers );

    wp_redirect( add_query_arg( 'contact', $sent ? 'success' : 'error', wp_get_referer() ) );
    exit;
}
