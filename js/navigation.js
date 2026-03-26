/**
 * Navigation Functionality
 * Sticky header, mobile menu toggle, dropdown menus
 *
 * @package GMCC_Theme
 */

document.addEventListener('DOMContentLoaded', function() {
	const navToggle = document.getElementById('nav-toggle');
	const navMenu = document.getElementById('nav-menu');
	const navItems = document.querySelectorAll('.nav-items > li');

	// Mobile Menu Toggle
	if (navToggle) {
		navToggle.addEventListener('click', function() {
			navToggle.classList.toggle('active');
			navMenu.classList.toggle('active');
			
			// Update aria-expanded
			const isExpanded = navToggle.classList.contains('active');
			navToggle.setAttribute('aria-expanded', isExpanded);
		});
	}

	// Close mobile menu when clicking on a link
	const navLinks = document.querySelectorAll('.nav-items a');
	navLinks.forEach(link => {
		link.addEventListener('click', function(event) {
			// Don't close if link has submenu
			const parent = this.closest('li');
			if (parent && parent.classList.contains('menu-item-has-children')) {
				// Handle dropdown toggle on mobile
				if (window.innerWidth <= 992) {
					event.preventDefault();
					parent.classList.toggle('active');
				}
				return;
			}

			// Close menu for regular links on mobile
			if (window.innerWidth <= 992) {
				navToggle.classList.remove('active');
				navMenu.classList.remove('active');
				navToggle.setAttribute('aria-expanded', false);
			}
		});
	});

	// Handle dropdowns with keyboard (accessibility)
	navItems.forEach(item => {
		const link = item.querySelector('a');
		if (item.classList.contains('menu-item-has-children')) {
			link.addEventListener('keydown', function(event) {
				if (event.key === 'Enter' || event.key === ' ') {
					if (window.innerWidth <= 992) {
						event.preventDefault();
						item.classList.toggle('active');
					}
				}
				if (event.key === 'ArrowDown') {
					event.preventDefault();
					const submenu = item.querySelector('ul');
					if (submenu) {
						const firstLink = submenu.querySelector('a');
						if (firstLink) firstLink.focus();
					}
				}
			});
		}
	});

	// Sticky header effect on scroll
	const siteHeader = document.getElementById('site-header');
	let scrollTimeout;

	window.addEventListener('scroll', function() {
		clearTimeout(scrollTimeout);
		
		if (window.scrollY > 100) {
			siteHeader.classList.add('scrolled');
		} else {
			siteHeader.classList.remove('scrolled');
		}

		scrollTimeout = setTimeout(function() {
			// Animation complete
		}, 100);
	}, { passive: true });

	// Close mobile menu when pressing Escape
	document.addEventListener('keydown', function(event) {
		if (event.key === 'Escape' && navMenu && navMenu.classList.contains('active')) {
			navToggle.classList.remove('active');
			navMenu.classList.remove('active');
			navToggle.setAttribute('aria-expanded', false);
		}
	});

	// Handle window resize
	window.addEventListener('resize', function() {
		if (window.innerWidth > 992) {
			// Reset mobile menu on resize to desktop
			navToggle.classList.remove('active');
			navMenu.classList.remove('active');
			navToggle.setAttribute('aria-expanded', false);
			
			// Close all mobile dropdowns
			navItems.forEach(item => {
				item.classList.remove('active');
			});
		}
	});

	// Smooth scroll when clicking anchor links
	const anchorLinks = document.querySelectorAll('a[href^="#"]');
	anchorLinks.forEach(link => {
		link.addEventListener('click', function(e) {
			const href = this.getAttribute('href');
			if (href === '#') return;
			
			const target = document.querySelector(href);
			if (target) {
				e.preventDefault();
				const headerHeight = siteHeader ? siteHeader.offsetHeight : 0;
				const targetPosition = target.offsetTop - headerHeight;
				
				window.scrollTo({
					top: targetPosition,
					behavior: 'smooth'
				});
			}
		});
	});

	// Highlight active menu item based on scroll position
	function updateActiveMenuItem() {
		const sections = document.querySelectorAll('[id]');
		const headerHeight = siteHeader ? siteHeader.offsetHeight : 0;
		let currentActive = null;

		sections.forEach(section => {
			const sectionTop = section.offsetTop - headerHeight - 100;
			const sectionBottom = sectionTop + section.offsetHeight;
			
			if (window.scrollY >= sectionTop && window.scrollY < sectionBottom) {
				const sectionId = section.getAttribute('id');
				const menuLink = document.querySelector(`a[href="#${sectionId}"]`);
				
				if (menuLink) {
					currentActive = menuLink.closest('li');
				}
			}
		});

		// Remove active class from all items
		navItems.forEach(item => {
			item.classList.remove('active');
		});

		// Add active class to current item
		if (currentActive) {
			currentActive.classList.add('active');
		}
	}

	window.addEventListener('scroll', updateActiveMenuItem, { passive: true });
});

// Polyfill for older browsers
if (!Element.prototype.closest) {
	Element.prototype.closest = function(s) {
		let el = this;
		do {
			if (el.matches(s)) return el;
			el = el.parentElement || el.parentNode;
		} while (el !== null && el.nodeType === 1);
		return null;
	};
}
