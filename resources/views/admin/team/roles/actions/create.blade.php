@extends('layouts.admin')

@section('title', 'Створення ролі')
@section('page', 'Створення ролі')

@section('content')
    <div class="page-header">
        <div>
            <h1>Створити роль</h1>
            <p>Додайте нову роль для керування доступом до системи.</p>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="button button-secondary">
            <i data-lucide="arrow-left"></i>
            Назад
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf

            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-icon">
                        <i data-lucide="shield-plus"></i>
                    </div>

                    <div>
                        <h2>Інформація про роль</h2>
                        <p>Вкажіть назву нової ролі.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Назва ролі</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Наприклад, Адміністратор"
                        required
                        autofocus
                    >

                    @error('name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.roles.index') }}" class="button button-secondary">
                        Скасувати
                    </a>

                    <button type="submit" class="button button-primary">
                        <i data-lucide="plus"></i>
                        Створити роль
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
