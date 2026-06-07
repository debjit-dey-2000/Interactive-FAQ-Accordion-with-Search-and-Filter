/**
 * Interactive FAQ Accordion with Search — Front-end JavaScript
 *
 * Pure ES6 — no jQuery dependency.
 *
 * @package Interactive_FAQ_Accordion
 * @since   1.0.0
 */

(function () {
    'use strict';

    /* ======================================================================
       Utility helpers
       ====================================================================== */

    /**
     * Standard debounce — delays invoking `func` until `delay` ms have
     * elapsed since the last invocation.
     *
     * @param {Function} func
     * @param {number}   delay  Milliseconds.
     * @return {Function}
     */
    function debounce(func, delay) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => func.apply(this, args), delay);
        };
    }

    /**
     * Escape special regex characters in a string.
     *
     * @param {string} str
     * @return {string}
     */
    function escapeRegExp(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    /**
     * Strip HTML tags from a string (for plain-text search).
     *
     * @param {string} html
     * @return {string}
     */
    function stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    /**
     * Highlight `term` inside a DOM element by wrapping matches in
     * <mark class="ifaq-highlight">.
     *
     * Uses a TreeWalker to manipulate text nodes directly — never
     * touches innerHTML — so it is safe from XSS.
     *
     * @param {HTMLElement} element
     * @param {string}      term
     */
    function highlightText(element, term) {
        if (!term) return;

        const regex = new RegExp('(' + escapeRegExp(term) + ')', 'gi');
        const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT, null);
        const textNodes = [];

        while (walker.nextNode()) {
            textNodes.push(walker.currentNode);
        }

        textNodes.forEach((node) => {
            if (!regex.test(node.nodeValue)) return;
            // Reset lastIndex after .test()
            regex.lastIndex = 0;

            const fragment = document.createDocumentFragment();
            let lastIdx = 0;
            let match;

            while ((match = regex.exec(node.nodeValue)) !== null) {
                // Text before match
                if (match.index > lastIdx) {
                    fragment.appendChild(
                        document.createTextNode(node.nodeValue.slice(lastIdx, match.index))
                    );
                }

                // The highlighted match
                const mark = document.createElement('mark');
                mark.className = 'ifaq-highlight';
                mark.textContent = match[0];
                fragment.appendChild(mark);

                lastIdx = regex.lastIndex;
            }

            // Remaining text after last match
            if (lastIdx < node.nodeValue.length) {
                fragment.appendChild(document.createTextNode(node.nodeValue.slice(lastIdx)));
            }

            node.parentNode.replaceChild(fragment, node);
        });
    }

    /**
     * Remove all <mark class="ifaq-highlight"> wrappers from an element,
     * merging their text content back into neighbouring text nodes.
     *
     * @param {HTMLElement} element
     */
    function removeHighlights(element) {
        const marks = element.querySelectorAll('mark.ifaq-highlight');
        marks.forEach((mark) => {
            const parent = mark.parentNode;
            parent.replaceChild(document.createTextNode(mark.textContent), mark);
            parent.normalize(); // merge adjacent text nodes
        });
    }

    /**
     * Animate an element open using max-height.
     *
     * @param {HTMLElement} el
     * @param {number}      speed  Duration in ms.
     * @param {string}      type   'slide' | 'fade' | 'none'
     * @return {Promise}
     */
    function animateOpen(el, speed, type) {
        return new Promise((resolve) => {
            el.style.display = 'block';

            if (type === 'none' || speed === 0) {
                el.style.maxHeight = 'none';
                el.style.opacity = '1';
                resolve();
                return;
            }

            // Read scrollHeight before any write
            el.style.maxHeight = '0px';
            el.style.overflow = 'hidden';

            if (type === 'fade') {
                el.style.opacity = '0';
            }

            // Force reflow
            void el.offsetHeight;

            el.style.transition = [
                `max-height ${speed}ms ease`,
                type === 'fade' ? `opacity ${speed}ms ease` : ''
            ]
                .filter(Boolean)
                .join(', ');

            requestAnimationFrame(() => {
                el.style.maxHeight = el.scrollHeight + 'px';
                if (type === 'fade') {
                    el.style.opacity = '1';
                }
            });

            const onEnd = () => {
                el.removeEventListener('transitionend', onEnd);
                el.style.maxHeight = 'none';
                el.style.overflow = '';
                resolve();
            };

            el.addEventListener('transitionend', onEnd, { once: true });

            // Fallback in case transitionend never fires
            setTimeout(onEnd, speed + 50);
        });
    }

    /**
     * Animate an element closed using max-height.
     *
     * @param {HTMLElement} el
     * @param {number}      speed
     * @param {string}      type
     * @return {Promise}
     */
    function animateClose(el, speed, type) {
        return new Promise((resolve) => {
            if (type === 'none' || speed === 0) {
                el.style.maxHeight = '0px';
                el.style.opacity = '0';
                el.style.overflow = 'hidden';
                el.style.display = 'none';
                resolve();
                return;
            }

            // Pin the current height so the transition has a start value
            el.style.maxHeight = el.scrollHeight + 'px';
            el.style.overflow = 'hidden';

            // Force reflow
            void el.offsetHeight;

            el.style.transition = [
                `max-height ${speed}ms ease`,
                type === 'fade' ? `opacity ${speed}ms ease` : ''
            ]
                .filter(Boolean)
                .join(', ');

            requestAnimationFrame(() => {
                el.style.maxHeight = '0px';
                if (type === 'fade') {
                    el.style.opacity = '0';
                }
            });

            const onEnd = () => {
                el.removeEventListener('transitionend', onEnd);
                el.style.display = 'none';
                resolve();
            };

            el.addEventListener('transitionend', onEnd, { once: true });
            setTimeout(onEnd, speed + 50);
        });
    }

    /* ======================================================================
       IFAQAccordion Class
       ====================================================================== */

    class IFAQAccordion {
        /**
         * @param {HTMLElement} wrapper  The .ifaq-wrapper element.
         */
        constructor(wrapper) {
            if (!wrapper) return;
            this.wrapper = wrapper;

            // ------ Parse settings from data-* attributes -----------------
            // Helper to parse boolean attributes robustly
            const parseBool = (val) => val === 'yes' || val === 'true' || val === '1' || val === true || val === 1;

            this.settings = {
                accordionMode: wrapper.dataset.accordionMode || 'single',
                animationType: wrapper.dataset.animationType || 'slide',
                animationSpeed: parseInt(wrapper.dataset.animationSpeed, 10) || 400,
                enableSearch: parseBool(wrapper.dataset.enableSearch),
                enableFilter: parseBool(wrapper.dataset.enableFilter),
                enableAjax: parseBool(wrapper.dataset.enableAjax),
                minSearchChars: parseInt(wrapper.dataset.minSearchChars, 10) || parseInt(wrapper.dataset.minChars, 10) || 1,
                searchDelay: parseInt(wrapper.dataset.searchDelay, 10) || 300,
                searchInAnswers: parseBool(wrapper.dataset.searchInAnswers) || parseBool(wrapper.dataset.searchAnswers),
                highlightKeywords: parseBool(wrapper.dataset.highlightKeywords) || parseBool(wrapper.dataset.highlight),
                showResultCount: parseBool(wrapper.dataset.showResultCount) || parseBool(wrapper.dataset.showResults) || true,
                defaultOpen: wrapper.dataset.defaultOpen || '',
                defaultState: wrapper.dataset.defaultState || 'first',
                enableLoadMore: parseBool(wrapper.dataset.enableLoadMore),
                loadMoreLimit: parseInt(wrapper.dataset.loadMoreLimit, 10) || 10,
                loadMoreIncrement: parseInt(wrapper.dataset.loadMoreIncrement, 10) || 5,
                imageTransitionDuration: parseInt(wrapper.dataset.imageTransitionDuration, 10) || 400
            };

            // Localized data from WordPress
            const localized = window.ifaqData || {};
            this.ajaxUrl = localized.ajax_url || '';
            this.nonce = localized.nonce || '';

            // ------ Cache DOM references -----------------------------------
            this.accordion = wrapper.querySelector('.ifaq-accordion');
            this.items = wrapper.querySelectorAll('.ifaq-accordion-item');
            this.questions = wrapper.querySelectorAll('.ifaq-question');

            // Search
            this.searchWrapper = wrapper.querySelector('.ifaq-search-wrapper');
            this.searchInput = wrapper.querySelector('.ifaq-search-input');
            this.clearBtn = wrapper.querySelector('.ifaq-clear-btn');
            this.resultCount = wrapper.querySelector('.ifaq-result-count');

            // Filters
            this.filterBtns = wrapper.querySelectorAll('.ifaq-filter-btn');
            this.filterTabs = wrapper.querySelectorAll('.ifaq-filter-tab');
            this.filterDropdown = wrapper.querySelector('.ifaq-filter-dropdown');

            // Expand / Collapse
            this.expandAllBtn = wrapper.querySelector('.ifaq-expand-all-btn');
            this.collapseAllBtn = wrapper.querySelector('.ifaq-collapse-all-btn');

            // No-results
            this.noResults = wrapper.querySelector('.ifaq-no-results');

            // Load More
            this.loadMoreContainer = wrapper.querySelector('.ifaq-load-more-container');
            this.loadMoreBtn = wrapper.querySelector('.ifaq-load-more-btn');
            this.enableLoadMore = this.settings.enableLoadMore;
            this.loadMoreLimit = this.settings.loadMoreLimit;
            this.loadMoreIncrement = this.settings.loadMoreIncrement;

            // Internal state
            this._activeFilter = 'all';
            this._searchTerm = '';
            this._ajaxController = null; // AbortController for in-flight requests
            this._ajaxRequestId = 0;      // Monotonic counter to guard stale responses
            this.visibleLimit = this.loadMoreLimit;
            this.lastToShow = null;
            this.lastToHide = null;

            // ------ Bind events & initialise -------------------------------
            this._bindEvents();
            this._init();
        }

        /* ------------------------------------------------------------------
           Initialisation
           ------------------------------------------------------------------ */

        _init() {
            // Open default item(s) based on defaultState configuration
            if (this.settings.defaultState === 'first' && this.items.length > 0) {
                this.openItem(this.items[0]);
            } else if (this.settings.defaultState === 'expanded') {
                this.items.forEach((item) => this.openItem(item));
            } else if (this.settings.defaultOpen) {
                const indices = this.settings.defaultOpen.split(',').map((i) => parseInt(i.trim(), 10));
                indices.forEach((idx) => {
                    if (idx > 0) {
                        const item = this.items[idx - 1];
                        if (item) this.openItem(item);
                    }
                });
            }

            // Apply initial filtering and pagination
            this._applyFilters();
        }

        /* ------------------------------------------------------------------
           Event binding
           ------------------------------------------------------------------ */

        _bindEvents() {
            // Accordion questions — use event delegation on the accordion container
            if (this.accordion) {
                this.accordion.addEventListener('click', (e) => {
                    const question = e.target.closest('.ifaq-question');
                    if (question) {
                        e.preventDefault();
                        const item = question.closest('.ifaq-accordion-item');
                        if (item) this.toggleItem(item);
                    }
                });

                // Keyboard navigation
                this.accordion.addEventListener('keydown', (e) => this._handleKeyDown(e));
            }

            // Search
            if (this.searchInput && this.settings.enableSearch) {
                const debouncedSearch = debounce(() => this._handleSearch(), this.settings.searchDelay);
                
                this.searchInput.addEventListener('input', () => {
                    this._toggleClearButton();
                    
                    const term = this.searchInput.value;
                    // If they just type whitespace at the beginning, validate and trim
                    if (term.length > 0 && term.trim().length === 0) {
                        this.searchInput.classList.add('ifaq-search-error');
                        setTimeout(() => {
                            this.searchInput.classList.remove('ifaq-search-error');
                        }, 500);
                        return;
                    }
                    
                    debouncedSearch();
                });

                // Prevent form/page submission on pressing Enter and validate blank search
                this.searchInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const term = this.searchInput.value.trim();
                        if (term.length === 0) {
                            this.searchInput.classList.add('ifaq-search-error');
                            setTimeout(() => {
                                this.searchInput.classList.remove('ifaq-search-error');
                            }, 500);
                        } else {
                            this._handleSearch();
                        }
                    }
                });
            }

            // Clear button
            if (this.clearBtn) {
                this.clearBtn.addEventListener('click', () => this._clearSearch());
            }

            // Filter buttons
            if (this.filterBtns.length) {
                this.filterBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        this._setActiveFilterEl(this.filterBtns, btn);
                        this._activeFilter = btn.dataset.filter || 'all';
                        if (this._activeFilter === 'all') {
                            this._clearSearch(false);
                        } else {
                            this._onFilterChange();
                        }
                    });
                });
            }

            // Filter tabs
            if (this.filterTabs.length) {
                this.filterTabs.forEach((tab) => {
                    tab.addEventListener('click', () => {
                        this._setActiveFilterEl(this.filterTabs, tab);
                        this._activeFilter = tab.dataset.filter || 'all';
                        if (this._activeFilter === 'all') {
                            this._clearSearch(false);
                        } else {
                            this._onFilterChange();
                        }
                    });
                });
            }

            // Filter dropdown
            if (this.filterDropdown) {
                this.filterDropdown.addEventListener('change', () => {
                    this._activeFilter = this.filterDropdown.value || 'all';
                    if (this._activeFilter === 'all') {
                        this._clearSearch(false);
                    } else {
                        this._onFilterChange();
                    }
                });
            }

            // Expand / Collapse All
            if (this.expandAllBtn) {
                this.expandAllBtn.addEventListener('click', () => this.openAllItems());
            }
            if (this.collapseAllBtn) {
                this.collapseAllBtn.addEventListener('click', () => this.closeAllItems());
            }

            // Load More button click
            if (this.loadMoreBtn) {
                this.loadMoreBtn.addEventListener('click', () => {
                    this.visibleLimit += this.loadMoreIncrement;
                    if (this.lastToShow && this.lastToHide) {
                        this._updatePagination(this.lastToShow, this.lastToHide);
                    } else {
                        this._applyFilters();
                    }
                });
            }
        }

        /* ------------------------------------------------------------------
           Accordion toggle methods
           ------------------------------------------------------------------ */

        /**
         * Toggle an accordion item open or closed.
         *
         * @param {HTMLElement} item
         */
        toggleItem(item) {
            if (item.classList.contains('active')) {
                this.closeItem(item);
            } else {
                this.openItem(item);
            }
        }

        /**
         * Open a specific accordion item.
         *
         * @param {HTMLElement} item
         */
        openItem(item) {
            // In single mode close all others first
            if (this.settings.accordionMode === 'single') {
                this.items.forEach((other) => {
                    if (other !== item && other.classList.contains('active')) {
                        this.closeItem(other);
                    }
                });
            }

            const answer = item.querySelector('.ifaq-answer');
            const question = item.querySelector('.ifaq-question');
            if (!answer) return;

            item.classList.add('active');
            if (question) question.setAttribute('aria-expanded', 'true');
            answer.setAttribute('aria-hidden', 'false');

            animateOpen(answer, this.settings.animationSpeed, this.settings.animationType);

            // Handle Image Accordion layout updates
            const imageColumn = this.wrapper.querySelector('.ifaq-image-column');
            if (imageColumn) {
                const imageUrl = item.dataset.faqImage || '';
                const imageAlt = item.dataset.faqImageAlt || '';
                this.updateImage(imageColumn, imageUrl, imageAlt);
            }
        }

        /**
         * Update the sticky image in the Image Accordion column.
         *
         * @param {HTMLElement} imageColumn
         * @param {string}      imageUrl
         * @param {string}      imageAlt
         */
        updateImage(imageColumn, imageUrl, imageAlt) {
            const inner = imageColumn.querySelector('.ifaq-image-inner');
            if (!inner) return;

            const transitionType = imageColumn.dataset.imageTransition || 'fade';
            const oldEl = inner.querySelector('.ifaq-image-preview.ifaq-img-active, .ifaq-image-placeholder.ifaq-img-active');

            // If the new URL is empty and there's already a placeholder, or the new URL is the same as the current image's src, don't transition
            if (oldEl) {
                if (imageUrl && oldEl.src === imageUrl) {
                    return;
                }
                if (!imageUrl && oldEl.classList.contains('ifaq-image-placeholder')) {
                    return;
                }
            }

            // Create new image element or placeholder
            let newEl;
            if (imageUrl) {
                newEl = document.createElement('img');
                newEl.src = imageUrl;
                newEl.alt = imageAlt || '';
                newEl.className = `ifaq-image-preview ifaq-img-entering ifaq-transition-${transitionType}`;
            } else {
                newEl = document.createElement('div');
                newEl.className = `ifaq-image-placeholder ifaq-img-entering ifaq-transition-${transitionType}`;
            }

            // Append new element
            inner.appendChild(newEl);

            // Force reflow
            void newEl.offsetHeight;

            // Animate transition
            requestAnimationFrame(() => {
                newEl.classList.add('ifaq-img-active');
                newEl.classList.remove('ifaq-img-entering');

                if (oldEl) {
                    oldEl.classList.remove('ifaq-img-active');
                    oldEl.classList.add('ifaq-img-leaving');
                }
            });

            // Clean up old element after animation completes
            if (oldEl) {
                setTimeout(() => {
                    if (oldEl.parentNode === inner) {
                        inner.removeChild(oldEl);
                    }
                }, this.settings.imageTransitionDuration); // matches the transition duration in CSS
            }
        }

        /**
         * Close a specific accordion item.
         *
         * @param {HTMLElement} item
         */
        closeItem(item) {
            const answer = item.querySelector('.ifaq-answer');
            const question = item.querySelector('.ifaq-question');
            if (!answer) return;

            if (question) question.setAttribute('aria-expanded', 'false');
            answer.setAttribute('aria-hidden', 'true');

            animateClose(answer, this.settings.animationSpeed, this.settings.animationType).then(
                () => {
                    item.classList.remove('active');
                }
            );
        }

        /**
         * Close every accordion item.
         */
        closeAllItems() {
            this.items.forEach((item) => {
                if (item.classList.contains('active')) {
                    this.closeItem(item);
                }
            });
        }

        /**
         * Open every visible accordion item.
         */
        openAllItems() {
            this.items.forEach((item) => {
                if (!item.classList.contains('ifaq-hidden') && !item.classList.contains('active')) {
                    this.openItem(item);
                }
            });
        }

        /* ------------------------------------------------------------------
           Search
           ------------------------------------------------------------------ */

        _toggleClearButton() {
            if (!this.clearBtn) return;
            if (this.searchInput && this.searchInput.value.length > 0) {
                this.clearBtn.classList.add('ifaq-visible');
            } else {
                this.clearBtn.classList.remove('ifaq-visible');
            }
        }

        _clearSearch(focusInput = true) {
            if (this.searchInput) this.searchInput.value = '';
            this._searchTerm = '';
            this.visibleLimit = this.loadMoreLimit;
            this._toggleClearButton();
            this._removeAllHighlights();
            this._applyFilters();
            this._updateResultCount(-1);
            if (focusInput && this.searchInput) this.searchInput.focus();
        }

        /**
         * Master search handler — called (debounced) on every input event.
         */
        _handleSearch() {
            const term = (this.searchInput ? this.searchInput.value : '').trim();
            this._searchTerm = term;
            this.visibleLimit = this.loadMoreLimit;

            if (term.length < this.settings.minSearchChars) {
                this._removeAllHighlights();
                this._applyFilters(); // re-apply category filter only
                this._updateResultCount(-1);
                return;
            }

            if (this.settings.enableAjax && this.ajaxUrl) {
                this._ajaxSearch(term);
            } else {
                this._clientSearch(term);
            }
        }

        /**
         * Client-side search.
         *
         * @param {string} term
         */
        _clientSearch(term) {
            const lowerTerm = term.toLowerCase();
            let matchCount = 0;

            this._removeAllHighlights();

            const toHide = [];
            const toShow = [];

            this.items.forEach((item) => {
                const questionEl = item.querySelector('.ifaq-question-text');
                const answerEl = item.querySelector('.ifaq-answer-inner');
                const questionText = questionEl ? questionEl.textContent.toLowerCase() : '';
                const answerText =
                    this.settings.searchInAnswers && answerEl
                        ? answerEl.textContent.toLowerCase()
                        : '';

                const isMatch =
                    questionText.indexOf(lowerTerm) !== -1 ||
                    answerText.indexOf(lowerTerm) !== -1;

                // Also apply category filter
                const matchesCategory = this._itemMatchesCategory(item);

                if (isMatch && matchesCategory) {
                    toShow.push(item);
                    matchCount++;

                    // Highlight
                    if (this.settings.highlightKeywords) {
                        if (questionEl) highlightText(questionEl, term);
                        if (this.settings.searchInAnswers && answerEl) {
                            highlightText(answerEl, term);
                        }
                    }
                } else {
                    toHide.push(item);
                }
            });

            this._updatePagination(toShow, toHide);

            this._updateResultCount(matchCount);
            this._toggleNoResults(matchCount === 0);
        }

        /**
         * AJAX-based search using the Fetch API.
         *
         * @param {string} term
         */
        _ajaxSearch(term) {
            // Abort any in-flight request
            if (this._ajaxController) {
                this._ajaxController.abort();
            }
            this._ajaxController = new AbortController();

            // Record start time to enforce minimum skeleton display duration
            // Increment request counter to guard against stale callbacks
            const requestId = ++this._ajaxRequestId;
            const MIN_SKELETON_MS = 3000;
            const skeletonStartTime = Date.now();

            // Gather FAQ data from the DOM
            const faqData = [];
            this.items.forEach((item, index) => {
                const questionEl = item.querySelector('.ifaq-question-text');
                const answerEl = item.querySelector('.ifaq-answer-inner');
                faqData.push({
                    index: index,
                    question: questionEl ? questionEl.textContent : '',
                    answer: answerEl ? answerEl.textContent : '',
                    category: item.dataset.category || ''
                });
            });

            // Build settings object with current category filter
            const settings = {};
            if (this._activeFilter && this._activeFilter !== 'all') {
                settings.category = this._activeFilter;
            }

            const formData = new FormData();
            formData.append('action', 'ifaq_search_faqs');
            formData.append('nonce', this.nonce);
            formData.append('search_term', term);
            formData.append('faq_data', JSON.stringify(faqData));
            formData.append('settings', JSON.stringify(settings));
            formData.append('search_in_answers', this.settings.searchInAnswers ? '1' : '0');

            // Show loading state on search input
            if (this.searchWrapper) this.searchWrapper.classList.add('ifaq-loading');

            // Show skeleton placeholders and hide real items during AJAX
            const visibleItemCount = this._countVisibleItems();
            this._createSkeletons(visibleItemCount);

            // Add skeleton loading overlay class to the image column
            const imageInner = this.wrapper.querySelector('.ifaq-image-inner');
            if (imageInner) {
                imageInner.classList.add('ifaq-image-skeleton-active');
            }
            this.items.forEach((item) => {
                if (!item.classList.contains('ifaq-hidden')) {
                    item.classList.add('ifaq-exit-active');
                }
            });
            setTimeout(() => {
                this.items.forEach((item) => {
                    item.classList.add('ifaq-hidden');
                    item.classList.remove('ifaq-exit-active');
                });
            }, 260);

            /**
             * Ensures the skeleton loading UI is visible for at least
             * MIN_SKELETON_MS before removing it. Calculates how long
             * the request took and waits any remaining time.
             */
            const _resolveAfterMinDuration = () => {
                const elapsed = Date.now() - skeletonStartTime;
                const remaining = Math.max(0, MIN_SKELETON_MS - elapsed);
                return new Promise((resolve) => setTimeout(resolve, remaining));
            };

            fetch(this.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                body: formData,
                signal: this._ajaxController.signal
            })
                .then((res) => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })
                .then((data) => _resolveAfterMinDuration().then(() => ({ data, requestId })))
                .then(({ data, requestId: rid }) => {
                    // Stale response — a newer request has superseded this one
                    if (rid !== this._ajaxRequestId) return;

                    if (this.searchWrapper) this.searchWrapper.classList.remove('ifaq-loading');
                    this._removeSkeletons();

                    // Remove skeleton loading overlay class from the image column
                    const imageInner = this.wrapper.querySelector('.ifaq-image-inner');
                    if (imageInner) {
                        imageInner.classList.remove('ifaq-image-skeleton-active');
                    }

                    if (data.success) {
                        let matched = null;
                        if (Array.isArray(data.data)) {
                            matched = data.data;
                        } else if (data.data && Array.isArray(data.data.matched_indices)) {
                            matched = data.data.matched_indices;
                        }

                        if (matched) {
                            this._applyAjaxResults(matched, term);
                        }
                    }
                })
                .catch((err) => {
                    if (err.name === 'AbortError') return; // expected on rapid typing
                    _resolveAfterMinDuration().then(() => {
                        // Stale response — a newer request has superseded this one
                        if (this._ajaxRequestId !== requestId) return;
                        if (this.searchWrapper) this.searchWrapper.classList.remove('ifaq-loading');
                        this._removeSkeletons();

                        // Remove skeleton loading overlay class from the image column
                        const imageInner = this.wrapper.querySelector('.ifaq-image-inner');
                        if (imageInner) {
                            imageInner.classList.remove('ifaq-image-skeleton-active');
                        }

                        // Fallback to client search on error
                        this._clientSearch(term);
                    });
                });
        }

        /**
         * Apply results returned from AJAX search.
         *
         * @param {number[]} matchedIndices  Array of matched FAQ indices.
         * @param {string}   term            The search term.
         */
        _applyAjaxResults(matchedIndices, term) {
            const indexSet = new Set(matchedIndices);
            let matchCount = 0;

            this._removeAllHighlights();

            const toHide = [];
            const toShow = [];

            this.items.forEach((item, idx) => {
                const matchesCategory = this._itemMatchesCategory(item);
                if (indexSet.has(idx) && matchesCategory) {
                    toShow.push(item);
                    matchCount++;

                    if (this.settings.highlightKeywords) {
                        const questionEl = item.querySelector('.ifaq-question-text');
                        const answerEl = item.querySelector('.ifaq-answer-inner');
                        if (questionEl) highlightText(questionEl, term);
                        if (this.settings.searchInAnswers && answerEl) {
                            highlightText(answerEl, term);
                        }
                    }
                } else {
                    toHide.push(item);
                }
            });

            this._updatePagination(toShow, toHide);

            this._updateResultCount(matchCount);
            this._toggleNoResults(matchCount === 0);
        }

        /**
         * Count how many items are currently visible (not hidden).
         *
         * @return {number}
         */
        _countVisibleItems() {
            let count = 0;
            this.items.forEach((item) => {
                if (!item.classList.contains('ifaq-hidden')) count++;
            });
            return count || this.items.length;
        }

        _removeAllHighlights() {
            this.items.forEach((item) => {
                removeHighlights(item);
            });
        }

        /**
         * Update the visible result-count label.
         *
         * @param {number} count  -1 to hide the label entirely.
         */
        _updateResultCount(count) {
            if (!this.resultCount || !this.settings.showResultCount) return;

            if (count <= 0) {
                this.resultCount.textContent = '';
                this.resultCount.style.display = 'none';
                return;
            }

            this.resultCount.style.display = 'block';
            this.resultCount.textContent =
                count === 1
                    ? '1 result found'
                    : count + ' results found';
        }

        /* ------------------------------------------------------------------
           Category filters
           ------------------------------------------------------------------ */

        /**
         * Check whether an item matches the currently active category filter.
         *
         * @param {HTMLElement} item
         * @return {boolean}
         */
        _itemMatchesCategory(item) {
            if (this._activeFilter === 'all' || !this._activeFilter) return true;
            const cats = (item.dataset.category || '').split(',').map((c) => c.trim().toLowerCase());
            return cats.indexOf(this._activeFilter.toLowerCase()) !== -1;
        }

        /**
         * Apply current category filter (+ search term if present).
         */
        _applyFilters() {
            const term = this._searchTerm;
            const hasSearch = term.length >= this.settings.minSearchChars;
            let visibleCount = 0;

            this._removeAllHighlights();

            const toHide = [];
            const toShow = [];

            this.items.forEach((item) => {
                const matchesCategory = this._itemMatchesCategory(item);

                let matchesSearch = true;
                if (hasSearch) {
                    const lowerTerm = term.toLowerCase();
                    const questionEl = item.querySelector('.ifaq-question-text');
                    const answerEl = item.querySelector('.ifaq-answer-inner');
                    const qText = questionEl ? questionEl.textContent.toLowerCase() : '';
                    const aText =
                        this.settings.searchInAnswers && answerEl
                            ? answerEl.textContent.toLowerCase()
                            : '';
                    matchesSearch =
                        qText.indexOf(lowerTerm) !== -1 || aText.indexOf(lowerTerm) !== -1;
                }

                if (matchesCategory && matchesSearch) {
                    toShow.push(item);
                    visibleCount++;

                    if (hasSearch && this.settings.highlightKeywords) {
                        const questionEl = item.querySelector('.ifaq-question-text');
                        const answerEl = item.querySelector('.ifaq-answer-inner');
                        if (questionEl) highlightText(questionEl, term);
                        if (this.settings.searchInAnswers && answerEl) {
                            highlightText(answerEl, term);
                        }
                    }
                } else {
                    toHide.push(item);
                }
            });

            this._updatePagination(toShow, toHide);

            if (hasSearch) {
                this._updateResultCount(visibleCount);
            }
            this._toggleNoResults(visibleCount === 0);
        }

        _onFilterChange() {
            this.visibleLimit = this.loadMoreLimit;
            const term = this._searchTerm;

            if (this.settings.enableAjax && this.ajaxUrl) {
                // Trigger AJAX search/filter so the server handles it with skeleton loading
                this._ajaxSearch(term);
            } else {
                this._applyFilters();
            }
        }

        /**
         * Set the active class on the correct filter element.
         *
         * @param {NodeList} list  All filter elements in the group.
         * @param {HTMLElement} el  The clicked element.
         */
        _setActiveFilterEl(list, el) {
            list.forEach((item) => item.classList.remove('active'));
            el.classList.add('active');
        }

        /**
         * Update Load More pagination, revealing visible matched items
         * and hiding pagination-overflow items.
         *
         * @param {HTMLElement[]} toShow  Matched items.
         * @param {HTMLElement[]} toHide  Unmatched items.
         */
        _updatePagination(toShow, toHide) {
            // Save state for clicking Load More later
            this.lastToShow = toShow;
            this.lastToHide = toHide;

            if (!this.enableLoadMore) {
                // Unmatched items: close if active, then animate hide
                toHide.forEach((item) => {
                    if (item.classList.contains('active')) {
                        this.closeItem(item);
                    }
                });
                this._hideItemsAnimated(toHide);
                this._showItemsAnimated(toShow);

                // Sync active item and image column
                const hasActiveMatched = toShow.some((item) => item.classList.contains('active'));
                if (!hasActiveMatched && toShow.length > 0) {
                    this.openItem(toShow[0]);
                } else if (toShow.length === 0) {
                    const imageColumn = this.wrapper.querySelector('.ifaq-image-column');
                    if (imageColumn) {
                        this.updateImage(imageColumn, '', '');
                    }
                }

                if (this.loadMoreContainer) {
                    this.loadMoreContainer.style.display = 'none';
                }
                return;
            }

            // Unmatched items: remove load-more-hidden, close if active, and animate hide
            toHide.forEach((item) => {
                item.classList.remove('ifaq-load-more-hidden');
                if (item.classList.contains('active')) {
                    this.closeItem(item);
                }
            });
            this._hideItemsAnimated(toHide);

            // Matched items: slice by visibleLimit
            const actualShow = toShow.slice(0, this.visibleLimit);
            const paginateHide = toShow.slice(this.visibleLimit);

            // Items to show under pagination: remove load-more-hidden and animate
            actualShow.forEach((item) => {
                item.classList.remove('ifaq-load-more-hidden');
            });
            this._showItemsAnimated(actualShow);

            // Sync active item and image column among visible matches
            const hasActiveMatched = actualShow.some((item) => item.classList.contains('active'));
            if (!hasActiveMatched && actualShow.length > 0) {
                this.openItem(actualShow[0]);
            } else if (actualShow.length === 0) {
                const imageColumn = this.wrapper.querySelector('.ifaq-image-column');
                if (imageColumn) {
                    this.updateImage(imageColumn, '', '');
                }
            }

            // Items to hide under pagination: add load-more-hidden and close if active
            paginateHide.forEach((item) => {
                item.classList.add('ifaq-load-more-hidden');
                item.classList.remove('ifaq-hidden', 'ifaq-exit-active', 'ifaq-enter-active');
                if (item.classList.contains('active')) {
                    this.closeItem(item);
                }
            });

            // Toggle Load More button container visibility
            if (this.loadMoreContainer) {
                if (paginateHide.length > 0) {
                    this.loadMoreContainer.style.display = 'flex';
                } else {
                    this.loadMoreContainer.style.display = 'none';
                }
            }
        }

        /* ------------------------------------------------------------------
           Animated hide / show helpers
           ------------------------------------------------------------------ */

        /**
         * Hide items with a smooth exit animation (fade + shrink).
         * After the transition completes, sets display:none via .ifaq-hidden.
         *
         * @param {HTMLElement[]} items
         */
        _hideItemsAnimated(items) {
            if (!items || !items.length) return;
            items.forEach((item) => {
                item.classList.add('ifaq-exit-active');
            });

            setTimeout(() => {
                items.forEach((item) => {
                    item.classList.add('ifaq-hidden');
                    item.classList.remove('ifaq-exit-active');
                });
            }, 260); // slightly > CSS transition duration (250ms)
        }

        /**
         * Show items with a smooth enter animation (fade + slide in).
         *
         * @param {HTMLElement[]} items
         */
        _showItemsAnimated(items) {
            if (!items || !items.length) return;

            items.forEach((item) => {
                item.classList.remove('ifaq-hidden');
                item.classList.add('ifaq-enter-active');
            });

            // Force reflow so the browser registers the starting state
            void this.accordion.offsetHeight;

            items.forEach((item) => {
                item.classList.remove('ifaq-enter-active');
            });
        }

        /* ------------------------------------------------------------------
           Skeleton loading helpers
           ------------------------------------------------------------------ */

        /**
         * Create skeleton placeholder items inside `.ifaq-accordion` to
         * mimic the look of real FAQ items while an AJAX request is in flight.
         *
         * @param {number} count  Number of skeletons to create.
         */
        _createSkeletons(count) {
            this._removeSkeletons();

            const maxSkeletons = Math.max(3, Math.min(count || 5, 10));
            const fragment = document.createDocumentFragment();

            for (let i = 0; i < maxSkeletons; i++) {
                const el = document.createElement('div');
                el.className = 'ifaq-accordion-item ifaq-skeleton';
                el.innerHTML =
                    '<div class="ifaq-skeleton-inner">' +
                        '<div class="ifaq-skeleton-header">' +
                            '<div class="ifaq-skeleton-toggle"></div>' +
                            '<div class="ifaq-skeleton-line-header"></div>' +
                        '</div>' +
                    '</div>';
                fragment.appendChild(el);
            }

            this.accordion.appendChild(fragment);
        }

        /**
         * Remove all skeleton placeholders from the accordion.
         */
        _removeSkeletons() {
            const skeletons = this.accordion.querySelectorAll('.ifaq-skeleton');
            skeletons.forEach((el) => el.remove());
        }

        /* ------------------------------------------------------------------
           No-results message
           ------------------------------------------------------------------ */

        /**
         * @param {boolean} show
         */
        _toggleNoResults(show) {
            if (!this.noResults) return;
            if (show) {
                this.noResults.classList.add('ifaq-visible');
                this.wrapper.classList.add('ifaq-no-results-active');
            } else {
                this.noResults.classList.remove('ifaq-visible');
                this.wrapper.classList.remove('ifaq-no-results-active');
            }
        }

        /* ------------------------------------------------------------------
           Keyboard navigation
           ------------------------------------------------------------------ */

        /**
         * @param {KeyboardEvent} e
         */
        _handleKeyDown(e) {
            const target = e.target;
            if (!target.classList.contains('ifaq-question')) return;

            const visibleQuestions = Array.from(this.questions).filter(
                (q) => !q.closest('.ifaq-accordion-item').classList.contains('ifaq-hidden')
            );
            const currentIdx = visibleQuestions.indexOf(target);
            if (currentIdx === -1) return;

            let nextIdx;

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    nextIdx = (currentIdx + 1) % visibleQuestions.length;
                    visibleQuestions[nextIdx].focus();
                    break;

                case 'ArrowUp':
                    e.preventDefault();
                    nextIdx =
                        (currentIdx - 1 + visibleQuestions.length) % visibleQuestions.length;
                    visibleQuestions[nextIdx].focus();
                    break;

                case 'Home':
                    e.preventDefault();
                    visibleQuestions[0].focus();
                    break;

                case 'End':
                    e.preventDefault();
                    visibleQuestions[visibleQuestions.length - 1].focus();
                    break;

                case 'Enter':
                case ' ':
                    e.preventDefault();
                    this.toggleItem(target.closest('.ifaq-accordion-item'));
                    break;

                default:
                    break;
            }
        }
    }

    /* ======================================================================
       Initialisation
       ====================================================================== */

    /**
     * Find all FAQ wrappers on the page and instantiate the class.
     */
    function initAll() {
        const wrappers = document.querySelectorAll('.ifaq-wrapper');
        wrappers.forEach((wrapper) => {
            // Avoid double-init
            if (wrapper.dataset.ifaqInitialised) return;
            wrapper.dataset.ifaqInitialised = 'true';
            new IFAQAccordion(wrapper);
        });
    }

    // Standard page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Elementor front-end: re-init when widgets render
    if (typeof window.elementorFrontend !== 'undefined') {
        window.addEventListener('elementor/frontend/init', () => {
            if (
                window.elementorFrontend &&
                typeof window.elementorFrontend.hooks !== 'undefined'
            ) {
                window.elementorFrontend.hooks.addAction(
                    'frontend/element_ready/ifaq_accordion.default',
                    ($scope) => {
                        const wrapper = $scope instanceof HTMLElement
                            ? $scope.querySelector('.ifaq-wrapper')
                            : $scope[0]
                              ? $scope[0].querySelector('.ifaq-wrapper')
                              : null;
                        if (wrapper) {
                            wrapper.removeAttribute('data-ifaq-initialised');
                            new IFAQAccordion(wrapper);
                        }
                    }
                );
            }
        });
    }
})();
