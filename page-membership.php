<?php
/**
 * Membership Page Template
 *
 * Template Name: Membership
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
				<h1 class="display-4 fw-bold mb-4">Membership</h1>
				<p class="lead mb-4">
					Join Georgia's premier network of Muslim business professionals. Unlock exclusive benefits, networking opportunities, and resources to grow your business.
				</p>
				<a href="#membership-types" class="btn btn-light btn-lg">Explore Membership Options</a>
			</div>
			<div class="col-lg-4 text-center">
				<div style="background: rgba(255,255,255,0.1); padding: var(--space-2xl); border-radius: var(--radius-lg);">
					<h3 class="h5">Join Today</h3>
					<p>Start your journey with GMCC</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Main Content -->
<main id="main-content" class="site-main">
	<div class="container-fluid">
		<div class="container">

			<!-- Membership Types -->
			<section class="section" id="membership-types">
				<h2 class="section-title text-center">Membership Options</h2>
				<p class="section-subtitle text-center mb-5">Choose the plan that best fits your business needs</p>

				<div class="row">
					<div class="col-lg-4 mb-4">
						<div class="card h-100 border-0 shadow-lg">
							<div class="card-header bg-light text-center py-4">
								<h3 class="h4 mb-0">Basic Membership</h3>
								<div class="display-5 text-primary fw-bold mt-3">$99<span class="h6">/year</span></div>
							</div>
							<div class="card-body p-4">
								<ul class="list-unstyled">
									<li class="mb-3">✓ Access to member directory</li>
									<li class="mb-3">✓ Monthly newsletter</li>
									<li class="mb-3">✓ Basic networking events</li>
									<li class="mb-3">✓ Business resources</li>
									<li class="mb-3">✓ Community support</li>
								</ul>
							</div>
							<div class="card-footer bg-white border-0 p-4">
								<a href="#join" class="btn btn-outline-primary w-100">Select Basic</a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 mb-4">
						<div class="card h-100 border-0 shadow-lg border-primary" style="border-width: 2px !important;">
							<div class="card-header bg-primary text-white text-center py-4">
								<div class="badge bg-light text-primary mb-2">Most Popular</div>
								<h3 class="h4 mb-0">Premium Membership</h3>
								<div class="display-5 fw-bold mt-3">$199<span class="h6">/year</span></div>
							</div>
							<div class="card-body p-4">
								<ul class="list-unstyled">
									<li class="mb-3">✓ Everything in Basic</li>
									<li class="mb-3">✓ Priority event registration</li>
									<li class="mb-3">✓ Business consulting (2 sessions)</li>
									<li class="mb-3">✓ Featured in member spotlight</li>
									<li class="mb-3">✓ Exclusive workshops</li>
									<li class="mb-3">✓ Leadership opportunities</li>
								</ul>
							</div>
							<div class="card-footer bg-white border-0 p-4">
								<a href="#join" class="btn btn-primary w-100">Select Premium</a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 mb-4">
						<div class="card h-100 border-0 shadow-lg">
							<div class="card-header bg-light text-center py-4">
								<h3 class="h4 mb-0">Corporate Membership</h3>
								<div class="display-5 text-primary fw-bold mt-3">$499<span class="h6">/year</span></div>
							</div>
							<div class="card-body p-4">
								<ul class="list-unstyled">
									<li class="mb-3">✓ Everything in Premium</li>
									<li class="mb-3">✓ Multiple business listings</li>
									<li class="mb-3">✓ Custom consulting sessions</li>
									<li class="mb-3">✓ Event sponsorship opportunities</li>
									<li class="mb-3">✓ Board representation</li>
									<li class="mb-3">✓ Dedicated account manager</li>
								</ul>
							</div>
							<div class="card-footer bg-white border-0 p-4">
								<a href="#join" class="btn btn-outline-primary w-100">Select Corporate</a>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Benefits Section -->
			<section class="section bg-light py-5" style="margin: 0 -15px; padding-left: 15px; padding-right: 15px;">
				<div class="container">
					<h2 class="section-title text-center">Membership Benefits</h2>
					<p class="section-subtitle text-center mb-5">Why thousands of businesses choose GMCC</p>

					<div class="row">
						<div class="col-md-6 mb-4">
							<div class="d-flex">
								<div class="me-4">
									<span style="font-size: 3rem;">🤝</span>
								</div>
								<div>
									<h3 class="h5 mb-2">Networking Opportunities</h3>
									<p>Connect with fellow entrepreneurs, potential partners, and industry leaders at exclusive events and workshops.</p>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-4">
							<div class="d-flex">
								<div class="me-4">
									<span style="font-size: 3rem;">📚</span>
								</div>
								<div>
									<h3 class="h5 mb-2">Business Resources</h3>
									<p>Access comprehensive business guides, templates, and expert advice to accelerate your growth.</p>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-4">
							<div class="d-flex">
								<div class="me-4">
									<span style="font-size: 3rem;">🎯</span>
								</div>
								<div>
									<h3 class="h5 mb-2">Advocacy & Support</h3>
									<p>We advocate for policies that benefit Muslim-owned businesses and provide ongoing support.</p>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-4">
							<div class="d-flex">
								<div class="me-4">
									<span style="font-size: 3rem;">🏆</span>
								</div>
								<div>
									<h3 class="h5 mb-2">Recognition & Visibility</h3>
									<p>Get featured in our publications and gain visibility in the broader business community.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Testimonials -->
			<section class="section">
				<h2 class="section-title text-center">What Our Members Say</h2>
				<p class="section-subtitle text-center mb-5">Hear from successful businesses in our community</p>

				<div class="row">
					<div class="col-md-4 mb-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<span style="font-size: 2rem;">"</span>
								</div>
								<p class="mb-3">GMCC has been instrumental in growing my business. The networking opportunities and resources have opened doors I never knew existed.</p>
								<div class="d-flex align-items-center">
									<div style="width: 50px; height: 50px; background: var(--color-gray-200); border-radius: 50%; margin-right: 1rem; display: flex; align-items: center; justify-content: center;">
										<span>👤</span>
									</div>
									<div>
										<strong>Sarah Ahmed</strong><br>
										<small class="text-muted">CEO, TechStart Solutions</small>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<span style="font-size: 2rem;">"</span>
								</div>
								<p class="mb-3">The support and community at GMCC is unmatched. As a new entrepreneur, I found mentors and partners that helped me succeed.</p>
								<div class="d-flex align-items-center">
									<div style="width: 50px; height: 50px; background: var(--color-gray-200); border-radius: 50%; margin-right: 1rem; display: flex; align-items: center; justify-content: center;">
										<span>👤</span>
									</div>
									<div>
										<strong>Mohammed Khan</strong><br>
										<small class="text-muted">Founder, Green Foods Inc.</small>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body p-4">
								<div class="mb-3">
									<span style="font-size: 2rem;">"</span>
								</div>
								<p class="mb-3">Joining GMCC was the best business decision I made. The connections and opportunities have been invaluable.</p>
								<div class="d-flex align-items-center">
									<div style="width: 50px; height: 50px; background: var(--color-gray-200); border-radius: 50%; margin-right: 1rem; display: flex; align-items: center; justify-content: center;">
										<span>👤</span>
									</div>
									<div>
										<strong>Aisha Patel</strong><br>
										<small class="text-muted">Owner, Creative Designs</small>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Join Form Section -->
			<section class="section bg-primary-color text-white text-center py-5" id="join">
				<h2>Ready to Join GMCC?</h2>
				<p class="mb-4">Take the first step towards growing your business with our community.</p>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary btn-lg">Contact Us to Join</a>
			</section>

		</div>
	</div>
</main>

<?php
get_footer();