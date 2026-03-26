<?php
/**
 * Single Event Template
 *
 * Display individual event
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="container-fluid pt-5 pb-5">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) { ?>
							<div class="mb-4">
								<?php the_post_thumbnail( 'featured', array( 'class' => 'img-fluid rounded' ) ); ?>
							</div>
						<?php } ?>

						<header class="entry-header mb-4">
							<h1 class="entry-title"><?php the_title(); ?></h1>
							<div class="entry-meta">
								<?php
								$event_date = get_post_meta( get_the_ID(), 'event_date', true );
								$event_time = get_post_meta( get_the_ID(), 'event_time', true );
								$event_location = get_post_meta( get_the_ID(), 'event_location', true );

								if ( $event_date ) {
									echo '<p class="mb-2"><strong>' . __( 'Date:', 'gmcc-theme' ) . '</strong> ' . esc_html( $event_date ) . '</p>';
								}
								if ( $event_time ) {
									echo '<p class="mb-2"><strong>' . __( 'Time:', 'gmcc-theme' ) . '</strong> ' . esc_html( $event_time ) . '</p>';
								}
								if ( $event_location ) {
									echo '<p class="mb-2"><strong>' . __( 'Location:', 'gmcc-theme' ) . '</strong> ' . esc_html( $event_location ) . '</p>';
								}
								?>
							</div>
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
