<?php
/**
 * Archive Events Template
 *
 * Display list of events
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="hero-section" style="padding: 3rem 0; min-height: auto;">
	<div class="container">
		<h1 class="mb-0"><?php post_type_archive_title(); ?></h1>
	</div>
</div>

<div class="container-fluid pt-5 pb-5">
	<div class="container">
		<?php
		if ( have_posts() ) {
			?>
			<div class="row">
				<div class="col-lg-8">
					<?php
					while ( have_posts() ) {
						the_post();
						?>
						<div class="event-item">
							<?php
							$event_date = get_post_meta( get_the_ID(), 'event_date', true );
							if ( $event_date ) {
								echo '<span class="event-date">' . esc_html( $event_date ) . '</span>';
							}
							?>

							<h3 class="event-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

							<div class="event-description">
								<?php echo wp_trim_excerpt(); ?>
							</div>

							<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm"><?php _e( 'View Details', 'gmcc-theme' ); ?></a>
						</div>
						<?php
					}

					the_posts_pagination( array(
						'prev_text' => __( '← Previous', 'gmcc-theme' ),
						'next_text' => __( 'Next →', 'gmcc-theme' ),
						'class'     => 'mt-4',
					) );
					?>
				</div>

				<div class="col-lg-4">
					<?php if ( is_active_sidebar( 'primary-sidebar' ) ) { ?>
						<?php dynamic_sidebar( 'primary-sidebar' ); ?>
					<?php } ?>
				</div>
			</div>
			<?php
		} else {
			get_template_part( 'template-parts/content', 'none' );
		}
		?>
	</div>
</div>

<?php
get_footer();
