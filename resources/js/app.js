import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Alpine.data('countUp', (target = 0, duration = 900, prefix = 'Rp ') => ({
    current: 0,
    target: Number(target) || 0,
    duration: Number(duration) || 900,
    prefix: prefix ?? 'Rp ',
    frame: null,

    init() {
        if (prefersReducedMotion()) {
            this.current = this.target;
            return;
        }

        const start = performance.now();
        const from = 0;
        const to = this.target;

        const tick = (now) => {
            const progress = Math.min(1, (now - start) / this.duration);
            // Ease-out cubic so the number settles naturally.
            const eased = 1 - Math.pow(1 - progress, 3);
            this.current = from + (to - from) * eased;

            if (progress < 1) {
                this.frame = requestAnimationFrame(tick);
            } else {
                this.current = to;
            }
        };

        this.frame = requestAnimationFrame(tick);
    },

    destroy() {
        if (this.frame) {
            cancelAnimationFrame(this.frame);
        }
    },

    get formatted() {
        const value = Math.round(this.current);
        const formatted = new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0,
        }).format(value);

        return `${this.prefix}${formatted}`;
    },
}));

Alpine.data('rupiahField', (initial = '') => ({
    display: '',
    raw: '',

    init() {
        const digits = String(initial ?? '').replace(/\D/g, '');
        this.raw = digits;
        this.display = digits ? Number(digits).toLocaleString('id-ID') : '';
    },

    onInput(event) {
        const digits = event.target.value.replace(/\D/g, '');
        this.raw = digits;
        this.display = digits ? Number(digits).toLocaleString('id-ID') : '';
        event.target.value = this.display;
    },
}));

Alpine.data('dashboardLoader', () => ({
    ready: false,
    failSafe: null,

    init() {
        // Reveal the real dashboard only after the browser has finished
        // loading the document. No artificial delay is used.
        const reveal = () => {
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    this.ready = true;
                });
            });
        };

        if (document.readyState === 'complete') {
            reveal();
        } else {
            window.addEventListener('load', reveal, { once: true });
        }

        // Never leave the skeleton on screen if a resource hangs.
        this.failSafe = window.setTimeout(() => {
            this.ready = true;
        }, 5000);
    },

    destroy() {
        if (this.failSafe) {
            window.clearTimeout(this.failSafe);
        }
    },
}));

Alpine.data('transactionSuccess', (duration = 5200) => ({
    show: true,
    timer: null,

    init() {
        this.timer = window.setTimeout(() => this.dismiss(), Number(duration) || 5200);
    },

    dismiss() {
        if (this.timer) {
            window.clearTimeout(this.timer);
            this.timer = null;
        }

        this.show = false;
    },

    destroy() {
        if (this.timer) {
            window.clearTimeout(this.timer);
        }
    },
}));

const pageProgress = {
    element: null,
    label: null,
    status: null,
    watchdog: null,

    init() {
        this.element = document.getElementById('page-progress');
        this.label = document.getElementById('route-loader-text');
        this.status = document.getElementById('route-status');
    },

    start(message = 'Memuat halaman...') {
        document.documentElement.classList.add('is-navigating');

        if (this.label) {
            this.label.textContent = message;
        }

        if (this.status) {
            this.status.textContent = message;
        }

        if (this.element) {
            this.element.classList.remove('is-done');
            // Force a reflow so a new navigation can animate again.
            void this.element.offsetWidth;
            this.element.classList.add('is-loading');
        }

        if (this.watchdog) {
            window.clearTimeout(this.watchdog);
        }

        // Never leave the transition indicator stuck if navigation is cancelled.
        this.watchdog = window.setTimeout(() => this.finish(), 15000);
    },

    finish() {
        document.documentElement.classList.remove('is-navigating');

        if (this.watchdog) {
            window.clearTimeout(this.watchdog);
            this.watchdog = null;
        }

        if (this.status) {
            this.status.textContent = '';
        }

        if (!this.element) {
            return;
        }

        this.element.classList.remove('is-loading');
        this.element.classList.add('is-done');

        window.setTimeout(() => {
            this.element?.classList.remove('is-done');
        }, 500);
    },
};

const splash = {
    failSafe: null,

    finish() {
        const element = document.getElementById('finora-splash');

        if (!element || element.dataset.splashDone === '1') {
            return;
        }

        element.dataset.splashDone = '1';
        element.setAttribute('aria-busy', 'false');

        try {
            window.sessionStorage.setItem('finora.splash.seen', '1');
        } catch (error) {
            // Storage can be unavailable in private modes; the splash still hides.
        }

        element.classList.add('is-hiding');

        window.setTimeout(() => {
            element.remove();
        }, prefersReducedMotion() ? 0 : 500);

        if (this.failSafe) {
            window.clearTimeout(this.failSafe);
            this.failSafe = null;
        }
    },

    init() {
        const element = document.getElementById('finora-splash');

        if (!element) {
            return;
        }

        try {
            window.sessionStorage.setItem('finora.splash.seen', '1');
        } catch (error) {
            // Ignore unavailable storage.
        }

        const reveal = () => {
            window.requestAnimationFrame(() => {
                window.setTimeout(() => this.finish(), prefersReducedMotion() ? 0 : 140);
            });
        };

        // The splash reflects the real document load, not a fixed timer.
        if (document.readyState === 'complete') {
            reveal();
        } else {
            window.addEventListener('load', reveal, { once: true });
        }

        // Safety net: never cover the application permanently.
        this.failSafe = window.setTimeout(() => this.finish(), 6000);
    },
};

const startPageProgress = (message) => pageProgress.start(message);
const finishPageProgress = () => pageProgress.finish();

const markNavigation = () => {
    if (!document.documentElement.classList.contains('is-navigating')) {
        startPageProgress();
    }
};

const initSidebarToggle = () => {
    const root = document.documentElement;
    const buttons = document.querySelectorAll('[data-sidebar-toggle]');

    if (!buttons.length) {
        return;
    }

    const sync = () => {
        const collapsed = root.classList.contains('sidebar-collapsed');
        buttons.forEach((button) => button.setAttribute('aria-pressed', collapsed ? 'true' : 'false'));
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            root.classList.toggle('sidebar-collapsed');

            try {
                window.localStorage.setItem(
                    'finora.sidebar.collapsed',
                    root.classList.contains('sidebar-collapsed') ? '1' : '0'
                );
            } catch (error) {
                // Persisting the preference is optional.
            }

            sync();
        });
    });

    sync();
};

document.addEventListener('DOMContentLoaded', () => {
    pageProgress.init();
    finishPageProgress();
    splash.init();
    initSidebarToggle();
});

window.addEventListener('pageshow', () => {
    pageProgress.init();
    finishPageProgress();
});

window.addEventListener('beforeunload', markNavigation);

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const link = event.target.closest('a');

    if (!link) {
        return;
    }

    if (
        link.target === '_blank'
        || link.hasAttribute('download')
        || link.dataset.noProgress !== undefined
        || link.getAttribute('href')?.startsWith('#')
        || link.href.startsWith('mailto:')
        || link.href.startsWith('tel:')
        || new URL(link.href, window.location.href).origin !== window.location.origin
    ) {
        return;
    }

    startPageProgress('Memuat halaman...');
});

document.addEventListener('submit', (event) => {
    if (event.defaultPrevented || event.target.dataset.noProgress !== undefined) {
        return;
    }

    startPageProgress('Menyimpan data...');
});

window.Alpine = Alpine;

Alpine.start();
