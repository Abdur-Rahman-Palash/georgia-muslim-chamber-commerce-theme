<?php
/**
 * About Page Template
 *
 * Template Name: About
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%); color: white; padding: var(--space-3xl) 0;">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8">
				<h1 class="display-4 fw-bold mb-4"><?php the_title(); ?></h1>
				<p class="lead mb-4">
					<?php echo esc_html( get_the_excerpt() ?: 'Empowering Muslim businesses and entrepreneurs across Georgia with resources, networking, and advocacy.' ); ?>
				</p>
				<a href="#mission" class="btn btn-light btn-lg">Learn More</a>
			</div>
			<div class="col-lg-4 text-center">
				<div style="background: rgba(255,255,255,0.1); padding: var(--space-2xl); border-radius: var(--radius-lg);">
					<h3 class="h5">Georgia Muslim Chamber of Commerce</h3>
					<p>Building stronger communities through business excellence</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Main Content -->
<main id="main-content" class="site-main">
	<div class="container-fluid">
		<div class="container">

			<!-- Mission Section -->
			<section class="section" id="mission">
				<div class="row align-items-center">
					<div class="col-lg-6 mb-4 mb-lg-0">
						<h2 class="section-title">Our Mission</h2>
						<p class="lead">
							To foster economic growth, promote community development, and advance the interests of Muslim-owned businesses throughout Georgia.
						</p>
						<p>
							We believe in creating a thriving ecosystem where entrepreneurs can connect, collaborate, and achieve their goals while building a stronger, more inclusive community.
						</p>
						<ul class="list-unstyled">
							<li class="mb-3">✓ <strong>Networking Opportunities</strong> - Connect with like-minded entrepreneurs</li>
							<li class="mb-3">✓ <strong>Business Resources</strong> - Access training and support</li>
							<li class="mb-3">✓ <strong>Community Events</strong> - Participate in workshops and conferences</li>
							<li class="mb-3">✓ <strong>Advocacy & Policy</strong> - Influence business policies</li>
						</ul>
					</div>
					<div class="col-lg-6">
						<div class="card h-100 border-0 shadow-lg">
							<div class="card-body p-4">
								<h3 class="h4 mb-3">Why Choose GMCC?</h3>
								<div class="row">
									<div class="col-6 mb-3">
										<div class="text-center">
											<div class="display-4 text-primary mb-2">500+</div>
											<small class="text-muted">Member Businesses</small>
										</div>
									</div>
									<div class="col-6 mb-3">
										<div class="text-center">
											<div class="display-4 text-primary mb-2">50+</div>
											<small class="text-muted">Events Annually</small>
										</div>
									</div>
									<div class="col-6">
										<div class="text-center">
											<div class="display-4 text-primary mb-2">10+</div>
											<small class="text-muted">Years of Service</small>
										</div>
									</div>
									<div class="col-6">
										<div class="text-center">
											<div class="display-4 text-primary mb-2">100%</div>
											<small class="text-muted">Community Focused</small>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Values Section -->
			<section class="section bg-light py-5" style="margin: 0 -15px; padding-left: 15px; padding-right: 15px;">
				<div class="container">
					<h2 class="section-title text-center">Our Core Values</h2>
					<p class="section-subtitle text-center mb-5">The principles that guide everything we do</p>

					<div class="row">
						<div class="col-md-4 mb-4">
							<div class="card h-100 text-center border-0 shadow-sm">
								<div class="card-body p-4">
									<div class="mb-3">
										<span style="font-size: 3rem;">🤝</span>
									</div>
									<h3 class="h5 mb-3">Unity</h3>
									<p>Bringing together diverse businesses under one umbrella to create collective strength and opportunity.</p>
								</div>
							</div>
						</div>
						<div class="col-md-4 mb-4">
							<div class="card h-100 text-center border-0 shadow-sm">
								<div class="card-body p-4">
									<div class="mb-3">
										<span style="font-size: 3rem;">💡</span>
									</div>
									<h3 class="h5 mb-3">Innovation</h3>
									<p>Encouraging creative solutions and forward-thinking approaches to business challenges.</p>
								</div>
							</div>
						</div>
						<div class="col-md-4 mb-4">
							<div class="card h-100 text-center border-0 shadow-sm">
								<div class="card-body p-4">
									<div class="mb-3">
										<span style="font-size: 3rem;">🌟</span>
									</div>
									<h3 class="h5 mb-3">Excellence</h3>
									<p>Striving for the highest standards in everything we do, from events to member support.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Leadership Section -->
			<section class="section">
				<h2 class="section-title text-center">Leadership Team</h2>
				<p class="section-subtitle text-center mb-5">Meet the dedicated professionals driving our mission forward</p>

				<div class="row">
					<div class="col-md-4 mb-4">
						<div class="card h-100 text-center border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<div style="width: 80px; height: 80px; background: var(--color-gray-200); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
										<span style="font-size: 2rem;">👤</span>
									</div>
								</div>
								<h3 class="h5 mb-2">John Doe</h3>
								<p class="text-primary mb-3">Executive Director</p>
								<p class="small text-muted">Leading the chamber with over 15 years of business development experience.</p>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-4">
						<div class="card h-100 text-center border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<div style="width: 80px; height: 80px; background: var(--color-gray-200); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
										<span style="font-size: 2rem;">👤</span>
									</div>
								</div>
								<h3 class="h5 mb-2">Jane Smith</h3>
								<p class="text-primary mb-3">Events Coordinator</p>
								<p class="small text-muted">Organizing impactful networking events and professional development workshops.</p>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-4">
						<div class="card h-100 text-center border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<div style="width: 80px; height: 80px; background: var(--color-gray-200); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
										<span style="font-size: 2rem;">👤</span>
									</div>
								</div>
								<h3 class="h5 mb-2">Ahmed Khan</h3>
								<p class="text-primary mb-3">Membership Director</p>
								<p class="small text-muted">Building and nurturing relationships with our growing community of members.</p>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- CTA Section -->
			<section class="section bg-primary-color text-white text-center py-5">
				<h2>Ready to Join Our Community?</h2>
				<p class="mb-4">Become part of a vibrant network of Muslim entrepreneurs and businesses in Georgia.</p>
				<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-secondary btn-lg">Become a Member Today</a>
			</section>

		</div>
	</div>
</main>

<?php
get_footer();