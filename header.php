<?php
/**
 * Header Template
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- Skip to content link for accessibility -->
	<a href="#main-content" class="skip-to-content"><?php _e( 'Skip to content', 'gmcc-theme' ); ?></a>

	<header id="site-header" class="site-header" role="banner">
		<!-- Premium Sticky Navigation -->
		<nav id="site-navigation" class="nav-premium" aria-label="<?php _e( 'Main Navigation', 'gmcc-theme' ); ?>">
			<div class="nav-container">
				<!-- Logo Section -->
				<div class="nav-logo">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-text">
							GMCC
						</a>
						<?php
					}
					?>
				</div>

				<!-- Mobile Menu Toggle -->
				<button class="nav-toggle" id="nav-toggle" aria-label="<?php _e( 'Toggle navigation', 'gmcc-theme' ); ?>" aria-expanded="false">
					<span class="hamburger">
						<span class="hamburger-line"></span>
						<span class="hamburger-line"></span>
						<span class="hamburger-line"></span>
					</span>
				</button>

				<!-- Main Menu -->
				<div class="nav-menu" id="nav-menu">
					<ul class="nav-items">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
						<li><a href="<?php echo esc_url( home_url( '/membership/' ) ); ?>">Membership</a></li>
						<li><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>">Events</a></li>
						<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
					
					<!-- CTA Button -->
					<div class="nav-cta">
						<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-primary">
							<?php _e( 'Join Now', 'gmcc-theme' ); ?>
						</a>
					</div>
				</div>
			</div>
		</nav>
	</header>

	<main id="main-content" class="site-main" role="main">
