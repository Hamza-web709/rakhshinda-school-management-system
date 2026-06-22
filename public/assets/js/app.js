document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;

    const publicHeader = document.querySelector('.rgs-header');
    const publicNavbar = document.querySelector('.rgs-navbar');
    const publicMenuToggle = document.getElementById('rgsMenuToggle');
    const publicNavMenu = document.getElementById('rgsNavMenu');

    if (document.querySelector('.rgs-login-page')) {
        body.classList.add('rgs-auth-standalone');
    }

    if (publicHeader && publicNavbar) {
        const setHeaderState = () => {
            publicHeader.classList.toggle('rgs-header-scrolled', window.scrollY > 80);
        };

        if ('IntersectionObserver' in window) {
            const sentinel = document.createElement('span');
            sentinel.className = 'rgs-nav-sentinel';
            sentinel.setAttribute('aria-hidden', 'true');
            document.body.prepend(sentinel);

            const headerObserver = new IntersectionObserver((entries) => {
                const entry = entries[0];
                publicHeader.classList.toggle('rgs-header-scrolled', !entry.isIntersecting);
            });

            headerObserver.observe(sentinel);
        }

        window.addEventListener('scroll', setHeaderState, { passive: true });
        setHeaderState();
    }

    if (publicMenuToggle && publicNavMenu) {
        const closePublicMenu = () => {
            publicMenuToggle.classList.remove('active');
            publicNavMenu.classList.remove('active');
            publicMenuToggle.setAttribute('aria-expanded', 'false');
            body.classList.remove('rgs-nav-open');
        };

        publicMenuToggle.addEventListener('click', () => {
            const isOpen = publicNavMenu.classList.toggle('active');
            publicMenuToggle.classList.toggle('active', isOpen);
            publicMenuToggle.setAttribute('aria-expanded', String(isOpen));
            body.classList.toggle('rgs-nav-open', isOpen);
        });

        publicNavMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closePublicMenu);
        });

        document.addEventListener('click', (event) => {
            if (!publicNavMenu.classList.contains('active')) return;
            if (publicNavMenu.contains(event.target) || publicMenuToggle.contains(event.target)) return;

            closePublicMenu();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closePublicMenu();
            }
        });
    }

    const currentYear = document.getElementById('rgsCurrentYear');

    if (currentYear) {
        currentYear.textContent = String(new Date().getFullYear());
    }

    const sidebar = document.querySelector('.ss-sidebar');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    const closeSidebar = () => {
        sidebar?.classList.remove('show');
        overlay?.classList.remove('show');
    };

    document.querySelectorAll('[data-toggle-sidebar]').forEach((btn) => {
        btn.addEventListener('click', () => {
            sidebar?.classList.toggle('show');
            overlay?.classList.toggle('show');
        });
    });

    document.querySelectorAll('[data-collapse-sidebar]').forEach((btn) => {
        btn.addEventListener('click', () => {
            body.classList.toggle('sidebar-collapsed');
        });
    });

    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.ss-sidebar-link').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) closeSidebar();
        });
    });

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            body.classList.toggle('theme-dark');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-moon-stars');
                icon.classList.toggle('bi-sun');
            }
        });
    });

    const loadingOverlay = document.querySelector('[data-loading-overlay]');
    const loadingMessage = loadingOverlay?.querySelector('[data-loading-message]');
    const defaultLoadingMessage = loadingMessage?.textContent || 'Processing your request...';

    const showGlobalLoader = (message) => {
        if (!loadingOverlay) return;

        if (loadingMessage) {
            loadingMessage.textContent = message || defaultLoadingMessage;
        }

        loadingOverlay.classList.add('show');
        loadingOverlay.setAttribute('aria-hidden', 'false');
    };

    const hideGlobalLoader = () => {
        if (!loadingOverlay) return;

        loadingOverlay.classList.remove('show');
        loadingOverlay.setAttribute('aria-hidden', 'true');

        if (loadingMessage) {
            loadingMessage.textContent = defaultLoadingMessage;
        }
    };

    const setButtonLoading = (button) => {
        if (!button || button.dataset.loadingApplied === 'true') return;

        button.dataset.loadingApplied = 'true';
        button.classList.add('ss-btn-loading');
        button.disabled = true;

        if (button.tagName === 'INPUT') {
            button.dataset.originalValue = button.value || '';
            button.value = 'Processing...';
            return;
        }

        button.dataset.originalHtml = button.innerHTML;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Processing...';
    };

    const findSubmitButton = (form, submitter) => {
        if (submitter && submitter.matches?.('button, input[type="submit"]')) {
            return submitter;
        }

        return form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
    };

    const formSkipsLoader = (form) => {
        return form.matches('[data-no-loader], [data-placeholder-form]') || form.getAttribute('target') === '_blank';
    };

    const submitFormAfterDeleteConfirm = (form, button) => {
        form.dataset.deleteConfirmed = 'true';
        form.dataset.submitting = 'true';
        showGlobalLoader(form.dataset.loadingMessage || 'Deleting record...');
        setButtonLoading(button || findSubmitButton(form));
        form.submit();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || formSkipsLoader(form)) {
            return;
        }

        if (event.defaultPrevented) {
            return;
        }

        const submitButton = findSubmitButton(form, event.submitter);

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        const needsDeleteConfirmation = form.matches('[data-confirm-delete]') || form.dataset.confirmDelete === 'true';

        if (needsDeleteConfirmation && form.dataset.deleteConfirmed !== 'true') {
            event.preventDefault();
            const message = form.dataset.confirmMessage || 'Are you sure you want to delete this record? This action cannot be undone.';

            if (window.Swal) {
                Swal.fire({
                    title: 'Delete this record?',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    cancelButtonColor: '#64748B',
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitFormAfterDeleteConfirm(form, submitButton);
                    }
                });
                return;
            }

            if (window.confirm(message)) {
                submitFormAfterDeleteConfirm(form, submitButton);
            }
            return;
        }

        form.dataset.submitting = 'true';
        showGlobalLoader(form.dataset.loadingMessage || defaultLoadingMessage);
        setButtonLoading(submitButton);
    });

    window.addEventListener('pageshow', () => {
        hideGlobalLoader();
    });

    const dismissToast = (toast) => {
        if (!toast || toast.classList.contains('is-hiding')) return;

        toast.classList.add('is-hiding');
        window.setTimeout(() => toast.remove(), 220);
    };

    document.querySelectorAll('[data-ss-toast]').forEach((toast) => {
        const closeButton = toast.querySelector('[data-ss-toast-close]');
        const isError = toast.classList.contains('ss-toast-error');
        const isWarning = toast.classList.contains('ss-toast-warning');
        const duration = isError ? 6000 : (isWarning ? 5000 : 4000);

        closeButton?.addEventListener('click', () => dismissToast(toast));
        window.setTimeout(() => dismissToast(toast), duration);
    });

    window.SchoolSphereFeedback = {
        showGlobalLoader,
        hideGlobalLoader,
        setButtonLoading
    };

    document.querySelectorAll('[data-class-section-filter]').forEach((form) => {
        const classSelect = form.querySelector('[data-class-select]');
        const sectionSelect = form.querySelector('[data-section-select]');

        if (!classSelect || !sectionSelect) return;

        const sectionOptions = Array.from(sectionSelect.querySelectorAll('option[data-section-class-id]'));

        const updateSections = () => {
            const selectedClassId = classSelect.value;
            const visibleNames = new Set();

            sectionOptions.forEach((option) => {
                const sectionName = option.dataset.sectionName || option.textContent.trim();
                const matchesSelectedClass = !selectedClassId || option.dataset.sectionClassId === selectedClassId;
                const shouldShow = matchesSelectedClass && !visibleNames.has(sectionName);

                if (shouldShow) {
                    visibleNames.add(sectionName);
                }

                option.hidden = !shouldShow;
                option.disabled = !shouldShow;
            });

            if (sectionSelect.selectedOptions[0]?.disabled) {
                sectionSelect.value = '';
            }
        };

        classSelect.addEventListener('change', updateSections);
        updateSections();
    });

    document.querySelectorAll('[data-placeholder-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            const original = button?.innerHTML;
            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="bi bi-check2 me-2"></i>Request captured';
                window.setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = original;
                }, 1800);
            }
        });
    });

    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    document.querySelectorAll('.form-control, .form-select').forEach((input) => {
        input.addEventListener('focus', () => input.closest('.ss-form-card, .ss-auth-card, .ss-table-card')?.classList.add('is-focused'));
        input.addEventListener('blur', () => input.closest('.ss-form-card, .ss-auth-card, .ss-table-card')?.classList.remove('is-focused'));
    });
});
