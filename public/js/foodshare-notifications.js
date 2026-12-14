document.querySelectorAll('.mf-bell[aria-controls]').forEach((button) => {
    const panel = document.getElementById(button.getAttribute('aria-controls'));
    if (!panel) return;

    const isOpen = () => !panel.classList.contains('hidden');
    const syncExpanded = () => button.setAttribute('aria-expanded', String(isOpen()));
    new MutationObserver(syncExpanded).observe(panel, { attributes: true, attributeFilter: ['class'] });
    syncExpanded();

    button.parentElement.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen()) return;

        event.preventDefault();
        panel.classList.add('hidden');
        button.focus();
    });
});
