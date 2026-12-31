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

    // Notifications dropdown

    const notificationToggle = document.getElementById('notificationToggle');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationCount = document.getElementById('notificationCount');
    const notificationUnreadLabel = document.getElementById('notificationUnreadLabel');
    const notificationItems = document.getElementById('notificationItems');

    function updateNotificationCount() {
        const unread = notificationItems.querySelectorAll(
            '.notification-item.unread'
        ).length;

        notificationCount.textContent = unread;
        notificationCount.hidden = unread === 0;

        notificationUnreadLabel.textContent = unread;
    }

    notificationToggle.addEventListener('click', (event) => {
        event.stopPropagation();

        const isOpen = !notificationDropdown.hidden;

        notificationDropdown.hidden = isOpen;

        notificationToggle.setAttribute(
            'aria-expanded',
            String(!isOpen)
        );

        if (!isOpen && window.lucide) {
            window.lucide.createIcons();
        }
    });

    // Mark individual notification as read

    notificationItems.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', () => {
            item.classList.remove('unread');
            updateNotificationCount();
        });
    });

    // Mark all as read

    document.getElementById('markAllRead').addEventListener('click', () => {
        notificationItems.querySelectorAll('.notification-item').forEach(item => {
            item.classList.remove('unread');
        });

        updateNotificationCount();
    });

    // Close dropdown when clicking outside

    document.addEventListener('click', (event) => {
        if (
            !notificationDropdown.hidden &&
            !notificationDropdown.contains(event.target) &&
            !notificationToggle.contains(event.target)
        ) {
            notificationDropdown.hidden = true;

            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });

    updateNotificationCount();

    // Profile dropdown

    const profileMenu = document.getElementById('profileMenu');
    const profileToggle = document.getElementById('profileToggle');

    if (profileMenu && profileToggle) {
        profileToggle.addEventListener('click', () => {
            const isOpen = profileMenu.classList.toggle('open');

            profileToggle.setAttribute('aria-expanded', isOpen);
        });

        document.addEventListener('click', (event) => {
            if (!profileMenu.contains(event.target)) {
                profileMenu.classList.remove('open');
                profileToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                profileMenu.classList.remove('open');
                profileToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }


    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('.action-trigger');
        const currentDropdown = trigger?.closest('.action-dropdown');

        document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
            if (dropdown !== currentDropdown) {
                dropdown.classList.remove('open');
                dropdown.querySelector('.action-trigger')
                    ?.setAttribute('aria-expanded', 'false');
            }
        });

        if (currentDropdown) {
            const isOpen = currentDropdown.classList.toggle('open');

            trigger.setAttribute('aria-expanded', String(isOpen));
            return;
        }

        document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
            dropdown.classList.remove('open');
            dropdown.querySelector('.action-trigger')
                ?.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.action-dropdown.open').forEach(dropdown => {
                dropdown.classList.remove('open');
                dropdown.querySelector('.action-trigger')
                    ?.setAttribute('aria-expanded', 'false');
            });
        }
    });

    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            input.type = input.type === 'password' ? 'text' : 'password';

            icon.setAttribute(
                'data-lucide',
                input.type === 'password' ? 'eye' : 'eye-off'
            );

            if (window.lucide) {
                lucide.createIcons();
            }
        });
    });

    // Delete confirmation modal
    let deleteForm = null;

    const deleteModal = document.getElementById('deleteModal');

    document.addEventListener('click', function (event) {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const trigger = target.closest('[data-delete-trigger]');

        if (trigger && deleteModal) {
            deleteForm = trigger.closest('form');

            deleteModal.classList.add('active');
            document.body.style.overflow = 'hidden';

            if (window.lucide) {
                window.lucide.createIcons();
            }

            return;
        }

        if (target === deleteModal || target.closest('[data-delete-cancel]')) {
            closeDeleteModal();
        }

        if (target.closest('[data-delete-confirm]')) {
            confirmDelete();
        }
    });

    function closeDeleteModal() {
        if (!deleteModal) return;

        deleteModal.classList.remove('active');
        document.body.style.overflow = '';
        deleteForm = null;
    }

    function confirmDelete() {
        if (!deleteForm) return;

        deleteForm.submit();
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && deleteModal?.classList.contains('active')) {
            closeDeleteModal();
        }
    });

    const successModal = document.getElementById('successModal');

    if (successModal) {
        successModal.classList.add('active');
        document.body.style.overflow = 'hidden';

        if (window.lucide) {
            window.lucide.createIcons();
        }

        document.querySelector('[data-success-close]')?.addEventListener('click', () => {
            successModal.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // Permissions selection

    document.querySelectorAll('.permission-card').forEach(card => {
        const selectAll = card.querySelector('.permission-select-all');
        const checkboxes = card.querySelectorAll('.permission-checkbox');

        function updateSelectAll() {
            const checked = [...checkboxes].filter(checkbox => checkbox.checked).length;

            selectAll.checked = checked === checkboxes.length;
            selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
        }

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });

            updateSelectAll();
        });

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectAll);
        });

        updateSelectAll();
    });
})();
