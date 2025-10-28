/**
 * Aankomende Lessen Widget JavaScript
 */

(function() {
	'use strict';

	/**
	 * Initialize lesson cards
	 */
	function initLessonCards() {
		const cards = document.querySelectorAll('.al-lesson-card');

		cards.forEach(card => {
			const header = card.querySelector('.al-card-header');
			const content = card.querySelector('.al-card-content');
			const toggle = card.querySelector('.al-card-toggle');
			const accordionStyle = card.getAttribute('data-accordion-style');

			if (header && content && toggle) {
				// Set initial state based on accordion style
				const isExpanded = accordionStyle === 'expanded';
				updateCardState(card, content, toggle, isExpanded);

				// Add click handler to toggle button
				toggle.addEventListener('click', function(e) {
					e.stopPropagation();
					toggleCard(card, content, toggle);
				});

				// Add click handler to header (but not on toggle button)
				header.addEventListener('click', function(e) {
					// Prevent toggle if clicking on a link or the toggle button
					if (e.target.closest('a') || e.target.closest('.al-card-toggle')) {
						return;
					}

					toggleCard(card, content, toggle);
				});
			}
		});
	}

	/**
	 * Update card state
	 */
	function updateCardState(card, content, toggle, isExpanded) {
		if (isExpanded) {
			content.style.display = 'block';
			toggle.setAttribute('aria-expanded', 'true');
			card.classList.add('expanded');
		} else {
			content.style.display = 'none';
			toggle.setAttribute('aria-expanded', 'false');
			card.classList.remove('expanded');
		}
	}

	/**
	 * Toggle card expansion
	 */
	function toggleCard(card, content, toggle) {
		const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

		if (isExpanded) {
			// Collapse
			updateCardState(card, content, toggle, false);
			$('.al-card-toggle svg').hide();
		} else {
			// Expand
			updateCardState(card, content, toggle, true);
			$('.al-card-toggle svg').hide();
		}
	}

	/**
	 * Initialize on DOM ready
	 */
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initLessonCards);
	} else {
		initLessonCards();
	}

	/**
	 * Re-initialize when Elementor updates the widget (for editor)
	 */
	if (window.elementorFrontend) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/lesson_widget.default',
			function() {
				initLessonCards();
			}
		);
	}
})();

