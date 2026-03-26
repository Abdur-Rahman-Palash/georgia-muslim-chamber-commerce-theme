<?php
/**
 * Georgia Muslim Chamber of Commerce - WordPress Theme Functions
 *
 * Theme setup, Bootstrap configuration, custom post types, and WordPress integration.
 * Version: 1.0.0
 * Text Domain: gmcc-theme
 * Domain Path: /languages
 *
 * @package GMCC_Theme
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * ============================================================================
 * THEME CONSTANTS
 * ============================================================================
 */

define( 'GMCC_THEME_VERSION', '1.0.0' );
define( 'GMCC_THEME_DIR', get_template_directory() );
define( 'GMCC_THEME_URI', get_template_directory_uri() );

/**
 * ============================================================================
 * THEME SETUP & SUPPORT
 * ============================================================================
 */

/**
 * Theme Setup - Register theme supports and features
 */
function gmcc_theme_setup() {
	// Load text domain for translations
	load_theme_textdomain( 'gmcc-theme', GMCC_THEME_DIR . '/languages' );

	// Add theme support for WordPress features
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Add support for wide and full-width blocks
	add_theme_support( 'align-wide' );

	// Editor color palette for Gutenberg
	add_theme_support( 'editor-color-palette', array(
		array(
			'name'  => __( 'Primary Green', 'gmcc-theme' ),
			'slug'  => 'primary-green',
			'color' => '#1a5f3f',
		),
		array(
			'name'  => __( 'Light Green', 'gmcc-theme' ),
			'slug'  => 'light-green',
			'color' => '#2d8659',
		),
		array(
			'name'  => __( 'Accent Gold', 'gmcc-theme' ),
			'slug'  => 'accent-gold',
			'color' => '#d4a574',
		),
		array(
			'name'  => __( 'Dark Text', 'gmcc-theme' ),
			'slug'  => 'dark-text',
			'color' => '#222222',
		),
		array(
			'name'  => __( 'Light Gray', 'gmcc-theme' ),
			'slug'  => 'light-gray',
			'color' => '#f8f9fa',
		),
	) );

	// Register navigation menus
	register_nav_menus( array(
		'primary-menu' => __( 'Primary Navigation', 'gmcc-theme' ),
		'footer-menu'  => __( 'Footer Navigation', 'gmcc-theme' ),
		'social-menu'  => __( 'Social Links', 'gmcc-theme' ),
	) );

	// Add custom image sizes
	add_image_size( 'hero-large', 1920, 600, true );
	add_image_size( 'featured', 1200, 800, true );
	add_image_size( 'thumbnail-medium', 400, 400, true );
	add_image_size( 'card-image', 400, 250, true );
}
add_action( 'after_setup_theme', 'gmcc_theme_setup', 10 );

/**
 * ============================================================================
 * SCRIPTS & STYLES ENQUEUE
 * ============================================================================
 */

/**
 * Enqueue stylesheets and scripts with proper dependencies and caching
 */
