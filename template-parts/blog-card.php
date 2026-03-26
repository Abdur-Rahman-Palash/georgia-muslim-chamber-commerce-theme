<?php
/**
 * Blog Card Component
 * 
 * Displays a single blog post card with featured image, title, excerpt, and CTA
 * 
 * Variables passed via get_template_part():
 * @var WP_Post $post Global post object
 * 
 * @package Georgia Muslim Chamber of Commerce
 */

if ( ! isset( $post ) || ! $post ) {
	return;
}

// Get post meta
$featured_class = get_post_meta( $post->ID, '_is_featured_post', true ) ? 'featured' : '';

// Get categories
$categories = get_the_category( $post->ID );
$category = ! empty( $categories ) ? $categories[0] : null;

// Get featured image
$featured_image = get_the_post_thumbnail_url( $post->ID, 'large' );
$featured_alt = get_post_meta( attachment_url_to_postid( $featured_image ), '_wp_attachment_image_alt', true );

// Format publish date
$publish_date = get_the_date( 'M d, Y', $post->ID );

// Get author
$author_name = get_the_author_meta( 'display_name', $post->post_author );

// Get excerpt - fallback to excerpt or truncated content
$excerpt = get_the_excerpt( $post->ID );
if ( empty( $excerpt ) ) {
	$excerpt = wp_trim_words( get_the_content( '', false, $post->ID ), 25, '...' );
}

// Get read more text
$read_more_text = __( 'Read More', 'gmcc-theme' );
?>

<article class="blog-card <?php echo esc_attr( $featured_class ); ?>" id="post-<?php echo absint( $post->ID ); ?>">

	<?php if ( $featured_image ) : ?>
		<div class="blog-image-wrapper">
			<img 
				src="<?php echo esc_url( $featured_image ); ?>"
				alt="<?php echo esc_attr( $featured_alt ?: $post->post_title ); ?>"
				loading="lazy"
				width="1200"
				height="675"
			/>
		</div>
	<?php endif; ?>

	<div class="blog-content">
		<?php if ( $category ) : ?>
			<a 
				href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
				class="blog-category"
			>
				<?php echo esc_html( $category->name ); ?>
			</a>
		<?php endif; ?>

		<h3 class="blog-title">
			<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
				<?php echo esc_html( $post->post_title ); ?>
			</a>
		</h3>

		<div class="blog-meta">
			<span class="blog-meta-item">
				<span class="dashicons dashicons-calendar-alt blog-meta-icon"></span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $post->ID ) ); ?>">
					<?php echo esc_html( $publish_date ); ?>
				</time>
			</span>
			<span class="blog-meta-item">
				<span class="dashicons dashicons-admin-users blog-meta-icon"></span>
				<a href="<?php echo esc_url( get_author_posts_url( $post->post_author ) ); ?>">
					<?php echo esc_html( $author_name ); ?>
				</a>
			</span>
		</div>

		<p class="blog-excerpt">
			<?php echo wp_kses_post( $excerpt ); ?>
		</p>

		<a 
			href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"
			class="blog-cta"
			aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'gmcc-theme' ), $post->post_title ) ); ?>"
		>
			<span><?php echo esc_html( $read_more_text ); ?></span>
			<svg class="blog-cta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M5 12h14M12 5l7 7-7 7"/>
			</svg>
		</a>
	</div>

</article>
