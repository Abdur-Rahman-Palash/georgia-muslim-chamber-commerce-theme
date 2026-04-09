<?php
/**
 * DEMO Organization - WordPress Theme Functions
 *
 * Theme setup, Bootstrap configuration, custom post types, and WordPress integration.
 * Version: 1.0.0
 * Text Domain: demo-theme
 * Domain Path: /languages
 *
 * @package DEMO_Theme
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

define( 'DEMO_THEME_VERSION', '1.0.0' );
define( 'DEMO_THEME_DIR', get_template_directory() );
define( 'DEMO_THEME_URI', get_template_directory_uri() );

/**
 * ============================================================================
 * THEME SETUP & SUPPORT
 * ============================================================================
 */

/**
 * Theme Setup - Register theme supports and features
 */
function demo_theme_setup() {
	// Load text domain for translations
	load_theme_textdomain( 'demo-theme', DEMO_THEME_DIR . '/languages' );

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
			'name'  => __( 'Primary Green', 'demo-theme' ),
			'slug'  => 'primary-green',
			'color' => '#1a5f3f',
		),
		array(
			'name'  => __( 'Light Green', 'demo-theme' ),
			'slug'  => 'light-green',
			'color' => '#2d8659',
		),
		array(
			'name'  => __( 'Accent Gold', 'demo-theme' ),
			'slug'  => 'accent-gold',
			'color' => '#d4a574',
		),
		array(
			'name'  => __( 'Dark Text', 'demo-theme' ),
			'slug'  => 'dark-text',
			'color' => '#222222',
		),
		array(
			'name'  => __( 'Light Gray', 'demo-theme' ),
			'slug'  => 'light-gray',
			'color' => '#f8f9fa',
		),
	) );

	// Register navigation menus
	register_nav_menus( array(
		'primary-menu' => __( 'Primary Navigation', 'demo-theme' ),
		'footer-menu'  => __( 'Footer Navigation', 'demo-theme' ),
		'social-menu'  => __( 'Social Links', 'demo-theme' ),
	) );

	// Add custom image sizes
	add_image_size( 'hero-large', 1920, 600, true );
	add_image_size( 'featured', 1200, 800, true );
	add_image_size( 'thumbnail-medium', 400, 400, true );
	add_image_size( 'card-image', 400, 250, true );
}
add_action( 'after_setup_theme', 'demo_theme_setup', 10 );

/**
 * ============================================================================
 * SCRIPTS & STYLES ENQUEUE
 * ============================================================================
 */

/**
 * Enqueue stylesheets and scripts with proper dependencies and caching
 */
