// Scroll reveal for [data-reveal] elements.
const observer = new IntersectionObserver(
    (entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        }
    },
    { rootMargin: '0px 0px -10% 0px' },
);
document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));

// Carousels: prev/next scroll one page; controls hide when everything already fits.
document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const prev = carousel.querySelector('[data-carousel-prev]');
    const next = carousel.querySelector('[data-carousel-next]');
    const controls = carousel.querySelector('[data-carousel-controls]');
    if (!track || !prev || !next) return;

    const update = () => {
        const max = track.scrollWidth - track.clientWidth;
        controls.hidden = max <= 2;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max - 2;
    };
    const page = (direction) => track.scrollBy({ left: direction * track.clientWidth, behavior: 'smooth' });

    prev.addEventListener('click', () => page(-1));
    next.addEventListener('click', () => page(1));
    track.addEventListener('scroll', update, { passive: true });
    new ResizeObserver(update).observe(track);
    update();
});

// Lightbox for project galleries, with previous/next and arrow keys.
const lightbox = document.getElementById('lightbox');
if (lightbox) {
    const image = lightbox.querySelector('img');
    const links = [...document.querySelectorAll('[data-lightbox]')];
    let current = 0;

    const show = (index) => {
        current = (index + links.length) % links.length;
        image.src = links[current].href;
        image.alt = links[current].querySelector('img')?.alt ?? '';
    };

    links.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            show(index);
            lightbox.showModal();
        });
    });

    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', (event) => {
        event.stopPropagation();
        show(current - 1);
    });
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', (event) => {
        event.stopPropagation();
        show(current + 1);
    });
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });
    lightbox.addEventListener('click', (event) => {
        if (event.target !== image) lightbox.close();
    });
}

// Confirm destructive admin forms without inline handlers (blocked by the CSP).
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
});
