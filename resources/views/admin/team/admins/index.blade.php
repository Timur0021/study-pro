@extends('layouts.admin')
@section('title', 'Адміністратори')
@section('page', 'Адміністратори')

@section('content')
    <div class="page-heading"><div>
            <div class="eyebrow">
                WORKSPACE
            </div>
            <h1>
                Адміністратори
            </h1>
            <p>
                Керуй адміністраторами та їхнім доступом до системи.
            </p>
        </div>
        <button class="button button-primary" type="button">
            <i data-lucide="user-plus"></i>
            Додати користувача
        </button>
    </div>
    <div class="panel users-panel">
        <div class="table-toolbar">
            <label class="search-box table-search">
                <i data-lucide="search"></i>
                <input type="search" placeholder="Пошук користувачів...">
            </label>
            <button class="button button-secondary">
                <i data-lucide="sliders-horizontal"></i>
                Фільтри
            </button>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>
                            ID
                        </th>
                        <th>
                            Ім'я
                        </th>
                        <th>
                            Прізвище
                        </th>
                        <th>
                            Email
                        </th>
                        <th>
                            Дата реєстрації
                        </th>
                        <th>
                            Дії
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>
                                {{ $admin->id }}
                            </td>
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
                            <td>
                                {{ $admin->email }}
                            </td>
                            <td>
                                {{ $admin->created_at?->format('d.m.Y') }}
                            </td>
                            <td>
                                <button class="icon-button subtle" type="button">
                                    <i data-lucide="ellipsis"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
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
{{--        <div class="empty-state">--}}
{{--        <span class="empty-icon">--}}
{{--            <i data-lucide="users"></i>--}}
{{--        </span>--}}
{{--            <h2>--}}
{{--                Підключи дані користувачів--}}
{{--            </h2>--}}
{{--            <p>--}}
{{--                Тут можна вивести список із твоєї Laravel-моделі User.--}}
{{--            </p>--}}
{{--        </div>--}}
    </div>
@endsection
