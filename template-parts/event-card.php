<?php

/**

 * Event Card Template Part

 *

 * Displays individual event card with image, details, and CTA

 *

 * @package GMCC_Theme

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit;

}



// Get event meta data

$event_date = get_post_meta( get_the_ID(), 'event_date', true );

$event_time = get_post_meta( get_the_ID(), 'event_time', true );

$event_location = get_post_meta( get_the_ID(), 'event_location', true );

$event_category = get_post_meta( get_the_ID(), 'event_category', true );

$registration_url = get_post_meta( get_the_ID(), 'registration_url', true );

$is_featured = get_post_meta( get_the_ID(), 'is_featured', true );

$seats_available = get_post_meta( get_the_ID(), 'seats_available', true );



// Format date and time

$formatted_date = '';

$formatted_time = '';

if ( $event_date ) {

	$formatted_date = date_i18n( 'M d', $event_date );

	$formatted_year = date_i18n( 'Y', $event_date );

}

if ( $event_time ) {

	$formatted_time = date_i18n( 'g:i a', strtotime( $event_time ) );

}



// Determine badge text

$badge_text = $formatted_date;

if ( $is_featured ) {

	$badge_text = __( 'Featured', 'gmcc-theme' );

}

?>



<article class="event-card" id="event-<?php the_ID(); ?>">

	<!-- Event Image -->

	<div class="event-image-wrapper">

		<?php

		if ( has_post_thumbnail() ) {

			the_post_thumbnail( 'featured', array( 'class' => 'event-image' ) );

		} else {

			?>

			<div class="event-image" style="background: linear-gradient(135deg, var(--color-gray-200), var(--color-gray-300)); display: flex; align-items: center; justify-content: center; color: var(--color-gray-500);">

				<?php _e( 'No Image', 'gmcc-theme' ); ?>

			</div>

			<?php

		}

		?>



		<!-- Badge -->

		<div class="event-badge <?php echo $is_featured ? 'featured' : 'upcoming'; ?>">

			<?php echo esc_html( $badge_text ); ?>

		</div>

	</div>



	<!-- Event Content -->

	<div class="event-content">

		<!-- Category Tag -->

		<?php if ( $event_category ) : ?>

			<div class="event-category">

				<?php echo esc_html( ucfirst( $event_category ) ); ?>

			</div>

		<?php endif; ?>



		<!-- Title -->

		<h3 class="event-title">

			<a href="<?php the_permalink(); ?>">

				<?php the_title(); ?>

			</a>

		</h3>



		<!-- Meta Information -->

		<div class="event-meta">

			<!-- Date & Time -->

			<?php if ( $event_date || $event_time ) : ?>

				<div class="event-meta-item">

					<span class="event-meta-icon">📅</span>

					<div class="event-date-time">

						<?php if ( $event_date ) : ?>

							<div class="event-date-time-item">

								<div class="event-date-time-label"><?php _e( 'Date', 'gmcc-theme' ); ?></div>

								<div class="event-date-time-value">

									<?php echo esc_html( date_i18n( 'M d, Y', $event_date ) ); ?>

								</div>

							</div>

						<?php endif; ?>

						<?php if ( $event_time ) : ?>

							<div class="event-date-time-item">

								<div class="event-date-time-label"><?php _e( 'Time', 'gmcc-theme' ); ?></div>

								<div class="event-date-time-value">

									<?php echo esc_html( date_i18n( 'g:i a', strtotime( $event_time ) ) ); ?>

								</div>

							</div>

						<?php endif; ?>

					</div>

				</div>

			<?php endif; ?>



			<!-- Location -->

			<?php if ( $event_location ) : ?>

				<div class="event-meta-item">

					<span class="event-meta-icon">📍</span>

					<span><?php echo esc_html( $event_location ); ?></span>

				</div>

			<?php endif; ?>



			<!-- Seats Available -->

			<?php if ( $seats_available ) : ?>

				<div class="event-meta-item">

					<span class="event-meta-icon">👥</span>

					<span>

						<?php

						echo sprintf(

							_n( '%d seat available', '%d seats available', $seats_available, 'gmcc-theme' ),

							intval( $seats_available )

						);

						?>

					</span>

				</div>

			<?php endif; ?>

		</div>



		<!-- Description -->

		<?php if ( has_excerpt() ) : ?>

			<p class="event-description">

				<?php the_excerpt(); ?>

			</p>

		<?php else : ?>

			<p class="event-description">

				<?php echo wp_kses_post( wp_trim_words( get_the_content(), 20, '...' ) ); ?>

			</p>

		<?php endif; ?>



		<!-- CTA Button -->

		<div class="event-cta">

			<?php

			if ( $registration_url ) {

				?>

				<a href="<?php echo esc_url( $registration_url ); ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer">

					<?php _e( 'Register Now', 'gmcc-theme' ); ?>

				</a>

				<?php

			} else {

				?>

				<a href="<?php the_permalink(); ?>" class="btn btn-primary">

					<?php _e( 'Learn More', 'gmcc-theme' ); ?>

				</a>

				<?php

			}

			?>

		</div>

	</div>

</article>

