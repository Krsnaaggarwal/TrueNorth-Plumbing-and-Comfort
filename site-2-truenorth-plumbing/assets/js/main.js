document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Toggle
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('navLinks');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    // 2. Interactive Before & After Sliders
    document.querySelectorAll('[data-compare]').forEach((box) => {
        const slider = box.querySelector('.cmp-slider');
        if (!slider) return;
        const sync = () => box.style.setProperty('--split', slider.value + '%');
        slider.addEventListener('input', sync);
        sync();
    });

    // 3. Service Catalog Category Filter (services.php)
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('#serviceCatalog .catalog-card');
    if (filterButtons.length && cards.length) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;
                cards.forEach((card) => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    card.classList.toggle('hidden', !match);
                });
            });
        });
    }
});
