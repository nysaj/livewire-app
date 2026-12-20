function updateBackToTopButton() {
    document.documentElement.classList.toggle(
        'show-back-to-top',
        window.scrollY >= 400
    );
}

window.addEventListener('scroll', updateBackToTopButton, {passive: true});

document.addEventListener('click', (e) => {
    if (!e.target.closest('#back-to-top')) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({
        top: 0,
        behavior: reducedMotion ? 'instant' : 'smooth'
    });
});

document.addEventListener('livewire:navigated', updateBackToTopButton);
updateBackToTopButton();
