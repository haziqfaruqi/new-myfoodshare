const disclosures = document.querySelectorAll('.mf-mobile-nav, .mf-join');

disclosures.forEach((disclosure) => {
    disclosure.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && disclosure.open) {
            disclosure.open = false;
            disclosure.querySelector('summary').focus();
        }
    });

    disclosure.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => { disclosure.open = false; });
    });
});

document.addEventListener('click', (event) => {
    disclosures.forEach((disclosure) => {
        if (!disclosure.contains(event.target)) disclosure.open = false;
    });
});

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;
            target.classList.add('mf-enter');
            observer.unobserve(target);
        });
    }, { threshold: 0.16 });
    document.querySelectorAll('[data-mf-reveal]').forEach((target) => observer.observe(target));
}
