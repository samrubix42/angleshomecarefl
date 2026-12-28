import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

/*
 * All interactivity uses the Alpine instance bundled with Livewire 4.
 * Components are registered here, before Livewire.start(), so they also work after wire:navigate.
 */

// Shared autoplay/index logic for the sliders below.
const sliderBase = (interval) => ({
    current: 0,
    count: 0,
    paused: false,
    timer: null,

    start() {
        clearInterval(this.timer);
        this.timer = setInterval(() => {
            if (!this.paused && !document.hidden) this.go(this.current + 1, false);
        }, interval);
    },

    destroy() {
        clearInterval(this.timer);
    },

    go(index, restart = true) {
        this.current = (index + this.count) % this.count;
        if (restart) this.start();
    },

    isActive(index) {
        return this.current === index;
    },
});

// Fading hero slider: x-data="slider(6000)" with [data-slide] children
Alpine.data('slider', (interval = 6000) => ({
    ...sliderBase(interval),

    init() {
        this.count = this.$el.querySelectorAll('[data-slide]').length;
        this.start();
    },
}));

// Sliding testimonials: x-data="testimonials(7000)", slides inside x-ref="track".
// The viewport height follows the active review, so short reviews don't leave a gap.
Alpine.data('testimonials', (interval = 7000) => ({
    ...sliderBase(interval),
    height: 'auto',
    touchX: null,
    observer: null,

    init() {
        const slides = [...this.$refs.track.children];
        this.count = slides.length;

        this.observer = new ResizeObserver(() => this.measure());
        slides.forEach((slide) => this.observer.observe(slide));

        this.$watch('current', () => this.measure());
        this.measure();
        this.start();
    },

    destroy() {
        clearInterval(this.timer);
        this.observer?.disconnect();
    },

    measure() {
        const slide = this.$refs.track.children[this.current];
        if (slide) this.height = `${slide.offsetHeight}px`;
    },

    touchStart(event) {
        this.touchX = event.touches[0].clientX;
        this.paused = true;
    },

    touchEnd(event) {
        const dx = event.changedTouches[0].clientX - (this.touchX ?? 0);
        if (Math.abs(dx) > 40) this.go(this.current + (dx < 0 ? 1 : -1));
        this.touchX = null;
        this.paused = false;
    },
}));

// Horizontal card carousel with autoplay and looping: x-data="carousel(3500)"
Alpine.data('carousel', (interval = 3500) => ({
    paused: false,
    timer: null,

    init() {
        this.timer = setInterval(() => {
            if (!this.paused && !document.hidden) this.next();
        }, interval);
    },

    destroy() {
        clearInterval(this.timer);
    },

    step() {
        const track = this.$refs.track;
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        return (track.firstElementChild?.getBoundingClientRect().width ?? track.clientWidth) + gap;
    },

    next() {
        const track = this.$refs.track;
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 5;
        atEnd ? track.scrollTo({ left: 0, behavior: 'smooth' }) : track.scrollBy({ left: this.step(), behavior: 'smooth' });
    },

    prev() {
        const track = this.$refs.track;
        track.scrollLeft <= 5
            ? track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' })
            : track.scrollBy({ left: -this.step(), behavior: 'smooth' });
    },

    touchEnd() {
        setTimeout(() => { this.paused = false; }, 4000);
    },
}));

// Contact modal (native <dialog>, so focus trapping and Esc come for free).
// Open it from anywhere with: $dispatch('open-contact')
Alpine.data('contactModal', () => ({
    open() {
        this.$el.showModal();
        document.body.classList.add('overflow-hidden');
        this.$nextTick(() => this.$el.querySelector('input')?.focus());
    },

    close() {
        this.$el.close();
    },

    closed() {
        document.body.classList.remove('overflow-hidden');
    },
}));

Livewire.start();
