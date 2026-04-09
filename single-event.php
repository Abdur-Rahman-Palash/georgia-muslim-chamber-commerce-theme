<?php
/**
 * Single Event Template
 *
 * Template for displaying individual event details
 *
 * @package DEMO_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Get event meta data
$event_date = get_post_meta( get_the_ID(), 'event_date', true );
$event_time = get_post_meta( get_the_ID(), 'event_time', true );
$event_end_time = get_post_meta( get_the_ID(), 'event_end_time', true );
$event_location = get_post_meta( get_the_ID(), 'event_location', true );
$event_venue = get_post_meta( get_the_ID(), 'event_venue', true );
$event_organizer = get_post_meta( get_the_ID(), 'event_organizer', true );
$registration_url = get_post_meta( get_the_ID(), 'registration_url', true );
$event_category = get_post_meta( get_the_ID(), 'event_category', true );
$seats_available = get_post_meta( get_the_ID(), 'seats_available', true );
$speaker_info = get_post_meta( get_the_ID(), 'speaker_info', true );
?>

<main id="main-content" class="site-main" role="main">
	<!-- Hero Section with Featured Image -->
	<section class="event-hero" style="position: relative; height: 500px; overflow: hidden; background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);">
		<?php
		if ( has_post_thumbnail() ) {
			?>
			<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
				<?php the_post_thumbnail( 'hero-large', array( 'style' => 'width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);' ) ); ?>
			</div>
			<?php
		}
		?>

		<div class="container" style="height: 100%; display: flex; flex-direction: column; justify-content: center;">
			<!-- Breadcrumb -->
			<nav aria-label="Breadcrumb" style="margin-bottom: var(--space-l);">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'demo-theme' ); ?></a></li>
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php _e( 'Events', 'demo-theme' ); ?></a></li>
					<li class="breadcrumb-item active"><?php the_title(); ?></li>
				</ol>
			</nav>

			<!-- Title and Meta -->
			<h1 style="color: var(--color-white); font-size: var(--fs-h1); font-weight: var(--fw-bold); margin-bottom: var(--space-l); text-shadow: 0 2px 8px rgba(0,0,0,0.3);">
				<?php the_title(); ?>
			</h1>

			<?php if ( $event_category ) : ?>
				<div class="event-category" style="margin-bottom: var(--space-l);">
					<?php echo esc_html( ucfirst( $event_category ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Event Details Section -->
	<div class="container" style="margin-top: var(--space-3xl); margin-bottom: var(--space-3xl);">
		<div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-2xl); align-items: start;">

			<!-- Main Content -->
			<article class="event-single-content">
				<!-- Quick Info Cards -->
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-l); margin-bottom: var(--space-2xl);">
					<?php if ( $event_date ) : ?>
						<div class="info-card" style="padding: var(--space-l); background: var(--color-gray-50); border-radius: var(--radius-lg); border-left: 4px solid var(--color-accent);">
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); text-transform: uppercase; font-weight: var(--fw-bold); letter-spacing: 0.5px; margin-bottom: var(--space-s);">📅 <?php _e( 'Date', 'demo-theme' ); ?></p>
							<p style="font-size: var(--fs-body-lg); font-weight: var(--fw-bold); color: var(--color-primary); margin: 0;">
								<?php echo esc_html( date_i18n( 'l, F j, Y', $event_date ) ); ?>
							</p>
						</div>
					<?php endif; ?>

					<?php if ( $event_time ) : ?>
						<div class="info-card" style="padding: var(--space-l); background: var(--color-gray-50); border-radius: var(--radius-lg); border-left: 4px solid var(--color-accent);">
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); text-transform: uppercase; font-weight: var(--fw-bold); letter-spacing: 0.5px; margin-bottom: var(--space-s);">🕐 <?php _e( 'Time', 'demo-theme' ); ?></p>
							<p style="font-size: var(--fs-body-lg); font-weight: var(--fw-bold); color: var(--color-primary); margin: 0;">
								<?php 
								echo esc_html( date_i18n( 'g:i a', strtotime( $event_time ) ) );
								if ( $event_end_time ) {
									echo ' - ' . esc_html( date_i18n( 'g:i a', strtotime( $event_end_time ) ) );
								}
								?>
							</p>
						</div>
					<?php endif; ?>

					<?php if ( $event_location ) : ?>
						<div class="info-card" style="padding: var(--space-l); background: var(--color-gray-50); border-radius: var(--radius-lg); border-left: 4px solid var(--color-accent);">
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); text-transform: uppercase; font-weight: var(--fw-bold); letter-spacing: 0.5px; margin-bottom: var(--space-s);">📍 <?php _e( 'Location', 'demo-theme' ); ?></p>
							<p style="font-size: var(--fs-body-lg); font-weight: var(--fw-bold); color: var(--color-primary); margin: 0;">
								<?php echo esc_html( $event_location ); ?>
							</p>
						</div>
					<?php endif; ?>
				</div>

				<!-- Main Content -->
				<div style="margin-bottom: var(--space-2xl);">
					<?php the_content(); ?>
				</div>

				<!-- Speaker Info -->
				<?php if ( $speaker_info ) : ?>
					<div style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%); color: var(--color-white); padding: var(--space-2xl); border-radius: var(--radius-lg); margin-bottom: var(--space-2xl);">
						<h3 style="color: var(--color-white); margin-bottom: var(--space-l);"><?php _e( 'Featured Speaker', 'demo-theme' ); ?></h3>
						<?php echo wp_kses_post( $speaker_info ); ?>
					</div>
				<?php endif; ?>

				<!-- Share Section -->
				<div style="border-top: 2px solid var(--color-gray-100); padding-top: var(--space-l);">
					<h4 style="margin-bottom: var(--space-m);"><?php _e( 'Share this event', 'demo-theme' ); ?></h4>
					<div style="display: flex; gap: var(--space-m);">
						<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">Facebook</a>
						<a href="https://twitter.com/intent/tweet?url=<?php echo esc_url( get_permalink() ); ?>&text=<?php echo esc_attr( get_the_title() ); ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">Twitter</a>
						<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_url( get_permalink() ); ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">LinkedIn</a>
					</div>
				</div>
			</article>

			<!-- Sidebar -->
			<aside class="event-single-sidebar">
				<!-- Registration Card -->
				<div class="sidebar-card" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%); color: var(--color-white); padding: var(--space-2xl); border-radius: var(--radius-lg); text-align: center;">
					<h3 style="color: var(--color-white); margin-bottom: var(--space-l);"><?php _e( 'Register for Event', 'demo-theme' ); ?></h3>

					<?php if ( $seats_available ) : ?>
						<p style="font-size: var(--fs-small); margin-bottom: var(--space-l); opacity: 0.9;">
							<?php 
							echo sprintf(
								_n( '%d seat available', '%d seats available', $seats_available, 'demo-theme' ),
								intval( $seats_available )
							);
							?>
						</p>
					<?php endif; ?>

					<?php if ( $registration_url ) : ?>
						<a href="<?php echo esc_url( $registration_url ); ?>" class="btn btn-light" target="_blank" rel="noopener noreferrer" style="width: 100%;">
							<?php _e( 'Register Now', 'demo-theme' ); ?>
						</a>
					<?php else : ?>
						<p style="font-style: italic; opacity: 0.8;"><?php _e( 'Registration coming soon', 'demo-theme' ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Event Info Box -->
				<div class="sidebar-card" style="border: 2px solid var(--color-gray-100); padding: var(--space-l); border-radius: var(--radius-lg); margin-top: var(--space-l);">
					<h4 style="color: var(--color-primary); margin-bottom: var(--space-l);"><?php _e( 'Event Details', 'demo-theme' ); ?></h4>

					<?php if ( $event_organizer ) : ?>
						<div style="margin-bottom: var(--space-m); padding-bottom: var(--space-m); border-bottom: 1px solid var(--color-gray-200);">
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); font-weight: var(--fw-bold); margin-bottom: var(--space-s);"><?php _e( 'Organizer', 'demo-theme' ); ?></p>
							<p style="margin: 0;">
								<?php echo wp_kses_post( $event_organizer ); ?>
							</p>
						</div>
					<?php endif; ?>

					<?php if ( $event_venue ) : ?>
						<div style="margin-bottom: var(--space-m); padding-bottom: var(--space-m); border-bottom: 1px solid var(--color-gray-200);">
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); font-weight: var(--fw-bold); margin-bottom: var(--space-s);"><?php _e( 'Venue', 'demo-theme' ); ?></p>
							<p style="margin: 0;">
								<?php echo wp_kses_post( $event_venue ); ?>
							</p>
						</div>
					<?php endif; ?>

					<!-- Category -->
					<?php if ( $event_category ) : ?>
						<div>
							<p style="font-size: var(--fs-small); color: var(--color-gray-500); font-weight: var(--fw-bold); margin-bottom: var(--space-s);"><?php _e( 'Category', 'demo-theme' ); ?></p>
							<p class="event-category">
								<?php echo esc_html( ucfirst( $event_category ) ); ?>
							</p>
						</div>
					<?php endif; ?>
				</div>

				<!-- Related Events -->
				<div class="sidebar-card" style="border: 2px solid var(--color-gray-100); padding: var(--space-l); border-radius: var(--radius-lg); margin-top: var(--space-l);">
					<h4 style="color: var(--color-primary); margin-bottom: var(--space-l);"><?php _e( 'More Events', 'demo-theme' ); ?></h4>
					
					<?php
					$related_args = array(
						'post_type'      => 'event',
						'posts_per_page' => 3,
						'post__not_in'   => array( get_the_ID() ),
						'meta_key'       => 'event_date',
						'orderby'        => 'meta_value_num',
						'order'          => 'ASC',
						'meta_query'     => array(
							array(
								'key'     => 'event_date',
								'value'   => current_time( 'U' ),
								'compare' => '>=',
								'type'    => 'NUMERIC',
							),
						),
					);

					$related_events = new WP_Query( $related_args );

					if ( $related_events->have_posts() ) {
						while ( $related_events->have_posts() ) {
							$related_events->the_post();
							$rel_date = get_post_meta( get_the_ID(), 'event_date', true );
							?>
							<div style="margin-bottom: var(--space-m); padding-bottom: var(--space-m); border-bottom: 1px solid var(--color-gray-200);">
								<a href="<?php the_permalink(); ?>" style="text-decoration: none;">
									<h5 style="color: var(--color-primary); font-size: var(--fs-small); margin-bottom: var(--space-s); hover: color: var(--color-accent);">
										<?php the_title(); ?>
									</h5>
								</a>
								<?php if ( $rel_date ) : ?>
									<p style="font-size: 11px; color: var(--color-gray-500); margin: 0;">
										📅 <?php echo esc_html( date_i18n( 'M d, Y', $rel_date ) ); ?>
									</p>
								<?php endif; ?>
							</div>
							<?php
						}
						wp_reset_postdata();
					} else {
						echo '<p style="font-size: var(--fs-small); color: var(--color-gray-500);">' . esc_html__( 'No other upcoming events', 'demo-theme' ) . '</p>';
					}
					?>
				</div>
			</aside>
		</div>
	</div>
</main>

<?php
get_footer();
