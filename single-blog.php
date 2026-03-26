<?php
/**
 * Single Blog Post Template
 * 
 * Displays individual blog post with full content, sidebar, related posts
 * 
 * @package Georgia Muslim Chamber of Commerce
 */

get_header(); ?>

<main id="main" class="site-main">

	<?php while ( have_posts() ) : the_post(); ?>

		<?php
		// Get post meta
		$post_id = get_the_ID();
		$featured_image = get_the_post_thumbnail_url( $post_id, 'full' );
		$featured_alt = get_post_meta( attachment_url_to_postid( $featured_image ), '_wp_attachment_image_alt', true );
		$author_name = get_the_author_meta( 'display_name' );
		$author_url = get_author_posts_url( get_the_author_meta( 'ID' ) );
		$categories = get_the_category( $post_id );
		$publish_date = get_the_date( 'F j, Y' );
		$modified_date = get_the_modified_date( 'F j, Y' );
		?>

		<!-- Hero Image Section -->
		<?php if ( $featured_image ) : ?>
			<section class="blog-hero" style="position: relative; height: 400px; overflow: hidden; background-color: var(--color-gray-200);">
				<img 
					src="<?php echo esc_url( $featured_image ); ?>"
					alt="<?php echo esc_attr( $featured_alt ?: get_the_title() ); ?>"
					style="width: 100%; height: 100%; object-fit: cover; object-position: center;"
				/>
				<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(26, 95, 63, 0.6) 100%);"></div>
			</section>
		<?php endif; ?>

		<!-- Breadcrumb -->
		<div style="padding: var(--space-l) 0; background-color: var(--color-gray-100);">
			<div class="blog-container">
				<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'gmcc-theme' ); ?>" style="font-size: var(--fs-sm); color: var(--color-gray-700);">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--color-primary); text-decoration: none;">
						<?php _e( 'Home', 'gmcc-theme' ); ?>
					</a>
					<span style="margin: 0 var(--space-s); color: var(--color-gray-500);">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" style="color: var(--color-primary); text-decoration: none;">
						<?php _e( 'Blog', 'gmcc-theme' ); ?>
					</a>
					<span style="margin: 0 var(--space-s); color: var(--color-gray-500);">/</span>
					<span style="color: var(--color-gray-700);">
						<?php echo esc_html( get_the_title() ); ?>
					</span>
				</nav>
			</div>
		</div>

		<!-- Post Content -->
		<section class="blog-section">
			<div class="blog-container">
				<div style="display: grid; grid-template-columns: 1fr 300px; gap: var(--space-3xl); align-items: start;">

					<!-- Main Content -->
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-post-content' ); ?>>

						<!-- Title & Meta -->
						<header style="margin-bottom: var(--space-2xl);">
							<h1 style="font-size: var(--fs-4xl); font-weight: var(--fw-bold); color: var(--color-dark); margin-bottom: var(--space-m); line-height: 1.2;">
								<?php the_title(); ?>
							</h1>

							<div style="display: flex; flex-wrap: wrap; gap: var(--space-l); font-size: var(--fs-sm); color: var(--color-gray-600); margin-bottom: var(--space-l); padding-bottom: var(--space-l); border-bottom: 1px solid var(--color-gray-200);">
								<span style="display: flex; align-items: center; gap: var(--space-xs);">
									<span class="dashicons dashicons-calendar-alt" style="width: 16px; height: 16px; opacity: 0.7;"></span>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( $publish_date ); ?>
									</time>
								</span>
								<span style="display: flex; align-items: center; gap: var(--space-xs);">
									<span class="dashicons dashicons-admin-users" style="width: 16px; height: 16px; opacity: 0.7;"></span>
									<a href="<?php echo esc_url( $author_url ); ?>" style="color: var(--color-primary); text-decoration: none;">
										<?php echo esc_html( $author_name ); ?>
									</a>
								</span>
								<?php if ( ! empty( $categories ) ) : ?>
									<span style="display: flex; align-items: center; gap: var(--space-xs);">
										<span class="dashicons dashicons-folder" style="width: 16px; height: 16px; opacity: 0.7;"></span>
										<?php foreach ( $categories as $index => $category ) : ?>
											<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" style="color: var(--color-primary); text-decoration: none;">
												<?php echo esc_html( $category->name ); ?>
											</a>
											<?php if ( $index < count( $categories ) - 1 ) echo ', '; ?>
										<?php endforeach; ?>
									</span>
								<?php endif; ?>
							</div>

							<!-- Category Tags -->
							<?php if ( ! empty( $categories ) ) : ?>
								<div style="display: flex; flex-wrap: wrap; gap: var(--space-s); margin-bottom: var(--space-l);">
									<?php foreach ( $categories as $category ) : ?>
										<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="blog-category">
											<?php echo esc_html( $category->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</header>

						<!-- Post Content -->
						<div class="post-content" style="font-size: var(--fs-base); line-height: 1.8; color: var(--color-gray-700); margin-bottom: var(--space-3xl);">
							<?php
							the_content();
							wp_link_pages( array(
								'before' => '<div style="margin-top: var(--space-2xl); padding-top: var(--space-2xl); border-top: 1px solid var(--color-gray-200);">',
								'after'  => '</div>',
								'link_before' => '<span style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: var(--color-gray-100); border-radius: var(--radius-base); margin-right: var(--space-s); text-decoration: none;">',
								'link_after'  => '</span>',
							) );
							?>
						</div>

						<!-- Post Footer -->
						<footer style="padding-top: var(--space-2xl); border-top: 1px solid var(--color-gray-200);">
							<!-- Share Buttons -->
							<div style="margin-bottom: var(--space-2xl);">
								<h4 style="font-size: var(--fs-sm); font-weight: var(--fw-bold); text-transform: uppercase; color: var(--color-gray-700); margin-bottom: var(--space-m);">
									<?php _e( 'Share This Post', 'gmcc-theme' ); ?>
								</h4>
								<div style="display: flex; gap: var(--space-m);">
									<?php
									$share_url = esc_url( get_permalink() );
									$share_title = esc_html( get_the_title() );
									$share_excerpt = wp_strip_all_tags( get_the_excerpt() ?: wp_trim_words( get_the_content(), 25 ) );
									?>
									<!-- Facebook -->
									<a 
										href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										style="display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; background-color: #1877F2; color: white; border-radius: var(--radius-base); text-decoration: none; transition: all var(--transition-base);"
										onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
										onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
										title="<?php esc_attr_e( 'Share on Facebook', 'gmcc-theme' ); ?>"
									>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
											<path d="M9 8H6v4h3v12h4v-12h3l1-4h-4V9c0-.6.6-1 1-1h2V4h-2c-3.3 0-6 2.7-6 6v2z"/>
										</svg>
									</a>

									<!-- Twitter -->
									<a 
										href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . urlencode( $share_title ) ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										style="display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; background-color: #000000; color: white; border-radius: var(--radius-base); text-decoration: none; transition: all var(--transition-base);"
										onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
										onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
										title="<?php esc_attr_e( 'Share on Twitter', 'gmcc-theme' ); ?>"
									>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
											<path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 10.5 0 13-4.5a13.38 13.38 0 01-1 4.5z"/>
										</svg>
									</a>

									<!-- LinkedIn -->
									<a 
										href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										style="display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; background-color: #0A66C2; color: white; border-radius: var(--radius-base); text-decoration: none; transition: all var(--transition-base);"
										onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
										onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
										title="<?php esc_attr_e( 'Share on LinkedIn', 'gmcc-theme' ); ?>"
									>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
											<path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
											<circle cx="4" cy="4" r="2"/>
										</svg>
									</a>

									<!-- Email -->
									<a 
										href="<?php echo esc_url( 'mailto:?subject=' . urlencode( $share_title ) . '&body=' . urlencode( $share_excerpt . ' ' . $share_url ) ); ?>"
										style="display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; background-color: var(--color-primary); color: white; border-radius: var(--radius-base); text-decoration: none; transition: all var(--transition-base);"
										onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
										onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
										title="<?php esc_attr_e( 'Share via Email', 'gmcc-theme' ); ?>"
									>
										<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<rect x="2" y="4" width="20" height="16" rx="2"/>
											<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
										</svg>
									</a>
								</div>
							</div>

							<!-- Author Bio -->
							<div style="background-color: var(--color-gray-100); padding: var(--space-l); border-radius: var(--radius-lg);">
								<div style="display: flex; gap: var(--space-l); align-items: flex-start;">
									<?php echo get_avatar( get_the_author_meta( 'ID' ), 80, '', '', array( 'class' => 'author-avatar' ) ); ?>
									<div>
										<h4 style="margin: 0 0 var(--space-s) 0; font-weight: var(--fw-bold); color: var(--color-dark);">
											<?php echo esc_html( $author_name ); ?>
										</h4>
										<p style="margin: 0 0 var(--space-m) 0; font-size: var(--fs-sm); color: var(--color-gray-700);">
											<?php echo wp_kses_post( get_the_author_meta( 'description' ) ?: __( 'Contributing author', 'gmcc-theme' ) ); ?>
										</p>
										<a href="<?php echo esc_url( $author_url ); ?>" style="color: var(--color-primary); text-decoration: none; font-weight: var(--fw-semibold); font-size: var(--fs-sm);">
											<?php _e( 'View All Posts', 'gmcc-theme' ); ?> →
										</a>
									</div>
								</div>
							</div>
						</footer>

					</article>

					<!-- Sidebar -->
					<aside style="position: sticky; top: var(--space-l);">

						<!-- Related Posts -->
						<?php
						$related_args = array(
							'post_type'      => 'post',
							'posts_per_page' => 3,
							'post__not_in'   => array( $post_id ),
							'orderby'        => 'date',
							'order'          => 'DESC',
							'suppress_filters' => true,
						);

						// If post has categories, show posts from same category
						if ( ! empty( $categories ) ) {
							$related_args['tax_query'] = array(
								array(
									'taxonomy' => 'category',
									'field'    => 'term_id',
									'terms'    => wp_list_pluck( $categories, 'term_id' ),
								),
							);
						}

						$related_query = new WP_Query( $related_args );

						if ( $related_query->have_posts() ) :
						?>
							<div style="background-color: var(--color-gray-100); padding: var(--space-l); border-radius: var(--radius-lg); margin-bottom: var(--space-2xl);">
								<h3 style="font-size: var(--fs-lg); font-weight: var(--fw-bold); color: var(--color-dark); margin: 0 0 var(--space-m) 0;">
									<?php _e( 'Related Posts', 'gmcc-theme' ); ?>
								</h3>
								<ul style="list-style: none; padding: 0; margin: 0;">
									<?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
										<li style="margin-bottom: var(--space-m); padding-bottom: var(--space-m); border-bottom: 1px solid var(--color-gray-300);">
											<a href="<?php the_permalink(); ?>" style="display: block; font-weight: var(--fw-semibold); color: var(--color-primary); text-decoration: none; transition: color var(--transition-base); font-size: var(--fs-sm); line-height: 1.4;">
												<?php the_title(); ?>
											</a>
											<small style="color: var(--color-gray-600); font-size: var(--fs-tiny);">
												<?php echo esc_html( get_the_date( 'M d, Y' ) ); ?>
											</small>
										</li>
									<?php endwhile; ?>
								</ul>
								<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" style="display: inline-block; margin-top: var(--space-m); color: var(--color-primary); text-decoration: none; font-weight: var(--fw-semibold); font-size: var(--fs-sm);">
									<?php _e( 'View All Posts', 'gmcc-theme' ); ?> →
								</a>
							</div>
						<?php
						wp_reset_postdata();
						endif;
						?>

						<!-- Categories -->
						<?php
						$all_categories = get_categories();
						if ( ! empty( $all_categories ) ) :
						?>
							<div style="background-color: var(--color-gray-100); padding: var(--space-l); border-radius: var(--radius-lg);">
								<h3 style="font-size: var(--fs-lg); font-weight: var(--fw-bold); color: var(--color-dark); margin: 0 0 var(--space-m) 0;">
									<?php _e( 'Categories', 'gmcc-theme' ); ?>
								</h3>
								<ul style="list-style: none; padding: 0; margin: 0;">
									<?php foreach ( $all_categories as $cat ) : ?>
										<li style="margin-bottom: var(--space-s);">
											<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" style="color: var(--color-primary); text-decoration: none; font-size: var(--fs-sm); transition: color var(--transition-base);">
												<?php echo esc_html( $cat->name ); ?>
												<span style="color: var(--color-gray-600);">(<?php echo absint( $cat->count ); ?>)</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

					</aside>

				</div>
			</div>
		</section>

		<!-- Navigation Between Posts -->
		<nav class="navigation posts-navigation" style="padding: var(--space-3xl) 0; background-color: var(--color-gray-100);">
			<div class="blog-container">
				<h2 class="screen-reader-text"><?php _e( 'Posts navigation', 'gmcc-theme' ); ?></h2>
				<div class="nav-links" style="display: flex; justify-content: space-between; gap: var(--space-l);">
					<?php
					$prev_post = get_previous_post();
					$next_post = get_next_post();

					if ( $prev_post ) :
					?>
						<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" style="flex: 1; padding: var(--space-l); background-color: white; border: 1px solid var(--color-gray-200); border-radius: var(--radius-lg); text-decoration: none; transition: all var(--transition-base);" onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.borderColor='var(--color-primary)';" onmouseout="this.style.boxShadow='none'; this.style.borderColor='var(--color-gray-200)';">
							<small style="color: var(--color-gray-600); font-size: var(--fs-sm);">← <?php _e( 'Previous Post', 'gmcc-theme' ); ?></small>
							<div style="color: var(--color-primary); font-weight: var(--fw-semibold); margin-top: var(--space-s);">
								<?php echo esc_html( $prev_post->post_title ); ?>
							</div>
						</a>
					<?php
					endif;

					if ( $next_post ) :
					?>
						<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" style="flex: 1; padding: var(--space-l); background-color: white; border: 1px solid var(--color-gray-200); border-radius: var(--radius-lg); text-decoration: none; text-align: right; transition: all var(--transition-base);" onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.borderColor='var(--color-primary)';" onmouseout="this.style.boxShadow='none'; this.style.borderColor='var(--color-gray-200)';">
							<small style="color: var(--color-gray-600); font-size: var(--fs-sm);"><?php _e( 'Next Post', 'gmcc-theme' ); ?> →</small>
							<div style="color: var(--color-primary); font-weight: var(--fw-semibold); margin-top: var(--space-s);">
								<?php echo esc_html( $next_post->post_title ); ?>
							</div>
						</a>
					<?php
					endif;
					?>
				</div>
			</div>
		</nav>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>
