<header class="topbar">
    <div class="topbar-left">
        <button class="icon-button mobile-menu" id="mobileMenu" aria-label="Відкрити меню">
            <i data-lucide="menu"></i>
        </button>
        <div class="breadcrumb">
            <span>
                Workspace
            </span>
            <i data-lucide="chevron-right"></i>
            <strong>
                @yield('page', 'Dashboard')
            </strong>
        </div>
    </div>
    <div class="topbar-actions">
        <label class="search-box">
            <i data-lucide="search"></i>
            <input type="search" placeholder="Пошук..." aria-label="Пошук">
            <kbd>
                ⌘ K
            </kbd>
        </label>
        <div class="theme-control" aria-label="Вибір теми">
            <button class="theme-option" data-theme-choice="light" title="Світла тема">
                <i data-lucide="sun"></i>
            </button>
            <button class="theme-option" data-theme-choice="dark" title="Темна тема">
                <i data-lucide="moon"></i>
            </button>
            <button class="theme-option" data-theme-choice="system" title="Системна тема">
                <i data-lucide="monitor"></i>
            </button>
        </div>
        <div class="notification-wrap">
            <button class="icon-button notification-button"
                    id="notificationToggle"
                    type="button"
                    aria-label="Сповіщення"
                    aria-expanded="false">
                <i data-lucide="bell"></i>
                <span class="notification-count" id="notificationCount">3</span>
            </button>

            <div class="notification-dropdown" id="notificationDropdown" hidden>
                <div class="notification-head">
                    <div>
                        <strong>Сповіщення</strong>
                        <span><b id="notificationUnreadLabel">3</b> непрочитані</span>
                    </div>

                    <button type="button" id="markAllRead">
                        Прочитати всі
                    </button>
                </div>

                <div class="notification-items" id="notificationItems">

                    <div class="notification-item unread">
                        <div class="notification-icon purple">
                            <i data-lucide="user-plus"></i>
                        </div>
                        <div class="notification-info">
                            <strong>Новий користувач</strong>
                            <p>Олександр зареєструвався у системі.</p>
                            <time>5 хв тому</time>
                        </div>
                        <span class="unread-dot"></span>
                    </div>

                    <div class="notification-item unread">
                        <div class="notification-icon green">
                            <i data-lucide="credit-card"></i>
                        </div>
                        <div class="notification-info">
                            <strong>Нова оплата</strong>
                            <p>Отримано оплату на суму $240.00.</p>
                            <time>32 хв тому</time>
                        </div>
                        <span class="unread-dot"></span>
                    </div>

                    <div class="notification-item unread">
                        <div class="notification-icon orange">
                            <i data-lucide="message-circle"></i>
                        </div>
                        <div class="notification-info">
                            <strong>Нове повідомлення</strong>
                            <p>Марія залишила новий відгук.</p>
                            <time>1 год тому</time>
                        </div>
                        <span class="unread-dot"></span>
                    </div>

                    <div class="notification-item">
                        <div class="notification-icon blue">
                            <i data-lucide="package-check"></i>
                        </div>
                        <div class="notification-info">
                            <strong>Замовлення виконано</strong>
                            <p>Замовлення #ORD-2839 завершено.</p>
                            <time>2 год тому</time>
                        </div>
                    </div>

                </div>

                <a href="#" class="all-notifications">
                    Переглянути всі сповіщення
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="avatar avatar-violet top-avatar">TS</div>
    </div>
</header>
