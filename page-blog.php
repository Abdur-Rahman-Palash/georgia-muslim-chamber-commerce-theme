<?php
/**
 * Professional Blog Landing Page Template
 * 
 * Premium blog layout inspired by Medium, TechCrunch, and industry leaders
 * Features: Featured posts, advanced filtering, reading time, author info,
 * social sharing, and world-class styling
 * 
 * Template Name: Blog
 * 
 * @package DEMO_Theme
 */

get_header(); 
?>

<style>
	/* ===== PROFESSIONAL BLOG DESIGN ===== */
	.blog-hero {
		background: linear-gradient(135deg, #0a2818 0%, #1a5f3f 35%, #27a873 100%);
		position: relative;
		overflow: hidden;
		padding: 7rem 2rem 8rem;
		color: white;
		font-family: 'Barlow', sans-serif;
		min-height: 480px;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.blog-hero::before {
		content: '';
		position: absolute;
		top: -40%;
		right: -15%;
		width: 700px;
		height: 700px;
		background: radial-gradient(circle, rgba(212, 165, 116, 0.12), transparent 70%);
		border-radius: 50%;
		filter: blur(50px);
		animation: floatSlow 8s ease-in-out infinite;
	}

	.blog-hero::after {
		content: '';
		position: absolute;
		bottom: -30%;
		left: 3%;
		width: 500px;
		height: 500px;
		background: radial-gradient(circle, rgba(26, 95, 63, 0.1), transparent 70%);
		border-radius: 50%;
		filter: blur(40px);
		animation: floatSlow 10s ease-in-out infinite 0.5s;
	}

	@keyframes floatSlow {
		0%, 100% { transform: translateY(0px); }
		50% { transform: translateY(20px); }
	}

	.blog-hero-content {
		position: relative;
		z-index: 2;
		max-width: 800px;
		margin: 0 auto;
		text-align: center;
	}

	.blog-hero h1 {
		font-family: 'Barlow', sans-serif;
		font-size: 3.8rem;
		font-weight: 800;
		margin-bottom: 1.5rem;
		letter-spacing: -1.2px;
		color: white;
		animation: fadeUpScale 0.8s ease-out;
		line-height: 1.1;
	}

	.blog-hero p {
		font-family: 'Barlow', sans-serif;
		font-size: 1.35rem;
		font-weight: 400;
		color: rgba(255, 255, 255, 0.92);
		margin-bottom: 3rem;
		animation: fadeUpScale 0.8s ease-out 0.15s both;
		line-height: 1.7;
	}

	@keyframes fadeUpScale {
		from {
			opacity: 0;
			transform: translateY(25px) scale(0.96);
		}
		to {
			opacity: 1;
			transform: translateY(0) scale(1);
		}
	}

	.blog-stats {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 2.5rem;
		margin-top: 4rem;
		animation: fadeUpScale 0.8s ease-out 0.3s both;
	}

	.stat-box {
		text-align: center;
		backdrop-filter: blur(10px);
		padding: 1.8rem 1rem;
		border-radius: 12px;
		background: rgba(255, 255, 255, 0.06);
		border: 1px solid rgba(255, 255, 255, 0.1);
		transition: all 0.3s ease;
	}

	.stat-box:hover {
		background: rgba(255, 255, 255, 0.12);
		transform: translateY(-4px);
	}

	.stat-number {
		font-family: 'Barlow', sans-serif;
		font-size: 2.8rem;
		font-weight: 800;
		color: #d4a574;
		display: block;
		line-height: 1;
		margin-bottom: 0.8rem;
	}

	.stat-label {
		font-family: 'Barlow', sans-serif;
		font-size: 0.95rem;
		font-weight: 600;
		color: rgba(255, 255, 255, 0.9);
		text-transform: uppercase;
		letter-spacing: 0.8px;
	}

	/* ===== BLOG SEARCH & FILTER ===== */
	.blog-controls {
		max-width: 1200px;
		margin: -50px auto 4rem;
		padding: 0 2rem;
		position: relative;
		z-index: 10;
		display: grid;
		grid-template-columns: 1.5fr 1fr;
		gap: 1.5rem;
	}

	.search-box {
		background: white;
		border-radius: 10px;
		padding: 0.8rem 1.5rem;
		box-shadow: 0 6px 24px rgba(0, 0, 0, 0.12);
		display: flex;
		align-items: center;
		gap: 1rem;
		border: 1px solid #f0f0f0;
		transition: all 0.3s ease;
	}

	.search-box:hover {
		box-shadow: 0 10px 32px rgba(0, 0, 0, 0.15);
	}

	.search-box:focus-within {
		border-color: var(--primary-green);
		box-shadow: 0 10px 32px rgba(26, 95, 63, 0.15);
	}

	.search-box input {
		flex: 1;
		border: none;
		outline: none;
		font-family: 'Barlow', sans-serif;
		font-size: 1rem;
		color: #333;
		background: transparent;
	}

	.search-box input::placeholder {
		color: #ccc;
		font-weight: 400;
	}

	.search-box button {
		background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%);
		color: white;
		border: none;
		padding: 0.65rem 1.4rem;
		border-radius: 6px;
		cursor: pointer;
		font-family: 'Barlow', sans-serif;
		font-weight: 600;
		transition: all 0.3s ease;
		font-size: 0.9rem;
		white-space: nowrap;
		box-shadow: 0 4px 12px rgba(26, 95, 63, 0.2);
	}

	.search-box button:hover {
		background: linear-gradient(135deg, var(--emerald) 0%, var(--primary-green) 100%);
		transform: translateY(-2px);
		box-shadow: 0 6px 16px rgba(26, 95, 63, 0.3);
	}

	.filter-box {
		background: white;
		border-radius: 10px;
		padding: 1.2rem;
		box-shadow: 0 6px 24px rgba(0, 0, 0, 0.12);
		border: 1px solid #f0f0f0;
		transition: all 0.3s ease;
	}

	.filter-box:hover {
		box-shadow: 0 10px 32px rgba(0, 0, 0, 0.15);
	}

	.filter-label {
		font-family: 'Barlow', sans-serif;
		font-weight: 700;
		color: #1a1a1a;
		display: block;
		margin-bottom: 1rem;
		font-size: 0.9rem;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.filter-tags {
		display: flex;
		flex-wrap: wrap;
		gap: 0.8rem;
	}

	.filter-tag {
		font-family: 'Barlow', sans-serif;
		padding: 0.65rem 1.3rem;
		background: #f8f9fa;
		color: #1a1a1a;
		border: 2px solid #e8e8e8;
		border-radius: 25px;
		cursor: pointer;
		text-decoration: none;
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		font-weight: 600;
		font-size: 0.85rem;
		text-transform: capitalize;
		white-space: nowrap;
	}

	.filter-tag:hover {
		border-color: var(--primary-green);
		background: rgba(26, 95, 63, 0.05);
		color: var(--primary-green);
		transform: translateY(-2px);
	}

	.filter-tag.active {
		background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%);
		color: white;
		border-color: var(--primary-green);
		box-shadow: 0 6px 16px rgba(26, 95, 63, 0.25);
	}

	/* ===== FEATURED POST ===== */
	.featured-container {
		max-width: 1200px;
		margin: 4rem auto;
		padding: 0 2rem;
	}

	.featured-section-title {
		font-family: 'Barlow', sans-serif;
		font-size: 2rem;
		font-weight: 700;
		color: #1a5f3f;
		margin-bottom: 2rem;
		position: relative;
		padding-bottom: 1rem;
	}

	.featured-section-title::after {
		content: '';
		position: absolute;
		bottom: 0;
		left: 0;
		width: 50px;
		height: 4px;
		background: #d4a574;
	}

	.featured-post {
		background: white;
		border-radius: 12px;
		overflow: hidden;
		box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
		display: grid;
		grid-template-columns: 1fr 1fr;
		transition: all 0.3s ease;
	}

	.featured-post:hover {
		box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
		transform: translateY(-2px);
	}

	.featured-image {
		overflow: hidden;
		height: 400px;
	}

	.featured-image img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		transition: transform 0.5s ease;
	}

	.featured-post:hover .featured-image img {
		transform: scale(1.05);
	}

	.featured-content {
		padding: 2.5rem;
		display: flex;
		flex-direction: column;
		justify-content: center;
	}

	.featured-badge {
		font-family: 'Barlow', sans-serif;
		display: inline-flex;
		align-items: center;
		gap: 0.5rem;
		width: fit-content;
		background: #d4a574;
		color: white;
		padding: 0.4rem 1rem;
		border-radius: 20px;
		font-weight: 600;
		font-size: 0.8rem;
		margin-bottom: 1rem;
	}

	.featured-title {
		font-family: 'Barlow', sans-serif;
		font-size: 2rem;
		font-weight: 700;
		color: #1a5f3f;
		margin-bottom: 1rem;
	}

	.featured-excerpt {
		font-family: 'Barlow', sans-serif;
		color: #666;
		line-height: 1.7;
		margin-bottom: 1.5rem;
	}

	.featured-meta {
		display: flex;
		gap: 2rem;
		font-size: 0.9rem;
		color: #999;
		margin-bottom: 1.5rem;
		font-family: 'Barlow', sans-serif;
	}

	.featured-meta-item {
		display: flex;
		align-items: center;
		gap: 0.5rem;
	}

	.featured-btn {
		font-family: 'Barlow', sans-serif;
		display: inline-block;
		background: #1a5f3f;
		color: white;
		padding: 0.8rem 2rem;
		border-radius: 6px;
		text-decoration: none;
		font-weight: 600;
		transition: all 0.3s ease;
		width: fit-content;
	}

	.featured-btn:hover {
		background: #d4a574;
		color: #1a5f3f;
	}

	/* ===== BLOG GRID ===== */
	.blog-container {
		max-width: 1200px;
		margin: 0 auto;
		padding: 0 2rem;
	}

	.blog-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
		gap: 2.5rem;
		margin-bottom: 5rem;
	}

	/* ===== FEATURED POST SECTION TITLE ===== */
	.featured-section-title {
		font-size: 2.2rem;
		font-weight: 800;
		color: #1a1a1a;
		margin-bottom: 3rem;
		margin-top: 3rem;
		position: relative;
		padding-bottom: 1rem;
		letter-spacing: -0.5px;
	}

	.featured-section-title::after {
		content: '';
		position: absolute;
		bottom: 0;
		left: 0;
		width: 60px;
		height: 4px;
		background: linear-gradient(90deg, var(--gold-accent), var(--primary-green));
		border-radius: 2px;
	}

	/* ===== PAGINATION ===== */
	.blog-pagination {
		display: flex;
		justify-content: center;
		gap: 0.8rem;
		margin-top: 5rem;
		flex-wrap: wrap;
	}

	.blog-pagination a,
	.blog-pagination .page-numbers {
		font-family: 'Barlow', sans-serif;
		padding: 0.75rem 1.2rem;
		background: white;
		color: var(--primary-green);
		border: 2px solid #e8e8e8;
		border-radius: 8px;
		text-decoration: none;
		font-weight: 600;
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		font-size: 0.95rem;
	}

	.blog-pagination a:hover {
		background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%);
		color: white;
		border-color: var(--primary-green);
		transform: translateY(-2px);
		box-shadow: 0 6px 16px rgba(26, 95, 63, 0.25);
	}

	.blog-pagination .page-numbers.current {
		background: linear-gradient(135deg, var(--primary-green) 0%, var(--emerald) 100%);
		color: white;
		border-color: var(--primary-green);
		box-shadow: 0 6px 16px rgba(26, 95, 63, 0.25);
	}

	/* ===== ANIMATIONS ===== */
	@keyframes fadeUpScale {
		from {
			opacity: 0;
			transform: translateY(30px) scale(0.95);
		}
		to {
			opacity: 1;
			transform: translateY(0) scale(1);
		}
	}

	/* ===== RESPONSIVE DESIGN ===== */
	@media (max-width: 1024px) {
		.blog-hero {
			padding: 5.5rem 1.5rem 6rem;
		}

		.blog-hero h1 {
			font-size: 3rem;
		}

		.blog-hero p {
			font-size: 1.15rem;
		}

		.blog-stats {
			grid-template-columns: repeat(3, 1fr);
			gap: 1.8rem;
		}

		.stat-number {
			font-size: 2.2rem;
		}

		.blog-controls {
			grid-template-columns: 1fr;
		}

		.blog-grid {
			grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
			gap: 2rem;
		}
	}

	@media (max-width: 768px) {
		.blog-hero {
			padding: 4rem 1.5rem 4.5rem;
			min-height: auto;
		}

		.blog-hero h1 {
			font-size: 2.2rem;
			margin-bottom: 1rem;
		}

		.blog-hero p {
			font-size: 1rem;
			margin-bottom: 2rem;
		}

		.blog-stats {
			grid-template-columns: 1fr;
			gap: 1rem;
			margin-top: 2.5rem;
		}

		.stat-box {
			padding: 1.2rem;
		}

		.stat-number {
			font-size: 1.8rem;
		}

		.stat-label {
			font-size: 0.8rem;
		}

		.blog-controls {
			margin: -35px auto 2.5rem;
			padding: 0 1rem;
		}

		.search-box {
			padding: 0.7rem 1rem;
		}

		.filter-box {
			padding: 1rem;
		}

		.filter-label {
			font-size: 0.8rem;
			margin-bottom: 0.8rem;
		}

		.filter-tag {
			padding: 0.5rem 1rem;
			font-size: 0.8rem;
		}

		.blog-container {
			padding: 0 1rem;
		}

		.featured-container {
			margin: 3rem auto 4rem;
			padding: 0 1rem;
		}

		.featured-title {
			font-size: 1.5rem;
		}

		.featured-section-title {
			font-size: 1.6rem;
			margin-bottom: 2rem;
		}

		.blog-grid {
			grid-template-columns: 1fr;
			gap: 1.5rem;
			margin-bottom: 3rem;
		}

		.blog-content {
			padding: 1.5rem;
		}

		.blog-pagination {
			margin-top: 3rem;
			gap: 0.5rem;
		}

		.blog-pagination a,
		.blog-pagination .page-numbers {
			padding: 0.6rem 0.9rem;
			font-size: 0.85rem;
		}
	}

	@media (max-width: 480px) {
		.blog-hero {
			padding: 3rem 1rem 3.5rem;
		}

		.blog-hero h1 {
			font-size: 1.8rem;
		}

		.blog-hero p {
			font-size: 0.95rem;
			margin-bottom: 1.5rem;
		}

		.blog-stats {
			margin-top: 2rem;
		}

		.stat-number {
			font-size: 1.5rem;
		}

		.blog-controls {
			margin: -30px auto 2rem;
		}

		.filter-tags {
			gap: 0.6rem;
		}

		.filter-tag {
			padding: 0.45rem 0.9rem;
			font-size: 0.75rem;
		}

		.featured-content {
			padding: 1.5rem;
		}

		.featured-title {
			font-size: 1.2rem;
			margin-bottom: 1rem;
		}

		.featured-excerpt {
			font-size: 0.9rem;
			margin-bottom: 1.5rem;
		}

		.featured-meta {
			gap: 1rem;
			font-size: 0.75rem;
		}

		.featured-btn {
			padding: 0.75rem 1.5rem;
			font-size: 0.85rem;
		}

		.blog-title {
			font-size: 1.1rem;
		}

		.blog-excerpt {
			font-size: 0.9rem;
		}

		.blog-pagination {
			gap: 0.4rem;
		}
	}

	@media (max-width: 768px) {
		.blog-hero h1 { font-size: 2rem; }
		.blog-controls { grid-template-columns: 1fr; }
		.featured-post { grid-template-columns: 1fr; }
		.featured-image { height: 250px; }
		.blog-stats { grid-template-columns: 1fr; gap: 1rem; }
	}
