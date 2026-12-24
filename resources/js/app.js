// Mobile navigation toggle
document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    const menu = document.getElementById(button.getAttribute('aria-controls'));

    button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(open));
        menu.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    });
});

// Mobile "Services" submenu
document.querySelectorAll('[data-submenu-toggle]').forEach((button) => {
    const submenu = document.getElementById(button.getAttribute('aria-controls'));

    button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(open));
        submenu.classList.toggle('hidden', !open);
        button.querySelector('svg')?.classList.toggle('rotate-180', open);
    });
});

// Header shadow once the page is scrolled
const header = document.querySelector('[data-header]');

if (header) {
    const onScroll = () => header.classList.toggle('shadow-lg', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// Hero slider (fade)
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const dots = [...slider.querySelectorAll('[data-slide-dot]')];
    const interval = Number(slider.dataset.interval) || 6000;
    let current = 0;
    let timer;
    let paused = false;

    const show = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.inert = !active;
        });

        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
    };

    const start = () => {
        clearInterval(timer);
        timer = setInterval(() => {
            if (!paused && !document.hidden) show(current + 1);
        }, interval);
    };

    // Pause while the visitor is reading or using the controls.
    slider.addEventListener('mouseenter', () => { paused = true; });
    slider.addEventListener('mouseleave', () => { paused = false; });
    slider.addEventListener('focusin', () => { paused = true; });
    slider.addEventListener('focusout', () => { paused = false; });

    slider.querySelector('[data-slide-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    slider.querySelector('[data-slide-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));

    show(0);
    start();
});

// Horizontal card carousels (services): autoplay, loop, arrows
document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const gap = () => parseFloat(getComputedStyle(track).columnGap) || 0;
    const step = () => (track.querySelector(':scope > *')?.getBoundingClientRect().width ?? track.clientWidth) + gap();
    const atStart = () => track.scrollLeft <= 5;
    const atEnd = () => track.scrollLeft + track.clientWidth >= track.scrollWidth - 5;
    let paused = false;

    const next = () => {
        if (atEnd()) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            track.scrollBy({ left: step(), behavior: 'smooth' });
        }
    };

    const prev = () => {
        if (atStart()) {
            track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
        } else {
            track.scrollBy({ left: -step(), behavior: 'smooth' });
        }
    };

    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', next);
    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', prev);

    carousel.addEventListener('mouseenter', () => { paused = true; });
    carousel.addEventListener('mouseleave', () => { paused = false; });
    carousel.addEventListener('focusin', () => { paused = true; });
    carousel.addEventListener('focusout', () => { paused = false; });
    track.addEventListener('touchstart', () => { paused = true; }, { passive: true });
    track.addEventListener('touchend', () => { setTimeout(() => { paused = false; }, 4000); }, { passive: true });

    setInterval(() => {
        if (!paused && !document.hidden) next();
    }, Number(carousel.dataset.interval) || 3500);
});

// Back-to-top button
const toTop = document.querySelector('[data-to-top]');

if (toTop) {
    window.addEventListener('scroll', () => {
        toTop.classList.toggle('opacity-0', window.scrollY < 600);
        toTop.classList.toggle('pointer-events-none', window.scrollY < 600);
    }, { passive: true });

    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}
