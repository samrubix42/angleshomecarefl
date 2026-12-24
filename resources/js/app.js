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
    let current = 0;
    let timer;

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
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        clearInterval(timer);
        timer = setInterval(() => show(current + 1), 6000);
    };

    slider.querySelector('[data-slide-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    slider.querySelector('[data-slide-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));

    show(0);
    start();
});

// Horizontal card carousels (services)
document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const step = () => track.querySelector(':scope > *')?.getBoundingClientRect().width ?? track.clientWidth;

    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => {
        track.scrollBy({ left: -step() - 24, behavior: 'smooth' });
    });

    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
        track.scrollBy({ left: step() + 24, behavior: 'smooth' });
    });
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
