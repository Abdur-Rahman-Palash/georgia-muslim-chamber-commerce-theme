<?php
/**
 * Ultra-Premium Homepage Template
 * 
 * Designed to compete with Stripe, Notion, Apple
 * 
 * Template Name: Homepage Premium
 *
 * @package DEMO_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- ============================================
     ULTRA-PREMIUM HERO SECTION
     ============================================ -->
<section class="hero-premium" style="background: linear-gradient(135deg, #0a2818 0%, #1a5f3f 35%, #27a873 70%, #2d8659 100%); position: relative; overflow: hidden; min-height: 100vh; display: flex; align-items: center;">
	<!-- Enhanced animated background elements -->
	<div class="hero-blob blob-1" style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: rgba(212, 165, 116, 0.08); border-radius: 50%; animation: floatSlow 6s ease-in-out infinite;"></div>
	<div class="hero-blob blob-2" style="position: absolute; bottom: 0; left: -50px; width: 250px; height: 250px; background: rgba(45, 134, 89, 0.15); border-radius: 50%; animation: floatSlow 8s ease-in-out infinite;"></div>
	<div class="hero-blob blob-3" style="position: absolute; top: 50%; left: 20%; width: 150px; height: 150px; background: rgba(212, 165, 116, 0.06); border-radius: 50%; animation: floatSlow 10s ease-in-out infinite;"></div>

	<!-- Floating geometric shapes -->
	<div class="floating-shape shape-1" style="position: absolute; top: 15%; right: 15%; width: 60px; height: 60px; background: rgba(212, 165, 116, 0.1); transform: rotate(45deg); animation: floatRotate 12s ease-in-out infinite;"></div>
	<div class="floating-shape shape-2" style="position: absolute; bottom: 20%; right: 25%; width: 40px; height: 40px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; animation: floatRotate 15s ease-in-out infinite;"></div>

	<!-- Stats overlay -->
	<div class="hero-stats-overlay" style="position: absolute; top: 40px; right: 40px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 16px; padding: 24px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
		<div style="text-align: center;">
			<div style="font-size: 28px; font-weight: 800; color: #1a5f3f; margin-bottom: 4px;">500+</div>
			<div style="font-size: 12px; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">Active Members</div>
		</div>
	</div>

	<div class="container" style="position: relative; z-index: 2;">
		<div class="row align-items-center">
			<div class="col-lg-7">
				<div class="hero-content" style="animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0s;">
					<span class="badge-premium" style="display: inline-block; padding: 10px 20px; background: rgba(212, 165, 116, 0.2); border: 1px solid rgba(212, 165, 116, 0.4); color: #d4a574; border-radius: 50px; font-size: 13px; font-weight: 600; letter-spacing: 0.8px; margin-bottom: 32px; text-transform: uppercase; backdrop-filter: blur(10px);">✨ Empowering Business Leaders</span>

					<h1 style="font-size: clamp(48px, 8vw, 72px); font-weight: 900; color: white; line-height: 1.05; margin-bottom: 32px; letter-spacing: -2px; text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);">Build, Connect,<br><span style="color: #d4a574;">Thrive</span></h1>

					<p style="font-size: clamp(18px, 2.5vw, 22px); color: rgba(255, 255, 255, 0.9); line-height: 1.7; margin-bottom: 48px; max-width: 650px; font-weight: 400;">Join XYZ organization and unlock exclusive opportunities, strategic partnerships, and resources to accelerate your business growth.</p>

					<div class="cta-group" style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/join/' ) ); ?>" class="btn btn-premium-primary" style="padding: 18px 48px; font-size: 17px; font-weight: 700; background: linear-gradient(135deg, #d4a574 0%, #c4996a 100%); color: #0a2818; border: none; border-radius: 12px; text-decoration: none; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 12px 40px rgba(212, 165, 116, 0.3); cursor: pointer; position: relative; overflow: hidden;">
							<span style="position: relative; z-index: 2;">Become a Member</span>
							<div style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent); transition: left 0.6s; z-index: 1;"></div>
						</a>
						<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-premium-secondary" style="padding: 18px 48px; font-size: 17px; font-weight: 600; background: transparent; color: white; border: 2px solid rgba(255, 255, 255, 0.8); border-radius: 12px; text-decoration: none; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; backdrop-filter: blur(10px);">
							Learn More →
						</a>
					</div>

					<!-- Trust indicators -->
					<div class="trust-indicators" style="margin-top: 48px; display: flex; align-items: center; gap: 24px; opacity: 0.8;">
						<div style="display: flex; align-items: center; gap: 8px;">
							<div style="width: 8px; height: 8px; background: #d4a574; border-radius: 50%;"></div>
							<span style="color: rgba(255, 255, 255, 0.8); font-size: 14px;">10+ Years of Excellence</span>
						</div>
						<div style="display: flex; align-items: center; gap: 8px;">
							<div style="width: 8px; height: 8px; background: #d4a574; border-radius: 50%;"></div>
							<span style="color: rgba(255, 255, 255, 0.8); font-size: 14px;">50+ Annual Events</span>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-5" style="animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.3s;">
				<div class="hero-image-container" style="position: relative;">
					<div style="border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1); transform: perspective(1000px) rotateY(-5deg) rotateX(2deg); transition: transform 0.6s ease;">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/hero image.png' ); ?>" alt="<?php esc_attr_e( 'Our local hero image', 'gmcc-theme' ); ?>" style="width: 100%; height: auto; object-fit: cover; display: block; min-height: 420px; filter: brightness(1.05) contrast(1.1);">
					</div>
					<!-- Floating achievement badge -->
					<div class="achievement-badge" style="position: absolute; top: -20px; right: -20px; background: linear-gradient(135deg, #d4a574 0%, #c4996a 100%); color: #0a2818; padding: 12px 16px; border-radius: 50px; font-size: 12px; font-weight: 700; box-shadow: 0 8px 24px rgba(212, 165, 116, 0.3); animation: pulse 3s ease-in-out infinite;">
						🏆 Top Rated 2024
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Scroll indicator -->
	<div class="scroll-indicator" style="position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%); animation: bounce 2s infinite;">
		<div style="width: 24px; height: 36px; border: 2px solid rgba(255, 255, 255, 0.6); border-radius: 12px; display: flex; justify-content: center;">
			<div style="width: 2px; height: 8px; background: rgba(255, 255, 255, 0.6); border-radius: 1px; margin-top: 6px; animation: scrollDown 2s infinite;"></div>
		</div>
	</div>
</section>

<!-- ============================================
     TRUST & CREDIBILITY BAR - Enhanced Premium
     ============================================ -->
<section class="trust-bar-premium" style="padding: 80px 0; background: linear-gradient(135deg, rgba(248, 250, 252, 0.8) 0%, rgba(241, 245, 249, 0.9) 50%, rgba(255, 255, 255, 0.95) 100%); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(26, 95, 63, 0.08); position: relative; overflow: hidden;">
	<!-- Subtle background pattern -->
	<div class="trust-pattern" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; opacity: 0.03; background-image: radial-gradient(circle at 25% 25%, #1a5f3f 2px, transparent 2px), radial-gradient(circle at 75% 75%, #d4a574 1px, transparent 1px); background-size: 40px 40px;"></div>

	<div class="container" style="position: relative; z-index: 2;">
		<!-- Trust Header -->
		<div class="trust-header" style="text-align: center; margin-bottom: 60px;">
			<div class="trust-badge" style="display: inline-flex; align-items: center; gap: 12px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); color: white; padding: 12px 24px; border-radius: 50px; font-size: 14px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 20px; box-shadow: 0 8px 24px rgba(26, 95, 63, 0.2);">
				<span style="width: 8px; height: 8px; background: #d4a574; border-radius: 50%; animation: pulse 2s infinite;"></span>
				Trusted by Business Leaders
			</div>
			<h2 style="font-size: 28px; font-weight: 700; color: #1a5f3f; margin-bottom: 12px; letter-spacing: -0.5px;">Proven Impact & Excellence</h2>
			<p style="color: #666; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.6;">Join a network that delivers real results, backed by years of successful partnerships and measurable business growth.</p>
		</div>

		<!-- Enhanced Stats Grid -->
		<div class="trust-stats-premium" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; text-align: center;">
			<div class="stat-card" style="background: white; padding: 40px 30px; border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); border: 1px solid rgba(26, 95, 63, 0.05); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.1s; opacity: 0;">
				<div class="stat-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #1a5f3f 0%, #27a873 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 8px 24px rgba(26, 95, 63, 0.2);">
					<span style="font-size: 28px;">👥</span>
				</div>
				<div class="stat-number" style="font-size: 56px; font-weight: 900; color: #1a5f3f; margin-bottom: 12px; letter-spacing: -1px;">500+</div>
				<div class="stat-label" style="color: #666; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Active Members</div>
				<div class="stat-description" style="color: #888; font-size: 14px; line-height: 1.5;">Growing community of successful Muslim business professionals</div>
			</div>

			<div class="stat-card" style="background: white; padding: 40px 30px; border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); border: 1px solid rgba(26, 95, 63, 0.05); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.2s; opacity: 0;">
				<div class="stat-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #d4a574 0%, #c4996a 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 8px 24px rgba(212, 165, 116, 0.2);">
					<span style="font-size: 28px;">📅</span>
				</div>
				<div class="stat-number" style="font-size: 56px; font-weight: 900; color: #1a5f3f; margin-bottom: 12px; letter-spacing: -1px;">50+</div>
				<div class="stat-label" style="color: #666; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Events Annually</div>
				<div class="stat-description" style="color: #888; font-size: 14px; line-height: 1.5;">Networking, educational, and community-building events</div>
			</div>

			<div class="stat-card" style="background: white; padding: 40px 30px; border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); border: 1px solid rgba(26, 95, 63, 0.05); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.3s; opacity: 0;">
				<div class="stat-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #27a873 0%, #2d8659 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 8px 24px rgba(39, 168, 115, 0.2);">
					<span style="font-size: 28px;">🏆</span>
				</div>
				<div class="stat-number" style="font-size: 56px; font-weight: 900; color: #1a5f3f; margin-bottom: 12px; letter-spacing: -1px;">10+</div>
				<div class="stat-label" style="color: #666; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Years of Excellence</div>
				<div class="stat-description" style="color: #888; font-size: 14px; line-height: 1.5;">Established track record of business success and community impact</div>
			</div>

			<div class="stat-card" style="background: white; padding: 40px 30px; border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); border: 1px solid rgba(26, 95, 63, 0.05); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeUpScale 0.8s ease-out forwards; animation-delay: 0.4s; opacity: 0;">
				<div class="stat-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #1a5f3f 0%, #d4a574 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 8px 24px rgba(26, 95, 63, 0.2);">
					<span style="font-size: 28px;">💰</span>
				</div>
				<div class="stat-number" style="font-size: 56px; font-weight: 900; color: #1a5f3f; margin-bottom: 12px; letter-spacing: -1px;">$50M+</div>
				<div class="stat-label" style="color: #666; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Business Facilitated</div>
				<div class="stat-description" style="color: #888; font-size: 14px; line-height: 1.5;">Total business value created through our network connections</div>
			</div>
		</div>

		<!-- Trust Indicators Row -->
		<div class="trust-indicators-row" style="margin-top: 60px; display: flex; justify-content: center; align-items: center; gap: 40px; flex-wrap: wrap;">
			<div class="trust-indicator" style="display: flex; align-items: center; gap: 12px; color: #666; font-size: 14px; font-weight: 500;">
				<div style="width: 20px; height: 20px; background: linear-gradient(135deg, #1a5f3f, #27a873); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: bold;">✓</div>
				<span>Verified Results</span>
			</div>
			<div class="trust-indicator" style="display: flex; align-items: center; gap: 12px; color: #666; font-size: 14px; font-weight: 500;">
				<div style="width: 20px; height: 20px; background: linear-gradient(135deg, #d4a574, #c4996a); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1a5f3f; font-size: 10px; font-weight: bold;">★</div>
				<span>Premium Network</span>
			</div>
			<div class="trust-indicator" style="display: flex; align-items: center; gap: 12px; color: #666; font-size: 14px; font-weight: 500;">
				<div style="width: 20px; height: 20px; background: linear-gradient(135deg, #27a873, #2d8659); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: bold;">🏆</div>
				<span>Award Winning</span>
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

					<p style="font-size: 18px; line-height: 1.7; color: #555; margin-bottom: 32px;">We believe in creating a thriving ecosystem where entrepreneurs can connect, collaborate, and achieve their business goals while building a stronger, more inclusive community.</p>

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
				<img src="<?php echo esc_url( get_template_directory_uri() . '/images/mission.png' ); ?>" alt="<?php esc_attr_e( 'Our Mission', 'gmcc-theme' ); ?>" class="img-fluid rounded" style="width: 100%; height: auto; max-height: 520px; object-fit: cover; box-shadow: 0 12px 26px rgba(0,0,0,0.25);">
			</div>
		</div>
	</section>

	<!-- ============================================
	     PREMIUM FEATURES / VALUE SECTION
	     ============================================ -->
	<section class="premium-section" style="padding: 120px 0; background: linear-gradient(180deg, #f9fafb 0%, #ffffff 100%);">
		<div class="container">
			<div style="text-align: center; margin-bottom: 80px; animation: fadeUpScale 0.8s ease-out;">
				<span style="display: inline-block; padding: 8px 16px; background: #e8f5e9; border-radius: 50px; font-size: 12px; font-weight: 600; color: #1a5f3f; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">Why Choose Us</span>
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
				<h2 style="font-size: 48px; font-weight: 800; line-height: 1.2; color: #0a2818; margin: 0;">Success Stories</h2>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9;">
					<div class="card-body p-5">
						<div style="font-size: 32px; margin-bottom: 16px; color: #d4a574;">★★★★★</div>
						<p style="color: #666; font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
							"The chamber has been transformative for our business. The networking opportunities and resources have directly contributed to our 40% revenue growth."
						</p>
						<div style="display: flex; align-items: center; gap: 12px;">
							<div style="width: 48px; height: 48px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">SJ</div>
							<div>
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Sarah Johnson</p>
								<p style="margin: 0; font-size: 13px; color: #999;">CEO, TechStart Solutions</p>
							</div>
						</div>
					</div>
				</div>

				<div class="card scroll-reveal" style="border: 1px solid #e8f5e9; animation-delay: 0.1s;">
					<div class="card-body p-5">
						<div style="font-size: 32px; margin-bottom: 16px; color: #d4a574;">★★★★★</div>
						<p style="color: #666; font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
							"Professional, supportive, and results-driven. The chamber connected me with mentors who helped scale my business to a new level."
						</p>
						<div style="display: flex; align-items: center; gap: 12px;">
							<div style="width: 48px; height: 48px; background: linear-gradient(135deg, #1a5f3f 0%, #2d8659 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">MK</div>
							<div>
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Michael Khan</p>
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
								<p style="margin: 0; font-weight: 600; color: #0a2818;">Anna Patel</p>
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
			<p style="font-size: 20px; color: rgba(255, 255, 255, 0.85); margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">Join 500+ successful entrepreneurs in our premier business chamber.</p>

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