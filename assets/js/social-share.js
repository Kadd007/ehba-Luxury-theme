/**
 * EHBA Social Share Functionality
 * 
 * Handles social sharing button interactions and copy-to-clipboard functionality
 * for performance-optimized social sharing across all business areas.
 * 
 * @package ehba-luxury-academy
 */

(function() {
	'use strict';

	// Wait for DOM to be ready
	document.addEventListener('DOMContentLoaded', function() {
		initSocialShare();
	});

	/**
	 * Initialize social share functionality
	 */
	function initSocialShare() {
		initCopyToClipboard();
		initShareTracking();
		initMobileOptimization();
	}

	/**
	 * Initialize copy-to-clipboard functionality
	 */
	function initCopyToClipboard() {
		const copyButtons = document.querySelectorAll('.ehba-social-share-button.copy-link');

		copyButtons.forEach(function(button) {
			button.addEventListener('click', function(e) {
				e.preventDefault();

				const url = window.location.href;
				const postId = this.closest('.ehba-social-share').dataset.postId;
				const buttonId = 'copy-link-' + postId;

				// Use native Clipboard API if available
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(url).then(function() {
						showCopyFeedback(buttonId);
					}).catch(function() {
						fallbackCopyToClipboard(url, buttonId);
					});
				} else {
					fallbackCopyToClipboard(url, buttonId);
				}
			});
		});
	}

	/**
	 * Fallback copy-to-clipboard for older browsers
	 * 
	 * @param {string} text - Text to copy
	 * @param {string} buttonId - Button element ID
	 */
	function fallbackCopyToClipboard(text, buttonId) {
		const textArea = document.createElement('textarea');
		textArea.value = text;
		document.body.appendChild(textArea);
		textArea.select();

		try {
			document.execCommand('copy');
			showCopyFeedback(buttonId);
		} catch (err) {
			console.error('Failed to copy:', err);
		}

		document.body.removeChild(textArea);
	}

	/**
	 * Show visual feedback for copy-to-clipboard action
	 * 
	 * @param {string} buttonId - Button element ID
	 */
	function showCopyFeedback(buttonId) {
		const button = document.getElementById(buttonId);

		if (!button) {
			return;
		}

		const originalLabel = button.querySelector('.label').textContent;
		const copiedText = typeof ehlaSocialShare !== 'undefined' ? ehlaSocialShare.copied : 'Copied!';

		// Update button text
		button.querySelector('.label').textContent = copiedText;
		button.classList.add('copied');

		// Reset after 2 seconds
		setTimeout(function() {
			button.querySelector('.label').textContent = originalLabel;
			button.classList.remove('copied');
		}, 2000);
	}

	/**
	 * Initialize share event tracking for analytics
	 */
	function initShareTracking() {
		const shareButtons = document.querySelectorAll('.ehba-social-share-button');

		shareButtons.forEach(function(button) {
			button.addEventListener('click', function(e) {
				// Skip tracking for copy button
				if (this.classList.contains('copy-link')) {
					return;
				}

				// Track social share event
				trackShareEvent(this);
			});
		});
	}

	/**
	 * Track social share event for analytics
	 * 
	 * @param {Element} button - Share button element
	 */
	function trackShareEvent(button) {
		const shareButton = button.closest('.ehba-social-share');
		const postId = shareButton ? shareButton.dataset.postId : 0;
		const platform = getSocialPlatform(button);

		// Push to GTM data layer if available
		if (typeof dataLayer !== 'undefined') {
			dataLayer.push({
				'event': 'social_share',
				'post_id': postId,
				'platform': platform,
				'timestamp': new Date().toISOString()
			});
		}
	}

	/**
	 * Determine social platform from button class
	 * 
	 * @param {Element} button - Share button element
	 * @return {string} Platform name
	 */
	function getSocialPlatform(button) {
		const classes = button.className;

		if (classes.includes('facebook')) {
			return 'facebook';
		} else if (classes.includes('twitter')) {
			return 'twitter';
		} else if (classes.includes('linkedin')) {
			return 'linkedin';
		} else if (classes.includes('whatsapp')) {
			return 'whatsapp';
		} else if (classes.includes('pinterest')) {
			return 'pinterest';
		}

		return 'unknown';
	}

	/**
	 * Optimize social sharing for mobile devices
	 */
	function initMobileOptimization() {
		const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

		if (!isMobile) {
			return;
		}

		// Add mobile-optimized class
		const shareContainers = document.querySelectorAll('.ehba-social-share');
		shareContainers.forEach(function(container) {
			container.classList.add('is-mobile');
		});

		// Use native share API if available
		if (navigator.share) {
			updateShareButtonsForNativeShare();
		}
	}

	/**
	 * Update share buttons to use native Share API on mobile
	 */
	function updateShareButtonsForNativeShare() {
		const shareButtons = document.querySelectorAll('.ehba-social-share-button:not(.copy-link)');

		shareButtons.forEach(function(button) {
			button.addEventListener('click', function(e) {
				e.preventDefault();

				const title = document.title;
				const metaDesc = document.querySelector('meta[name="description"]');
				const text = metaDesc ? metaDesc.content : '';
				const url = window.location.href;

				navigator.share({
					title: title,
					text: text,
					url: url
				}).catch(function() {
					// Fall back to normal share if user cancels
				});
			});
		});
	}

	/**
	 * Lazy load social proof images
	 */
	function lazyLoadSocialProof() {
		const images = document.querySelectorAll('.ehba-social-proof img[loading="lazy"]');

		if ('IntersectionObserver' in window) {
			const imageObserver = new IntersectionObserver(function(entries, observer) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting) {
						const img = entry.target;
						img.src = img.dataset.src || img.src;
						img.removeAttribute('loading');
						observer.unobserve(img);
					}
				});
			});

			images.forEach(function(img) {
				imageObserver.observe(img);
			});
		}
	}

	// Initialize lazy loading when page loads
	window.addEventListener('load', lazyLoadSocialProof);

})();
