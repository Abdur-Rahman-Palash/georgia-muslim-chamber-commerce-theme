<?php
/**
 * DEMO Theme Customizer
 * 
 * @package DEMO_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register customizer settings and controls
 */
function demo_customize_register( $wp_customize ) {

	// ======================================
	// 1. BRANDING & COLORS SECTION
	// ======================================
	$wp_customize->add_section( 'demo_branding', array(
		'title'       => __( 'DEMO Branding', 'demo-theme' ),
		'description' => __( 'Customize branding colors and settings', 'demo-theme' ),
		'priority'    => 20,
	) );

	// Primary Color
	$wp_customize->add_setting( 'demo_primary_color', array(
		'default'           => '#1a5f3f',
		'sanitize_callback' => 'sanitize_hex_color',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'demo_primary_color', array(
		'label'       => __( 'Primary Color', 'demo-theme' ),
		'description' => __( 'Main brand color (used for headings, buttons)', 'demo-theme' ),
		'section'     => 'demo_branding',
		'priority'    => 10,
	) ) );

	// Accent Color
	$wp_customize->add_setting( 'demo_accent_color', array(
		'default'           => '#d4a574',
		'sanitize_callback' => 'sanitize_hex_color',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'demo_accent_color', array(
		'label'       => __( 'Accent Color', 'demo-theme' ),
		'description' => __( 'Gold/accent color for highlights', 'demo-theme' ),
		'section'     => 'demo_branding',
		'priority'    => 20,
	) ) );

	// ======================================
	// 2. FOOTER SECTION
	// ======================================
	$wp_customize->add_section( 'demo_footer', array(
		'title'       => __( 'Footer Settings', 'demo-theme' ),
		'description' => __( 'Customize footer content and settings', 'demo-theme' ),
		'priority'    => 30,
	) );

	// Footer About Text
	$wp_customize->add_setting( 'demo_footer_about_text', array(
		'default'           => __( 'Supporting and promoting businesses and entrepreneurs throughout the community. Building connections, fostering growth, and advancing opportunity.', 'demo-theme' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );

	$wp_customize->add_control( 'demo_footer_about_text', array(
		'label'       => __( 'About Text', 'demo-theme' ),
		'description' => __( 'Description text shown in footer', 'demo-theme' ),
		'section'     => 'demo_footer',
		'type'        => 'textarea',
		'priority'    => 10,
	) );

	// ======================================
	// 3. CONTACT INFORMATION SECTION
	// ======================================
	$wp_customize->add_section( 'demo_contact', array(
		'title'       => __( 'Contact Information', 'demo-theme' ),
		'description' => __( 'Add contact details shown throughout the site', 'demo-theme' ),
		'priority'    => 40,
	) );

	// Phone
	$wp_customize->add_setting( 'demo_contact_phone', array(
		'default'           => '(555) 123-4567',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'demo_contact_phone', array(
		'label'    => __( 'Phone Number', 'demo-theme' ),
		'section'  => 'demo_contact',
		'type'     => 'text',
		'priority' => 10,
	) );

	// Email
	$wp_customize->add_setting( 'demo_contact_email', array(
		'default'           => 'info@demo123.com',
		'sanitize_callback' => 'sanitize_email',
	) );

	$wp_customize->add_control( 'demo_contact_email', array(
		'label'    => __( 'Email Address', 'demo-theme' ),
		'section'  => 'demo_contact',
		'type'     => 'email',
		'priority' => 20,
	) );

	// City/Location
	$wp_customize->add_setting( 'demo_contact_city', array(
		'default'           => 'Demo City, XYZ',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'demo_contact_city', array(
		'label'    => __( 'City/Location', 'demo-theme' ),
		'section'  => 'demo_contact',
		'type'     => 'text',
		'priority' => 30,
	) );

	// ======================================
	// 4. SOCIAL MEDIA SECTION
	// ======================================
	$wp_customize->add_section( 'demo_social', array(
		'title'       => __( 'Social Media', 'demo-theme' ),
		'description' => __( 'Add social media profile links', 'demo-theme' ),
		'priority'    => 50,
	) );

	// Facebook
	$wp_customize->add_setting( 'demo_social_facebook', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( 'demo_social_facebook', array(
		'label'       => __( 'Facebook URL', 'demo-theme' ),
		'description' => __( 'Full Facebook profile link', 'demo-theme' ),
		'section'     => 'demo_social',
		'type'        => 'url',
		'priority'    => 10,
	) );

	// LinkedIn
	$wp_customize->add_setting( 'demo_social_linkedin', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( 'demo_social_linkedin', array(
		'label'       => __( 'LinkedIn URL', 'demo-theme' ),
		'description' => __( 'Full LinkedIn company link', 'demo-theme' ),
		'section'     => 'demo_social',
		'type'        => 'url',
		'priority'    => 20,
	) );

	// Twitter
	$wp_customize->add_setting( 'demo_social_twitter', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( 'demo_social_twitter', array(
		'label'       => __( 'Twitter/X URL', 'demo-theme' ),
		'description' => __( 'Full Twitter/X profile link', 'demo-theme' ),
		'section'     => 'demo_social',
		'type'        => 'url',
		'priority'    => 30,
	) );

	// Instagram
	$wp_customize->add_setting( 'demo_social_instagram', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( 'demo_social_instagram', array(
		'label'       => __( 'Instagram URL', 'demo-theme' ),
		'description' => __( 'Full Instagram profile link', 'demo-theme' ),
		'section'     => 'demo_social',
		'type'        => 'url',
		'priority'    => 40,
	) );

	// ======================================
	// 5. HEADER & NAVIGATION
	// ======================================
	$wp_customize->add_section( 'demo_header', array(
		'title'       => __( 'Header Settings', 'demo-theme' ),
		'description' => __( 'Configure header appearance and navigation', 'demo-theme' ),
		'priority'    => 25,
	) );

	// Logo
	$wp_customize->add_setting( 'demo_logo', array(
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'demo_logo', array(
		'label'       => __( 'Logo', 'demo-theme' ),
		'description' => __( 'Upload your organization logo', 'demo-theme' ),
		'section'     => 'demo_header',
		'priority'    => 10,
	) ) );

	// Tagline Display
	$wp_customize->add_setting( 'demo_display_tagline', array(
		'default'           => true,
		'sanitize_callback' => 'rest_sanitize_boolean',
	) );

	$wp_customize->add_control( 'demo_display_tagline', array(
		'label'    => __( 'Display Tagline', 'demo-theme' ),
		'section'  => 'demo_header',
		'type'     => 'checkbox',
		'priority' => 20,
	) );

	// ======================================
	// 6. HOMEPAGE SECTION
	// ======================================
	$wp_customize->add_section( 'demo_homepage', array(
		'title'       => __( 'Homepage Settings', 'demo-theme' ),
		'description' => __( 'Configure homepage appearance', 'demo-theme' ),
		'priority'    => 35,
	) );

	// Hero Title
	$wp_customize->add_setting( 'demo_hero_title', array(
		'default'           => __( 'DEMO Organization', 'demo-theme' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'demo_hero_title', array(
		'label'    => __( 'Hero Title', 'demo-theme' ),
		'section'  => 'demo_homepage',
		'type'     => 'text',
		'priority' => 10,
	) );

	// Hero Subtitle
	$wp_customize->add_setting( 'demo_hero_subtitle', array(
		'default'           => __( 'Empowering entrepreneurs and businesses to thrive', 'demo-theme' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'demo_hero_subtitle', array(
		'label'    => __( 'Hero Subtitle', 'demo-theme' ),
		'section'  => 'demo_homepage',
		'type'     => 'text',
		'priority' => 20,
	) );

	// Hero Background Image
	$wp_customize->add_setting( 'demo_hero_bg', array(
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'demo_hero_bg', array(
		'label'       => __( 'Hero Background Image', 'demo-theme' ),
		'section'     => 'demo_homepage',
		'priority'    => 30,
	) ) );

}

add_action( 'customize_register', 'demo_customize_register' );

/**
 * Enqueue customizer styles
 */
function demo_customize_preview_js() {
	wp_enqueue_script( 'demo-customize-preview', get_template_directory_uri() . '/js/customize-preview.js', array( 'jquery', 'customize-preview' ), '1.0', true );
}

add_action( 'customize_preview_init', 'demo_customize_preview_js' );

/**
 * Output customizer CSS
 */
function demo_customize_css() {
	$primary_color = get_theme_mod( 'demo_primary_color', '#1a5f3f' );
	$accent_color  = get_theme_mod( 'demo_accent_color', '#d4a574' );
	?>
	<style>
		:root {
			--color-primary: <?php echo esc_attr( $primary_color ); ?>;
			--color-accent: <?php echo esc_attr( $accent_color ); ?>;
		}
	</style>
	<?php
}

add_action( 'wp_head', 'demo_customize_css' );
