<?php
/**
 * Elementor Full Width Template
 *
 * Designed for Elementor page builder
 * No sidebar, full bleed layout
 *
 * Template Name: Elementor Full Width
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Display Elementor content if using Elementor
if ( class_exists( 'Elementor\Post' ) ) {
	echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( get_the_ID() );
} else {
	// Fallback if Elementor not active
	while ( have_posts() ) {
		the_post();
		the_content();
	}
}

get_footer();