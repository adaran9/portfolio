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

// Lightbox for project galleries: any [data-lightbox] link opens its href in the shared <dialog>.
const lightbox = document.getElementById('lightbox');
if (lightbox) {
    const image = lightbox.querySelector('img');
    document.querySelectorAll('[data-lightbox]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            image.src = link.href;
            image.alt = link.querySelector('img')?.alt ?? '';
            lightbox.showModal();
        });
    });
    lightbox.addEventListener('click', () => lightbox.close());
}
