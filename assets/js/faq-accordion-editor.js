/**
 * Interactive FAQ Accordion — Elementor Editor Preview Script
 *
 * Handles widget re-initialisation inside the Elementor editor whenever the
 * widget is rendered, re-rendered, or its settings change.
 *
 * @package Interactive_FAQ_Accordion
 * @since   1.0.0
 */

(function () {
    'use strict';

    /**
     * Re-initialise a single FAQ accordion wrapper that lives inside the
     * given Elementor widget scope.
     *
     * @param {jQuery|HTMLElement} $scope  The widget's container element
     *                                     (jQuery in Elementor < 3.x, native in 3.x+).
     */
    function initWidgetPreview($scope) {
        // Normalise jQuery ➜ native element
        const scopeEl =
            $scope instanceof HTMLElement
                ? $scope
                : $scope && $scope[0]
                  ? $scope[0]
                  : null;

        if (!scopeEl) return;

        const wrapper = scopeEl.querySelector('.ifaq-wrapper');
        if (!wrapper) return;

        // Reset the initialised flag so the main script can pick it up again
        wrapper.removeAttribute('data-ifaq-initialised');

        // Close any currently open items to avoid stale max-heights
        const activeItems = wrapper.querySelectorAll('.ifaq-accordion-item.active');
        activeItems.forEach(function (item) {
            item.classList.remove('active');
            const answer = item.querySelector('.ifaq-answer');
            if (answer) {
                answer.style.maxHeight = '0px';
                answer.style.overflow = 'hidden';
                answer.style.opacity = '';
                answer.style.transition = 'none';
                answer.style.display = 'none';
            }
            const question = item.querySelector('.ifaq-question');
            if (question) {
                question.setAttribute('aria-expanded', 'false');
            }
        });

        // Force a small delay so the DOM is fully settled before re-init
        requestAnimationFrame(function () {
            // Dispatch a synthetic DOMContentLoaded-like trigger so the
            // main faq-accordion.js picks up the new wrapper automatically.
            // The main script also listens for the elementor hook below.
            document.dispatchEvent(new CustomEvent('ifaq:reinit'));
        });
    }

    /**
     * Wait until Elementor's frontend API is available, then register
     * our widget handler.
     */
    function onElementorReady() {
        if (
            typeof window.elementorFrontend === 'undefined' ||
            typeof window.elementorFrontend.hooks === 'undefined'
        ) {
            return;
        }

        // Fires every time our widget is rendered or re-rendered in the editor
        window.elementorFrontend.hooks.addAction(
            'frontend/element_ready/ifaq_accordion.default',
            initWidgetPreview
        );
    }

    // Elementor fires this event once its frontend helpers are bootstrapped
    window.addEventListener('elementor/frontend/init', onElementorReady);

    // Also listen on jQuery's version (Elementor < 3.7 compat)
    if (typeof jQuery !== 'undefined') {
        jQuery(window).on('elementor/frontend/init', onElementorReady);
    }

    // ----- Handle the custom reinit event from inside the editor ----------
    document.addEventListener('ifaq:reinit', function () {
        var wrappers = document.querySelectorAll('.ifaq-wrapper:not([data-ifaq-initialised])');
        wrappers.forEach(function (wrapper) {
            // The main script checks for this flag and will re-create the
            // IFAQAccordion instance.  We re-dispatch a "DOMContentLoaded"
            // equivalent.  However, the main IIFE may have already run, so we
            // manually invoke a global helper if it exists.  As a robust
            // fallback we simply load a new script element.
            wrapper.dataset.ifaqInitialised = 'true';

            // If the main script exposed a re-init mechanism via a custom
            // event listener, call it:
            var reinitEvent = new CustomEvent('ifaq:init-widget', {
                detail: { wrapper: wrapper }
            });
            document.dispatchEvent(reinitEvent);
        });
    });
})();
