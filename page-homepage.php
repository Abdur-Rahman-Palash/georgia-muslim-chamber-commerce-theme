<?php
/**
 * Homepage Template
 *
 * Template Name: Homepage
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
	<div class="hero-content">
		<h1><?php _e( 'Georgia Muslim Chamber of Commerce', 'gmcc-theme' ); ?></h1>
		<p><?php _e( 'Supporting and Empowering Muslim Businesses & Entrepreneurs', 'gmcc-theme' ); ?></p>
		<div>
			<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-secondary me-3 mb-2"><?php _e( 'Become a Member', 'gmcc-theme' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-outline"><?php _e( 'View Events', 'gmcc-theme' ); ?></a>
		</div>
	</div>
</section>

<!-- Main Content Area -->
	<div class="container-fluid">
		<div class="container">
			<!-- About Section -->
			<section class="section">
				<div class="row align-items-center">
					<div class="col-lg-6 mb-4 mb-lg-0">
						<?php
						if ( has_custom_logo() ) {
							the_custom_logo();
						}
						?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/about-placeholder.jpg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="img-fluid rounded">
					</div>
					<div class="col-lg-6 ps-lg-4">
						<h2><?php _e( 'About Us', 'gmcc-theme' ); ?></h2>
						<p><?php _e( 'The Georgia Muslim Chamber of Commerce (GMCC) is dedicated to fostering economic growth, promoting community development, and advancing the interests of Muslim-owned businesses throughout Georgia.', 'gmcc-theme' ); ?></p>
						<p><?php _e( 'Our mission is to create a thriving business ecosystem where entrepreneurs can connect, collaborate, and achieve their goals while building a stronger community.', 'gmcc-theme' ); ?></p>
						<ul class="list-unstyled">
							<li class="mb-2">✓ <?php _e( 'Networking Opportunities', 'gmcc-theme' ); ?></li>
							<li class="mb-2">✓ <?php _e( 'Business Resources & Training', 'gmcc-theme' ); ?></li>
							<li class="mb-2">✓ <?php _e( 'Community Events & Conferences', 'gmcc-theme' ); ?></li>
							<li class="mb-2">✓ <?php _e( 'Advocacy & Policy Support', 'gmcc-theme' ); ?></li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-primary mt-3"><?php _e( 'Learn More', 'gmcc-theme' ); ?></a>
					</div>
				</div>
			</section>

			<!-- Upcoming Events -->
			<section class="section bg-light py-5" style="margin: 0 -15px; padding-left: 15px; padding-right: 15px;">
				<div class="container">
					<h2 class="section-title"><?php _e( 'Upcoming Events', 'gmcc-theme' ); ?></h2>
					<p class="section-subtitle"><?php _e( 'Join us for networking, learning, and business opportunities', 'gmcc-theme' ); ?></p>

					<?php
					$events_args = array(
						'post_type'      => 'gmcc_event',
						'posts_per_page' => 3,
						'meta_key'       => 'event_date',
						'orderby'        => 'meta_value',
						'order'          => 'ASC',
					);

					$events_query = new WP_Query( $events_args );

					if ( $events_query->have_posts() ) {
						echo '<div class="row">';
						while ( $events_query->have_posts() ) {
							$events_query->the_post();
							?>
							<div class="col-md-4 mb-4">
								<div class="card h-100">
									<?php if ( has_post_thumbnail() ) { ?>
										<img src="<?php the_post_thumbnail_url( 'featured' ); ?>" alt="<?php the_title(); ?>" class="card-img-top">
									<?php } ?>
									<div class="card-body">
										<h5 class="card-title"><?php the_title(); ?></h5>
										<p class="card-text small text-muted mb-2"><?php echo esc_html( get_post_meta( get_the_ID(), 'event_date', true ) ); ?></p>
										<p class="card-text"><?php echo wp_trim_excerpt(); ?></p>
									</div>
									<div class="card-footer">
										<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm w-100"><?php _e( 'Learn More', 'gmcc-theme' ); ?></a>
									</div>
								</div>
							</div>
							<?php
						}
						echo '</div>';
						wp_reset_postdata();
					} else {
						echo '<p class="text-center">' . __( 'No upcoming events at this time.', 'gmcc-theme' ) . '</p>';
					}
					?>

					<div class="text-center mt-4">
						<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-outline"><?php _e( 'View All Events', 'gmcc-theme' ); ?></a>
					</div>
				</div>
			</section>

			<!-- Featured Members -->
			<section class="section">
				<h2 class="section-title"><?php _e( 'Featured Members', 'gmcc-theme' ); ?></h2>
				<p class="section-subtitle"><?php _e( 'Discover our thriving community of member businesses', 'gmcc-theme' ); ?></p>

				<?php
				$members_args = array(
					'post_type'      => 'gmcc_member',
					'posts_per_page' => 6,
				);

				$members_query = new WP_Query( $members_args );

				if ( $members_query->have_posts() ) {
					echo '<div class="members-grid">';
					while ( $members_query->have_posts() ) {
						$members_query->the_post();
						?>
						<div class="member-card">
							<?php if ( has_post_thumbnail() ) { ?>
								<img src="<?php the_post_thumbnail_url( 'thumbnail-medium' ); ?>" alt="<?php the_title(); ?>" class="member-image">
							<?php } else { ?>
								<div class="member-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
									<span style="color: #ccc;">No Image</span>
								</div>
							<?php } ?>
							<h3 class="member-name"><?php the_title(); ?></h3>
							<p class="member-role"><?php echo esc_html( get_post_meta( get_the_ID(), 'member_category', true ) ); ?></p>
							<p class="member-bio"><?php echo wp_trim_excerpt(); ?></p>
						</div>
						<?php
					}
					echo '</div>';
					wp_reset_postdata();
				} else {
					echo '<p class="text-center">' . __( 'No members found.', 'gmcc-theme' ) . '</p>';
				}
				?>
			</section>

			<!-- CTA Section -->
			<section class="section bg-primary-color text-white text-center py-5">
				<h2><?php _e( 'Ready to Join Us?', 'gmcc-theme' ); ?></h2>
				<p class="mb-4"><?php _e( 'Become part of a vibrant community of Muslim entrepreneurs and businesses', 'gmcc-theme' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-secondary btn-lg"><?php _e( 'Start Your Journey Today', 'gmcc-theme' ); ?></a>
			</section>
		</div>
	</div>
</main>

<?php
get_footer();
