@extends('layouts.admin')
@section('title', 'Адміністратори')
@section('page', 'Адміністратори')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow">WORKSPACE</div>
            <h1>Адміністратори</h1>
            <p>Керуй адміністраторами та їхнім доступом до системи.</p>
        </div>

        <a href="{{ route('admin.team.create') }}" class="button button-primary">
            <i data-lucide="user-plus"></i>
            Додати користувача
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
                    <th>Ім'я</th>
                    <th>Прізвище</th>
                    <th>Email</th>
                    <th>Дата реєстрації</th>
                    <th>Дії</th>
                </tr>
                </thead>

                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>{{ $admin->id }}</td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar avatar-violet">
                                        {{ mb_strtoupper(mb_substr($admin->name, 0, 2)) }}
                                    </div>
                                    <strong>{{ $admin->name }}</strong>
                                </div>
                            </td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar avatar-violet">
                                        {{ mb_strtoupper(mb_substr($admin->last_name, 0, 2)) }}
                                    </div>
                                    <strong>{{ $admin->last_name }}</strong>
                                </div>
                            </td>

                            <td>{{ $admin->email }}</td>

                            <td>{{ $admin->created_at?->timezone('Europe/Kyiv')->format('d.m.Y') }}</td>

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
                                            <small>#{{ $admin->id }}</small>
                                        </div>

                                        <a href="#"
                                           class="action-item">
                                            <i data-lucide="eye"></i>
                                            <span>Переглянути</span>
                                        </a>

                                        <a href="#"
                                           class="action-item">
                                            <i data-lucide="pencil"></i>
                                            <span>Редагувати</span>
                                        </a>

                                        <div class="action-divider"></div>

                                        <button
                                            type="button"
                                            class="action-item action-danger"
                                            onclick="if(confirm('Ви впевнені, що хочете видалити адміністратора?')) { alert('Потрібно підключити маршрут видалення.'); }"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            <span>Видалити</span>
                                        </button>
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
                                    <h2>Адміністраторів поки немає</h2>
                                    <p>Додай першого адміністратора до системи.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
