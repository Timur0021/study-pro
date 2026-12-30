<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.index') }}" class="brand">
        <span class="brand-mark">
            <i data-lucide="layers"></i>
        </span>
        <span class="brand-name">
            NOVA
            <span>
                ADMIN
            </span>
        </span>
    </a>

    <div class="nav-label">WORKSPACE</div>
    <nav class="nav-list">
        <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>
                Dashboard
            </span>
        </a>
        <a href="#" class="nav-link">
            <i data-lucide="chart-no-axes-combined"></i>
            <span>
                Аналітика
            </span>
            <span class="nav-pill">
                New
            </span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>
                Користувачі
            </span>
        </a>
        <a href="#" class="nav-link">
            <i data-lucide="shield-check"></i>
            <span>
                Ролі та дозволи
            </span>
        </a>
        <a href="#" class="nav-link">
            <i data-lucide="shopping-bag"></i>
            <span>
                Замовлення
            </span>
        </a>
        <a href="#" class="nav-link">
            <i data-lucide="package"></i>
            <span>
                Продукти
            </span>
        </a>
    </nav>

    <div class="nav-label nav-label-spaced">ADMINISTRATION</div>
    <nav class="nav-list">
        <a href="{{ route('admin.team.index') }}"
           class="nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
            <i data-lucide="users-round"></i>
            <span>Адміністратори</span>
        </a>

        <a href="{{ route('admin.roles.index') }}"
           class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i data-lucide="shield-check"></i>
            <span>Ролі та дозволи</span>
        </a>
    </nav>

    <div class="nav-label nav-label-spaced">PREFERENCES</div>
    <nav class="nav-list">
        <a href="#" class="nav-link">
            <i data-lucide="settings-2"></i>
            <span>
                Налаштування
            </span>
        </a>
{{--        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i data-lucide="settings-2"></i><span>Налаштування</span></a>--}}
        <a href="#" class="nav-link">
            <i data-lucide="life-buoy"></i>
            <span>
                Підтримка
            </span>
            <span class="nav-count">
                3
            </span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="upgrade-card">
            <div class="upgrade-icon">
                <i data-lucide="sparkles"></i>
            </div>
            <strong>
                Прокачай свій workspace
            </strong>
            <p>
                Більше можливостей для твоєї команди.
            </p>
            <a href="#">
                Дізнатись більше
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>
        <div class="profile-mini">
            <div class="avatar avatar-violet">
                TS
            </div>
            <div class="profile-info">
                <strong>
                    {{ auth()->user()->name ?? 'Administrator' }}
                </strong>
                <span>
                    Адміністратор
                </span>
            </div>
            <button class="icon-button subtle" type="button" aria-label="Профіль">
                <i data-lucide="ellipsis"></i>
            </button>
        </div>
    </div>
</aside>
