<?php

/**

 * Template Part - Content None

 *

 * Display when no posts are found

 *

 * @package GMCC_Theme

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit;

}

?>



<section class="no-results not-found">

	<header class="entry-header text-center">

		<h1 class="entry-title"><?php _e( 'Nothing found', 'gmcc-theme' ); ?></h1>

	</header>



	<div class="entry-content">

		<?php

		if ( is_search() ) :

			?>

			<p><?php _e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'gmcc-theme' ); ?></p>

			<?php

			get_search_form();

		else :

			?>

			<p><?php _e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'gmcc-theme' ); ?></p>

			<?php

			get_search_form();

		endif;

		?>

	</div>

</section>

