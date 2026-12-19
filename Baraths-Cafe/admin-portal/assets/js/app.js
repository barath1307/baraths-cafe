// Keep existing confirmation behaviour.
document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (event) => {
        if (!confirm(el.dataset.confirm)) event.preventDefault();
    });
});

// Reveal elements as they enter the viewport.
document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('animate'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach((element) => observer.observe(element));
});
