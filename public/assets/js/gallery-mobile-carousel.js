(function () {
    const onReady = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
            return;
        }

        callback();
    };

    onReady(() => {
        const root = document.querySelector('[data-rps-gallery]');
        if (!root) return;

        const viewport = root.querySelector('[data-gallery-viewport]');
        const track = root.querySelector('[data-gallery-track]');
        const slides = Array.from(root.querySelectorAll('[data-gallery-slide]'));
        const filterBar = document.querySelector('.rps-gallery-filters');
        const filterButtons = filterBar ? Array.from(filterBar.querySelectorAll('[data-gallery-filter]')) : [];
        const prevButton = root.querySelector('[data-gallery-prev]');
        const nextButton = root.querySelector('[data-gallery-next]');
        const eyebrow = root.querySelector('[data-gallery-eyebrow]');
        const title = root.querySelector('[data-gallery-title]');
        const status = root.querySelector('[data-gallery-status]');
        const progress = root.querySelector('[data-gallery-progress]');
        const lightbox = document.querySelector('[data-gallery-lightbox]');
        const lightboxImage = lightbox?.querySelector('[data-lightbox-image]');
        const lightboxCaption = lightbox?.querySelector('[data-lightbox-caption]');
        const lightboxClose = lightbox?.querySelector('[data-lightbox-close]');
        const lightboxPrev = lightbox?.querySelector('[data-lightbox-prev]');
        const lightboxNext = lightbox?.querySelector('[data-lightbox-next]');
        const body = document.body;
        const mobileQuery = window.matchMedia('(max-width: 767px)');
        const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

        if (!viewport || !track || !slides.length) return;

        const state = {
            filter: 'all',
            visibleSlides: slides.slice(),
            activeSlide: slides[0],
            lightboxIndex: 0,
            isLightboxOpen: false,
            lastFocusedElement: null,
            scrollFrame: 0,
            resizeTimer: 0,
            pointerDown: false,
            pointerMoved: false,
            suppressClick: false,
            pointerStartX: 0,
            pointerStartY: 0,
            lightboxPointerDown: false,
            lightboxStartX: 0,
            lightboxStartY: 0
        };

        const shouldReduceMotion = () => reducedMotionQuery.matches;

        const getVisibleSlides = () => slides.filter((slide) => !slide.hidden);

        const updatePausedState = () => {
            root.classList.toggle('is-paused', document.hidden || state.isLightboxOpen);
        };

        const centerActiveSlide = (behavior = 'smooth') => {
            const activeSlide = state.activeSlide;
            if (!activeSlide || activeSlide.hidden) return;

            const scrollBehavior = shouldReduceMotion() ? 'auto' : behavior;

            if (mobileQuery.matches) {
                track.style.transform = '';
                const targetLeft = activeSlide.offsetLeft - ((viewport.clientWidth - activeSlide.offsetWidth) / 2);
                viewport.scrollTo({ left: targetLeft, behavior: scrollBehavior });
                return;
            }

            viewport.scrollLeft = 0;
            const activeCenter = activeSlide.offsetLeft + (activeSlide.offsetWidth / 2);
            const targetX = (viewport.clientWidth / 2) - activeCenter;
            track.style.transform = `translate3d(${Math.round(targetX)}px, 0, 0)`;
        };

        const updateSlideClasses = () => {
            const visibleSlides = state.visibleSlides;
            const activeIndex = visibleSlides.indexOf(state.activeSlide);

            slides.forEach((slide) => {
                slide.classList.remove('is-active', 'is-near', 'is-previous', 'is-next', 'is-far-previous', 'is-far-next');
                slide.removeAttribute('aria-current');
            });

            if (activeIndex < 0) return;

            const activeSlide = visibleSlides[activeIndex];
            activeSlide.classList.add('is-active');
            activeSlide.setAttribute('aria-current', 'true');

            if (visibleSlides.length > 1) {
                visibleSlides[(activeIndex - 1 + visibleSlides.length) % visibleSlides.length].classList.add('is-near', 'is-previous');
                visibleSlides[(activeIndex + 1) % visibleSlides.length].classList.add('is-near', 'is-next');
            }

            if (visibleSlides.length > 3) {
                visibleSlides[(activeIndex - 2 + visibleSlides.length) % visibleSlides.length].classList.add('is-far-previous');
                visibleSlides[(activeIndex + 2) % visibleSlides.length].classList.add('is-far-next');
            }
        };

        const updateMeta = () => {
            const visibleSlides = state.visibleSlides;
            const activeIndex = visibleSlides.indexOf(state.activeSlide);
            const activeSlide = state.activeSlide;
            const activeTitle = activeSlide?.dataset.title || 'School Gallery';
            const visibleCount = visibleSlides.length;

            if (eyebrow) {
                eyebrow.textContent = state.filter === 'all' ? 'All Moments' : 'Filtered Gallery';
            }

            if (title) {
                title.textContent = activeTitle;
            }

            if (status) {
                const countText = visibleCount === 1 ? 'photo' : 'photos';
                status.textContent = visibleCount
                    ? `Showing ${activeIndex + 1} of ${visibleCount} ${countText}`
                    : 'No photos in this category';
            }

            if (progress) {
                const progressWidth = visibleCount ? ((activeIndex + 1) / visibleCount) * 100 : 0;
                progress.style.width = `${Math.max(0, Math.min(100, progressWidth))}%`;
            }

            if (prevButton) {
                prevButton.disabled = activeIndex <= 0;
            }

            if (nextButton) {
                nextButton.disabled = activeIndex >= visibleCount - 1;
            }
        };

        const setActiveSlide = (slide, options = {}) => {
            if (!slide || slide.hidden) {
                slide = state.visibleSlides[0];
            }

            if (!slide) return;

            state.activeSlide = slide;
            updateSlideClasses();
            updateMeta();

            if (options.center !== false) {
                window.requestAnimationFrame(() => centerActiveSlide(options.behavior || 'smooth'));
            }
        };

        const moveActiveSlide = (direction) => {
            const visibleSlides = state.visibleSlides;
            if (!visibleSlides.length) return;

            const currentIndex = Math.max(0, visibleSlides.indexOf(state.activeSlide));
            const nextIndex = Math.max(0, Math.min(visibleSlides.length - 1, currentIndex + direction));
            setActiveSlide(visibleSlides[nextIndex]);
        };

        const applyFilter = (filter) => {
            state.filter = filter;

            slides.forEach((slide) => {
                slide.hidden = filter !== 'all' && slide.dataset.category !== filter;
            });

            state.visibleSlides = getVisibleSlides();

            filterButtons.forEach((button) => {
                const isActive = button.dataset.galleryFilter === filter;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', String(isActive));
            });

            const startingIndex = state.visibleSlides.length > 4 ? 2 : 0;
            setActiveSlide(state.visibleSlides[startingIndex], { behavior: 'auto' });
        };

        const renderLightbox = () => {
            if (!lightboxImage || !lightboxCaption) return;

            const slide = state.visibleSlides[state.lightboxIndex];
            const image = slide?.querySelector('img');
            if (!slide || !image) return;

            lightboxImage.src = image.currentSrc || image.src;
            lightboxImage.alt = image.alt || slide.dataset.caption || slide.dataset.title || 'Gallery image';
            lightboxImage.setAttribute('width', image.getAttribute('width') || '206');
            lightboxImage.setAttribute('height', image.getAttribute('height') || '206');
            lightboxCaption.textContent = slide.dataset.caption || image.alt || slide.dataset.title || '';
        };

        const showLightboxSlide = (direction) => {
            if (!state.visibleSlides.length) return;

            state.lightboxIndex = (state.lightboxIndex + direction + state.visibleSlides.length) % state.visibleSlides.length;
            const slide = state.visibleSlides[state.lightboxIndex];
            setActiveSlide(slide, { behavior: 'auto' });
            renderLightbox();
        };

        const openLightbox = (slide) => {
            if (!lightbox || !lightboxImage || !slide || slide.hidden) return;

            setActiveSlide(slide);
            state.lightboxIndex = Math.max(0, state.visibleSlides.indexOf(slide));
            state.isLightboxOpen = true;
            state.lastFocusedElement = document.activeElement;
            renderLightbox();
            body.classList.add('rps-gallery-lightbox-open');
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            updatePausedState();

            window.requestAnimationFrame(() => {
                lightboxClose?.focus({ preventScroll: true });
            });
        };

        const closeLightbox = () => {
            if (!state.isLightboxOpen || !lightbox) return;

            state.isLightboxOpen = false;
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            body.classList.remove('rps-gallery-lightbox-open');
            updatePausedState();

            if (state.lastFocusedElement && typeof state.lastFocusedElement.focus === 'function') {
                state.lastFocusedElement.focus({ preventScroll: true });
            }
        };

        const updateActiveFromMobileScroll = () => {
            state.scrollFrame = 0;

            if (!mobileQuery.matches || state.isLightboxOpen) return;

            const viewportRect = viewport.getBoundingClientRect();
            const viewportCenter = viewportRect.left + (viewportRect.width / 2);
            let closestSlide = null;
            let closestDistance = Number.POSITIVE_INFINITY;

            state.visibleSlides.forEach((slide) => {
                const slideRect = slide.getBoundingClientRect();
                const slideCenter = slideRect.left + (slideRect.width / 2);
                const distance = Math.abs(viewportCenter - slideCenter);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestSlide = slide;
                }
            });

            if (closestSlide && closestSlide !== state.activeSlide) {
                setActiveSlide(closestSlide, { center: false });
            }
        };

        const requestScrollSync = () => {
            if (state.scrollFrame) return;
            state.scrollFrame = window.requestAnimationFrame(updateActiveFromMobileScroll);
        };

        filterBar?.addEventListener('click', (event) => {
            const button = event.target.closest('[data-gallery-filter]');
            if (!button || !filterBar.contains(button)) return;

            applyFilter(button.dataset.galleryFilter || 'all');
        });

        prevButton?.addEventListener('click', () => moveActiveSlide(-1));
        nextButton?.addEventListener('click', () => moveActiveSlide(1));

        track.addEventListener('click', (event) => {
            const slide = event.target.closest('[data-gallery-slide]');
            if (!slide || !track.contains(slide) || slide.hidden) return;

            if (state.suppressClick) {
                event.preventDefault();
                return;
            }

            openLightbox(slide);
        });

        viewport.addEventListener('pointerdown', (event) => {
            state.pointerDown = true;
            state.pointerMoved = false;
            state.pointerStartX = event.clientX;
            state.pointerStartY = event.clientY;
        });

        viewport.addEventListener('pointermove', (event) => {
            if (!state.pointerDown) return;

            const deltaX = event.clientX - state.pointerStartX;
            const deltaY = event.clientY - state.pointerStartY;

            if (Math.hypot(deltaX, deltaY) > 8) {
                state.pointerMoved = true;
                viewport.classList.add('is-dragging');
            }
        });

        const finishPointer = () => {
            if (!state.pointerDown) return;

            if (state.pointerMoved) {
                state.suppressClick = true;
                window.setTimeout(() => {
                    state.suppressClick = false;
                }, 180);
            }

            state.pointerDown = false;
            state.pointerMoved = false;
            viewport.classList.remove('is-dragging');
        };

        viewport.addEventListener('pointerup', finishPointer);
        viewport.addEventListener('pointercancel', finishPointer);
        viewport.addEventListener('mouseleave', finishPointer);
        viewport.addEventListener('scroll', requestScrollSync, { passive: true });

        lightboxClose?.addEventListener('click', closeLightbox);
        lightboxPrev?.addEventListener('click', () => showLightboxSlide(-1));
        lightboxNext?.addEventListener('click', () => showLightboxSlide(1));

        lightbox?.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        lightbox?.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button')) return;

            state.lightboxPointerDown = true;
            state.lightboxStartX = event.clientX;
            state.lightboxStartY = event.clientY;
        });

        lightbox?.addEventListener('pointerup', (event) => {
            if (!state.lightboxPointerDown) return;

            const deltaX = event.clientX - state.lightboxStartX;
            const deltaY = event.clientY - state.lightboxStartY;
            state.lightboxPointerDown = false;

            if (Math.abs(deltaX) > 48 && Math.abs(deltaX) > Math.abs(deltaY)) {
                showLightboxSlide(deltaX < 0 ? 1 : -1);
            }
        });

        lightbox?.addEventListener('pointercancel', () => {
            state.lightboxPointerDown = false;
        });

        document.addEventListener('keydown', (event) => {
            if (!state.isLightboxOpen) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                closeLightbox();
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                showLightboxSlide(1);
            }

            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showLightboxSlide(-1);
            }
        });

        document.addEventListener('visibilitychange', updatePausedState);

        const recenterAfterLayoutChange = () => {
            window.clearTimeout(state.resizeTimer);
            state.resizeTimer = window.setTimeout(() => {
                setActiveSlide(state.activeSlide, { behavior: 'auto' });
            }, 120);
        };

        window.addEventListener('resize', recenterAfterLayoutChange, { passive: true });

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', recenterAfterLayoutChange);
            reducedMotionQuery.addEventListener('change', recenterAfterLayoutChange);
        } else {
            mobileQuery.addListener(recenterAfterLayoutChange);
            reducedMotionQuery.addListener(recenterAfterLayoutChange);
        }

        slides.forEach((slide) => {
            slide.setAttribute('draggable', 'false');
            slide.querySelector('img')?.setAttribute('draggable', 'false');
        });

        applyFilter('all');
        updatePausedState();
    });
})();
