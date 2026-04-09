<?php
/**
 * Membership Page Template
 *
 * Template Name: Membership
 *
 * @package DEMO_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero Section -->
<section class="membership-hero-section" style="background: linear-gradient(135deg, #1a5f3f 0%, #2a7f5f 100%); color: white; padding: 5rem 0; position: relative; overflow: hidden;">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8">
				<h1 class="display-4 fw-bold mb-4" style="color: white;">Join Our Community</h1>
				<p class="lead mb-4">
					Become part of the premier business network. Connect, grow, and succeed with fellow entrepreneurs and business leaders.
				</p>
				<div class="hero-actions">
					<a href="#membership-plans" class="btn btn-light btn-lg me-3">
						<i class="fas fa-star me-2"></i>View Membership Plans
					</a>
					<a href="#member-directory" class="btn btn-outline-light btn-lg">
						<i class="fas fa-users me-2"></i>Member Directory
					</a>
				</div>
			</div>
			<div class="col-lg-4 text-center">
				<div class="hero-stats">
					<div class="stat-item">
						<div class="stat-number">500+</div>
						<div class="stat-label">Members</div>
					</div>
					<div class="stat-item">
						<div class="stat-number">$2M+</div>
						<div class="stat-label">Business Impact</div>
					</div>
					<div class="stat-item">
						<div class="stat-number">25+</div>
						<div class="stat-label">Years Experience</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Background Pattern -->
	<div class="hero-pattern">
		<svg width="100%" height="100%" viewBox="0 0 100 100" preserveAspectRatio="none">
			<defs>
				<pattern id="membershipPattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
					<circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#membershipPattern)"/>
		</svg>
	</div>
</section>

<!-- Main Content -->
<main id="main-content" class="site-main">
	<div class="container-fluid">
		<div class="container">

			<!-- Why Join Section -->
			<section class="why-join-section section">
				<div class="text-center mb-5">
					<h2 class="section-title">Why Join XYZ?</h2>
					<p class="section-subtitle">Discover the benefits of becoming a member of our thriving business community</p>
				</div>

				<div class="row g-4">
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-handshake"></i>
								</div>
								<h3 class="h5 mb-3">Networking Opportunities</h3>
								<p>Connect with like-minded business professionals, potential partners, and industry leaders at exclusive events and mixers.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-chart-line"></i>
								</div>
								<h3 class="h5 mb-3">Business Growth</h3>
								<p>Access business development resources, marketing support, and strategic consulting to accelerate your company's growth.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-award"></i>
								</div>
								<h3 class="h5 mb-3">Recognition & Visibility</h3>
								<p>Gain visibility in the community through our member directory, website features, and business awards program.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-graduation-cap"></i>
								</div>
								<h3 class="h5 mb-3">Professional Development</h3>
								<p>Attend exclusive workshops, seminars, and training sessions designed to enhance your business skills and knowledge.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-users-cog"></i>
								</div>
								<h3 class="h5 mb-3">Community Impact</h3>
								<p>Contribute to meaningful community initiatives and support causes that align with our shared values and mission.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="benefit-card card h-100 border-0 shadow-sm">
							<div class="card-body text-center">
								<div class="benefit-icon mb-3">
									<i class="fas fa-shield-alt"></i>
								</div>
								<h3 class="h5 mb-3">Advocacy & Support</h3>
								<p>Benefit from chamber advocacy on business issues and receive support navigating regulatory and business challenges.</p>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Membership Plans Section -->
			<section class="membership-plans-section section bg-light py-5" id="membership-plans" style="scroll-behavior: smooth;">
				<div class="container">
					<div class="text-center mb-5">
						<h2 class="section-title">Membership Plans</h2>
						<p class="section-subtitle">Choose the plan that best fits your business needs and goals</p>
					</div>

					<div class="row g-4 justify-content-center">
						<div class="col-lg-4 col-md-6">
							<div class="plan-card card h-100 border-0 shadow-lg">
								<div class="card-header text-center bg-secondary text-white">
									<h3 class="h4 mb-0">Individual</h3>
									<div class="plan-price mt-3">
										<span class="currency">$</span>
										<span class="amount">150</span>
										<span class="period">/year</span>
									</div>
								</div>
								<div class="card-body">
									<ul class="plan-features list-unstyled">
										<li><i class="fas fa-check text-success me-2"></i>Event attendance</li>
										<li><i class="fas fa-check text-success me-2"></i>Member directory listing</li>
										<li><i class="fas fa-check text-success me-2"></i>Newsletter subscription</li>
										<li><i class="fas fa-check text-success me-2"></i>Basic networking events</li>
										<li><i class="fas fa-times text-muted me-2"></i>Business consulting</li>
										<li><i class="fas fa-times text-muted me-2"></i>Premium event access</li>
									</ul>
								</div>
								<div class="card-footer text-center bg-transparent border-0">
								<button type="button" class="btn btn-secondary btn-lg w-100 join-now-btn" data-target="#contact-form">Join Now</button>
								</div>
							</div>
						</div>

						<div class="col-lg-4 col-md-6">
							<div class="plan-card card h-100 border-0 shadow-lg featured-plan">
								<div class="card-header text-center bg-primary text-white">
									<div class="popular-badge">Most Popular</div>
									<h3 class="h4 mb-0">Premium</h3>
									<div class="plan-price mt-3">
										<span class="currency">$</span>
										<span class="amount">350</span>
										<span class="period">/year</span>
									</div>
								</div>
								<div class="card-body">
									<ul class="plan-features list-unstyled">
										<li><i class="fas fa-check text-success me-2"></i>All Individual benefits</li>
										<li><i class="fas fa-check text-success me-2"></i>Business consulting (2 sessions)</li>
										<li><i class="fas fa-check text-success me-2"></i>Premium event invitations</li>
										<li><i class="fas fa-check text-success me-2"></i>Website business profile</li>
										<li><i class="fas fa-check text-success me-2"></i>Logo on chamber website</li>
										<li><i class="fas fa-times text-muted me-2"></i>Board committee participation</li>
									</ul>
								</div>
								<div class="card-footer text-center bg-transparent border-0">
								<button type="button" class="btn btn-primary btn-lg w-100 join-now-btn" data-target="#contact-form">Join Now</button>
								</div>
							</div>
						</div>

						<div class="col-lg-4 col-md-6">
							<div class="plan-card card h-100 border-0 shadow-lg">
								<div class="card-header text-center bg-success text-white">
									<h3 class="h4 mb-0">Corporate</h3>
									<div class="plan-price mt-3">
										<span class="currency">$</span>
										<span class="amount">750</span>
										<span class="period">/year</span>
									</div>
								</div>
								<div class="card-body">
									<ul class="plan-features list-unstyled">
										<li><i class="fas fa-check text-success me-2"></i>All Premium benefits</li>
										<li><i class="fas fa-check text-success me-2"></i>Board committee participation</li>
										<li><i class="fas fa-check text-success me-2"></i>Executive networking events</li>
										<li><i class="fas fa-check text-success me-2"></i>Marketing opportunities</li>
										<li><i class="fas fa-check text-success me-2"></i>Strategic consulting</li>
										<li><i class="fas fa-check text-success me-2"></i>Event sponsorship priority</li>
									</ul>
								</div>
								<div class="card-footer text-center bg-transparent border-0">
								<button type="button" class="btn btn-success btn-lg w-100 join-now-btn" data-target="#contact-form">Join Now</button>
								</div>
							</div>
						</div>
					</div>

					<div class="text-center mt-4">
						<p class="text-muted">All memberships are annual and include access to our member-only resources and events.</p>
					</div>
				</div>
			</section>

			<!-- Member Directory Section -->
			<section class="member-directory-section section" id="member-directory">
				<div class="text-center mb-5">
					<h2 class="section-title">Member Directory</h2>
					<p class="section-subtitle">Connect with fellow members and discover business opportunities</p>
				</div>

				<!-- Directory Search and Filters -->
				<div class="directory-controls mb-4">
					<div class="row align-items-center">
						<div class="col-md-6">
							<div class="search-box">
								<div class="input-group">
									<input type="text" class="form-control" placeholder="Search members by name, company, or industry..." id="memberSearch">
									<button class="btn btn-outline-secondary" type="button">
										<i class="fas fa-search"></i>
									</button>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="filter-controls">
								<select class="form-select d-inline-block w-auto me-2" id="industryFilter">
									<option value="">All Industries</option>
									<option value="technology">Technology</option>
									<option value="healthcare">Healthcare</option>
									<option value="finance">Finance</option>
									<option value="retail">Retail</option>
									<option value="consulting">Consulting</option>
									<option value="other">Other</option>
								</select>
								<select class="form-select d-inline-block w-auto" id="membershipFilter">
									<option value="">All Membership Types</option>
									<option value="individual">Individual</option>
									<option value="premium">Premium</option>
									<option value="corporate">Corporate</option>
								</select>
							</div>
						</div>
					</div>
				</div>

				<!-- Member Directory Integration -->
				<div class="member-directory-container">
					<div class="directory-placeholder text-center py-5">
						<i class="fas fa-users fa-4x text-muted mb-4"></i>
						<h3>Member Directory</h3>
						<p class="text-muted mb-4">Our comprehensive member directory helps you connect with other businesses in our community.</p>

						<!-- iFrame Integration Placeholder -->
						<div class="directory-iframe-container mb-4">
							<div class="iframe-placeholder" style="height: 600px; background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
								<div class="text-center">
									<i class="fas fa-external-link-alt fa-3x text-muted mb-3"></i>
									<h5>External Member Directory</h5>
									<p class="text-muted">Secure member directory integration will be embedded here.</p>
									<a href="#" class="btn btn-primary">Access Full Directory</a>
								</div>
							</div>
						</div>

						<div class="directory-features">
							<div class="row g-4">
								<div class="col-md-4">
									<div class="feature-item">
										<i class="fas fa-search me-2 text-primary"></i>
										<strong>Advanced Search</strong><br>
										<small class="text-muted">Find members by industry, location, and services</small>
									</div>
								</div>
								<div class="col-md-4">
									<div class="feature-item">
										<i class="fas fa-user-check me-2 text-primary"></i>
										<strong>Verified Profiles</strong><br>
										<small class="text-muted">All member profiles are verified and up-to-date</small>
									</div>
								</div>
								<div class="col-md-4">
									<div class="feature-item">
										<i class="fas fa-handshake me-2 text-primary"></i>
										<strong>Business Networking</strong><br>
										<small class="text-muted">Connect and collaborate with fellow members</small>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Membership Application Section -->
			<section class="membership-application-section section bg-light py-5" id="contact-form">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-lg-6">
							<h2 class="section-title">Ready to Join?</h2>
							<p class="lead mb-4">
								Take the first step towards growing your business with the XYZ Organization.
							</p>

							<div class="application-steps">
								<div class="step-item mb-3">
									<div class="step-number">1</div>
									<div class="step-content">
										<h5>Choose Your Plan</h5>
										<p>Select the membership level that best fits your business needs.</p>
									</div>
								</div>
								<div class="step-item mb-3">
									<div class="step-number">2</div>
									<div class="step-content">
										<h5>Complete Application</h5>
										<p>Fill out our simple online application form with your business information.</p>
									</div>
								</div>
								<div class="step-item">
									<div class="step-number">3</div>
									<div class="step-content">
										<h5>Welcome Aboard</h5>
										<p>Receive your welcome packet and start enjoying member benefits immediately.</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-lg-6">
							<div class="application-form-card card border-0 shadow-lg">
								<div class="card-header bg-primary text-white text-center">
									<h3 class="h5 mb-0">Membership Application</h3>
								</div>
								<div class="card-body p-4">
									<form id="membershipForm" class="membership-form" novalidate>
										<div class="row">
											<div class="col-md-6 mb-3">
												<label for="app_firstName" class="form-label">First Name *</label>
												<input type="text" class="form-control" id="app_firstName" name="firstName" required>
											</div>
											<div class="col-md-6 mb-3">
												<label for="app_lastName" class="form-label">Last Name *</label>
												<input type="text" class="form-control" id="app_lastName" name="lastName" required>
											</div>
										</div>

										<div class="mb-3">
											<label for="app_company" class="form-label">Company Name *</label>
											<input type="text" class="form-control" id="app_company" name="company" required>
										</div>

										<div class="row">
											<div class="col-md-6 mb-3">
												<label for="app_email" class="form-label">Email Address *</label>
												<input type="email" class="form-control" id="app_email" name="email" required>
											</div>
											<div class="col-md-6 mb-3">
												<label for="app_phone" class="form-label">Phone Number *</label>
												<input type="tel" class="form-control" id="app_phone" name="phone" required>
											</div>
										</div>

										<div class="mb-3">
											<label for="app_membershipType" class="form-label">Membership Type *</label>
											<select class="form-select" id="app_membershipType" name="membershipType" required>
												<option value="">Select membership type</option>
												<option value="individual">$150 - Individual</option>
												<option value="premium">$350 - Premium</option>
												<option value="corporate">$750 - Corporate</option>
											</select>
										</div>

										<div class="mb-3">
											<label for="app_industry" class="form-label">Industry *</label>
											<select class="form-select" id="app_industry" name="industry" required>
												<option value="">Select your industry</option>
												<option value="technology">Technology</option>
												<option value="healthcare">Healthcare</option>
												<option value="finance">Finance & Banking</option>
												<option value="retail">Retail & E-commerce</option>
												<option value="consulting">Consulting</option>
												<option value="manufacturing">Manufacturing</option>
												<option value="real-estate">Real Estate</option>
												<option value="legal">Legal Services</option>
												<option value="other">Other</option>
											</select>
										</div>

										<div class="mb-3">
											<label for="app_message" class="form-label">Tell us about your business</label>
											<textarea class="form-control" id="app_message" name="message" rows="3" placeholder="Brief description of your business and what you hope to gain from membership..."></textarea>
										</div>

										<div class="mb-3">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" id="app_newsletter" name="newsletter" checked>
												<label class="form-check-label" for="app_newsletter">
													Subscribe to our newsletter for updates and member-exclusive content.
												</label>
											</div>
										</div>

										<div class="mb-3">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" id="app_privacy" name="privacy" required>
												<label class="form-check-label" for="app_privacy">
													I agree to the <a href="#" target="_blank">Privacy Policy</a> and <a href="#" target="_blank">Terms of Service</a>. *
												</label>
												<div class="invalid-feedback">You must agree to the privacy policy and terms.</div>
											</div>
										</div>

										<button type="submit" class="btn btn-primary btn-lg w-100" id="membershipSubmitBtn">
											<i class="fas fa-user-plus me-2"></i>Submit Application
										</button>

										<div class="form-status mt-3" id="membershipFormStatus"></div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

		</div>
	</div>
</main>

<style>
.membership-hero-section {
	position: relative;
}

.hero-pattern {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	opacity: 0.1;
	z-index: 1;
}

.membership-hero-section .container {
	position: relative;
	z-index: 2;
}

.hero-actions .btn {
	border-radius: 50px;
	padding: 0.75rem 2rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	transition: all 0.3s ease;
}

.hero-actions .btn:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.hero-stats {
	display: flex;
	justify-content: space-around;
	background: rgba(255,255,255,0.1);
	padding: 2rem;
	border-radius: 16px;
	backdrop-filter: blur(10px);
}

.stat-item {
	text-align: center;
}

.stat-number {
	font-size: 1.5rem;
	font-weight: 700;
	color: white;
	margin-bottom: 0.5rem;
}

.stat-label {
	font-size: 0.9rem;
	color: rgba(255,255,255,0.8);
	text-transform: uppercase;
	letter-spacing: 1px;
}

.benefit-card {
	transition: transform 0.3s ease;
}

.benefit-card:hover {
	transform: translateY(-4px);
}

.benefit-icon {
	width: 80px;
	height: 80px;
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 2rem;
	margin: 0 auto;
}

.plan-card {
	transition: transform 0.3s ease;
	position: relative;
}

.plan-card:hover {
	transform: translateY(-4px);
}

.featured-plan {
	border: 3px solid #1a5f3f !important;
}

.popular-badge {
	position: absolute;
	top: -12px;
	left: 50%;
	transform: translateX(-50%);
	background: #d4a574;
	color: white;
	padding: 0.5rem 1rem;
	border-radius: 20px;
	font-size: 0.8rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 1px;
}

.plan-price {
	font-size: 2.5rem;
	font-weight: 700;
}

.plan-price .currency {
	font-size: 1.5rem;
}

.plan-price .period {
	font-size: 1rem;
	font-weight: 400;
}

.plan-features li {
	padding: 0.5rem 0;
	border-bottom: 1px solid #f8f9fa;
}

.plan-features li:last-child {
	border-bottom: none;
}

.directory-controls {
	background: white;
	padding: 2rem;
	border-radius: 12px;
	box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.search-box .input-group .form-control {
	border-top-right-radius: 0;
	border-bottom-right-radius: 0;
}

.search-box .input-group .btn {
	border-top-left-radius: 0;
	border-bottom-left-radius: 0;
}

.iframe-placeholder {
	transition: all 0.3s ease;
}

.iframe-placeholder:hover {
	background: #f1f3f4;
	border-color: #1a5f3f;
}

.directory-features .feature-item {
	padding: 1rem;
	background: #f8f9fa;
	border-radius: 8px;
	text-align: center;
	transition: transform 0.3s ease;
}

.directory-features .feature-item:hover {
	transform: translateY(-2px);
	background: white;
	box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.membership-form .form-control {
	border-radius: 8px;
	border: 2px solid #e9ecef;
	transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.membership-form .form-control:focus {
	border-color: #1a5f3f;
	box-shadow: 0 0 0 0.2rem rgba(26, 95, 63, 0.25);
}

.membership-form .form-select {
	border-radius: 8px;
	border: 2px solid #e9ecef;
}

.membership-form .form-select:focus {
	border-color: #1a5f3f;
	box-shadow: 0 0 0 0.2rem rgba(26, 95, 63, 0.25);
}

.application-steps {
	margin-top: 2rem;
}

.step-item {
	display: flex;
	align-items: flex-start;
}

.step-number {
	width: 40px;
	height: 40px;
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	color: white;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: 700;
	margin-right: 1rem;
	flex-shrink: 0;
}

.step-content h5 {
	margin-bottom: 0.5rem;
}

html {
	scroll-behavior: smooth;
}

.join-now-btn {
	transition: all 0.3s ease;
	font-weight: 600;
	cursor: pointer;
}

.join-now-btn:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.join-now-btn:active {
	transform: translateY(0);
}

@media (max-width: 768px) {
	.membership-hero-section {
		padding: 3rem 0;
	}

	.hero-stats {
		flex-direction: column;
		gap: 1rem;
	}

	.plan-card {
		margin-bottom: 2rem;
	}

	.directory-controls .row {
		flex-direction: column;
		gap: 1rem;
	}

	.step-item {
		flex-direction: column;
		text-align: center;
	}

	.step-number {
		margin-right: 0;
		margin-bottom: 1rem;
		align-self: center;
	}
}
</style>

<script>
// Membership form handling
document.addEventListener('DOMContentLoaded', function() {
	const membershipForm = document.getElementById('membershipForm');
	const submitBtn = document.getElementById('membershipSubmitBtn');
	const formStatus = document.getElementById('membershipFormStatus');

	// Form validation and submission
	membershipForm.addEventListener('submit', function(e) {
		e.preventDefault();

		if (!membershipForm.checkValidity()) {
			e.stopPropagation();
			membershipForm.classList.add('was-validated');
			return;
		}

		// Show loading state
		submitBtn.disabled = true;
		submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';

		// Simulate form submission
		setTimeout(function() {
			formStatus.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Thank you for your application! We\'ll review it and contact you within 2-3 business days.</div>';
			membershipForm.reset();
			membershipForm.classList.remove('was-validated');
			submitBtn.disabled = false;
			submitBtn.innerHTML = '<i class="fas fa-user-plus me-2"></i>Submit Application';

			// Scroll to status message
			formStatus.scrollIntoView({ behavior: 'smooth', block: 'center' });
		}, 2000);
	});

	// Directory search functionality (placeholder)
	const memberSearch = document.getElementById('memberSearch');
	const industryFilter = document.getElementById('industryFilter');
	const membershipFilter = document.getElementById('membershipFilter');

	function filterMembers() {
		// Placeholder for directory filtering logic
		console.log('Filtering members:', {
			search: memberSearch.value,
			industry: industryFilter.value,
			membership: membershipFilter.value
		});
	}

	memberSearch.addEventListener('input', filterMembers);
	industryFilter.addEventListener('change', filterMembers);
	membershipFilter.addEventListener('change', filterMembers);

	// Handle Join Now buttons
	const joinNowButtons = document.querySelectorAll('.join-now-btn');
	joinNowButtons.forEach(button => {
		button.addEventListener('click', function(e) {
			e.preventDefault();
			const targetId = this.getAttribute('data-target');
			const targetElement = document.querySelector(targetId);
			if (targetElement) {
				targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
				// Focus the form for accessibility
				const firstFormInput = targetElement.querySelector('input, textarea, select');
				if (firstFormInput) {
					setTimeout(() => firstFormInput.focus(), 500);
				}
			}
		});
	}
);
</script>

<?php
get_footer();