</style>

<!-- Blog Hero Section -->
<section class="blog-hero">
	<div class="blog-hero-content">
		<h1><?php echo esc_html( get_the_title() ) ?: __( 'Our Blog', 'demo-theme' ); ?></h1>
		<p><?php echo esc_html( get_the_excerpt() ) ?: __( 'Insights, news, and stories from the XYZ community', 'demo-theme' ); ?></p>
		
		<!-- Stats -->
		<div class="blog-stats">
			<div class="stat-box">
				<span class="stat-number"><?php echo wp_count_posts()->publish ?: 0; ?></span>
				<span class="stat-label"><?php _e( 'Articles', 'demo-theme' ); ?></span>
			</div>
			<div class="stat-box">
				<span class="stat-number"><?php echo count( get_categories( array( 'hide_empty' => true ) ) ); ?></span>
				<span class="stat-label"><?php _e( 'Categories', 'demo-theme' ); ?></span>
			</div>
			<div class="stat-box">
				<span class="stat-number">✓</span>
				<span class="stat-label"><?php _e( 'Updated Daily', 'demo-theme' ); ?></span>
			</div>
		</div>
	</div>
</section>

<!-- Search & Filter Controls -->
<div class="blog-controls">
	<div class="search-box">
		<span>🔍</span>
		<input type="text" id="blog-search" placeholder="<?php _e( 'Search articles...', 'demo-theme' ); ?>">
		<button><?php _e( 'Search', 'demo-theme' ); ?></button>
	</div>
	<div class="filter-box">
		<span class="filter-label"><?php _e( 'Filter by category:', 'demo-theme' ); ?></span>
		<div class="filter-tags" id="blog-filters">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="filter-tag active">
				<?php _e( 'All Articles', 'demo-theme' ); ?>
			</a>
			<?php
			$categories = get_categories( array( 'hide_empty' => true ) );
			foreach ( $categories as $cat ) {
				echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '" class="filter-tag">' . esc_html( $cat->name ) . '</a>';
			}
			?>
		</div>
	</div>
