<?php
/**
 * Blog Landing Page Template
 * 
 * Displays blog posts with category filters and grid layout
 * 
 * Template Name: Blog
 * 
 * @package Georgia Muslim Chamber of Commerce
 */

get_header(); ?>

<!-- Blog Header -->
<section class="blog-section" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%); color: white; padding: var(--space-3xl) 0;">
	<div class="blog-container">
		<div class="blog-header" style="color: white; text-align: center;">
			<h1 style="color: white;">
				<?php echo esc_html( get_the_title() ); ?>
			</h1>
			<p style="color: rgba(255, 255, 255, 0.9); max-width: 600px; margin: var(--space-m) auto 0;">
				<?php echo esc_html( get_the_excerpt() ?: __( 'Discover insights, news, and articles from the Georgia Muslim Chamber of Commerce', 'gmcc-theme' ) ); ?>
			</p>
		</div>
	</div>
</section>

<!-- Blog Content -->
	<section class="blog-section">
		<div class="blog-container">

			<!-- Category Filters -->
			<?php
			// Get all post categories with posts
			$categories = get_categories( array(
				'hide_empty' => true,
				'taxonomy'   => 'category',
			) );
			
			if ( ! empty( $categories ) ) :
			?>
				<div class="blog-filters" id="blog-filters">
					<span class="filter-label"><?php _e( 'Filter by:', 'gmcc-theme' ); ?></span>
					<div class="filter-tags">
						<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="filter-tag active" data-category="all">
							<?php _e( 'All Posts', 'gmcc-theme' ); ?>
						</a>
						<?php foreach ( $categories as $category ) : ?>
							<a 
								href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
								class="filter-tag"
								data-category="<?php echo esc_attr( $category->slug ); ?>"
							>
								<?php echo esc_html( $category->name ); ?>
							</a>
						<?php endforeach; ?>
						<button class="filter-tag reset" id="reset-filters" style="display: none;">
							<?php _e( 'Reset', 'gmcc-theme' ); ?>
						</button>
					</div>
				</div>
			<?php endif; ?>

			<!-- Blog Grid -->
			<div id="blog-content" class="blog-grid">
				<?php
				// Query blog posts
				$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
				$posts_per_page = get_option( 'posts_per_page', 12 );
				
				$args = array(
					'post_type'      => 'post',
					'posts_per_page' => $posts_per_page,
					'paged'          => $paged,
					'orderby'        => 'date',
					'order'          => 'DESC',
				);
				
				// Check if filtering by category
				if ( ! empty( $_GET['category'] ) && 'all' !== $_GET['category'] ) {
					$category = sanitize_text_field( wp_unslash( $_GET['category'] ) );
					$term = get_term_by( 'slug', $category, 'category' );
					if ( $term ) {
						$args['tax_query'] = array(
							array(
								'taxonomy' => 'category',
								'field'    => 'term_id',
								'terms'    => $term->term_id,
							),
						);
					}
				}
				
				$blog_query = new WP_Query( $args );
				
				if ( $blog_query->have_posts() ) :
					while ( $blog_query->have_posts() ) :
						$blog_query->the_post();
						
						// Get featured post flag
						$is_featured = get_post_meta( get_the_ID(), '_is_featured_post', true );
						
						// Set global post for template part
						global $post;
						?>
						
						<?php get_template_part( 'template-parts/blog-card' ); ?>
						
					<?php
					endwhile;
					wp_reset_postdata();
				else :
				?>
					<div class="no-posts-message" style="grid-column: 1 / -1;">
						<h3><?php _e( 'No posts found', 'gmcc-theme' ); ?></h3>
						<p><?php _e( 'Try adjusting your filters or check back soon for new articles.', 'gmcc-theme' ); ?></p>
					</div>
				<?php
				endif;
				?>
			</div>

			<!-- Pagination -->
			<?php
			if ( $blog_query->max_num_pages > 1 ) :
				$big = 999999999;
				$pagination_args = array(
					'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
					'format'    => '?paged=%#%',
					'current'   => max( 1, $paged ),
					'total'     => $blog_query->max_num_pages,
					'type'      => 'array',
					'prev_text' => __( '← Previous', 'gmcc-theme' ),
					'next_text' => __( 'Next →', 'gmcc-theme' ),
				);
				
				$pagination_links = paginate_links( $pagination_args );
				if ( ! empty( $pagination_links ) ) :
				?>
					<div class="blog-pagination">
						<?php echo implode( '', $pagination_links ); ?>
					</div>
				<?php
				endif;
			endif;
			?>

		</div>
	</section>

</main>

<script>
document.addEventListener( 'DOMContentLoaded', function() {
	const filterTags = document.querySelectorAll( '.filter-tag' );
	const resetBtn = document.getElementById( 'reset-filters' );
	const blogContent = document.getElementById( 'blog-content' );
	let activeCategory = 'all';

	// Handle filter clicks
	filterTags.forEach( function( tag ) {
		tag.addEventListener( 'click', function( e ) {
			// Don't navigate - just update UI
			if ( this.classList.contains( 'reset' ) ) {
				return;
			}

			const category = this.getAttribute( 'data-category' );
			
			// Update active state
			filterTags.forEach( t => t.classList.remove( 'active' ) );
			this.classList.add( 'active' );
			activeCategory = category;

			// Show/hide reset button
			if ( 'all' !== category ) {
				resetBtn.style.display = 'inline-flex';
			} else {
				resetBtn.style.display = 'none';
			}

			// Use AJAX to filter or page navigation
			if ( 'all' === category ) {
				window.location.href = '<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>';
			} else {
				window.location.href = '<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>?category=' + encodeURIComponent( category );
			}
		} );
	} );

	// Handle reset
	if ( resetBtn ) {
		resetBtn.addEventListener( 'click', function( e ) {
			e.preventDefault();
			window.location.href = '<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>';
		} );
	}

	// Check URL for active category
	const urlParams = new URLSearchParams( window.location.search );
	const urlCategory = urlParams.get( 'category' );
	if ( urlCategory ) {
		const activeTag = document.querySelector( '.filter-tag[data-category="' + urlCategory + '"]' );
		if ( activeTag ) {
			filterTags.forEach( t => t.classList.remove( 'active' ) );
			activeTag.classList.add( 'active' );
			resetBtn.style.display = 'inline-flex';
		}
	}
} );
</script>

<?php get_footer(); ?>