function gmcc_enqueue_scripts() {
	// Get file modification time for cache busting
	$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : GMCC_THEME_VERSION;

	// Main theme style (with design system CSS variables)
	wp_enqueue_style(
		'gmcc-style',
		get_stylesheet_uri(),
		array(),
		filemtime( GMCC_THEME_DIR . '/style.css' )
	);

	// Bootstrap CSS (v5.3.0)
	wp_enqueue_style(
		'bootstrap-css',
		GMCC_THEME_URI . '/css/bootstrap.min.css',
		array(),
		'5.3.0'
	);

	// Custom CSS (components and overrides)
	wp_enqueue_style(
		'gmcc-custom',
		GMCC_THEME_URI . '/css/custom.css',
		array( 'gmcc-style', 'bootstrap-css' ),
		filemtime( GMCC_THEME_DIR . '/css/custom.css' )
	);

	// Bootstrap JS (with Popper dependency - required for dropdowns, tooltips, popovers)
	wp_enqueue_script(
		'bootstrap-js',
		GMCC_THEME_URI . '/js/bootstrap.min.js',
		array(),
		'5.3.0',
		true // Load in footer for performance
	);

	// Navigation & interactions script
	wp_enqueue_script(
		'gmcc-navigation',
		GMCC_THEME_URI . '/js/navigation.js',
		array(),
		filemtime( GMCC_THEME_DIR . '/js/navigation.js' ),
		true
	);

	// Premium animations & micro-interactions script
	wp_enqueue_script(
		'gmcc-animations',
		GMCC_THEME_URI . '/js/animations.js',
		array(),
		filemtime( GMCC_THEME_DIR . '/js/animations.js' ),
		true // Load in footer for performance
	);

	// Comment reply script for threaded comments
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Localize script with AJAX URL and nonces
	wp_localize_script( 'gmcc-navigation', 'gmccData', array(
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'homeUrl'  => home_url( '/' ),
		'siteName' => get_bloginfo( 'name' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'gmcc_enqueue_scripts', 10 );

/**
 * ============================================================================
 * HEAD CLEANUP & OPTIMIZATION
 * ============================================================================
 */

/**
 * Remove unnecessary WordPress elements for performance
 */
function gmcc_head_cleanup() {
	// Remove RSD link
	remove_action( 'wp_head', 'rsd_link' );
	// Remove Windows Live Writer manifest
	remove_action( 'wp_head', 'wlwmanifest_link' );
	// Remove short links
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	// Remove generic generator tag
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'gmcc_head_cleanup', 10 );

/**
 * Disable WordPress emoji script for performance
 * (We use SVG icons instead)
 */
function gmcc_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'gmcc_disable_emojis', 10 );

/**
 * ============================================================================
 * CONTENT CUSTOMIZATION
 * ============================================================================
 */

/**
 * Customize excerpt length
 */
function gmcc_excerpt_length( $length ) {
	return 20; // 20 words
}
add_filter( 'excerpt_length', 'gmcc_excerpt_length' );

/**
 * Customize excerpt "more" text and add link
 */
function gmcc_excerpt_more( $more ) {
	return ' &hellip; <a href="' . get_the_permalink() . '" class="read-more-link text-primary">' . __( 'Continue Reading', 'gmcc-theme' ) . '</a>';
}
add_filter( 'excerpt_more', 'gmcc_excerpt_more' );

/**
 * ============================================================================
 * SIDEBARS & WIDGET AREAS
 * ============================================================================
 */

/**
 * Register custom sidebars for different page areas
 */
function gmcc_register_sidebars() {
	// Primary sidebar for pages and posts
	register_sidebar( array(
		'name'          => __( 'Primary Sidebar', 'gmcc-theme' ),
		'id'            => 'primary-sidebar',
		'description'   => __( 'Main sidebar for pages and posts', 'gmcc-theme' ),
		'before_widget' => '<div id="%1$s" class="widget mb-4 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title h5 mb-3 pb-2 border-bottom border-primary">',
		'after_title'   => '</h3>',
	) );

	// Register footer widget areas (if not using dynamic footer)
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			'name'          => sprintf( __( 'Footer Column %d', 'gmcc-theme' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => sprintf( __( 'Widget area for footer column %d', 'gmcc-theme' ), $i ),
			'before_widget' => '<div id="%1$s" class="widget %2$s mb-3">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title small text-uppercase fw-bold">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'gmcc_register_sidebars', 10 );

/**
 * ============================================================================
 * CUSTOM POST TYPES & TAXONOMIES
 * ============================================================================
 */

/**
 * Register Custom Post Type: Events
 * For chamber events, networking sessions, workshops, etc.
 */
function gmcc_register_event_post_type() {
	$labels = array(
		'name'                  => __( 'Events', 'gmcc-theme' ),
		'singular_name'         => __( 'Event', 'gmcc-theme' ),
		'menu_name'             => __( 'Events', 'gmcc-theme' ),
		'name_admin_bar'        => __( 'Event', 'gmcc-theme' ),
		'all_items'             => __( 'All Events', 'gmcc-theme' ),
		'add_new_item'          => __( 'Add New Event', 'gmcc-theme' ),
		'new_item'              => __( 'New Event', 'gmcc-theme' ),
		'edit_item'             => __( 'Edit Event', 'gmcc-theme' ),
		'view_item'             => __( 'View Event', 'gmcc-theme' ),
		'search_items'          => __( 'Search Events', 'gmcc-theme' ),
		'not_found'             => __( 'No events found', 'gmcc-theme' ),
		'not_found_in_trash'    => __( 'No events in trash', 'gmcc-theme' ),
	);

	$args = array(
		'labels'              => $labels,
		'description'         => __( 'Chamber events, workshops, and networking sessions', 'gmcc-theme' ),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'query_var'           => true,
		'rewrite'             => array(
			'slug'       => 'events',
			'with_front' => false,
		),
		'capability_type'     => 'post',
		'has_archive'         => 'events',
		'hierarchical'        => false,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-calendar-alt',
		'supports'            => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
		'show_in_rest'        => true,
		'rest_base'           => 'events',
	);

	register_post_type( 'gmcc_event', $args );
}
add_action( 'init', 'gmcc_register_event_post_type', 10 );

/**
 * Register Custom Post Type: Members
 * For chamber members, partners, sponsors
 */
function gmcc_register_member_post_type() {
	$labels = array(
		'name'                  => __( 'Members', 'gmcc-theme' ),
		'singular_name'         => __( 'Member', 'gmcc-theme' ),
		'menu_name'             => __( 'Members', 'gmcc-theme' ),
		'name_admin_bar'        => __( 'Member', 'gmcc-theme' ),
		'add_new_item'          => __( 'Add New Member', 'gmcc-theme' ),
		'new_item'              => __( 'New Member', 'gmcc-theme' ),
		'edit_item'             => __( 'Edit Member', 'gmcc-theme' ),
		'view_item'             => __( 'View Member', 'gmcc-theme' ),
		'search_items'          => __( 'Search Members', 'gmcc-theme' ),
		'not_found'             => __( 'No members found', 'gmcc-theme' ),
	);

	$args = array(
		'labels'              => $labels,
		'description'         => __( 'Chamber members, business partners, and sponsors', 'gmcc-theme' ),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'query_var'           => true,
		'rewrite'             => array(
			'slug'       => 'members',
			'with_front' => false,
		),
		'capability_type'     => 'post',
		'has_archive'         => 'members',
		'hierarchical'        => false,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-people',
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
		'show_in_rest'        => true,
		'rest_base'           => 'members',
	);

	register_post_type( 'gmcc_member', $args );
}
add_action( 'init', 'gmcc_register_member_post_type', 10 );

/**
 * Register Taxonomy: Event Category
 * For organizing events (Networking, Workshop, Conference, Seminar, etc.)
 */
function gmcc_register_event_category_taxonomy() {
	$labels = array(
		'name'              => __( 'Event Categories', 'gmcc-theme' ),
		'singular_name'     => __( 'Event Category', 'gmcc-theme' ),
		'search_items'      => __( 'Search Categories', 'gmcc-theme' ),
		'all_items'         => __( 'All Categories', 'gmcc-theme' ),
		'edit_item'         => __( 'Edit Category', 'gmcc-theme' ),
		'update_item'       => __( 'Update Category', 'gmcc-theme' ),
		'add_new_item'      => __( 'Add New Category', 'gmcc-theme' ),
		'new_item_name'     => __( 'New Category Name', 'gmcc-theme' ),
		'menu_name'         => __( 'Event Categories', 'gmcc-theme' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_in_rest'      => true,
		'rewrite'           => array(
			'slug'       => 'event-category',
			'with_front' => false,
		),
	);

	register_taxonomy( 'gmcc_event_category', 'gmcc_event', $args );
}
add_action( 'init', 'gmcc_register_event_category_taxonomy', 10 );

/**
 * Register Taxonomy: Member Category
 * For organizing members (Premium, Standard, Sponsor, etc.)
 */
function gmcc_register_member_category_taxonomy() {
	$labels = array(
		'name'              => __( 'Member Types', 'gmcc-theme' ),
		'singular_name'     => __( 'Member Type', 'gmcc-theme' ),
		'search_items'      => __( 'Search Types', 'gmcc-theme' ),
		'all_items'         => __( 'All Types', 'gmcc-theme' ),
		'edit_item'         => __( 'Edit Type', 'gmcc-theme' ),
		'update_item'       => __( 'Update Type', 'gmcc-theme' ),
		'add_new_item'      => __( 'Add New Type', 'gmcc-theme' ),
		'new_item_name'     => __( 'New Type Name', 'gmcc-theme' ),
		'menu_name'         => __( 'Member Types', 'gmcc-theme' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'rewrite'           => array(
			'slug'       => 'member-type',
			'with_front' => false,
		),
	);

	register_taxonomy( 'gmcc_member_category', 'gmcc_member', $args );
}
add_action( 'init', 'gmcc_register_member_category_taxonomy', 10 );

/**
 * ============================================================================
 * TEMPLATE FILTERS & HELPERS
 * ============================================================================
 */

/**
 * WordPress Menu Fallback - Primary Navigation
 * Displays a basic link structure if no menu is assigned
 */
function gmcc_fallback_menu() {
	echo '<ul class="navbar-nav ms-auto">';
	echo '<li class="nav-item">';
	printf(
		'<a class="nav-link" href="%s">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'gmcc-theme' )
	);
	echo '</li>';
	echo '</ul>';
}

/**
 * WordPress Menu Fallback - Footer Navigation
 */
function gmcc_footer_menu_fallback() {
	echo '<ul class="footer-links-list">';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'gmcc-theme' )
	);
	echo '</li>';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/contact/' ) ),
		esc_html__( 'Contact', 'gmcc-theme' )
	);
	echo '</li>';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/about/' ) ),
		esc_html__( 'About', 'gmcc-theme' )
	);
	echo '</li>';
	echo '</ul>';
}

/**
 * Get Bootstrap container class based on context
 */
function gmcc_get_container_class() {
	return is_page_template() ? 'container-fluid' : 'container';
}

/**
 * ============================================================================
 * AJAX HANDLERS
 * ============================================================================
 */

/**
 * Handle newsletter signup via AJAX
 */
function gmcc_handle_newsletter_signup() {
	// Verify nonce for security
	if ( ! isset( $_POST['gmcc_newsletter_nonce'] ) || 
		 ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gmcc_newsletter_nonce'] ) ), 'gmcc_newsletter_nonce' ) ) {
		wp_send_json_error( __( 'Security check failed', 'gmcc-theme' ) );
	}

	// Validate email
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	
	if ( ! is_email( $email ) ) {
		wp_send_json_error( __( 'Please enter a valid email address', 'gmcc-theme' ) );
	}

	// Add email to subscribers list (integrate with email service)
	// This is a placeholder - integrate with Mailchimp, ConvertKit, etc.
	do_action( 'gmcc_newsletter_subscribe', $email );

	wp_send_json_success( __( 'Successfully subscribed! Check your email for confirmation.', 'gmcc-theme' ) );
}
add_action( 'wp_ajax_gmcc_newsletter_signup', 'gmcc_handle_newsletter_signup' );
add_action( 'wp_ajax_nopriv_gmcc_newsletter_signup', 'gmcc_handle_newsletter_signup' );

/**
 * ============================================================================
 * GUTENBERG EDITOR ENHANCEMENTS
 * ============================================================================
 */

/**
 * Enqueue Gutenberg editor styles
 */
function gmcc_enqueue_block_editor_assets() {
	wp_enqueue_style(
		'gmcc-editor-styles',
		GMCC_THEME_URI . '/css/custom.css',
		array(),
		filemtime( GMCC_THEME_DIR . '/css/custom.css' )
	);
}
add_action( 'enqueue_block_editor_assets', 'gmcc_enqueue_block_editor_assets' );

/**
 * ============================================================================
 * SEO & STRUCTURED DATA
 * ============================================================================
 */

/**
 * Add schema.org Organization markup to header
 */
function gmcc_add_schema_org_markup() {
	if ( is_home() || is_front_page() ) {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'Organization',
			'name'            => get_bloginfo( 'name' ),
			'description'     => get_bloginfo( 'description' ),
			'url'             => home_url( '/' ),
			'logo'            => wp_get_attachment_url( get_theme_mod( 'custom_logo' ) ),
			'sameAs'          => array(
				'https://www.facebook.com/gmcc',
				'https://twitter.com/gmcc',
				'https://www.linkedin.com/company/gmcc',
			),
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
	}
}
add_action( 'wp_head', 'gmcc_add_schema_org_markup' );

/**
 * ============================================================================
 * PERFORMANCE OPTIMIZATIONS
 * ============================================================================
 */

/**
 * Defer script loading for better performance
 */
function gmcc_defer_scripts( $tag, $handle, $src ) {
	// Defer non-critical scripts
	if ( in_array( $handle, array( 'gmcc-navigation' ), true ) ) {
		return str_replace( ' src', ' defer="defer" src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'gmcc_defer_scripts', 10, 3 );

/**
 * Lazy load images by default
 */
function gmcc_add_loading_attr( $html, $post_id ) {
	return str_replace( '<img ', '<img loading="lazy" ', $html );
}
add_filter( 'wp_get_attachment_image_html', 'gmcc_add_loading_attr', 10, 2 );
