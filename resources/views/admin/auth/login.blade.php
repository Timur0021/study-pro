
<!DOCTYPE html>
<html lang="uk" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід до системи</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <script>
        const savedTheme = localStorage.getItem('theme') || 'system';
        const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme =
            savedTheme === 'system' ? (systemDark ? 'dark' : 'light') : savedTheme;
    </script>
</head>
<body class="auth-body">
<div class="auth-page">
    <div class="auth-top">
        <a href="/" class="auth-brand">
            <span class="auth-brand-icon">
                <i data-lucide="layers"></i>
            </span>
            <span>WORKSPACE</span>
        </a>

        <div class="theme-control">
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
    </div>

    <main class="auth-main">
        <div class="auth-card">
            <div class="auth-icon">
                <i data-lucide="lock-keyhole"></i>
            </div>

            <div class="auth-heading">
                <span class="auth-eyebrow">WELCOME BACK</span>
                <h1>З поверненням!</h1>
                <p>Увійдіть до свого облікового запису, щоб продовжити.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert">
                    <i data-lucide="alert-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="login">Логін або email</label>

                    <div class="input-wrapper">
                        <i data-lucide="user-round"></i>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Ім'я, прізвище або email"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    @error('login')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="password-label">
                        <label for="password">Пароль</label>
{{--                        <a href="{{ route('password.request') }}">Забули пароль?</a>--}}
                        <a href="#">Забули пароль?</a>
                    </div>

                    <div class="input-wrapper">
                        <i data-lucide="lock"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Введіть пароль"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="remember-me">
                    <input type="checkbox" name="remember" value="1">
                    <span class="custom-checkbox"></span>
                    <span>Запам'ятати мене</span>
                </label>

                <button type="submit" class="auth-submit">
                    Увійти до системи
                    <i data-lucide="arrow-right"></i>
                </button>
            </form>

            <div class="auth-divider">
                <span></span>
                <p>Безпечна авторизація</p>
                <span></span>
            </div>

            <div class="auth-security">
                <i data-lucide="shield-check"></i>
                Ваші дані захищені та зашифровані
            </div>

        </div>

        <div class="auth-footer">
            <span>© {{ date('Y') }} Workspace. Усі права захищені.</span>
            <span>Admin Panel</span>
        </div>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', () => {
        const isPassword = password.type === 'password';
        password.type = isPassword ? 'text' : 'password';

        togglePassword.innerHTML = isPassword
            ? '<i data-lucide="eye-off"></i>'
            : '<i data-lucide="eye"></i>';

        lucide.createIcons();
    });

    const themeButtons = document.querySelectorAll('[data-theme-choice]');

    function applyTheme(theme) {
        const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const actualTheme = theme === 'system'
            ? (systemDark ? 'dark' : 'light')
            : theme;

        document.documentElement.dataset.theme = actualTheme;

        themeButtons.forEach(button => {
            button.classList.toggle('active', button.dataset.themeChoice === theme);
        });
    }

    themeButtons.forEach(button => {
        button.addEventListener('click', () => {
            const theme = button.dataset.themeChoice;
            localStorage.setItem('theme', theme);
            applyTheme(theme);
        });
    });

    applyTheme(localStorage.getItem('theme') || 'system');

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if ((localStorage.getItem('theme') || 'system') === 'system') {
            applyTheme('system');
        }
    });
</script>
</body>
</html>
