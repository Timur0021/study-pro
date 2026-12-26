@extends('layouts.admin')
@section('title', 'Налаштування')
@section('page', 'Налаштування')

@section('content')
<div class="page-heading"><div>
        <div class="eyebrow">
            PREFERENCES
        </div>
        <h1>
            Налаштування
        </h1>
        <p>
            Налаштуй вигляд та поведінку адміністративної панелі.
        </p>
    </div>
</div>
<div class="panel settings-panel">
    <div class="settings-section"><div>
            <h2>
                Зовнішній вигляд
            </h2>
            <p>
                Обери тему інтерфейсу. Вибір буде збережено на цьому пристрої.
            </p>
        </div>
        <div class="settings-theme-options">
            <button class="theme-card" data-theme-choice="light">
                <i data-lucide="sun"></i>
                <strong>
                    Світла
                </strong>
                <span>
                    Чистий світлий інтерфейс
                </span>
            </button>
            <button class="theme-card" data-theme-choice="dark">
                <i data-lucide="moon"></i>
                <strong>
                    Темна
                </strong>
                <span>
                    Комфортна для очей
                </span>
            </button>
            <button class="theme-card" data-theme-choice="system">
                <i data-lucide="monitor"></i>
                <strong>
                    Системна
                </strong>
                <span>
                    Як у налаштуваннях пристрою
                </span>
            </button>
        </div>
    </div>
</div>
@endsection
