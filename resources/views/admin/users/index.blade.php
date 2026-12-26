@extends('layouts.admin')
@section('title', 'Користувачі')
@section('page', 'Користувачі')

@section('content')
<div class="page-heading"><div>
        <div class="eyebrow">
            WORKSPACE
        </div>
        <h1>
            Користувачі
        </h1>
        <p>
            Керуй користувачами та їхнім доступом до системи.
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
    <div class="empty-state">
        <span class="empty-icon">
            <i data-lucide="users"></i>
        </span>
        <h2>
            Підключи дані користувачів
        </h2>
        <p>
            Тут можна вивести список із твоєї Laravel-моделі User.
        </p>
    </div>
</div>
@endsection
