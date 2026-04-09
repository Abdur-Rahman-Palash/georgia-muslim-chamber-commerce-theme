	</main>

	<!-- DEMO FOOTER -->
	<footer id="site-footer" class="demo-footer">
		<div class="footer-wrapper">

			<!-- Footer Top: Brand & Mission -->
			

			<!-- Footer Main: 4 Column Layout -->
			<div class="footer-main">
				<div class="container">
					<div class="footer-grid">

						<!-- Column 1: About -->
						<div class="footer-col">
							<h3 class="footer-col-title">About XYZ</h3>
							<p>XYZ is a professional organization dedicated to fostering business growth, networking opportunities, and community development for entrepreneurs and business leaders in Demo City.</p>
							<ul class="footer-stats">
								<li><strong>123+</strong> Active Members</li>
								<li><strong>5+</strong> Years of Service</li>
								<li><strong>$100K+</strong> Community Impact</li>
							</ul>
						</div>

						<!-- Column 2: Quick Navigation -->
						<div class="footer-col">
							<h3 class="footer-col-title">Navigation</h3>
							<ul class="footer-links">
								<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
								<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
								<li><a href="<?php echo esc_url( home_url( '/membership' ) ); ?>">Membership</a></li>
								<li><a href="<?php echo esc_url( home_url( '/events' ) ); ?>">Events</a></li>
								<li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
								<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
							</ul>
						</div>

						<!-- Column 3: Resources -->
						<div class="footer-col">
							<h3 class="footer-col-title">Resources</h3>
							<ul class="footer-links">
								<li><a href="<?php echo esc_url( home_url( '/member-directory' ) ); ?>">Member Directory</a></li>
								<li><a href="<?php echo esc_url( home_url( '/business-resources' ) ); ?>">Business Resources</a></li>
								<li><a href="<?php echo esc_url( home_url( '/events' ) ); ?>">Upcoming Events</a></li>
								<li><a href="<?php echo esc_url( home_url( '/partnerships' ) ); ?>">Partnerships</a></li>
								<li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>">FAQ</a></li>
								<li><a href="<?php echo esc_url( home_url( '/career' ) ); ?>">Careers</a></li>
							</ul>
						</div>

						<!-- Column 4: Contact & Newsletter -->
						<div class="footer-col">
							<h3 class="footer-col-title">Get In Touch</h3>
							<?php
							$phone = get_theme_mod( 'demo_contact_phone', '(555) 123-4567' );
							$email = get_theme_mod( 'demo_contact_email', 'info@demo123.com' );
							$city = get_theme_mod( 'demo_contact_city', 'Demo City, XYZ' );
							?>
							<div class="footer-contact-info">
								<?php if ( ! empty( $phone ) ) : ?>
									<p>📞 <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
								<?php endif; ?>
								<?php if ( ! empty( $email ) ) : ?>
									<p>✉️ <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
								<?php endif; ?>
								<?php if ( ! empty( $city ) ) : ?>
									<p>📍 <?php echo esc_html( $city ); ?></p>
								<?php endif; ?>
							</div>

							<div class="footer-newsletter-signup">
								<p class="newsletter-label">Stay Updated</p>
								<form class="newsletter-form" id="footer-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
									<input type="email" name="email" placeholder="Your email" required aria-label="Email address" />
									<button type="submit">→</button>
									<input type="hidden" name="action" value="demo_newsletter_signup" />
									<?php wp_nonce_field( 'demo_newsletter_nonce', 'demo_newsletter_nonce' ); ?>
								</form>
							</div>
						</div>

					</div>
				</div>
			</div>

			<!-- Footer Bottom: Copyright & Legal -->
			<div class="footer-bottom">
				<div class="container">
					<div class="footer-bottom-wrapper">
						<div class="footer-copyright">
							<p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem;">&copy; <?php echo date( 'Y' ); ?> XYZ• All rights reserved</p>
							<p style="font-size: 1.2rem; font-weight: 700; color: #d4a574; margin: 0;">
							<a href="https://neubyte.tech" target="_blank" rel="noopener noreferrer" style="color: #d4a574; text-decoration: none; transition: color 0.3s ease;">Powered by neubyte.tech</a>
						</p>
						</div>
						<nav class="footer-legal-links">
							<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a>
							<span class="divider">•</span>
							<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">Terms of Service</a>
							<span class="divider">•</span>
							<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Support</a>
						</nav>
					</div>
				</div>
			</div>

		</div>

		<style>
			.demo-footer {
				background: #000;
				color: #fff;
				font-family: 'Inter', sans-serif;
			}

			.footer-wrapper {
				display: flex;
				flex-direction: column;
			}

			.footer-top {
				background: #000;
				padding: 3rem 0;
				border-bottom: 2px solid rgba(255, 255, 255, 0.2);
			}

			.footer-brand-section {
				max-width: 500px;
			}

			.footer-brand {
				font-size: 2.5rem;
				margin-bottom: 0.5rem;
				color: #fff;
				font-weight: 700;
			}

			.brand-tagline {
				font-size: 1.1rem;
				color: #fff;
				font-weight: 500;
				margin-bottom: 1rem;
			}

			.brand-mission {
				font-size: 0.95rem;
				color: rgba(255, 255, 255, 0.9);
				line-height: 1.6;
				margin-bottom: 1.5rem;
			}

			.footer-social-links {
				display: flex;
				gap: 1rem;
				margin-top: 1.5rem;
			}

			.social-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				width: 45px;
				height: 45px;
				background: rgba(212, 165, 116, 0.2);
				border: 2px solid #d4a574;
				border-radius: 50%;
				font-size: 1.3rem;
				transition: all 0.3s ease;
				text-decoration: none;
			}

			.social-btn:hover {
				background: #d4a574;
				transform: translateY(-3px);
			}

			.footer-main {
				padding: 3rem 0;
			}

			.footer-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
				gap: 3rem;
			}

			.footer-col {
				flex: 1;
			}

			.footer-col-title {
				font-size: 1.2rem;
				font-weight: 600;
				margin-bottom: 1.5rem;
				color: #d4a574;
				border-bottom: 2px solid #d4a574;
				padding-bottom: 0.75rem;
			}

			.footer-col p {
				font-size: 0.95rem;
				line-height: 1.7;
				color: rgba(255, 255, 255, 0.85);
				margin-bottom: 1rem;
			}

			.footer-stats {
				list-style: none;
				padding: 0;
				margin-top: 1.5rem;
			}

			.footer-stats li {
				font-size: 0.9rem;
				padding: 0.5rem 0;
				color: rgba(255, 255, 255, 0.8);
			}

			.footer-stats strong {
				color: #d4a574;
				font-weight: 600;
			}

			.footer-links {
				list-style: none;
				padding: 0;
				margin: 0;
			}

			.footer-links li {
				margin-bottom: 0.8rem;
			}

			.footer-links a {
				color: rgba(255, 255, 255, 0.85);
				text-decoration: none;
				font-size: 0.95rem;
				transition: color 0.3s ease;
				display: inline-flex;
				align-items: center;
				gap: 0.5rem;
			}

			.footer-links a:before {
				content: '→';
				opacity: 0;
				transition: all 0.3s ease;
				margin-right: -0.5rem;
			}

			.footer-links a:hover {
				color: #d4a574;
			}

			.footer-links a:hover:before {
				opacity: 1;
				margin-right: 0;
			}

			.footer-contact-info {
				margin-bottom: 2rem;
			}

			.footer-contact-info p {
				font-size: 0.9rem;
				margin-bottom: 0.75rem;
				display: flex;
				align-items: center;
				gap: 0.75rem;
			}

			.footer-contact-info a {
				color: #d4a574;
				text-decoration: none;
				transition: color 0.3s ease;
			}

			.footer-contact-info a:hover {
				color: #fff;
			}

			.footer-newsletter-signup {
				background: rgba(212, 165, 116, 0.1);
				padding: 1.5rem;
				border-radius: 8px;
			}

			.newsletter-label {
				font-size: 0.9rem;
				font-weight: 600;
				color: #d4a574;
				margin-bottom: 1rem;
				margin-top: 0;
			}

			.newsletter-form {
				display: flex;
				gap: 0.5rem;
			}

			.newsletter-form input {
				flex: 1;
				padding: 0.75rem;
				border: none;
				border-radius: 4px;
				font-size: 0.9rem;
			}

			.newsletter-form button {
				background: #d4a574;
				color: #1a5f3f;
				border: none;
				padding: 0.75rem 1.25rem;
				border-radius: 4px;
				cursor: pointer;
				font-weight: 600;
				transition: all 0.3s ease;
			}

			.newsletter-form button:hover {
				background: #fff;
				transform: translateX(3px);
			}

			.footer-bottom {
				background: rgba(0, 0, 0, 0.2);
				padding: 2rem 0;
				border-top: 1px solid rgba(212, 165, 116, 0.2);
			}

			.footer-bottom-wrapper {
				display: flex;
				justify-content: space-between;
				align-items: center;
				flex-wrap: wrap;
				gap: 2rem;
			}

			.footer-copyright p {
				margin: 0;
				font-size: 0.9rem;
				color: white;
			}

			.footer-legal-links {
				display: flex;
				gap: 1.5rem;
				align-items: center;
			}

			.footer-legal-links a {
				color: rgba(255, 255, 255, 0.8);
				text-decoration: none;
				font-size: 0.9rem;
				transition: color 0.3s ease;
			}

			.footer-legal-links a:hover {
				color: #d4a574;
			}

			.footer-legal-links .divider {
				color: rgba(212, 165, 116, 0.5);
			}

			/* Responsive */
			@media (max-width: 768px) {
				.footer-brand {
					font-size: 1.8rem;
				}

				.footer-grid {
					grid-template-columns: 1fr;
					gap: 2rem;
				}

				.footer-bottom-wrapper {
					flex-direction: column;
					text-align: center;
				}

				.footer-legal-links {
					justify-content: center;
				}
			}
		</style>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
