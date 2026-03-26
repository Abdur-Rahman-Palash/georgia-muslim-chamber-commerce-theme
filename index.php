<?php
/**
 * Main Template File
 *
 * The main template file is used to render the vast majority of pages.
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div class="container-fluid pt-5 pb-5">
	<div class="container">
		<div class="row">
			<!-- Main Content Area -->
			<div class="col-lg-8">
				<?php
				if ( have_posts() ) {
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					}

					// Pagination
					the_posts_pagination( array(
						'prev_text' => __( '← Previous', 'gmcc-theme' ),
						'next_text' => __( 'Next →', 'gmcc-theme' ),
						'class'     => 'mt-4',
					) );
				} else {
					get_template_part( 'template-parts/content', 'none' );
				}
				?>
			</div>

			<!-- Sidebar -->
			<div class="col-lg-4">
				<?php
				if ( is_active_sidebar( 'primary-sidebar' ) ) {
					dynamic_sidebar( 'primary-sidebar' );
				}
				?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
