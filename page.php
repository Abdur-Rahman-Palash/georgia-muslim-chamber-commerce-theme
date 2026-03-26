<?php
/**
 * Page Template
 *
 * Displays all pages by default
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
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<header class="entry-header">
							<h1 class="entry-title"><?php the_title(); ?></h1>
						</header>

						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</article>
					<?php
				}
				?>
			</div>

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