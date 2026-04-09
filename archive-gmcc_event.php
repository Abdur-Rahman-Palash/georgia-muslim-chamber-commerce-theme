<?php
/**
 * Archive Events Template
 *
 * Display list of events with calendar functionality and registration
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Get current date for filtering
$current_date = date('Y-m-d');

// Check if we're filtering by event type
$event_filter = isset($_GET['event_filter']) ? sanitize_text_field($_GET['event_filter']) : 'upcoming';

// Set up query args based on filter
$query_args = array(
	'post_type' => 'gmcc_event',
	'posts_per_page' => 12,
	'meta_key' => 'event_date',
	'orderby' => 'meta_value',
	'order' => 'ASC'
);

// Filter by upcoming or past events
if ($event_filter === 'upcoming') {
	$query_args['meta_query'] = array(
		array(
			'key' => 'event_date',
			'value' => $current_date,
			'compare' => '>=',
			'type' => 'DATE'
		)
	);
} elseif ($event_filter === 'past') {
	$query_args['meta_query'] = array(
		array(
			'key' => 'event_date',
			'value' => $current_date,
			'compare' => '<',
			'type' => 'DATE'
		)
	);
	$query_args['order'] = 'DESC'; // Show most recent past events first
}

$query = new WP_Query($query_args);
?>

<div class="hero-section" style="padding: 3rem 0; min-height: auto; background: linear-gradient(135deg, #1a5f3f 0%, #2a7f5f 100%);">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8">
				<h1 class="mb-3 text-white"><?php post_type_archive_title(); ?></h1>
				<p class="lead text-white-50 mb-0">Stay connected with our community events and networking opportunities</p>
			</div>
			<div class="col-lg-4 text-lg-end">
				<div class="event-stats">
					<div class="stat-item">
						<span class="stat-number"><?php echo $query->found_posts; ?></span>
						<span class="stat-label">Events</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid pt-5 pb-5">
	<div class="container">
		<!-- Event Filters -->
		<div class="event-filters mb-4">
			<div class="row align-items-center">
				<div class="col-md-8">
					<div class="btn-group" role="group" aria-label="Event filters">
						<a href="<?php echo esc_url(add_query_arg('event_filter', 'upcoming')); ?>"
						   class="btn <?php echo $event_filter === 'upcoming' ? 'btn-primary' : 'btn-outline-primary'; ?>">
							Upcoming Events
						</a>
						<a href="<?php echo esc_url(add_query_arg('event_filter', 'past')); ?>"
						   class="btn <?php echo $event_filter === 'past' ? 'btn-primary' : 'btn-outline-primary'; ?>">
							Past Events
						</a>
						<a href="<?php echo esc_url(remove_query_arg('event_filter')); ?>"
						   class="btn <?php echo $event_filter === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
							All Events
						</a>
					</div>
				</div>
				<div class="col-md-4 text-md-end">
					<div class="search-box">
						<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
							<div class="input-group">
								<input type="search" class="form-control" placeholder="Search events..." value="<?php echo get_search_query(); ?>" name="s">
								<input type="hidden" name="post_type" value="gmcc_event">
								<button class="btn btn-outline-secondary" type="submit">
									<i class="fas fa-search"></i>
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<?php
		if ( $query->have_posts() ) {
			?>
			<div class="row">
				<div class="col-lg-8">
					<div class="events-grid">
						<?php
						while ( $query->have_posts() ) {
							$query->the_post();

							// Get event metadata
							$event_date = get_post_meta( get_the_ID(), 'event_date', true );
							$event_time = get_post_meta( get_the_ID(), 'event_time', true );
							$event_location = get_post_meta( get_the_ID(), 'event_location', true );
							$event_type = get_post_meta( get_the_ID(), 'event_type', true );
							$registration_url = get_post_meta( get_the_ID(), 'registration_url', true );
							$max_attendees = get_post_meta( get_the_ID(), 'max_attendees', true );

							// Format date
							$formatted_date = '';
							if ($event_date) {
								$date_obj = new DateTime($event_date);
								$formatted_date = $date_obj->format('M j, Y');
								$day_name = $date_obj->format('l');
							}
							?>
							<div class="event-card card mb-4 shadow-sm hover-lift">
								<div class="card-body">
									<div class="row">
										<div class="col-md-3">
											<div class="event-date-badge">
												<?php if ($event_date): ?>
													<div class="date-day"><?php echo $date_obj->format('j'); ?></div>
													<div class="date-month"><?php echo $date_obj->format('M'); ?></div>
													<div class="date-year"><?php echo $date_obj->format('Y'); ?></div>
												<?php endif; ?>
											</div>
											<?php if ($event_time): ?>
												<div class="event-time mt-2">
													<i class="fas fa-clock text-muted me-1"></i>
													<small class="text-muted"><?php echo esc_html($event_time); ?></small>
												</div>
											<?php endif; ?>
										</div>
										<div class="col-md-6">
											<?php if ($event_type): ?>
												<span class="badge bg-<?php echo $event_type === 'chamber' ? 'primary' : 'secondary'; ?> mb-2">
													<?php echo ucfirst($event_type); ?> Event
												</span>
											<?php endif; ?>

											<h3 class="event-title h5 mb-2">
												<a href="<?php the_permalink(); ?>" class="text-decoration-none">
													<?php the_title(); ?>
												</a>
											</h3>

											<?php if ($event_location): ?>
												<div class="event-location mb-2">
													<i class="fas fa-map-marker-alt text-muted me-1"></i>
													<small class="text-muted"><?php echo esc_html($event_location); ?></small>
												</div>
											<?php endif; ?>

											<div class="event-description">
												<?php echo wp_trim_words(get_the_excerpt(), 20); ?>
											</div>
										</div>
										<div class="col-md-3 text-md-end">
											<div class="event-actions">
												<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mb-2 d-block">
													View Details
												</a>

												<?php if ($registration_url && $event_filter === 'upcoming'): ?>
													<a href="<?php echo esc_url($registration_url); ?>" class="btn btn-primary btn-sm d-block" target="_blank">
														Register Now
													</a>
												<?php elseif ($event_filter === 'upcoming'): ?>
													<button class="btn btn-primary btn-sm d-block" onclick="alert('Registration form coming soon!')">
														Register Now
													</button>
												<?php endif; ?>

												<?php if ($max_attendees): ?>
													<div class="attendee-count mt-2">
														<small class="text-muted">
															<i class="fas fa-users me-1"></i>
															Limited to <?php echo esc_html($max_attendees); ?> attendees
														</small>
													</div>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
							<?php
						}
						?>
					</div>

					<?php
					// Custom pagination for events
					$total_pages = $query->max_num_pages;
					if ($total_pages > 1) {
						$current_page = max(1, get_query_var('paged'));
						?>
						<nav aria-label="Event pagination" class="mt-4">
							<ul class="pagination justify-content-center">
								<?php if ($current_page > 1): ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo esc_url(add_query_arg('paged', $current_page - 1)); ?>">
											← Previous
										</a>
									</li>
								<?php endif; ?>

								<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
									<li class="page-item <?php echo $i === $current_page ? 'active' : ''; ?>">
										<a class="page-link" href="<?php echo esc_url(add_query_arg('paged', $i)); ?>">
											<?php echo $i; ?>
										</a>
									</li>
								<?php endfor; ?>

								<?php if ($current_page < $total_pages): ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo esc_url(add_query_arg('paged', $current_page + 1)); ?>">
											Next →
										</a>
									</li>
								<?php endif; ?>
							</ul>
						</nav>
						<?php
					}
					?>
				</div>

				<div class="col-lg-4">
					<!-- Event Sidebar -->
					<div class="event-sidebar">
						<!-- Upcoming Events Widget -->
						<div class="card mb-4">
							<div class="card-header bg-primary text-white">
								<h5 class="mb-0">Upcoming Events</h5>
							</div>
							<div class="card-body">
								<?php
								$upcoming_query = new WP_Query(array(
									'post_type' => 'gmcc_event',
									'posts_per_page' => 3,
									'meta_query' => array(
										array(
											'key' => 'event_date',
											'value' => $current_date,
											'compare' => '>=',
											'type' => 'DATE'
										)
									),
									'meta_key' => 'event_date',
									'orderby' => 'meta_value',
									'order' => 'ASC'
								));

								if ($upcoming_query->have_posts()) {
									while ($upcoming_query->have_posts()) {
										$upcoming_query->the_post();
										$event_date = get_post_meta(get_the_ID(), 'event_date', true);
										?>
										<div class="mini-event mb-3 pb-3 border-bottom">
											<div class="d-flex">
												<div class="mini-date me-3">
													<?php if ($event_date): ?>
														<div class="mini-day"><?php echo date('j', strtotime($event_date)); ?></div>
														<div class="mini-month"><?php echo date('M', strtotime($event_date)); ?></div>
													<?php endif; ?>
												</div>
												<div class="mini-content">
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
									echo '<p class="text-muted mb-0">No upcoming events</p>';
								}
								?>
							</div>
						</div>

						<!-- Event Categories -->
						<div class="card mb-4">
							<div class="card-header">
								<h5 class="mb-0">Event Categories</h5>
							</div>
							<div class="card-body">
								<div class="event-categories">
									<a href="#" class="category-link d-block mb-2">
										<i class="fas fa-briefcase me-2"></i>Chamber Events
									</a>
									<a href="#" class="category-link d-block mb-2">
										<i class="fas fa-users me-2"></i>Networking Events
									</a>
									<a href="#" class="category-link d-block mb-2">
										<i class="fas fa-graduation-cap me-2"></i>Educational Seminars
									</a>
									<a href="#" class="category-link d-block mb-2">
										<i class="fas fa-utensils me-2"></i>Social Gatherings
									</a>
									<a href="#" class="category-link d-block">
										<i class="fas fa-pray me-2"></i>Community Events
									</a>
								</div>
							</div>
						</div>

						<!-- Newsletter Signup -->
						<div class="card">
							<div class="card-header bg-secondary text-white">
								<h5 class="mb-0">Stay Updated</h5>
							</div>
							<div class="card-body">
								<p class="mb-3">Get notified about upcoming events and chamber news.</p>
								<form class="newsletter-form">
									<div class="mb-3">
										<input type="email" class="form-control" placeholder="Your email address" required>
									</div>
									<button type="submit" class="btn btn-secondary w-100">
										Subscribe
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		} else {
			?>
			<div class="no-events-message text-center py-5">
				<i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
				<h3>No Events Found</h3>
				<p class="text-muted">There are no <?php echo $event_filter; ?> events at this time.</p>
				<?php if ($event_filter !== 'all'): ?>
					<a href="<?php echo esc_url(remove_query_arg('event_filter')); ?>" class="btn btn-primary">
						View All Events
					</a>
				<?php endif; ?>
			</div>
			<?php
		}
		wp_reset_postdata();
		?>
	</div>
</div>

<style>
.event-date-badge {
	background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);
	color: white;
	border-radius: 12px;
	padding: 1rem;
	text-align: center;
	min-width: 80px;
}

.date-day {
	font-size: 2rem;
	font-weight: 700;
	line-height: 1;
}

.date-month {
	font-size: 0.9rem;
	font-weight: 600;
	text-transform: uppercase;
	margin-top: 0.25rem;
}

.date-year {
	font-size: 0.8rem;
	opacity: 0.9;
	margin-top: 0.25rem;
}

.hover-lift {
	transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.mini-event .mini-date {
	text-align: center;
	min-width: 50px;
}

.mini-day {
	font-size: 1.25rem;
	font-weight: 700;
	color: #1a5f3f;
	line-height: 1;
}

.mini-month {
	font-size: 0.75rem;
	font-weight: 600;
	text-transform: uppercase;
	color: #666;
	margin-top: 0.25rem;
}

.category-link {
	color: #666;
	text-decoration: none;
	padding: 0.5rem 0;
	border-radius: 4px;
	transition: all 0.3s ease;
}

.category-link:hover {
	background-color: #f8f9fa;
	color: #1a5f3f;
	text-decoration: none;
}

.event-stats {
	background: rgba(255,255,255,0.1);
	padding: 1.5rem;
	border-radius: 12px;
	backdrop-filter: blur(10px);
}

.stat-item {
	text-align: center;
}

.stat-number {
	display: block;
	font-size: 2.5rem;
	font-weight: 700;
	color: white;
	line-height: 1;
}

.stat-label {
	display: block;
	font-size: 0.9rem;
	color: rgba(255,255,255,0.8);
	text-transform: uppercase;
	letter-spacing: 1px;
	margin-top: 0.5rem;
}

.search-box .input-group .form-control {
	border-top-right-radius: 0;
	border-bottom-right-radius: 0;
}

.search-box .input-group .btn {
	border-top-left-radius: 0;
	border-bottom-left-radius: 0;
}
</style>

<?php
get_footer();
