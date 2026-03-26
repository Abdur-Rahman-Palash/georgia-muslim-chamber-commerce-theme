<?php
/**
 * Ultra-Premium Homepage Template
 * 
 * Designed to compete with Stripe, Notion, Apple
 * 
 * Template Name: Homepage Premium
 *
 * @package GMCC_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- ============================================
     ULTRA-PREMIUM HERO SECTION
     ============================================ -->
<section class="hero-premium" style="background: linear-gradient(135deg, #0a2818 0%, #1a5f3f 50%, #2d8659 100%); position: relative; overflow: hidden; min-height: 100vh; display: flex; align-items: center;">
	<!-- Animated background gradient blobs -->
	<div class="hero-blob blob-1" style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: rgba(212, 165, 116, 0.08); border-radius: 50%; animation: floatSlow 6s ease-in-out infinite;"></div>
	<div class="hero-blob blob-2" style="position: absolute; bottom: 0; left: -50px; width: 250px; height: 250px; background: rgba(45, 134, 89, 0.15); border-radius: 50%; animation: floatSlow 8s ease-in-out infinite;"></div>

	<div class="container" style="position: relative; z-index: 2;">
		<div class="row align-items-center">
			<div class="col-lg-7">
				<div class="hero-content" style="animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0s;">
					<span class="badge-premium" style="display: inline-block; padding: 8px 16px; background: rgba(212, 165, 116, 0.2); border: 1px solid rgba(212, 165, 116, 0.4); color: #d4a574; border-radius: 50px; font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 24px; text-transform: uppercase;">Empowering Muslim Business Leaders</span>

					<h1 style="font-size: 64px; font-weight: 800; color: white; line-height: 1.1; margin-bottom: 24px; letter-spacing: -1px;">Build, Connect, Thrive</h1>

					<p style="font-size: 20px; color: rgba(255, 255, 255, 0.85); line-height: 1.6; margin-bottom: 40px; max-width: 600px;">Join Georgia's premier network of Muslim business professionals. Unlock exclusive opportunities, strategic partnerships, and resources to accelerate your business growth.</p>

					<div class="cta-group" style="display: flex; gap: 16px; align-items: center;">
						<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-premium-primary" style="padding: 16px 40px; font-size: 16px; font-weight: 600; background: #d4a574; color: #0a2818; border: none; border-radius: 8px; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(212, 165, 116, 0.2); cursor: pointer;">
							Become a Member
						</a>
						<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-premium-secondary" style="padding: 16px 40px; font-size: 16px; font-weight: 600; background: transparent; color: white; border: 2px solid white; border-radius: 8px; text-decoration: none; transition: all 0.3s ease; cursor: pointer;">
							Learn More
						</a>
					</div>
				</div>
			</div>

			<div class="col-lg-5" style="animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.2s;">
				<div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 16px; padding: 40px; text-align: center;">
					<div style="font-size: 100px; margin-bottom: 20px;">🚀</div>
					<h3 style="color: white; font-size: 24px; margin-bottom: 12px;">500+ Active Members</h3>
					<p style="color: rgba(255, 255, 255, 0.7); font-size: 14px; margin-bottom: 20px;">Growing community of entrepreneurs and business leaders</p>
					<div style="display: flex; gap: 12px; justify-content: center;">
						<span style="width: 8px; height: 8px; background: #d4a574; border-radius: 50%;"></span>
						<span style="width: 8px; height: 8px; background: rgba(212, 165, 116, 0.5); border-radius: 50%;"></span>
						<span style="width: 8px; height: 8px; background: rgba(212, 165, 116, 0.3); border-radius: 50%;"></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ============================================
     TRUST & CREDIBILITY BAR
     ============================================ -->
<section style="padding: 60px 0; background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(26, 95, 63, 0.02) 100%); border-bottom: 1px solid rgba(26, 95, 63, 0.05);">
	<div class="container">
		<p style="text-align: center; color: #666; font-size: 13px; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 40px;">Trusted by leading organizations</p>
		
		<div class="trust-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; text-align: center;">
			<div class="scroll-reveal">
				<div style="font-size: 48px; font-weight: 800; color: #1a5f3f;">500+</div>
				<p style="color: #666; margin-top: 8px;">Active Members</p>
			</div>
			<div class="scroll-reveal">
				<div style="font-size: 48px; font-weight: 800; color: #1a5f3f;">50+</div>
				<p style="color: #666; margin-top: 8px;">Events Annually</p>
			</div>
			<div class="scroll-reveal">
				<div style="font-size: 48px; font-weight: 800; color: #1a5f3f;">10+</div>
				<p style="color: #666; margin-top: 8px;">Years of Excellence</p>
			</div>
			<div class="scroll-reveal">
				<div style="font-size: 48px; font-weight: 800; color: #1a5f3f;">$50M+</div>
				<p style="color: #666; margin-top: 8px;">Business Facilitated</p>
			</div>
		</div>
	</div>
</section>

<!-- ============================================
     ABOUT / MISSION SECTION
     ============================================ -->
<main id="main-content" class="site-main">
	<section class="premium-section" style="padding: 120px 0;">
		<div class="container">
			<div class="row align-items-center gap-5">
				<div class="col-lg-6 scroll-reveal">
					<span style="display: inline-block; padding: 8px 16px; background: #f0f0f0; border-radius: 50px; font-size: 12px; font-weight: 600; color: #1a5f3f; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">Our Mission</span>

					<h2 style="font-size: 48px; font-weight: 800; line-height: 1.2; margin-bottom: 24px; color: #0a2818;">Empower. Unite. Thrive.</h2>

					<p style="font-size: 18px; line-height: 1.7; color: #555; margin-bottom: 32px;">We believe in creating a thriving ecosystem where Muslim entrepreneurs can connect, collaborate, and achieve their business goals while building a stronger, more inclusive community across Georgia.</p>

					<div style="display: flex; flex-direction: column; gap: 20px;">
						<div style="display: flex; gap: 16px;">
							<div style="font-size: 28px;">🎯</div>
							<div>
								<h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Networking Opportunities</h3>
								<p style="color: #666; font-size: 14px;">Connect with like-minded entrepreneurs and potential business partners.</p>
							</div>
						</div>
						<div style="display: flex; gap: 16px;">
							<div style="font-size: 28px;">📚</div>
							<div>
								<h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Business Resources</h3>
								<p style="color: #666; font-size: 14px;">Access training, workshops, and expert guidance for business growth.</p>
							</div>
						</div>
						<div style="display: flex; gap: 16px;">
							<div style="font-size: 28px;">🏆</div>
							<div>
								<h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Community Advocacy</h3>
								<p style="color: #666; font-size: 14px;">Support and advocacy for policies benefiting Muslim businesses.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-6 scroll-reveal" style="animation-delay: 0.2s;">
					<div style="background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 16px; padding: 40px; color: white; text-align: center; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
						<div style="position: absolute; top: -50%; right: -50%; width: 400px; height: 400px; background: rgba(212, 165, 116, 0.1); border-radius: 50%; animation: floatSlow 6s ease-in-out infinite;"></div>
						<div style="position: relative; z-index: 2;">
							<div style="font-size: 80px; margin-bottom: 20px;">🌍</div>
							<h3 style="font-size: 24px; font-weight: 700; margin-bottom: 12px;">Global Network</h3>
							<p style="font-size: 14px; opacity: 0.9;">Building opportunities that transcend borders</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================
	     PREMIUM FEATURES / VALUE SECTION
	     ============================================ -->
	<section class="premium-section" style="padding: 120px 0; background: linear-gradient(180deg, #f9fafb 0%, #ffffff 100%);">
		<div class="container">
			<div style="text-align: center; margin-bottom: 80px; animation: fadeUpScale 0.8s ease-out;">
				<span style="display: inline-block; padding: 8px 16px; background: #e8f5e9; border-radius: 50px; font-size: 12px; font-weight: 600; color: #1a5f3f; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">Why Choose GMCC</span>
				<h2 style="font-size: 48px; font-weight: 800; line-height: 1.2; color: #0a2818; margin: 0;">Premium Member Benefits</h2>
			</div>

			<div class="row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 32px;">
				<!-- Feature Card 1 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">🤝</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Exclusive Networking</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Access premium networking events designed to create meaningful business relationships and strategic partnerships.</p>
					</div>
				</div>

				<!-- Feature Card 2 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white; animation-delay: 0.1s;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">💡</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Business Intelligence</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Access market insights, industry trends, and business resources exclusive to our premium members.</p>
					</div>
				</div>

				<!-- Feature Card 3 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white; animation-delay: 0.2s;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">🎓</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Professional Development</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Workshops, seminars, and training programs led by industry experts and thought leaders.</p>
					</div>
				</div>

				<!-- Feature Card 4 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white; animation-delay: 0.3s;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">🏅</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Recognition & Visibility</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Get featured in our member spotlight, publications, and community newsletters.</p>
					</div>
				</div>

				<!-- Feature Card 5 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white; animation-delay: 0.4s;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">📊</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Growth Support</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Personalized business mentoring and strategic growth consultation from industry veterans.</p>
					</div>
				</div>

				<!-- Feature Card 6 -->
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; background: white; animation-delay: 0.5s;">
					<div class="card-body p-5">
						<div style="font-size: 48px; margin-bottom: 20px;">🔗</div>
						<h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Strategic Partnerships</h3>
						<p style="color: #666; font-size: 15px; line-height: 1.6;">Connect with vetted partners and suppliers to expand your business network and operations.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================
	     UPCOMING EVENTS SECTION
	     ============================================ -->
	<section class="premium-section" style="padding: 120px 0;">
		<div class="container">
			<div style="text-align: center; margin-bottom: 80px; animation: fadeUpScale 0.8s ease-out;">
				<span style="display: inline-block; padding: 8px 16px; background: #f0f0f0; border-radius: 50px; font-size: 12px; font-weight: 600; color: #1a5f3f; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">Join Our Community</span>
				<h2 style="font-size: 48px; font-weight: 800; line-height: 1.2; color: #0a2818; margin: 0;">Upcoming Events</h2>
			</div>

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
				echo '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 32px;">';
				$delay = 0;
				while ( $events_query->have_posts() ) {
					$events_query->the_post();
					$event_date = get_post_meta( get_the_ID(), 'event_date', true );
					?>
					<div class="card scroll-reveal" style="border: none; overflow: hidden; animation-delay: <?php echo $delay; ?>s;">
						<div style="position: relative; height: 240px; overflow: hidden; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%);">
							<?php if ( has_post_thumbnail() ) { ?>
								<?php the_post_thumbnail( 'featured', array( 'style' => 'width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;' ) ); ?>
							<?php } else { ?>
								<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 64px;">📅</div>
							<?php } ?>
							<div style="position: absolute; top: 16px; right: 16px; background: #d4a574; color: white; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;">
								<?php echo $event_date ? esc_html( date_i18n( 'M d', $event_date ) ) : 'TBD'; ?>
							</div>
						</div>
						<div class="card-body p-4">
							<h3 class="h5" style="margin-bottom: 12px; font-size: 20px; font-weight: 700;"><?php the_title(); ?></h3>
							<p style="color: #666; font-size: 14px; margin-bottom: 16px; line-height: 1.6;"><?php echo wp_trim_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" style="color: #1a5f3f; font-weight: 600; text-decoration: none; font-size: 14px;">Learn More →</a>
						</div>
					</div>
					<?php
					$delay += 0.1;
				}
				echo '</div>';
				wp_reset_postdata();
			} else {
				echo '<div style="text-align: center; padding: 60px 0;"><p style="color: #999; font-size: 16px;">No upcoming events. Check back soon!</p></div>';
			}
			?>

			<div style="text-align: center; margin-top: 60px;">
				<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-primary" style="padding: 16px 40px; font-size: 16px; font-weight: 600; background: #1a5f3f; color: white; border: none; border-radius: 8px; text-decoration: none; transition: all 0.3s ease; cursor: pointer;">
					View All Events
				</a>
			</div>
		</div>
	</section>

	<!-- ============================================
	     TESTIMONIAL / SOCIAL PROOF
	     ============================================ -->
	<section class="premium-section" style="padding: 120px 0; background: linear-gradient(180deg, #f9fafb 0%, #ffffff 100%);">
		<div class="container">
			<div style="text-align: center; margin-bottom: 80px; animation: fadeUpScale 0.8s ease-out;">
				<h2 style="font-size: 48px; font-weight: 800; line-height: 1.2; color: #0a2818; margin: 0;">Member Success Stories</h2>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9;">
					<div class="card-body p-5">
						<div style="font-size: 32px; margin-bottom: 16px; color: #d4a574;">★★★★★</div>
						<p style="color: #666; font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
							"GMCC has been transformative for our business. The networking opportunities and resources have directly contributed to our 40% revenue growth."
						</p>
						<div style="display: flex; align-items: center; gap: 12px;">
							<div style="width: 48px; height: 48px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">SA</div>
							<div>
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Sarah Ahmed</p>
								<p style="margin: 0; font-size: 13px; color: #999;">CEO, TechStart Solutions</p>
							</div>
						</div>
					</div>
				</div>

				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; animation-delay: 0.1s;">
					<div class="card-body p-5">
						<div style="font-size: 32px; margin-bottom: 16px; color: #d4a574;">★★★★★</div>
						<p style="color: #666; font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
							"Professional, supportive, and results-driven. GMCC connected me with mentors who helped scale my business to a new level."
						</p>
						<div style="display: flex; align-items: center; gap: 12px;">
							<div style="width: 48px; height: 48px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">MK</div>
							<div>
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Mohammed Khan</p>
								<p style="margin: 0; font-size: 13px; color: #999;">Founder, Green Foods Inc.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; animation-delay: 0.2s;">
					<div class="card-body p-5">
						<div style="font-size: 32px; margin-bottom: 16px; color: #d4a574;">★★★★★</div>
						<p style="color: #666; font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
							"An elite community of entrepreneurs. The value far exceeds membership investment. Highly recommended for serious business owners."
						</p>
						<div style="display: flex; align-items: center; gap: 12px;">
							<div style="width: 48px; height: 48px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">AP</div>
							<div>
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Aisha Patel</p>
								<p style="margin: 0; font-size: 13px; color: #999;">Creative Director, Design Co.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================
	     FINAL CTA SECTION
	     ============================================ -->
	<section class="premium-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a2818 0%, #1a5f3f 50%, #2d8659 100%); position: relative; overflow: hidden;">
		<div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: rgba(212, 165, 116, 0.08); border-radius: 50%;"></div>
		<div style="position: absolute; bottom: 0; left: -50px; width: 250px; height: 250px; background: rgba(45, 134, 89, 0.15); border-radius: 50%;"></div>

		<div class="container" style="position: relative; z-index: 2; text-align: center;">
			<h2 style="font-size: 48px; font-weight: 800; color: white; margin-bottom: 24px; line-height: 1.2;">Ready to Transform Your Business?</h2>
			<p style="font-size: 20px; color: rgba(255, 255, 255, 0.85); margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">Join 500+ successful entrepreneurs in Georgia's premier Muslim business chamber.</p>

			<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-premium-cta" style="display: inline-block; padding: 18px 48px; font-size: 17px; font-weight: 700; background: #d4a574; color: #0a2818; border: none; border-radius: 8px; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(212, 165, 116, 0.3); cursor: pointer;">
				Start Your Membership Today
			</a>
		</div>
	</section>
</main>

<script>
	// Smooth scroll reveal animation
	document.addEventListener('DOMContentLoaded', function() {
		const reveals = document.querySelectorAll('.scroll-reveal');
		
		function reveal() {
			reveals.forEach(element => {
				const windowHeight = window.innerHeight;
				const elementTop = element.getBoundingClientRect().top;
				const elementVisible = 150;
				
				if (elementTop < windowHeight - elementVisible) {
					element.classList.add('revealed');
				}
			});
		}
		
		window.addEventListener('scroll', reveal);
		reveal(); // Initial call
		
		// Premium button hover effects
		const buttons = document.querySelectorAll('.btn-premium-primary, .btn-premium-secondary, .btn-premium-cta');
		buttons.forEach(button => {
			button.addEventListener('mouseover', function() {
				this.style.transform = 'translateY(-2px)';
				this.style.boxShadow = '0 15px 40px rgba(26, 95, 63, 0.25)';
			});
			button.addEventListener('mouseout', function() {
				this.style.transform = 'translateY(0)';
				this.style.boxShadow = this.classList.contains('btn-premium-primary') ? '0 10px 30px rgba(212, 165, 116, 0.2)' : 'none';
			});
		});

		// Sticky navbar blur effect on scroll
		const siteHeader = document.getElementById('site-header');
		window.addEventListener('scroll', function() {
			if (window.scrollY > 50) {
				if (siteHeader) {
					siteHeader.style.backdropFilter = 'blur(10px)';
					siteHeader.style.background = 'rgba(255, 255, 255, 0.95)';
					siteHeader.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
				}
			} else {
				if (siteHeader) {
					siteHeader.style.backdropFilter = 'none';
					siteHeader.style.background = 'white';
					siteHeader.style.boxShadow = 'none';
				}
			}
		});
	});
</script>

<?php
get_footer();