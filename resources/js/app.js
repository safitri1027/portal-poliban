import './bootstrap';

import '@fontsource/alata/latin-400.css';
import '@fontsource/instrument-sans/latin-400.css';
import '@fontsource/instrument-sans/latin-500.css';
import '@fontsource/instrument-sans/latin-600.css';
import '@fontsource/instrument-sans/latin-700.css';
import '@fontsource/spline-sans-mono/latin-400.css';
import '@fontsource/spline-sans-mono/latin-500.css';

import Alpine from 'alpinejs';

Alpine.data('heroSlider', (count = 1, interval = 6000) => ({
    active: 0,
    paused: false,
    timer: null,
    count,
    interval,

    init() {
        if (this.count < 2) {
            return;
        }

        this.start();
    },

    start() {
        this.stop();
        this.timer = window.setInterval(() => {
            if (!this.paused) {
                this.next();
            }
        }, this.interval);
    },

    stop() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    next() {
        this.active = (this.active + 1) % this.count;
    },

    prev() {
        this.active = (this.active - 1 + this.count) % this.count;
    },

    go(index) {
        if (index >= 0 && index < this.count) {
            this.active = index;
        }
    },
}));

Alpine.data('programFilter', (counts = {}) => ({
    filter: 'all',
    counts,

    init() {
        if (this.filter === 'all') {
            this.set('all');
        }
    },

    set(filter) {
        this.filter = filter;
    },

    is(filter) {
        return this.filter === filter;
    },

    visibleCount() {
        return this.counts[this.filter] ?? 0;
    },
}));

window.Alpine = Alpine;
Alpine.start();
