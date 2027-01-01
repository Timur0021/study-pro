@extends('layouts.admin')

@section('title', 'Створення адміністратора')
@section('page', 'Створення адміністратора')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow">WORKSPACE / ADMINISTRATORS</div>
            <h1>Створення адміністратора</h1>
            <p>Заповни інформацію для створення нового адміністратора.</p>
        </div>

        <a href="{{ route('admin.team.index') }}" class="button button-secondary">
            <i data-lucide="arrow-left"></i>
            Назад
        </a>
    </div>

    <div class="panel admin-create-panel">
        <div class="form-section-heading">
            <div class="form-section-icon">
                <i data-lucide="user-round-plus"></i>
            </div>
            <div>
                <h2>Інформація про адміністратора</h2>
                <p>Основні дані облікового запису.</p>
            </div>
        </div>

        <form action="#" method="POST">

{{--        <form action="{{ route('admin.team.store') }}" method="POST">--}}
            @csrf

            <div class="admin-form-grid">
                <div class="form-group">
                    <label for="name">Ім'я <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="user"></i>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Введіть ім'я"
                            class="@error('name') is-invalid @enderror"
                            required
                        >
                    </div>
                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Прізвище <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="user"></i>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Введіть прізвище"
                            class="@error('last_name') is-invalid @enderror"
                            required
                        >
                    </div>
                    @error('last_name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="mail"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            class="@error('email') is-invalid @enderror"
                            required
                        >
                    </div>
                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Роль <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="shield-check"></i>

                        <select
                            id="role"
                            name="role"
                            class="@error('role') is-invalid @enderror"
                            required
                        >
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>
                                Оберіть роль адміністратора
                            </option>

                            @foreach($roles as $role)
                                <option
                                    value="{{ $role->name }}"
                                    {{ old('role') === $role->name ? 'selected' : '' }}
                                >
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>

                        <i data-lucide="chevron-down" class="select-arrow"></i>
                    </div>

                    @error('role')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Пароль <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="lock"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Введіть пароль"
                            class="@error('password') is-invalid @enderror"
                            required
                        >
                        <button type="button" class="password-toggle" data-target="password">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Підтвердження пароля <span>*</span></label>
                    <div class="form-input-wrapper">
                        <i data-lucide="lock-keyhole"></i>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Повторіть пароль"
                            required
                        >
                        <button type="button" class="password-toggle" data-target="password_confirmation">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <p><span>*</span> Обов'язкові поля</p>

                <div class="form-footer-actions">
                    <a href="{{ route('admin.team.index') }}" class="button button-secondary">
                        Скасувати
                    </a>

                    <button type="submit" class="button button-primary">
                        <i data-lucide="user-plus"></i>
                        Створити адміністратора
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
