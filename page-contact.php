<?php
/**
 * Contact Page Template
 *
 * Template Name: Contact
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
				<h1 class="display-4 fw-bold mb-4">Contact Us</h1>
				<p class="lead mb-4">
					Get in touch with the Georgia Muslim Chamber of Commerce. We're here to help you grow your business and connect with our community.
				</p>
				<a href="#contact-form" class="btn btn-light btn-lg">Send a Message</a>
			</div>
			<div class="col-lg-4 text-center">
				<div style="background: rgba(255,255,255,0.1); padding: var(--space-2xl); border-radius: var(--radius-lg);">
					<h3 class="h5">We're Here to Help</h3>
					<p>Reach out anytime</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Main Content -->
<main id="main-content" class="site-main">
	<div class="container-fluid">
		<div class="container">

			<!-- Contact Info & Form -->
			<section class="section">
				<div class="row">
					<div class="col-lg-6 mb-5">
						<h2 class="section-title">Get In Touch</h2>
						<p class="mb-4">
							Have questions about membership, events, or partnership opportunities? We'd love to hear from you.
						</p>

						<div class="row">
							<div class="col-md-6 mb-4">
								<div class="d-flex">
									<div class="me-3">
										<span style="font-size: 2rem;">📍</span>
									</div>
									<div>
										<h3 class="h6 mb-1">Address</h3>
										<p class="mb-0">123 Business Ave<br>Atlanta, GA 30301</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-4">
								<div class="d-flex">
									<div class="me-3">
										<span style="font-size: 2rem;">📞</span>
									</div>
									<div>
										<h3 class="h6 mb-1">Phone</h3>
										<p class="mb-0">(404) 555-1234</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-4">
								<div class="d-flex">
									<div class="me-3">
										<span style="font-size: 2rem;">✉️</span>
									</div>
									<div>
										<h3 class="h6 mb-1">Email</h3>
										<p class="mb-0">info@gmcc.org</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-4">
								<div class="d-flex">
									<div class="me-3">
										<span style="font-size: 2rem;">🕒</span>
									</div>
									<div>
										<h3 class="h6 mb-1">Hours</h3>
										<p class="mb-0">Mon-Fri: 9AM-5PM<br>Sat-Sun: Closed</p>
									</div>
								</div>
							</div>
						</div>

						<!-- Social Links -->
						<div class="mt-4">
							<h3 class="h6 mb-3">Follow Us</h3>
							<div class="d-flex gap-3">
								<a href="#" class="btn btn-outline-primary btn-sm">Facebook</a>
								<a href="#" class="btn btn-outline-primary btn-sm">LinkedIn</a>
								<a href="#" class="btn btn-outline-primary btn-sm">Twitter</a>
							</div>
						</div>
					</div>

					<div class="col-lg-6">
						<div class="card border-0 shadow-lg" id="contact-form">
							<div class="card-header bg-primary text-white">
								<h3 class="h5 mb-0">Send Us a Message</h3>
							</div>
							<div class="card-body p-4">
								<form>
									<div class="row">
										<div class="col-md-6 mb-3">
											<label for="firstName" class="form-label">First Name</label>
											<input type="text" class="form-control" id="firstName" required>
										</div>
										<div class="col-md-6 mb-3">
											<label for="lastName" class="form-label">Last Name</label>
											<input type="text" class="form-control" id="lastName" required>
										</div>
									</div>
									<div class="mb-3">
										<label for="email" class="form-label">Email</label>
										<input type="email" class="form-control" id="email" required>
									</div>
									<div class="mb-3">
										<label for="subject" class="form-label">Subject</label>
										<select class="form-select" id="subject" required>
											<option value="">Choose a topic</option>
											<option value="membership">Membership Inquiry</option>
											<option value="events">Event Information</option>
											<option value="partnership">Partnership Opportunities</option>
											<option value="support">General Support</option>
											<option value="other">Other</option>
										</select>
									</div>
									<div class="mb-3">
										<label for="message" class="form-label">Message</label>
										<textarea class="form-control" id="message" rows="5" required></textarea>
									</div>
									<button type="submit" class="btn btn-primary w-100">Send Message</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Map Section -->
			<section class="section bg-light py-5" style="margin: 0 -15px; padding-left: 15px; padding-right: 15px;">
				<div class="container">
					<h2 class="section-title text-center">Visit Our Office</h2>
					<p class="section-subtitle text-center mb-4">Located in the heart of Atlanta's business district</p>

					<div class="card border-0 shadow-sm">
						<div class="card-body p-0">
							<div style="height: 400px; background: var(--color-gray-200); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-lg);">
								<div class="text-center">
									<span style="font-size: 4rem;">🗺️</span>
									<p class="mt-3 mb-0">Interactive Map Coming Soon</p>
									<small class="text-muted">123 Business Ave, Atlanta, GA 30301</small>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- FAQ Section -->
			<section class="section">
				<h2 class="section-title text-center">Frequently Asked Questions</h2>
				<p class="section-subtitle text-center mb-5">Quick answers to common questions</p>

				<div class="row">
					<div class="col-md-6 mb-4">
						<div class="card border-0 shadow-sm">
							<div class="card-header bg-light">
								<h3 class="h6 mb-0">How do I become a member?</h3>
							</div>
							<div class="card-body">
								<p>Contact us through the form above or call our office. We'll guide you through the membership process and help you choose the right plan.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="card border-0 shadow-sm">
							<div class="card-header bg-light">
								<h3 class="h6 mb-0">What events do you organize?</h3>
							</div>
							<div class="card-body">
								<p>We host networking events, workshops, seminars, and conferences throughout the year. Check our Events page for upcoming opportunities.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="card border-0 shadow-sm">
							<div class="card-header bg-light">
								<h3 class="h6 mb-0">Do you offer business consulting?</h3>
							</div>
							<div class="card-body">
								<p>Yes, Premium and Corporate members receive business consulting sessions. Contact us to learn more about our consulting services.</p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="card border-0 shadow-sm">
							<div class="card-header bg-light">
								<h3 class="h6 mb-0">How can I get involved?</h3>
							</div>
							<div class="card-body">
								<p>There are many ways to get involved - from attending events to volunteering on committees. Contact us to discuss opportunities.</p>
							</div>
						</div>
					</div>
				</div>
			</section>

		</div>
	</div>
</main>

<?php
get_footer();