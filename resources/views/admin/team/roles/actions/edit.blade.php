
@extends('layouts.admin')

@section('title', 'Редагування ролі')
@section('page', 'Редагування ролі')

@section('content')
    <div class="page-header">
        <div>
            <h1>Редагувати роль</h1>
            <p>Змініть назву ролі для керування доступом до системи.</p>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="button button-secondary">
            <i data-lucide="arrow-left"></i>
            Назад
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-icon">
                        <i data-lucide="shield-check"></i>
                    </div>

                    <div>
                        <h2>Інформація про роль</h2>
                        <p>Внесіть необхідні зміни до назви ролі.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Назва ролі</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $role->name) }}"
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
                        <i data-lucide="save"></i>
                        Зберегти зміни
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
