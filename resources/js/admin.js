(() => {
    const root = document.documentElement;
    const choices = ['light', 'dark', 'system'];

    function applyTheme(preference) {
        if (!choices.includes(preference)) preference = 'system';
        localStorage.setItem('admin-theme', preference);
        const resolved = preference === 'system'
            ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : preference;
        root.dataset.theme = resolved;
        root.dataset.themePreference = preference;
        document.querySelectorAll('[data-theme-choice]').forEach(button => {
            const active = button.dataset.themeChoice === preference;
            button.classList.toggle('active', active);
            button.classList.toggle('selected', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }

    document.addEventListener('click', event => {
        const choice = event.target.closest('[data-theme-choice]');
        if (choice) applyTheme(choice.dataset.themeChoice);
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', () => {
        if ((localStorage.getItem('admin-theme') || 'system') === 'system') applyTheme('system');
    });

    const menu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('sidebar');
    menu?.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', event => {
        if (window.innerWidth <= 760 && sidebar?.classList.contains('open')
            && !sidebar.contains(event.target) && !menu?.contains(event.target)) {
            sidebar.classList.remove('open');
        }
    });

    document.getElementById('exportButton')?.addEventListener('click', () => showToast('Експорт демо-даних ще не підключено.'));
    document.getElementById('dateRange')?.addEventListener('click', () => showToast('Фільтр періоду можна підключити до аналітики.'));
    document.querySelectorAll('.row-more').forEach(button => button.addEventListener('click', () => showToast('Дії із замовленням потрібно підключити.')));

    function showToast(message) {
        document.querySelector('.toast')?.remove();
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = message;
        document.body.appendChild(toast);
        window.setTimeout(() => toast.remove(), 2800);
    }

    applyTheme(localStorage.getItem('admin-theme') || 'system');

    // Lightweight icon rendering via Lucide CDN.
    if (window.lucide) window.lucide.createIcons();
    else {
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js';
        script.onload = () => window.lucide?.createIcons();
        document.head.appendChild(script);
    }
})();
