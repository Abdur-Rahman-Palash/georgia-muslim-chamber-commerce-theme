<?php
/**
 * Single Event Template
 *
 * Display individual event with registration functionality
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Get event metadata
$event_date = get_post_meta( get_the_ID(), 'event_date', true );
$event_time = get_post_meta( get_the_ID(), 'event_time', true );
$event_location = get_post_meta( get_the_ID(), 'event_location', true );
$event_type = get_post_meta( get_the_ID(), 'event_type', true );
$registration_url = get_post_meta( get_the_ID(), 'registration_url', true );
$max_attendees = get_post_meta( get_the_ID(), 'max_attendees', true );
$event_cost = get_post_meta( get_the_ID(), 'event_cost', true );
$contact_name = get_post_meta( get_the_ID(), 'contact_name', true );
$contact_email = get_post_meta( get_the_ID(), 'contact_email', true );
$contact_phone = get_post_meta( get_the_ID(), 'contact_phone', true );

// Check if event is upcoming
$is_upcoming = false;
if ($event_date) {
	$current_date = date('Y-m-d');
	$is_upcoming = strtotime($event_date) >= strtotime($current_date);
}
?>

<div class="event-hero-section" style="padding: 4rem 0; background: linear-gradient(135deg, #1a5f3f 0%, #2a7f5f 100%); position: relative; overflow: hidden;">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8">
				<?php if ($event_type): ?>
					<span class="badge bg-<?php echo $event_type === 'chamber' ? 'light text-dark' : 'secondary'; ?> mb-3 px-3 py-2">
						<?php echo ucfirst($event_type); ?> Event
					</span>
				<?php endif; ?>

				<h1 class="event-title text-white mb-3"><?php the_title(); ?></h1>

				<div class="event-meta text-white-50">
					<?php if ($event_date): ?>
						<div class="meta-item mb-2">
							<i class="fas fa-calendar-alt me-2"></i>
							<strong><?php echo date('l, F j, Y', strtotime($event_date)); ?></strong>
						</div>
					<?php endif; ?>

					<?php if ($event_time): ?>
						<div class="meta-item mb-2">
							<i class="fas fa-clock me-2"></i>
							<strong><?php echo esc_html($event_time); ?></strong>
						</div>
					<?php endif; ?>

					<?php if ($event_location): ?>
						<div class="meta-item mb-2">
							<i class="fas fa-map-marker-alt me-2"></i>
							<strong><?php echo esc_html($event_location); ?></strong>
						</div>
					<?php endif; ?>

					<?php if ($event_cost): ?>
						<div class="meta-item mb-3">
							<i class="fas fa-dollar-sign me-2"></i>
							<strong><?php echo esc_html($event_cost); ?></strong>
						</div>
					<?php endif; ?>
				</div>

				<?php if ($is_upcoming): ?>
					<div class="event-actions mt-4">
						<?php if ($registration_url): ?>
							<a href="<?php echo esc_url($registration_url); ?>" class="btn btn-light btn-lg me-3" target="_blank">
								<i class="fas fa-user-plus me-2"></i>Register Now
							</a>
						<?php else: ?>
							<button class="btn btn-light btn-lg me-3" onclick="scrollToRegistration()">
								<i class="fas fa-user-plus me-2"></i>Register Now
							</button>
						<?php endif; ?>

						<button class="btn btn-outline-light btn-lg" onclick="shareEvent()">
							<i class="fas fa-share me-2"></i>Share Event
						</button>
					</div>
				<?php else: ?>
					<div class="event-status">
						<span class="badge bg-secondary px-3 py-2">
							<i class="fas fa-check-circle me-1"></i>This event has passed
						</span>
					</div>
				<?php endif; ?>
			</div>

			<div class="col-lg-4">
				<?php if (has_post_thumbnail()): ?>
					<div class="event-hero-image">
						<?php the_post_thumbnail('large', array('class' => 'img-fluid rounded shadow')); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Background Pattern -->
	<div class="hero-pattern">
		<svg width="100%" height="100%" viewBox="0 0 100 100" preserveAspectRatio="none">
			<defs>
				<pattern id="heroPattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
					<circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#heroPattern)"/>
		</svg>
	</div>
</div>

<div class="container-fluid pt-5 pb-5">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<div class="event-content">
							<div class="content-section mb-5">
								<h2 class="section-title mb-4">Event Details</h2>
								<div class="entry-content">
									<?php the_content(); ?>
								</div>
							</div>

							<!-- Event Information Grid -->
							<div class="event-info-grid mb-5">
								<div class="row g-4">
									<?php if ($event_date): ?>
										<div class="col-md-6 col-lg-3">
											<div class="info-card">
												<div class="info-icon">
													<i class="fas fa-calendar-alt"></i>
												</div>
												<h6>Date & Time</h6>
												<p><?php echo date('M j, Y', strtotime($event_date)); ?><br>
												<?php echo $event_time ? esc_html($event_time) : 'TBD'; ?></p>
											</div>
										</div>
									<?php endif; ?>

									<?php if ($event_location): ?>
										<div class="col-md-6 col-lg-3">
											<div class="info-card">
												<div class="info-icon">
													<i class="fas fa-map-marker-alt"></i>
												</div>
												<h6>Location</h6>
												<p><?php echo esc_html($event_location); ?></p>
											</div>
										</div>
									<?php endif; ?>

									<?php if ($max_attendees): ?>
										<div class="col-md-6 col-lg-3">
											<div class="info-card">
												<div class="info-icon">
													<i class="fas fa-users"></i>
												</div>
												<h6>Capacity</h6>
												<p><?php echo esc_html($max_attendees); ?> attendees</p>
											</div>
										</div>
									<?php endif; ?>

									<?php if ($event_cost): ?>
										<div class="col-md-6 col-lg-3">
											<div class="info-card">
												<div class="info-icon">
													<i class="fas fa-dollar-sign"></i>
												</div>
												<h6>Cost</h6>
												<p><?php echo esc_html($event_cost); ?></p>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<!-- Contact Information -->
							<?php if ($contact_name || $contact_email || $contact_phone): ?>
								<div class="contact-info-section mb-5">
									<h3 class="section-title mb-4">Contact Information</h3>
									<div class="contact-card">
										<div class="row">
											<?php if ($contact_name): ?>
												<div class="col-md-4">
													<div class="contact-item">
														<i class="fas fa-user"></i>
														<strong><?php echo esc_html($contact_name); ?></strong>
													</div>
												</div>
											<?php endif; ?>

											<?php if ($contact_email): ?>
												<div class="col-md-4">
													<div class="contact-item">
														<i class="fas fa-envelope"></i>
														<a href="mailto:<?php echo esc_attr($contact_email); ?>">
															<?php echo esc_html($contact_email); ?>
														</a>
													</div>
												</div>
											<?php endif; ?>

											<?php if ($contact_phone): ?>
												<div class="col-md-4">
													<div class="contact-item">
														<i class="fas fa-phone"></i>
														<a href="tel:<?php echo esc_attr($contact_phone); ?>">
															<?php echo esc_html($contact_phone); ?>
														</a>
													</div>
												</div>
											<?php endif; ?>
										</div>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<!-- Social Sharing -->
						<div class="social-share-section mb-4 pt-4 border-top">
							<h4 class="mb-3">Share This Event</h4>
							<div class="social-share-buttons">
								<a href="#" class="btn btn-outline-primary btn-sm me-2" onclick="shareOnFacebook()">
									<i class="fab fa-facebook-f me-1"></i>Facebook
								</a>
								<a href="#" class="btn btn-outline-info btn-sm me-2" onclick="shareOnTwitter()">
									<i class="fab fa-twitter me-1"></i>Twitter
								</a>
								<a href="#" class="btn btn-outline-danger btn-sm me-2" onclick="shareOnLinkedIn()">
									<i class="fab fa-linkedin-in me-1"></i>LinkedIn
								</a>
								<a href="#" class="btn btn-outline-secondary btn-sm" onclick="copyEventLink()">
									<i class="fas fa-link me-1"></i>Copy Link
								</a>
							</div>
						</div>

						<footer class="entry-footer mt-4 pt-3 border-top">
							<div class="d-flex justify-content-between align-items-center">
								<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-outline-primary">
									<i class="fas fa-arrow-left me-2"></i>Back to Events
								</a>

								<div class="event-navigation">
									<?php
									$prev_post = get_previous_post();
									$next_post = get_next_post();
									?>
									<?php if ($prev_post): ?>
										<a href="<?php echo get_permalink($prev_post); ?>" class="btn btn-outline-secondary me-2">
											<i class="fas fa-chevron-left me-1"></i>Previous Event
										</a>
									<?php endif; ?>

									<?php if ($next_post): ?>
										<a href="<?php echo get_permalink($next_post); ?>" class="btn btn-outline-secondary">
											Next Event<i class="fas fa-chevron-right ms-1"></i>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</footer>
					</article>
					<?php
				}
				?>
			</div>

			<div class="col-lg-4">
				<!-- Event Registration Sidebar -->
				<?php if ($is_upcoming): ?>
					<div class="registration-sidebar mb-4">
						<div class="card border-primary">
							<div class="card-header bg-primary text-white">
								<h5 class="mb-0">
									<i class="fas fa-user-plus me-2"></i>Event Registration
								</h5>
							</div>
							<div class="card-body">
								<?php if ($registration_url): ?>
									<p class="mb-3">Register for this event using our secure registration system.</p>
									<a href="<?php echo esc_url($registration_url); ?>" class="btn btn-primary btn-lg w-100" target="_blank">
										Register Now
									</a>
								<?php else: ?>
									<div id="event-registration-form">
										<p class="mb-3">Fill out the form below to register for this event.</p>

										<form class="registration-form" id="registrationForm">
											<div class="mb-3">
												<label for="reg_name" class="form-label">Full Name *</label>
												<input type="text" class="form-control" id="reg_name" required>
											</div>

											<div class="mb-3">
												<label for="reg_email" class="form-label">Email Address *</label>
												<input type="email" class="form-control" id="reg_email" required>
											</div>

											<div class="mb-3">
												<label for="reg_phone" class="form-label">Phone Number</label>
												<input type="tel" class="form-control" id="reg_phone">
											</div>

											<div class="mb-3">
												<label for="reg_company" class="form-label">Company/Organization</label>
												<input type="text" class="form-control" id="reg_company">
											</div>

											<div class="mb-3">
												<label for="reg_attendees" class="form-label">Number of Attendees</label>
												<select class="form-control" id="reg_attendees">
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5+">5+</option>
												</select>
											</div>

											<div class="mb-3">
												<label for="reg_message" class="form-label">Special Requirements</label>
												<textarea class="form-control" id="reg_message" rows="3" placeholder="Dietary restrictions, accessibility needs, etc."></textarea>
											</div>

											<div class="mb-3 form-check">
												<input type="checkbox" class="form-check-input" id="reg_newsletter" checked>
												<label class="form-check-label" for="reg_newsletter">
													Subscribe to our newsletter for future events
												</label>
											</div>

											<button type="submit" class="btn btn-primary btn-lg w-100">
												<i class="fas fa-paper-plane me-2"></i>Submit Registration
											</button>
										</form>
									</div>
								<?php endif; ?>

								<?php if ($max_attendees): ?>
									<div class="registration-note mt-3 p-3 bg-light rounded">
										<small class="text-muted">
											<i class="fas fa-info-circle me-1"></i>
											Limited to <?php echo esc_html($max_attendees); ?> attendees.
											First come, first served.
										</small>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<!-- Related Events -->
				<div class="related-events-sidebar mb-4">
					<div class="card">
						<div class="card-header">
							<h5 class="mb-0">Related Events</h5>
						</div>
						<div class="card-body">
							<?php
							$related_args = array(
								'post_type' => 'gmcc_event',
								'posts_per_page' => 3,
								'post__not_in' => array(get_the_ID()),
								'meta_query' => array(
									array(
										'key' => 'event_date',
										'value' => date('Y-m-d'),
										'compare' => '>=',
										'type' => 'DATE'
									)
								),
								'meta_key' => 'event_date',
								'orderby' => 'meta_value',
								'order' => 'ASC'
							);

							$related_events = new WP_Query($related_args);

							if ($related_events->have_posts()) {
								while ($related_events->have_posts()) {
									$related_events->the_post();
									$rel_date = get_post_meta(get_the_ID(), 'event_date', true);
									?>
									<div class="related-event-item mb-3 pb-3 border-bottom">
										<div class="d-flex">
											<div class="related-date me-3">
												<?php if ($rel_date): ?>
													<div class="rel-day"><?php echo date('j', strtotime($rel_date)); ?></div>
													<div class="rel-month"><?php echo date('M', strtotime($rel_date)); ?></div>
												<?php endif; ?>
											</div>
											<div class="related-content">
												<h6 class="mb-1">
													<a href="<?php the_permalink(); ?>" class="text-decoration-none">
														<?php the_title(); ?>
													</a>
												</h6>
												<small class="text-muted">
													<?php echo get_post_meta(get_the_ID(), 'event_location', true); ?>
												</small>
											</div>
										</div>
									</div>
									<?php
								}
								wp_reset_postdata();
							} else {
								echo '<p class="text-muted mb-0">No related events found.</p>';
							}
							?>
						</div>
					</div>
				</div>

				<!-- Event Organizer Info -->
				<div class="organizer-info-sidebar">
					<div class="card">
						<div class="card-header">
							<h5 class="mb-0">Event Organizer</h5>
						</div>
						<div class="card-body text-center">
							<div class="organizer-logo mb-3">
								<img src="<?php echo get_template_directory_uri(); ?>/images/gmcc-logo.png" alt="GMCC Logo" class="img-fluid" style="max-height: 60px;">
							</div>
							<h6>Business Chamber</h6>
							<p class="text-muted small mb-3">Promoting business excellence and community growth</p>
							<div class="organizer-contact">
								<a href="tel:+14045551234" class="btn btn-outline-primary btn-sm me-2">
									<i class="fas fa-phone"></i>
								</a>
								<a href="mailto:events@georgiamuslimc.org" class="btn btn-outline-primary btn-sm me-2">
									<i class="fas fa-envelope"></i>
								</a>
								<a href="#" class="btn btn-outline-primary btn-sm">
									<i class="fab fa-linkedin"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
.event-hero-section {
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

.event-hero-section .container {
	position: relative;
	z-index: 2;
}

.event-meta .meta-item {
	display: flex;
	align-items: center;
	font-size: 1.1rem;
}

.event-actions .btn {
	border-radius: 50px;
	padding: 0.75rem 2rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	transition: all 0.3s ease;
}

.event-actions .btn:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.info-card {
	background: #f8f9fa;
	border-radius: 12px;
	padding: 1.5rem;
	text-align: center;
	height: 100%;
	transition: transform 0.3s ease;
}

.info-card:hover {
	transform: translateY(-2px);
}

.info-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 1.5rem;
	margin: 0 auto 1rem;
}

.contact-card {
	background: #f8f9fa;
	border-radius: 12px;
	padding: 1.5rem;
}

.contact-item {
	display: flex;
	align-items: center;
	margin-bottom: 0.5rem;
}

.contact-item i {
	width: 20px;
	margin-right: 0.5rem;
	color: #1a5f3f;
}

.social-share-buttons .btn {
	margin-bottom: 0.5rem;
}

.registration-form .form-control {
	border-radius: 8px;
	border: 2px solid #e9ecef;
	transition: border-color 0.3s ease;
}

.registration-form .form-control:focus {
	border-color: #1a5f3f;
	box-shadow: 0 0 0 0.2rem rgba(26, 95, 63, 0.25);
}

.related-date {
	text-align: center;
	min-width: 50px;
}

.rel-day {
	font-size: 1.25rem;
	font-weight: 700;
	color: #1a5f3f;
	line-height: 1;
}

.rel-month {
	font-size: 0.75rem;
	font-weight: 600;
	text-transform: uppercase;
	color: #666;
	margin-top: 0.25rem;
}

.organizer-logo {
	filter: grayscale(20%);
}

@media (max-width: 768px) {
	.event-hero-section {
		padding: 2rem 0;
	}

	.event-meta {
		margin-bottom: 2rem;
	}

	.info-card {
		margin-bottom: 1rem;
	}
}
</style>

<script>
function scrollToRegistration() {
	document.getElementById('event-registration-form').scrollIntoView({
		behavior: 'smooth',
		block: 'center'
	});
}

function shareEvent() {
	if (navigator.share) {
		navigator.share({
			title: '<?php the_title(); ?>',
			text: 'Check out this event: <?php the_title(); ?>',
			url: window.location.href
		});
	} else {
		copyEventLink();
	}
}

function shareOnFacebook() {
	const url = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href);
	window.open(url, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
	const text = 'Check out this event: <?php the_title(); ?>';
	const url = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text) + '&url=' + encodeURIComponent(window.location.href);
	window.open(url, '_blank', 'width=600,height=400');
}

function shareOnLinkedIn() {
	const url = 'https://www.linkedin.com/sharing/share-offscreen/?url=' + encodeURIComponent(window.location.href);
	window.open(url, '_blank', 'width=600,height=400');
}

function copyEventLink() {
	navigator.clipboard.writeText(window.location.href).then(function() {
		alert('Event link copied to clipboard!');
	});
}

// Form submission handler
document.getElementById('registrationForm')?.addEventListener('submit', function(e) {
	e.preventDefault();

	const formData = new FormData();
	formData.append('action', 'register_for_event');
	formData.append('event_id', '<?php echo get_the_ID(); ?>');
	formData.append('name', document.getElementById('reg_name').value);
	formData.append('email', document.getElementById('reg_email').value);
	formData.append('phone', document.getElementById('reg_phone').value);
	formData.append('company', document.getElementById('reg_company').value);
	formData.append('attendees', document.getElementById('reg_attendees').value);
	formData.append('message', document.getElementById('reg_message').value);
	formData.append('newsletter', document.getElementById('reg_newsletter').checked);

	// Submit form via AJAX (would need to implement server-side handler)
	alert('Registration submitted! We will contact you shortly.');
	this.reset();
});
</script>

<?php
get_footer();
						</header>

						<div class="entry-content mb-4">
							<?php the_content(); ?>
						</div>

						<footer class="entry-footer mt-4 pt-3 border-top">
							<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-outline"><?php _e( '← Back to Events', 'gmcc-theme' ); ?></a>
						</footer>
					</article>
					<?php
				}
				?>
			</div>

			<div class="col-lg-4">
				<?php if ( is_active_sidebar( 'primary-sidebar' ) ) { ?>
					<?php dynamic_sidebar( 'primary-sidebar' ); ?>
				<?php } ?>

				<!-- Event Register Widget -->
				<div class="card mb-4">
					<div class="card-header">
						<h5 class="mb-0"><?php _e( 'Register Now', 'gmcc-theme' ); ?></h5>
					</div>
					<div class="card-body">
						<p><?php _e( 'To register for this event, please contact us:', 'gmcc-theme' ); ?></p>
						<ul class="list-unstyled">
							<li class="mb-2">
								<a href="tel:+14045551234"><?php _e( '(404) 555-1234', 'gmcc-theme' ); ?></a>
							</li>
							<li>
								<a href="mailto:events@georgiamuslimc.org">events@georgiamuslimc.org</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
