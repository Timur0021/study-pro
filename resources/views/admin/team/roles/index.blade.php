@extends('layouts.admin')
@section('title', 'Ролі')
@section('page', 'Ролі')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow">WORKSPACE</div>
            <h1>Ролі</h1>
            <p>Керуй ролями та їхнім доступом до системи.</p>
        </div>

        <a href="{{ route('admin.roles.create') }}" class="button button-primary">
            <i data-lucide="shield-plus"></i>
            Додати роль
        </a>
    </div>

    <div class="panel users-panel">
        <div class="table-toolbar">
            <label class="search-box table-search">
                <i data-lucide="search"></i>
                <input type="search" placeholder="Пошук користувачів...">
            </label>

            <button class="button button-secondary" type="button">
                <i data-lucide="sliders-horizontal"></i>
                Фільтри
            </button>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Назва</th>
                    <th>Механізм авторизації</th>
                    <th>Дата реєстрації</th>
                    <th>Дії</th>
                </tr>
                </thead>

                <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>

                        <td>{{ $role->name }}</td>

                        <td>{{ $role->guard_name }}</td>

                        <td>{{ $role->created_at?->timezone('Europe/Kyiv')->format('d.m.Y') }}</td>

                        <td>
                            <div class="action-dropdown">
                                <button
                                    class="icon-button subtle action-trigger"
                                    type="button"
                                    aria-label="Дії адміністратора"
                                    aria-expanded="false"
                                >
                                    <i data-lucide="ellipsis"></i>
                                </button>

                                <div class="action-menu">
                                    <div class="action-menu-header">
                                        <span>Керування</span>
                                        <small>{{ $role->id }}</small>
                                    </div>

                                    {{--                                        <a href="#"--}}
                                    {{--                                           class="action-item">--}}
                                    {{--                                            <i data-lucide="eye"></i>--}}
                                    {{--                                            <span>Переглянути</span>--}}
                                    {{--                                        </a>--}}

                                    <a href="{{ route('admin.roles.edit', $role->id) }}"
                                       class="action-item">
                                        <i data-lucide="pencil"></i>
                                        <span>Редагувати</span>
                                    </a>

                                    <div class="action-divider"></div>

                                    <form
                                        action="{{ route('admin.roles.delete', $role->id) }}"
                                        method="POST"
                                        class="delete-form"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            class="action-item action-danger"
                                            data-delete-trigger
                                        >
                                            <i data-lucide="trash-2"></i>
                                            <span>Видалити</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                            <span class="empty-icon">
                                                <i data-lucide="users-round"></i>
                                            </span>
                                <h2>Ролей поки немає</h2>
                                <p>Додай першу роль до системи.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-card">
            <div class="modal-icon">
                <i data-lucide="alert-triangle"></i>
            </div>

            <h2>Підтвердження видалення</h2>

            <p>
                Ви впевнені, що хочете видалити цю роль?
                <br>
                <strong>Цю дію неможливо буде скасувати.</strong>
            </p>

            <div class="modal-actions">
                <button type="button" class="button button-secondary" data-delete-cancel>
                    Скасувати
                </button>

                <button type="button" class="button button-danger" data-delete-confirm>
                    <i data-lucide="trash-2"></i>
                    Видалити
                </button>
            </div>
        </div>
    </div>
@endsection
