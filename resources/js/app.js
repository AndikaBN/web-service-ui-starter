const THEME_KEY = 'tokonusa-theme';
const SIDEBAR_KEY = 'tokonusa-admin-collapsed';

function syncThemeControls(isDark) {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute('aria-label', isDark ? 'Ganti ke tema terang' : 'Ganti ke tema gelap');

        const label = button.querySelector('[data-theme-label]');
        if (label) {
            label.textContent = isDark ? 'Terang' : 'Gelap';
        }

        const sunIcon = button.querySelector('[data-icon-sun]');
        const moonIcon = button.querySelector('[data-icon-moon]');
        if (sunIcon && moonIcon) {
            sunIcon.classList.toggle('hidden', !isDark);
            moonIcon.classList.toggle('hidden', isDark);
        }
    });
}

function initThemeToggle() {
    const root = document.documentElement;
    syncThemeControls(root.classList.contains('dark'));

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextDark = !root.classList.contains('dark');
            root.classList.add('theme-switching');
            root.classList.toggle('dark', nextDark);
            void root.offsetHeight;
            root.classList.remove('theme-switching');
            try {
                localStorage.setItem(THEME_KEY, nextDark ? 'dark' : 'light');
            } catch {
                // Storage can be blocked in private browsing modes.
            }
            syncThemeControls(nextDark);
        });
    });
}

function initScrollReveals() {
    const items = [...document.querySelectorAll('[data-reveal]')];
    if (items.length === 0) {
        return;
    }

    const prefersReduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
        items.forEach((el) => el.setAttribute('data-reveal', 'visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }
                entry.target.setAttribute('data-reveal', 'visible');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -24px 0px' },
    );

    items.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.95) {
            el.setAttribute('data-reveal', 'visible');
        } else {
            observer.observe(el);
        }
    });
}

function initDisclosure(toggleSelector, panelId) {
    const toggle = document.querySelector(toggleSelector);
    const panel = document.getElementById(panelId);

    if (!toggle || !panel) {
        return;
    }

    const close = (returnFocus = false) => {
        toggle.setAttribute('aria-expanded', 'false');
        panel.classList.add('hidden');
        if (returnFocus) {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => {
        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isExpanded));
        panel.classList.toggle('hidden', isExpanded);

        if (!isExpanded) {
            const firstFocusable = panel.querySelector('a[href], button:not(:disabled)');
            if (firstFocusable) {
                firstFocusable.focus();
            }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            close(true);
        }
    });

    panel.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', () => close(true));
    });
}

function initAdminSidebar() {
    const shell = document.querySelector('[data-admin-shell]');
    const toggle = document.querySelector('[data-sidebar-toggle]');

    if (!shell || !toggle) {
        return;
    }

    const apply = (collapsed) => {
        shell.setAttribute('data-collapsed', String(collapsed));
        toggle.setAttribute('aria-expanded', String(!collapsed));
        toggle.setAttribute('aria-label', collapsed ? 'Perluas bilah samping admin' : 'Ciutkan bilah samping admin');
        const icon = toggle.querySelector('[data-collapse-icon]');
        if (icon) {
            icon.classList.toggle('rotate-180', collapsed);
        }
    };

    let savedCollapsed = false;
    try {
        savedCollapsed = localStorage.getItem(SIDEBAR_KEY) === 'true';
    } catch {
        savedCollapsed = false;
    }
    apply(savedCollapsed);

    toggle.addEventListener('click', () => {
        const nextCollapsed = shell.getAttribute('data-collapsed') !== 'true';
        apply(nextCollapsed);
        try {
            localStorage.setItem(SIDEBAR_KEY, String(nextCollapsed));
        } catch {
            // Ignore storage restrictions.
        }
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const inputId = button.getAttribute('aria-controls');
        const input = inputId ? document.getElementById(inputId) : null;

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!showing));
            button.textContent = showing ? 'Tampilkan' : 'Sembunyikan';
        });
    });
}

