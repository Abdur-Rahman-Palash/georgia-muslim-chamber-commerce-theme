<?php

/**

 * Past Event Card Template Part

 *

 * Displays archived/past event card with simpler styling

 *

 * @package GMCC_Theme

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit;

}



// Get event meta data

$event_date = get_post_meta( get_the_ID(), 'event_date', true );

$event_location = get_post_meta( get_the_ID(), 'event_location', true );

?>



<article class="event-card event-card-past" id="event-<?php the_ID(); ?>">

	<!-- Event Image -->

	<div class="event-image-wrapper">

		<?php

		if ( has_post_thumbnail() ) {

			the_post_thumbnail( 'featured', array( 'class' => 'event-image' ) );

		} else {

			?>

			<div class="event-image" style="background: linear-gradient(135deg, var(--color-gray-200), var(--color-gray-300)); display: flex; align-items: center; justify-content: center; color: var(--color-gray-500); font-size: var(--fs-small); text-align: center; padding: var(--space-l);">

				<?php _e( 'Event Image', 'gmcc-theme' ); ?>

			</div>

			<?php

		}

		?>



		<!-- Badge - Past Event -->

		<div class="event-badge" style="background: var(--color-gray-400); color: var(--color-white);">

			<?php _e( 'Past Event', 'gmcc-theme' ); ?>

		</div>

	</div>



	<!-- Event Content -->

	<div class="event-content">

		<!-- Title -->

		<h3 class="event-title">

			<a href="<?php the_permalink(); ?>">

				<?php the_title(); ?>

			</a>

		</h3>



		<!-- Meta Information -->

		<div class="event-meta">

			<!-- Date -->

			<?php if ( $event_date ) : ?>

				<div class="event-meta-item">

					<span class="event-meta-icon">📅</span>

					<span>

						<?php echo esc_html( date_i18n( 'M d, Y', $event_date ) ); ?>

					</span>

				</div>

			<?php endif; ?>



			<!-- Location -->

			<?php if ( $event_location ) : ?>

				<div class="event-meta-item">

					<span class="event-meta-icon">📍</span>

					<span><?php echo esc_html( $event_location ); ?></span>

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

				<?php echo wp_kses_post( wp_trim_words( get_the_content(), 18, '...' ) ); ?>

			</p>

		<?php endif; ?>



		<!-- View Details Link -->

		<div class="event-cta">

			<a href="<?php the_permalink(); ?>" class="btn btn-outline">

				<?php _e( 'View Details', 'gmcc-theme' ); ?>

			</a>

		</div>

	</div>

</article>