function demo_enqueue_scripts() {
	// Get file modification time for cache busting
	$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : DEMO_THEME_VERSION;

	// Main theme style (with design system CSS variables)
	wp_enqueue_style(
		'demo-style',
		get_stylesheet_uri(),
		array(),
		filemtime( DEMO_THEME_DIR . '/style.css' )
	);

	// Bootstrap CSS (v5.3.0)
	wp_enqueue_style(
		'bootstrap-css',
		DEMO_THEME_URI . '/css/bootstrap.min.css',
		array(),
		'5.3.0'
	);

	// Custom CSS (components and overrides)
	wp_enqueue_style(
		'demo-custom',
		DEMO_THEME_URI . '/css/custom.css',
		array( 'demo-style', 'bootstrap-css' ),
		$version
	);

	// Membership Plans Responsive CSS
	wp_enqueue_style(
		'demo-membership-responsive',
		DEMO_THEME_URI . '/css/membership-responsive.css',
		array( 'demo-custom' ),
		$version
	);

	// Bootstrap JS (with Popper dependency - required for dropdowns, tooltips, popovers)
	wp_enqueue_script(
		'bootstrap-js',
		DEMO_THEME_URI . '/js/bootstrap.min.js',
		array(),
		'5.3.0',
		true // Load in footer for performance
	);

	// Navigation & interactions script
	wp_enqueue_script(
		'demo-navigation',
		DEMO_THEME_URI . '/js/navigation.js',
		array(),
		filemtime( DEMO_THEME_DIR . '/js/navigation.js' ),
		true
	);

	// Premium animations & micro-interactions script
	wp_enqueue_script(
		'demo-animations',
		DEMO_THEME_URI . '/js/animations.js',
		array(),
		filemtime( DEMO_THEME_DIR . '/js/animations.js' ),
		true // Load in footer for performance
	);

	// Comment reply script for threaded comments
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Localize script with AJAX URL and nonces
	wp_localize_script( 'demo-navigation', 'demoData', array(
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'homeUrl'  => home_url( '/' ),
		'siteName' => get_bloginfo( 'name' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'demo_enqueue_scripts', 10 );

/**
 * ============================================================================
 * HEAD CLEANUP & OPTIMIZATION
 * ============================================================================
 */

/**
 * Remove unnecessary WordPress elements for performance
 */
function demo_head_cleanup() {
	// Remove RSD link
	remove_action( 'wp_head', 'rsd_link' );
	// Remove Windows Live Writer manifest
	remove_action( 'wp_head', 'wlwmanifest_link' );
	// Remove short links
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	// Remove generic generator tag
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'demo_head_cleanup', 10 );

/**
 * Disable WordPress emoji script for performance
 * (We use SVG icons instead)
 */
function demo_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'demo_disable_emojis', 10 );

/**
 * ============================================================================
 * CONTENT CUSTOMIZATION
 * ============================================================================
 */

/**
 * Customize excerpt length
 */
function demo_excerpt_length( $length ) {
	return 20; // 20 words
}
add_filter( 'excerpt_length', 'demo_excerpt_length' );

/**
 * Customize excerpt "more" text and add link
 */
function demo_excerpt_more( $more ) {
	return ' &hellip; <a href="' . get_the_permalink() . '" class="read-more-link text-primary">' . __( 'Continue Reading', 'demo-theme' ) . '</a>';
}
add_filter( 'excerpt_more', 'demo_excerpt_more' );

/**
 * ============================================================================
 * SIDEBARS & WIDGET AREAS
 * ============================================================================
 */

/**
 * Register custom sidebars for different page areas
 */
function demo_register_sidebars() {
	// Primary sidebar for pages and posts
	register_sidebar( array(
		'name'          => __( 'Primary Sidebar', 'demo-theme' ),
		'id'            => 'primary-sidebar',
		'description'   => __( 'Main sidebar for pages and posts', 'demo-theme' ),
		'before_widget' => '<div id="%1$s" class="widget mb-4 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title h5 mb-3 pb-2 border-bottom border-primary">',
		'after_title'   => '</h3>',
	) );

	// Register footer widget areas (if not using dynamic footer)
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			'name'          => sprintf( __( 'Footer Column %d', 'demo-theme' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => sprintf( __( 'Widget area for footer column %d', 'demo-theme' ), $i ),
			'before_widget' => '<div id="%1$s" class="widget %2$s mb-3">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title small text-uppercase fw-bold">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'demo_register_sidebars', 10 );

/**
 * ============================================================================
 * CUSTOM POST TYPES & TAXONOMIES
 * ============================================================================
 */

/**
 * Register Custom Post Type: Events
 * For chamber events, networking sessions, workshops, etc.
 */
function demo_register_event_post_type() {
	$labels = array(
		'name'                  => __( 'Events', 'demo-theme' ),
		'singular_name'         => __( 'Event', 'demo-theme' ),
		'menu_name'             => __( 'Events', 'demo-theme' ),
		'name_admin_bar'        => __( 'Event', 'demo-theme' ),
		'all_items'             => __( 'All Events', 'demo-theme' ),
		'add_new_item'          => __( 'Add New Event', 'demo-theme' ),
		'new_item'              => __( 'New Event', 'demo-theme' ),
		'edit_item'             => __( 'Edit Event', 'demo-theme' ),
		'view_item'             => __( 'View Event', 'demo-theme' ),
		'search_items'          => __( 'Search Events', 'demo-theme' ),
		'not_found'             => __( 'No events found', 'demo-theme' ),
		'not_found_in_trash'    => __( 'No events in trash', 'demo-theme' ),
	);

	$args = array(
		'labels'              => $labels,
		'description'         => __( 'Organization events, workshops, and networking sessions', 'demo-theme' ),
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

	register_post_type( 'demo_event', $args );
}
add_action( 'init', 'demo_register_event_post_type', 10 );

/**
 * Register Custom Post Type: Members
 * For organization members, partners, sponsors
 */
function demo_register_member_post_type() {
	$labels = array(
		'name'                  => __( 'Members', 'demo-theme' ),
		'singular_name'         => __( 'Member', 'demo-theme' ),
		'menu_name'             => __( 'Members', 'demo-theme' ),
		'name_admin_bar'        => __( 'Member', 'demo-theme' ),
		'add_new_item'          => __( 'Add New Member', 'demo-theme' ),
		'new_item'              => __( 'New Member', 'demo-theme' ),
		'edit_item'             => __( 'Edit Member', 'demo-theme' ),
		'view_item'             => __( 'View Member', 'demo-theme' ),
		'search_items'          => __( 'Search Members', 'demo-theme' ),
		'not_found'             => __( 'No members found', 'demo-theme' ),
	);

	$args = array(
		'labels'              => $labels,
		'description'         => __( 'Organization members, business partners, and sponsors', 'demo-theme' ),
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

	register_post_type( 'demo_member', $args );
}
add_action( 'init', 'demo_register_member_post_type', 10 );

/**
 * Register Taxonomy: Event Category
 * For organizing events (Networking, Workshop, Conference, Seminar, etc.)
 */
function demo_register_event_category_taxonomy() {
	$labels = array(
		'name'              => __( 'Event Categories', 'demo-theme' ),
		'singular_name'     => __( 'Event Category', 'demo-theme' ),
		'search_items'      => __( 'Search Categories', 'demo-theme' ),
		'all_items'         => __( 'All Categories', 'demo-theme' ),
		'edit_item'         => __( 'Edit Category', 'demo-theme' ),
		'update_item'       => __( 'Update Category', 'demo-theme' ),
		'add_new_item'      => __( 'Add New Category', 'demo-theme' ),
		'new_item_name'     => __( 'New Category Name', 'demo-theme' ),
		'menu_name'         => __( 'Event Categories', 'demo-theme' ),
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

	register_taxonomy( 'demo_event_category', 'demo_event', $args );
}
add_action( 'init', 'demo_register_event_category_taxonomy', 10 );

/**
 * Register Taxonomy: Member Category
 * For organizing members (Premium, Standard, Sponsor, etc.)
 */
function demo_register_member_category_taxonomy() {
	$labels = array(
		'name'              => __( 'Member Types', 'demo-theme' ),
		'singular_name'     => __( 'Member Type', 'demo-theme' ),
		'search_items'      => __( 'Search Types', 'demo-theme' ),
		'all_items'         => __( 'All Types', 'demo-theme' ),
		'edit_item'         => __( 'Edit Type', 'demo-theme' ),
		'update_item'       => __( 'Update Type', 'demo-theme' ),
		'add_new_item'      => __( 'Add New Type', 'demo-theme' ),
		'new_item_name'     => __( 'New Type Name', 'demo-theme' ),
		'menu_name'         => __( 'Member Types', 'demo-theme' ),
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

	register_taxonomy( 'demo_member_category', 'demo_member', $args );
}
add_action( 'init', 'demo_register_member_category_taxonomy', 10 );

/**
 * ============================================================================
 * TEMPLATE FILTERS & HELPERS
 * ============================================================================
 */

/**
 * WordPress Menu Fallback - Primary Navigation
 * Displays a basic link structure if no menu is assigned
 */
function demo_fallback_menu() {
	echo '<ul class="navbar-nav ms-auto">';
	echo '<li class="nav-item">';
	printf(
		'<a class="nav-link" href="%s">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'demo-theme' )
	);
	echo '</li>';
	echo '</ul>';
}

/**
 * WordPress Menu Fallback - Footer Navigation
 */
function demo_footer_menu_fallback() {
	echo '<ul class="footer-links-list">';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'demo-theme' )
	);
	echo '</li>';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/contact/' ) ),
		esc_html__( 'Contact', 'demo-theme' )
	);
	echo '</li>';
	echo '<li>';
	printf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/about/' ) ),
		esc_html__( 'About', 'demo-theme' )
	);
	echo '</li>';
	echo '</ul>';
}

/**
 * Get Bootstrap container class based on context
 */
function demo_get_container_class() {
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
function demo_handle_newsletter_signup() {
	// Verify nonce for security
	if ( ! isset( $_POST['demo_newsletter_nonce'] ) || 
		 ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['demo_newsletter_nonce'] ) ), 'demo_newsletter_nonce' ) ) {
		wp_send_json_error( __( 'Security check failed', 'demo-theme' ) );
	}

	// Validate email
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	
	if ( ! is_email( $email ) ) {
		wp_send_json_error( __( 'Please enter a valid email address', 'demo-theme' ) );
	}

	// Add email to subscribers list (integrate with email service)
	// This is a placeholder - integrate with Mailchimp, ConvertKit, etc.
	do_action( 'demo_newsletter_subscribe', $email );

	wp_send_json_success( __( 'Successfully subscribed! Check your email for confirmation.', 'demo-theme' ) );
}
add_action( 'wp_ajax_demo_newsletter_signup', 'demo_handle_newsletter_signup' );
add_action( 'wp_ajax_nopriv_demo_newsletter_signup', 'demo_handle_newsletter_signup' );

/**
 * ============================================================================
 * GUTENBERG EDITOR ENHANCEMENTS
 * ============================================================================
 */

/**
 * Enqueue Gutenberg editor styles
 */
function demo_enqueue_block_editor_assets() {
	wp_enqueue_style(
		'demo-editor-styles',
		DEMO_THEME_URI . '/css/custom.css',
		array(),
		filemtime( DEMO_THEME_DIR . '/css/custom.css' )
	);
}
add_action( 'enqueue_block_editor_assets', 'demo_enqueue_block_editor_assets' );

/**
 * ============================================================================
 * SEO & STRUCTURED DATA
 * ============================================================================
 */

/**
 * Add schema.org Organization markup to header
 */
function demo_add_schema_org_markup() {
	if ( is_front_page() ) {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => get_bloginfo( 'name' ),
			'url'      => home_url( '/' ),
			'sameAs'   => array(),
			'contactPoint' => array(
				'@type'   => 'ContactPoint',
				'telephone' => get_theme_mod( 'demo_contact_phone', '(555) 123-4567' ),
				'contactType' => 'customer service',
			),
		);
		
		// Add social media URLs if available
		if ( get_theme_mod( 'demo_social_facebook' ) ) {
			$schema['sameAs'][] = get_theme_mod( 'demo_social_facebook' );
		}
		if ( get_theme_mod( 'demo_social_twitter' ) ) {
			$schema['sameAs'][] = get_theme_mod( 'demo_social_twitter' );
		}
		if ( get_theme_mod( 'demo_social_linkedin' ) ) {
			$schema['sameAs'][] = get_theme_mod( 'demo_social_linkedin' );
		}

		echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
	}
}
add_action( 'wp_head', 'demo_add_schema_org_markup' );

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

/**
 * ============================================================================
 * CUSTOMIZER
 * ============================================================================
 */

/**
 * Load customizer configuration
 */
require_once DEMO_THEME_DIR . '/customizer.php';
