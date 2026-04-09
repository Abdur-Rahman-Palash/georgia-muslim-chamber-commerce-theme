<?php
/**
 * Contact Page Template
 *
 * Template Name: Contact
 *
 * @package DEMO_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero Section -->
<section class="contact-hero-section" style="background: linear-gradient(135deg, #1a5f3f 0%, #2a7f5f 100%); color: white; padding: 5rem 0; position: relative; overflow: hidden;">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8">
				<h1 class="display-4 fw-bold mb-4" style="color: white;">Contact Us</h1>
				<p class="lead mb-4">
					Get in touch with the XYZ Organization. We're here to help you grow your business and connect with our community.
				</p>
				<div class="hero-actions">
					<a href="#contact-form" class="btn btn-light btn-lg me-3">
						<i class="fas fa-envelope me-2"></i>Send a Message
					</a>
					<a href="tel:+14045551234" class="btn btn-outline-light btn-lg">
						<i class="fas fa-phone me-2"></i>Call Now
					</a>
				</div>
			</div>
			<div class="col-lg-4 text-center">
				<div class="hero-stats">
					<div class="stat-item">
						<div class="stat-number">24/7</div>
						<div class="stat-label">Support</div>
					</div>
					<div class="stat-item">
						<div class="stat-number">&lt;1hr</div>
						<div class="stat-label">Response</div>
					</div>
					<div class="stat-item">
						<div class="stat-number">100%</div>
						<div class="stat-label">Satisfaction</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Background Pattern -->
	<div class="hero-pattern">
		<svg width="100%" height="100%" viewBox="0 0 100 100" preserveAspectRatio="none">
			<defs>
				<pattern id="contactPattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
					<circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#contactPattern)"/>
		</svg>
	</div>
</section>

<!-- Main Content -->
<main id="main-content" class="site-main">
	<div class="container-fluid">
		<div class="container">

			<!-- Contact Info & Form -->
			<section class="contact-section section">
				<div class="row">
					<div class="col-lg-5 mb-5">
						<div class="contact-info-section">
							<h2 class="section-title mb-4">Get In Touch</h2>
							<p class="lead mb-4">
								Have questions about membership, events, or partnership opportunities? We'd love to hear from you.
							</p>

							<div class="contact-methods">
								<div class="contact-method-item mb-4">
									<div class="method-icon">
										<i class="fas fa-map-marker-alt"></i>
									</div>
									<div class="method-content">
										<h3 class="h6 mb-1">Visit Our Office</h3>
										<p class="mb-0">123 Business Avenue<br>City Center<br>Country</p>
										<a href="#" class="btn btn-outline-primary btn-sm mt-2">
											<i class="fas fa-directions me-1"></i>Get Directions
										</a>
									</div>
								</div>

								<div class="contact-method-item mb-4">
									<div class="method-icon">
										<i class="fas fa-phone"></i>
									</div>
									<div class="method-content">
										<h3 class="h6 mb-1">Call Us</h3>
										<p class="mb-1">Main Office: <a href="tel:+14045551234">(404) 555-1234</a></p>
										<p class="mb-0">Events: <a href="tel:+14045555678">(404) 555-5678</a></p>
									</div>
								</div>

								<div class="contact-method-item mb-4">
									<div class="method-icon">
										<i class="fas fa-envelope"></i>
									</div>
									<div class="method-content">
										<h3 class="h6 mb-1">Email Us</h3>
										<p class="mb-1">General: <a href="mailto:info@demo123.com">info@demo123.com</a></p>
										<p class="mb-1">Events: <a href="mailto:events@demo123.com">events@demo123.com</a></p>
										<p class="mb-0">Membership: <a href="mailto:membership@demo123.com">membership@demo123.com</a></p>
									</div>
								</div>

								<div class="contact-method-item mb-4">
									<div class="method-icon">
										<i class="fas fa-clock"></i>
									</div>
									<div class="method-content">
										<h3 class="h6 mb-1">Business Hours</h3>
										<p class="mb-1"><strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM EST</p>
										<p class="mb-0"><strong>Saturday - Sunday:</strong> Closed</p>
									</div>
								</div>
							</div>

							<!-- Social Links -->
							<div class="social-links-section mt-4">
								<h3 class="h6 mb-3">Follow Us</h3>
								<div class="social-links">
									<a href="#" class="social-link linkedin" aria-label="LinkedIn">
										<i class="fab fa-linkedin-in"></i>
									</a>
									<a href="#" class="social-link facebook" aria-label="Facebook">
										<i class="fab fa-facebook-f"></i>
									</a>
									<a href="#" class="social-link twitter" aria-label="Twitter">
										<i class="fab fa-twitter"></i>
									</a>
									<a href="#" class="social-link instagram" aria-label="Instagram">
										<i class="fab fa-instagram"></i>
									</a>
								</div>
							</div>
						</div>
					</div>

					<div class="col-lg-7">
						<div class="contact-forms-section">
							<!-- Main Contact Form -->
							<div class="contact-form-card card border-0 shadow-lg mb-4" id="contact-form">
								<div class="card-header bg-primary text-white">
									<h3 class="h5 mb-0">
										<i class="fas fa-envelope me-2"></i>Send Us a Message
									</h3>
								</div>
								<div class="card-body p-4">
									<form id="contactForm" class="contact-form" novalidate>
										<div class="row">
											<div class="col-md-6 mb-3">
												<label for="firstName" class="form-label">First Name *</label>
												<input type="text" class="form-control" id="firstName" name="firstName" required>
												<div class="invalid-feedback">Please provide your first name.</div>
											</div>
											<div class="col-md-6 mb-3">
												<label for="lastName" class="form-label">Last Name *</label>
												<input type="text" class="form-control" id="lastName" name="lastName" required>
												<div class="invalid-feedback">Please provide your last name.</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-6 mb-3">
												<label for="email" class="form-label">Email Address *</label>
												<input type="email" class="form-control" id="email" name="email" required>
												<div class="invalid-feedback">Please provide a valid email address.</div>
											</div>
											<div class="col-md-6 mb-3">
												<label for="phone" class="form-label">Phone Number</label>
												<input type="tel" class="form-control" id="phone" name="phone">
											</div>
										</div>

										<div class="mb-3">
											<label for="company" class="form-label">Company/Organization</label>
											<input type="text" class="form-control" id="company" name="company">
										</div>

										<div class="mb-3">
											<label for="subject" class="form-label">Subject *</label>
											<select class="form-select" id="subject" name="subject" required>
												<option value="">Choose a topic</option>
												<option value="membership">Membership Inquiry</option>
												<option value="events">Event Information</option>
												<option value="partnership">Partnership Opportunities</option>
												<option value="consulting">Business Consulting</option>
												<option value="volunteer">Volunteer Opportunities</option>
												<option value="media">Media Inquiry</option>
												<option value="support">General Support</option>
												<option value="other">Other</option>
											</select>
											<div class="invalid-feedback">Please select a subject.</div>
										</div>

										<div class="mb-3">
											<label for="message" class="form-label">Message *</label>
											<textarea class="form-control" id="message" name="message" rows="5" required
												placeholder="Tell us how we can help you..."></textarea>
											<div class="invalid-feedback">Please provide a message.</div>
										</div>

										<div class="mb-3">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" checked>
												<label class="form-check-label" for="newsletter">
													Subscribe to our newsletter for updates on events, business opportunities, and chamber news.
												</label>
											</div>
										</div>

										<div class="mb-3">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" id="privacy" name="privacy" required>
												<label class="form-check-label" for="privacy">
													I agree to the <a href="#" target="_blank">Privacy Policy</a> and <a href="#" target="_blank">Terms of Service</a>. *
												</label>
												<div class="invalid-feedback">You must agree to the privacy policy and terms.</div>
											</div>
										</div>

										<div class="form-actions">
											<button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">
												<i class="fas fa-paper-plane me-2"></i>Send Message
											</button>
											<div class="form-status mt-3" id="formStatus"></div>
										</div>
									</form>
								</div>
							</div>

							<!-- Quick Contact Options -->
							<div class="quick-contact-options">
								<div class="row g-3">
									<div class="col-md-6">
										<div class="quick-contact-card card h-100 border-0 shadow-sm">
											<div class="card-body text-center">
												<div class="quick-icon mb-3">
													<i class="fas fa-user-plus"></i>
												</div>
												<h4 class="h6 mb-2">Become a Member</h4>
												<p class="text-muted small mb-3">Join our growing business community</p>
												<a href="#" class="btn btn-outline-primary btn-sm">Learn More</a>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="quick-contact-card card h-100 border-0 shadow-sm">
											<div class="card-body text-center">
												<div class="quick-icon mb-3">
													<i class="fas fa-calendar-alt"></i>
												</div>
												<h4 class="h6 mb-2">Host an Event</h4>
												<p class="text-muted small mb-3">Partner with us for your next event</p>
												<a href="#" class="btn btn-outline-primary btn-sm">Contact Us</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Map Section -->
			<section class="map-section section bg-light py-5">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-lg-6">
							<h2 class="section-title">Visit Our Office</h2>
							<p class="section-subtitle mb-4">
								Located in a convenient business district, our office is easily accessible by car or public transportation.
							</p>

							<div class="office-features">
								<div class="feature-item mb-3">
									<i class="fas fa-parking me-2 text-primary"></i>
									<span>Free parking available</span>
								</div>
								<div class="feature-item mb-3">
									<i class="fas fa-subway me-2 text-primary"></i>
									<span>Close to public transit</span>
								</div>
								<div class="feature-item mb-3">
									<i class="fas fa-wheelchair me-2 text-primary"></i>
									<span>Wheelchair accessible</span>
								</div>
								<div class="feature-item">
									<i class="fas fa-coffee me-2 text-primary"></i>
									<span>Complimentary refreshments</span>
								</div>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="map-container card border-0 shadow-sm">
								<div class="card-body p-0">
									<div class="map-placeholder" style="height: 400px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); display: flex; align-items: center; justify-content: center; border-radius: 8px;">
										<div class="text-center">
											<i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
											<h4 class="h6 mb-2">Interactive Map</h4>
											<p class="text-muted mb-3">Find us at 123 Business Avenue, City Center</p>
											<a href="https://maps.google.com" target="_blank" class="btn btn-primary">
												<i class="fas fa-external-link-alt me-2"></i>Open in Google Maps
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- FAQ Section -->
			<section class="faq-section section">
				<div class="text-center mb-5">
					<h2 class="section-title">Frequently Asked Questions</h2>
					<p class="section-subtitle">Quick answers to common questions about our chamber</p>
				</div>

				<div class="row">
					<div class="col-md-6 mb-4">
						<div class="faq-card card border-0 shadow-sm">
							<div class="card-header bg-light border-0">
								<h3 class="h6 mb-0">
									<i class="fas fa-question-circle text-primary me-2"></i>
									How do I become a member?
								</h3>
							</div>
							<div class="card-body">
								<p>Membership is open to all businesses committed to our community's values. Contact us through the form above or call our office. We'll guide you through the membership process and help you choose the right plan for your business needs.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="faq-card card border-0 shadow-sm">
							<div class="card-header bg-light border-0">
								<h3 class="h6 mb-0">
									<i class="fas fa-question-circle text-primary me-2"></i>
									What events do you organize?
								</h3>
							</div>
							<div class="card-body">
								<p>We host a variety of events including networking mixers, business workshops, leadership seminars, community service projects, and annual conferences. Check our Events page for upcoming opportunities and registration details.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="faq-card card border-0 shadow-sm">
							<div class="card-header bg-light border-0">
								<h3 class="h6 mb-0">
									<i class="fas fa-question-circle text-primary me-2"></i>
									Do you offer business consulting?
								</h3>
							</div>
							<div class="card-body">
								<p>Yes, Premium and Corporate members receive complimentary business consulting sessions. Our consultants provide guidance on marketing, operations, finance, and growth strategies. Contact us to learn more about our consulting services.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="faq-card card border-0 shadow-sm">
							<div class="card-header bg-light border-0">
								<h3 class="h6 mb-0">
									<i class="fas fa-question-circle text-primary me-2"></i>
									How can I get involved?
								</h3>
							</div>
							<div class="card-body">
								<p>There are many ways to get involved - from attending events and serving on committees to volunteering for community projects. We welcome participation from all members. Contact us to discuss opportunities that match your interests and expertise.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="text-center mt-4">
					<p class="mb-0">Still have questions? <a href="#contact-form" class="text-primary">Send us a message</a> and we'll get back to you promptly.</p>
				</div>
			</section>

		</div>
	</div>
</main>

<style>
.contact-hero-section {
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

.contact-hero-section .container {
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

.contact-method-item {
	display: flex;
	align-items: flex-start;
	padding: 1.5rem;
	background: #f8f9fa;
	border-radius: 12px;
	margin-bottom: 1rem;
	transition: transform 0.3s ease;
}

.contact-method-item:hover {
	transform: translateY(-2px);
}

.method-icon {
	width: 50px;
	height: 50px;
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 1.25rem;
	flex-shrink: 0;
	margin-right: 1rem;
}

.method-content h3 {
	margin-bottom: 0.5rem;
}

.social-links {
	display: flex;
	gap: 1rem;
}

.social-link {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	text-decoration: none;
	transition: all 0.3s ease;
	font-size: 1.1rem;
}

.social-link.linkedin { background: #0077b5; color: white; }
.social-link.facebook { background: #1877f2; color: white; }
.social-link.twitter { background: #1da1f2; color: white; }
.social-link.instagram { background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: white; }

.social-link:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.contact-form .form-control {
	border-radius: 8px;
	border: 2px solid #e9ecef;
	transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.contact-form .form-control:focus {
	border-color: #1a5f3f;
	box-shadow: 0 0 0 0.2rem rgba(26, 95, 63, 0.25);
}

.contact-form .form-select {
	border-radius: 8px;
	border: 2px solid #e9ecef;
}

.contact-form .form-select:focus {
	border-color: #1a5f3f;
	box-shadow: 0 0 0 0.2rem rgba(26, 95, 63, 0.25);
}

.quick-contact-card {
	transition: transform 0.3s ease;
}

.quick-contact-card:hover {
	transform: translateY(-4px);
}

.quick-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 1.5rem;
	margin: 0 auto;
}

.office-features .feature-item {
	display: flex;
	align-items: center;
	font-size: 0.95rem;
}

.faq-card {
	transition: transform 0.3s ease;
}

.faq-card:hover {
	transform: translateY(-2px);
}

@media (max-width: 768px) {
	.contact-hero-section {
		padding: 3rem 0;
	}

	.hero-stats {
		flex-direction: column;
		gap: 1rem;
	}

	.contact-method-item {
		flex-direction: column;
		text-align: center;
	}

	.method-icon {
		margin-right: 0;
		margin-bottom: 1rem;
		align-self: center;
	}
}
</style>

<script>
// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
	const contactForm = document.getElementById('contactForm');
	const submitBtn = document.getElementById('submitBtn');
	const formStatus = document.getElementById('formStatus');

	// Form validation
	contactForm.addEventListener('submit', function(e) {
		e.preventDefault();

		if (!contactForm.checkValidity()) {
			e.stopPropagation();
			contactForm.classList.add('was-validated');
			return;
		}

		// Show loading state
		submitBtn.disabled = true;
		submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

		// Simulate form submission (replace with actual AJAX call)
		setTimeout(function() {
			formStatus.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Thank you! Your message has been sent successfully. We\'ll get back to you within 24 hours.</div>';
			contactForm.reset();
			contactForm.classList.remove('was-validated');
			submitBtn.disabled = false;
			submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';

			// Scroll to status message
			formStatus.scrollIntoView({ behavior: 'smooth', block: 'center' });
		}, 2000);
	});

	// Real-time validation feedback
	const inputs = contactForm.querySelectorAll('input, select, textarea');
	inputs.forEach(input => {
		input.addEventListener('blur', function() {
			if (this.checkValidity()) {
				this.classList.remove('is-invalid');
				this.classList.add('is-valid');
			} else {
				this.classList.remove('is-valid');
				this.classList.add('is-invalid');
			}
		});
	});
});
</script>

<?php
get_footer();
