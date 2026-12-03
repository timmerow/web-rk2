const slideshow = document.querySelector('[data-slideshow]');

if (slideshow) {
    const slides = [...slideshow.querySelectorAll('[data-slide]')];
    const controls = slideshow.querySelector('.slide-controls');
    const counter = controls.querySelector('[data-slide-count]');
    let active = 0;

    function showSlide(index) {
        slides[active].hidden = true;
        active = (index + slides.length) % slides.length;
        slides[active].hidden = false;
        counter.textContent = `${active + 1} / ${slides.length}`;
    }

    if (slides.length > 1) {
        controls.hidden = false;
        showSlide(0);
        controls.querySelector('[data-prev]').addEventListener('click', () => showSlide(active - 1));
        controls.querySelector('[data-next]').addEventListener('click', () => showSlide(active + 1));
    }
}

const login = document.querySelector('#login');
for (const link of document.querySelectorAll('[data-open-login]')) {
    link.addEventListener('click', (event) => {
        event.preventDefault();
        login.open = true;
        login.querySelector('input[type="email"]').focus();
    });
}
