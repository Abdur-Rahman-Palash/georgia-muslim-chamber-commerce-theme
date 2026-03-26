	</main>

	<footer id="site-footer" class="site-footer">
		<div class="footer-container">

			<!-- Footer Content Grid -->
			<div class="footer-content">

				<!-- About Section -->
				<div class="footer-column footer-about">
					<h3><?php bloginfo( 'name' ); ?></h3>
					<p>
						<?php 
						$about_text = get_theme_mod( 'gmcc_footer_about_text' );
						echo esc_html( $about_text ?: __( 'Supporting and promoting Muslim businesses and entrepreneurs throughout Georgia. Building community, fostering growth, and advancing opportunity.', 'gmcc-theme' ) ); 
						?>
					</p>

					<!-- Social Media Icons -->
					<div class="footer-socials">
						<?php
						$social_links = array(
							'facebook' => array(
								'url'   => get_theme_mod( 'gmcc_social_facebook' ),
								'label' => 'Facebook',
								'icon'  => 'f',
							),
							'twitter' => array(
								'url'   => get_theme_mod( 'gmcc_social_twitter' ),
								'label' => 'Twitter',
								'icon'  => '𝕏',
							),
							'linkedin' => array(
								'url'   => get_theme_mod( 'gmcc_social_linkedin' ),
								'label' => 'LinkedIn',
								'icon'  => 'in',
							),
							'instagram' => array(
								'url'   => get_theme_mod( 'gmcc_social_instagram' ),
								'label' => 'Instagram',
								'icon'  => 'ig',
							),
						);

						foreach ( $social_links as $platform => $link ) {
							if ( ! empty( $link['url'] ) ) {
								?>
								<a 
									href="<?php echo esc_url( $link['url'] ); ?>"
									class="social-link"
									title="<?php echo esc_attr( $link['label'] ); ?>"
									target="_blank"
									rel="noopener noreferrer"
									aria-label="<?php echo esc_attr( sprintf( __( 'Follow %s on %s', 'gmcc-theme' ), bloginfo( 'name' ), $link['label'] ) ); ?>"
								>
									<?php echo esc_html( $link['icon'] ); ?>
								</a>
								<?php
							}
						}
						?>
					</div>
				</div>

				<!-- Quick Links Section -->
				<div class="footer-column">
					<h4><?php _e( 'Quick Links', 'gmcc-theme' ); ?></h4>
					<?php
					wp_nav_menu( array(
						'theme_location'  => 'footer-menu',
						'menu_class'      => 'footer-links-list',
						'container'       => false,
						'fallback_cb'     => 'gmcc_footer_fallback_menu',
						'depth'           => 1,
					) );
					?>
				</div>

				<!-- Contact Section -->
				<div class="footer-column">
					<h4><?php _e( 'Get in Touch', 'gmcc-theme' ); ?></h4>
					<ul class="footer-contact-list">
						<?php
						$phone = get_theme_mod( 'gmcc_contact_phone', '(404) 555-1234' );
						$email = get_theme_mod( 'gmcc_contact_email', 'info@georgiamuslim.org' );
						$city = get_theme_mod( 'gmcc_contact_city', 'Atlanta, Georgia' );
						?>

						<?php if ( ! empty( $phone ) ) : ?>
							<li>
								<svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
								</svg>
								<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
									<?php echo esc_html( $phone ); ?>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( ! empty( $email ) ) : ?>
							<li>
								<svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<rect x="2" y="4" width="20" height="16" rx="2"/>
									<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
								</svg>
								<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
									<?php echo esc_html( $email ); ?>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( ! empty( $city ) ) : ?>
							<li>
								<svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
									<circle cx="12" cy="10" r="3"></circle>
								</svg>
								<?php echo esc_html( $city ); ?>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<!-- Newsletter Signup -->
				<div class="footer-column">
					<div class="footer-newsletter">
						<h3><?php _e( 'Newsletter', 'gmcc-theme' ); ?></h3>
						<p><?php _e( 'Get the latest updates and news delivered to your inbox.', 'gmcc-theme' ); ?></p>

						<form class="newsletter-form" id="footer-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
							<input
								type="email"
								name="email"
								placeholder="<?php esc_attr_e( 'Enter your email', 'gmcc-theme' ); ?>"
								required
								aria-label="<?php esc_attr_e( 'Email address', 'gmcc-theme' ); ?>"
							/>
							<button type="submit">
								<?php _e( 'Subscribe', 'gmcc-theme' ); ?>
							</button>
							<input type="hidden" name="action" value="gmcc_newsletter_signup" />
							<?php wp_nonce_field( 'gmcc_newsletter_nonce', 'gmcc_newsletter_nonce' ); ?>
							<small style="color: rgba(255, 255, 255, 0.5); font-size: var(--fs-tiny); margin-top: var(--space-s);">
								<?php _e( 'We respect your privacy.', 'gmcc-theme' ); ?>
							</small>
						</form>
					</div>
				</div>

			</div>

			<!-- Footer Divider -->
			<hr class="footer-divider">

			<!-- Footer Bottom -->
			<div class="footer-bottom">
				<div class="footer-bottom-content">
					<p>&copy; <?php echo date( 'Y' ); ?> <strong><?php bloginfo( 'name' ); ?></strong>. <?php _e( 'All rights reserved.', 'gmcc-theme' ); ?></p>
					<nav class="footer-bottom-links" aria-label="<?php esc_attr_e( 'Footer Links', 'gmcc-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php _e( 'Privacy Policy', 'gmcc-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php _e( 'Terms of Service', 'gmcc-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php _e( 'Contact Us', 'gmcc-theme' ); ?></a>
					</nav>
				</div>
			</div>

		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
