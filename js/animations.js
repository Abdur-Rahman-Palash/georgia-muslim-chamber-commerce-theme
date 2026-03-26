/**
 * Premium Micro-Interactions & Animations
 * Handles scroll reveals, smooth transitions, and premium effects
 * 
 * Comparable to: Apple, Stripe, Notion
 * 
 * @package GMCC_Theme
 */

(function() {
	'use strict';

	// =====================================
	// SCROLL REVEAL WITH INTERSECTION OBSERVER
	// =====================================

	const initScrollReveal = () => {
		// Options for Intersection Observer
		const observerOptions = {
			threshold: 0.15, // Trigger when 15% visible
			rootMargin: '0px 0px -50px 0px' // Trigger slightly before fully in view
		};

		// Create Intersection Observer
		const observer = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					// Add revealed class to trigger animation
					entry.target.classList.add('revealed');
					
					// Optional: Stop observing after reveal to improve performance
					observer.unobserve(entry.target);
				}
			});
		}, observerOptions);

		// Observe all scroll reveal elements
		const scrollRevealElements = document.querySelectorAll('.scroll-reveal, .scroll-reveal-stagger');
		scrollRevealElements.forEach((element) => {
			observer.observe(element);
		});
	};

	// =====================================
	// STICKY HEADER BLUR & SHADOW EFFECT
	// =====================================

	const initStickyHeaderEffect = () => {
		const siteHeader = document.getElementById('site-header');
		
		if (!siteHeader) return;

		// Use passive event listener for better scroll performance
		window.addEventListener('scroll', () => {
			const scrolled = window.scrollY > 60;
			
			if (scrolled) {
				siteHeader.classList.add('scrolled');
			} else {
				siteHeader.classList.remove('scrolled');
			}
		}, { passive: true });

		// Reduce motion preference
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			siteHeader.style.transition = 'none';
		}
	};

	// =====================================
	// SMOOTH BUTTON INTERACTIONS
	// =====================================

	const initButtonInteractions = () => {
		const buttons = document.querySelectorAll('.btn');

		buttons.forEach((button) => {
			// Add ripple effect on click
			button.addEventListener('click', (e) => {
				// Create ripple element
				const ripple = document.createElement('span');
				const rect = button.getBoundingClientRect();
				const size = Math.max(rect.width, rect.height);
				const x = e.clientX - rect.left - size / 2;
				const y = e.clientY - rect.top - size / 2;

				ripple.style.width = ripple.style.height = size + 'px';
				ripple.style.left = x + 'px';
				ripple.style.top = y + 'px';
				ripple.classList.add('ripple');

				// Clear existing ripples
				const existingRipple = button.querySelector('.ripple');
				if (existingRipple) {
					existingRipple.remove();
				}

				button.appendChild(ripple);
			});

			// Prevent multiple simultaneous clicks
			button.addEventListener('click', function(e) {
				if (this.classList.contains('is-loading')) {
					e.preventDefault();
				}
			});
		});
	};

	// =====================================
	// SMOOTH SCROLL FOR ANCHOR LINKS
	// =====================================

	const initSmoothScroll = () => {
		const anchorLinks = document.querySelectorAll('a[href^="#"]');

		anchorLinks.forEach((link) => {
			link.addEventListener('click', (e) => {
				const href = link.getAttribute('href');
				
				// Only handle valid anchors
				if (href === '#' || href === '') return;

				const target = document.querySelector(href);
				if (!target) return;

				e.preventDefault();

				// Smooth scroll with offset for header
				const headerHeight = document.getElementById('site-header')?.offsetHeight || 0;
				const targetPosition = target.offsetTop - headerHeight - 20;

				window.scrollTo({
					top: targetPosition,
					behavior: 'smooth'
				});
			});
		});
	};

	// =====================================
	// CARD HOVER EFFECTS ENHANCEMENT
	// =====================================

	const initCardEnhancements = () => {
		const cards = document.querySelectorAll('.card, .event-card, .article-card, .testimonial-card');

		cards.forEach((card) => {
			// Add smooth transition helpers
			card.style.willChange = 'transform, box-shadow';

			// Prevent layout shift on hover
			const computedStyle = window.getComputedStyle(card);
			if (computedStyle.position === 'static') {
				card.style.position = 'relative';
			}
		});
	};

	// =====================================
	// PARALLAX SCROLL EFFECT (Subtle)
	// =====================================

	const initSubtleParallax = () => {
		const parallaxElements = document.querySelectorAll('[data-parallax]');

		if (parallaxElements.length === 0) return;

		const handleParallax = () => {
			parallaxElements.forEach((element) => {
				const speed = parseFloat(element.getAttribute('data-parallax')) || 0.5;
				const yPos = window.scrollY * speed;
				element.style.transform = `translateY(${yPos}px)`;
			});
		};

		window.addEventListener('scroll', handleParallax, { passive: true });
	};

	// =====================================
	// CONTENT FADE-IN ON LOAD
	// =====================================

	const initPageLoadAnimation = () => {
		const main = document.querySelector('main');
		
		if (!main) return;

		// Fade in main content
		main.style.opacity = '0';
		main.style.animation = 'smoothFadeUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
	};

	// =====================================
	// FORM FIELD FOCUS STATES
	// =====================================

	const initFormInteractions = () => {
		const inputs = document.querySelectorAll('input, textarea, select');

		inputs.forEach((input) => {
			// Add focus styling class
			input.addEventListener('focus', function() {
				this.classList.add('is-focused');
			});

			input.addEventListener('blur', function() {
				this.classList.remove('is-focused');
				if (this.value) {
					this.classList.add('has-value');
				}
			});

			// Persist filled state on page load
			if (input.value) {
				input.classList.add('has-value');
			}
		});
	};

	// =====================================
	// LINK HOVER PREPARATION
	// =====================================

	const initLinkEnhancements = () => {
		const links = document.querySelectorAll('a:not(.btn)');

		links.forEach((link) => {
			// Skip certain link types
			if (link.classList.contains('skip-to-content')) return;
			if (link.getAttribute('href', '').startsWith('#')) return;

			// Add smooth transition
			link.style.transition = 'color 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), text-decoration 0.3s ease';
		});
	};

	// =====================================
	// INITIALIZE ALL ON DOM READY
	// =====================================

	const init = () => {
		// Check if page is ready
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', () => {
				initScrollReveal();
				initStickyHeaderEffect();
				initButtonInteractions();
				initSmoothScroll();
				initCardEnhancements();
				initSubtleParallax();
				initPageLoadAnimation();
				initFormInteractions();
				initLinkEnhancements();
			});
		} else {
			// DOM already loaded
			initScrollReveal();
			initStickyHeaderEffect();
			initButtonInteractions();
			initSmoothScroll();
			initCardEnhancements();
			initSubtleParallax();
			initPageLoadAnimation();
			initFormInteractions();
			initLinkEnhancements();
		}
	};

	// =====================================
	// UTILITY - REQUEST ANIMATION FRAME HELPER
	// =====================================

	const requestAnimationFramePromise = () => {
		return new Promise(resolve => requestAnimationFrame(resolve));
	};

	// =====================================
	// HANDLE PREFERS-REDUCED-MOTION
	// =====================================

	const handlePrefersReducedMotion = () => {
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			// Remove all animations for users who prefer reduced motion
			const style = document.createElement('style');
			style.innerHTML = `
				* {
					animation-duration: 0.01ms !important;
					animation-iteration-count: 1 !important;
					transition-duration: 0.01ms !important;
				}
			`;
			document.head.appendChild(style);
		}
	};

	// Initialize when ready
	handlePrefersReducedMotion();
	init();

})();

// =====================================
// RIPPLE EFFECT CSS (Injected)
// =====================================

(function() {
	const style = document.createElement('style');
	style.innerHTML = `
		.btn {
			position: relative;
		}

		.btn .ripple {
			position: absolute;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.5);
			transform: scale(0);
			animation: rippleOut 0.6s ease-out;
			pointer-events: none;
		}

		@keyframes rippleOut {
			to {
				transform: scale(4);
				opacity: 0;
			}
		}

		/* Form input focus state */
		input:is-focused,
		textarea:is-focused,
		select:is-focused {
			box-shadow: 0 0 0 3px rgba(26, 95, 63, 0.1);
		}

		/* Reduced motion preferences */
		@media (prefers-reduced-motion: reduce) {
			*,
			*::before,
			*::after {
				animation-duration: 0.01ms !important;
				animation-iteration-count: 1 !important;
				transition-duration: 0.01ms !important;
				scroll-behavior: auto !important;
			}
		}
	`;
	document.head.appendChild(style);
})();
