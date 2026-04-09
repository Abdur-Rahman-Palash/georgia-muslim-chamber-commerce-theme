<?php

/**

 * Template Part - Content

 *

 * Default post/page display

 *

 * @package GMCC_Theme

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit;

}

?>



<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-4' ); ?>>

	<header class="entry-header">

		<?php

		if ( has_post_thumbnail() ) {

			?>

			<div class="mb-3">

				<?php the_post_thumbnail( 'featured', array( 'class' => 'img-fluid rounded' ) ); ?>

			</div>

			<?php

		}



		the_title( '<h1 class="entry-title">', '</h1>' );

		?>



		<div class="entry-meta">

			<?php

			printf(

				/* translators: 1: author link, 2: post date */

				__( 'By %1$s on %2$s', 'gmcc-theme' ),

				'<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>',

				'<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>'

			);



			if ( has_category() ) {

				echo ' in ' . wp_kses_post( get_the_category_list( ', ' ) );

			}

			?>

		</div>

	</header>



	<div class="entry-content">

		<?php

		the_content(

			sprintf(

				/* translators: %s: Post title */

				__( 'Continue reading %s', 'gmcc-theme' ),

				'<span class="screen-reader-text">' . get_the_title() . '</span>'

			)

		);



		wp_link_pages(

			array(

				'before'      => '<nav class="page-links mt-4" aria-label="' . esc_attr__( 'Page navigation', 'gmcc-theme' ) . '">',

				'after'       => '</nav>',

				'link_before' => '<span class="page-numbers">',

				'link_after'  => '</span>',

			)

		);

		?>

	</div>



	<footer class="entry-footer mt-4 pt-3 border-top">

		<?php

		$tags = get_the_tags();

		if ( $tags ) {

			echo '<p class="tags">';

			_e( 'Tags: ', 'gmcc-theme' );

			echo wp_kses_post( get_the_tag_list( '', ', ' ) );

			echo '</p>';

		}

		?>

	</footer>

</article>