</div>

<!-- Featured Post Section -->
<div class="featured-container">
	<?php
	$featured_args = array(
		'posts_per_page' => 1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	
	$featured_query = new WP_Query( $featured_args );
	
	if ( $featured_query->have_posts() ) :
		while ( $featured_query->have_posts() ) :
			$featured_query->the_post();
			$categories = get_the_category();
			$reading_time = ceil( str_word_count( get_the_content() ) / 200 );
			?>
			<div class="featured-post">
				<div class="featured-image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
				<div class="featured-content">
					<div class="featured-badge">✨ <?php _e( 'Featured Article', 'demo-theme' ); ?></div>
					<h2 class="featured-title"><?php the_title(); ?></h2>
					<p class="featured-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 30 ); ?></p>
					<div class="featured-meta">
						<div class="featured-meta-item">
							📅 <?php echo get_the_date( 'M j, Y' ); ?>
						</div>
						<div class="featured-meta-item">
							<?php printf( __( '%d min read', 'demo-theme' ), $reading_time ); ?>
						</div>
						<?php if ( ! empty( $categories ) ) : ?>
							<div class="featured-meta-item">
								🏷️ <?php echo esc_html( $categories[0]->name ); ?>
							</div>
						<?php endif; ?>
					</div>
					<a href="<?php the_permalink(); ?>" class="featured-btn"><?php _e( 'Read More →', 'demo-theme' ); ?></a>
				</div>
			</div>
			<?php
		endwhile;
		wp_reset_postdata();
	endif;
	?>
</div>

<!-- Blog Content Section -->
<section class="blog-section">
	<div class="blog-container">
		<h2 class="featured-section-title"><?php _e( 'Latest Articles', 'demo-theme' ); ?></h2>
		
		<!-- Blog Grid -->
		<div class="blog-grid" id="blog-content">
			<?php
			$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
			$posts_per_page = get_option( 'posts_per_page', 12 );
			
			$args = array(
				'post_type'      => 'post',
				'posts_per_page' => $posts_per_page,
				'paged'          => $paged,
				'orderby'        => 'date',
				'order'          => 'DESC',
			);
			
			$blog_query = new WP_Query( $args );
			
			if ( $blog_query->have_posts() ) :
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					$categories = get_the_category();
					$reading_time = ceil( str_word_count( get_the_content() ) / 200 );
					?>
					<div class="blog-card">
						<div class="blog-card-image">
							<?php 
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'medium' );
							} else {
								echo '<div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%);"></div>';
							}
							?>
						</div>
						<div class="blog-card-body">
							<?php if ( ! empty( $categories ) ) : ?>
								<span class="blog-card-category"><?php echo esc_html( $categories[0]->name ); ?></span>
							<?php endif; ?>
							<h3 class="blog-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p class="blog-card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
							<div class="blog-card-meta">
								<div class="blog-card-date">
									📅 <?php echo get_the_date( 'M j, Y' ); ?>
								</div>
								<div class="blog-card-read-time">
									<?php printf( __( '%d min read', 'demo-theme' ), $reading_time ); ?>
								</div>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
					<h3><?php _e( 'No articles found', 'demo-theme' ); ?></h3>
					<p><?php _e( 'Check back soon for new content!', 'demo-theme' ); ?></p>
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
				'prev_text' => __( '← Previous', 'demo-theme' ),
				'next_text' => __( 'Next →', 'demo-theme' ),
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

<?php get_footer(); ?>
