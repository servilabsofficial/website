const slides = Array.from(document.querySelectorAll('.carousel-slide'));
let slideIndex = 0;

function showSlide(index) {
    if (!slides.length) return;
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
}

function nextSlide() {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide(slideIndex);
}

if (slides.length) {
    showSlide(slideIndex);
    setInterval(nextSlide, 5000);
}

const observer = new IntersectionObserver(
    entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.2 }
);

document.querySelectorAll('.fade-up').forEach(element => observer.observe(element));

const filterButtons = document.querySelectorAll('[data-filter]');
filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;
        document.querySelectorAll('[data-category]').forEach(card => {
            const matches = filter === 'all' || card.dataset.category === filter;
            card.classList.toggle('hidden', !matches);
        });
        filterButtons.forEach(btn => btn.classList.remove('bg-slate-900', 'text-white'));
        button.classList.add('bg-slate-900', 'text-white');
    });
});

const lightbox = document.querySelector('.lightbox');
if (lightbox) {
    const lightboxImage = lightbox.querySelector('img');
    document.querySelectorAll('[data-lightbox]').forEach(img => {
        img.addEventListener('click', () => {
            lightboxImage.src = img.src;
            lightbox.classList.add('active');
        });
    });

    lightbox.addEventListener('click', () => {
        lightbox.classList.remove('active');
    });
}
