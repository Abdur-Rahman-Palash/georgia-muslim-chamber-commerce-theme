<?php
/**
 * Header Template
 *
 * @package DEMO_Theme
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
	<!-- Barlow Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- Skip to content link for accessibility -->
	<a href="#main-content" class="skip-to-content"><?php _e( 'Skip to content', 'demo-theme' ); ?></a>

	<header id="site-header" class="site-header" role="banner">
		<!-- Premium Sticky Navigation -->
		<nav id="site-navigation" class="nav-premium" aria-label="<?php _e( 'Main Navigation', 'demo-theme' ); ?>">
			<div class="nav-container">
				<!-- Logo Section -->
				<div class="nav-logo">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-text">
							DEMO
						</a>
						<?php
					}
					?>
				</div>

				<!-- Mobile Menu Toggle -->
				<button class="nav-toggle" id="nav-toggle" aria-label="<?php _e( 'Toggle navigation', 'demo-theme' ); ?>" aria-expanded="false">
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
						<a href="<?php echo esc_url( home_url( '/membership/#contact-form' ) ); ?>" class="btn btn-primary join-now-header">
							<?php _e( 'Join Now', 'demo-theme' ); ?>
						</a>
					</div>
				</div>
			</div>
		</nav>
	</header>

	<script>
		// Handle header Join Now button smooth scroll on membership page
		document.addEventListener('DOMContentLoaded', function() {
			const headerJoinNowBtn = document.querySelector('.join-now-header');
			if (headerJoinNowBtn) {
				headerJoinNowBtn.addEventListener('click', function(e) {
					// If we're on the membership page, smooth scroll to form
					if (window.location.pathname.includes('/membership/')) {
						e.preventDefault();
						const contactForm = document.getElementById('contact-form');
						if (contactForm) {
							contactForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
							// Focus first form input
							const firstInput = contactForm.querySelector('input, textarea, select');
							if (firstInput) {
								setTimeout(() => firstInput.focus(), 500);
							}
						}
					}
					// Otherwise, let the default navigation happen (go to membership page)
				});
			}
		});
	</script>

	<main id="main-content" class="site-main" role="main">