function initQuantitySteppers() {
    document.querySelectorAll('[data-qty-stepper]').forEach((wrapper) => {
        const input = wrapper.querySelector('input[type="number"]');
        const decBtn = wrapper.querySelector('[data-qty-dec]');
        const incBtn = wrapper.querySelector('[data-qty-inc]');

        if (!input || !decBtn || !incBtn) {
            return;
        }

        const clampValue = (next) => {
            const min = Number(input.min || 1);
            const max = input.max ? Number(input.max) : 100;
            return Math.min(max, Math.max(min, next));
        };

        decBtn.addEventListener('click', () => {
            input.value = String(clampValue((Number(input.value) || 1) - 1));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });

        incBtn.addEventListener('click', () => {
            input.value = String(clampValue((Number(input.value) || 1) + 1));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
}

function initConfirmDialogs() {
    const dialog = document.getElementById('confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const titleEl = dialog.querySelector('[data-confirm-title]');
    const messageEl = dialog.querySelector('[data-confirm-message]');
    const proceedBtn = dialog.querySelector('[data-confirm-proceed]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');

    let activeForm = null;
    let triggerEl = null;

    document.querySelectorAll('form[data-confirm-message]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();
            activeForm = form;
            triggerEl = document.activeElement;

            if (titleEl) {
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
            }
            if (messageEl) {
                messageEl.textContent = form.dataset.confirmMessage || 'Lanjutkan tindakan ini?';
            }
            if (proceedBtn) {
                proceedBtn.textContent = form.dataset.confirmAction || 'Ya, lanjutkan';
            }

            dialog.showModal();
        });
    });

    proceedBtn?.addEventListener('click', () => {
        if (!activeForm) {
            return;
        }
        const formToSubmit = activeForm;
        activeForm = null;
        formToSubmit.dataset.confirmed = 'true';
        dialog.close();
        formToSubmit.requestSubmit();
    });

    cancelBtn?.addEventListener('click', () => {
        dialog.close();
    });

    dialog.addEventListener('close', () => {
        if (activeForm && triggerEl && typeof triggerEl.focus === 'function') {
            triggerEl.focus();
        }
        activeForm = null;
        triggerEl = null;
    });
}

function initLoadingForms() {
    document.querySelectorAll('form[data-loading-text]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (form.hasAttribute('data-confirm-message') && form.dataset.confirmed !== 'true') {
                return;
            }
            const submitButton = form.querySelector('button[type="submit"], button:not([type])');
            if (!submitButton || submitButton.disabled) {
                return;
            }
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.textContent = form.dataset.loadingText || 'Memproses...';
        });
    });
}

function initImagePreviews() {
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        const targetId = input.getAttribute('data-preview-target');
        const container = targetId ? document.getElementById(targetId) : null;
        if (!container) {
            return;
        }

        const img = container.querySelector('img');
        const filenameEl = container.querySelector('[data-preview-name]');

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) {
                return;
            }
            if (filenameEl) {
                filenameEl.textContent = file.name;
            }
            if (img && file.type.startsWith('image/')) {
                const objectUrl = URL.createObjectURL(file);
                img.src = objectUrl;
                img.alt = `Pratinjau ${file.name}`;
                img.onload = () => URL.revokeObjectURL(objectUrl);
                container.classList.remove('hidden');
            }
        });
    });
}

function initErrorSummaryFocus() {
    const summary = document.querySelector('[data-error-summary]');
    if (summary) {
        summary.focus();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js-enabled');
    initThemeToggle();
    initScrollReveals();
    initDisclosure('[data-menu-toggle]', 'mobile-menu');
    initDisclosure('[data-admin-drawer-toggle]', 'admin-mobile-drawer');
    initAdminSidebar();
    initPasswordToggles();
    initQuantitySteppers();
    initConfirmDialogs();
    initLoadingForms();
    initImagePreviews();
    initErrorSummaryFocus();
});
