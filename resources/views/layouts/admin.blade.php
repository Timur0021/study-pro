<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="system">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'Admin') }}</title>
    <script>
        (() => {
            const saved = localStorage.getItem('admin-theme') || 'system';
            const resolved = saved === 'system'
                ? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : saved;
            document.documentElement.dataset.theme = resolved;
            document.documentElement.dataset.themePreference = saved;
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    @include('components.admin.sidebar')
    <div class="main-area">
        @include('components.admin.header')
        <main class="page-content">
            @yield('content')
        </main>
        <footer class="footer">
            <span>
                © {{ date('Y') }} {{ config('app.name', 'Admin Panel') }}
            </span>
            <span>
                Made for better workflows
            </span>
        </footer>
    </div>
</div>
<script src="{{ asset('js/admin.js') }}" defer></script>
@stack('scripts')
</body>
</html>
