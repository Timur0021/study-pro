@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div><div class="eyebrow">OVERVIEW</div><h1>Доброго дня, {{ Str::before(auth()->user()->name ?? 'Тимуре', ' ') }} <span class="wave">✦</span></h1><p>Ось що відбувається у твоєму workspace сьогодні.</p></div>
        <div class="heading-actions"><button class="button button-secondary" type="button" id="dateRange"><i data-lucide="calendar-days"></i> Останні 30 днів <i data-lucide="chevron-down"></i></button><button class="button button-primary" type="button" id="exportButton"><i data-lucide="download"></i> Експортувати</button></div>
    </div>

    <section class="stats-grid">
        <x-admin.stat-card label="Загальний дохід" value="$48,294" change="+12.8%" icon="wallet" tone="violet" />
        <x-admin.stat-card label="Користувачі" value="2,420" change="+8.2%" icon="users" tone="blue" />
        <x-admin.stat-card label="Замовлення" value="1,284" change="+4.6%" icon="shopping-cart" tone="orange" />
        <x-admin.stat-card label="Конверсія" value="3.8%" change="+1.4%" icon="target" tone="green" />
    </section>

    <section class="content-grid">
        <div class="panel revenue-panel">
            <div class="panel-heading"><div><h2>Огляд доходу</h2><p>Динаміка доходу за останні 7 місяців</p></div><button class="icon-button subtle" aria-label="Більше"><i data-lucide="ellipsis"></i></button></div>
            <div class="chart-summary"><strong>$24,562.00</strong><span class="trend positive"><i data-lucide="trending-up"></i> 12.8%</span><span class="muted">за цей період</span></div>
            <div class="chart-wrap">
                <div class="chart-y-labels"><span>$30k</span><span>$20k</span><span>$10k</span><span>$0</span></div>
                <div class="chart-area">
                    <div class="chart-gridlines"><i></i><i></i><i></i><i></i></div>
                    <svg class="revenue-chart" viewBox="0 0 720 220" preserveAspectRatio="none" role="img" aria-label="Графік доходу за сім місяців">
                        <defs><linearGradient id="chartFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#7667ee" stop-opacity=".22"/><stop offset="100%" stop-color="#7667ee" stop-opacity="0"/></linearGradient></defs>
                        <path d="M0 175 C45 160 55 170 100 145 S170 155 205 120 S270 135 310 105 S375 125 410 85 S480 100 515 72 S585 92 620 50 S680 60 720 25 L720 220 L0 220Z" fill="url(#chartFill)"/>
                        <path d="M0 175 C45 160 55 170 100 145 S170 155 205 120 S270 135 310 105 S375 125 410 85 S480 100 515 72 S585 92 620 50 S680 60 720 25" fill="none" stroke="#7667ee" stroke-width="3" vector-effect="non-scaling-stroke" stroke-linecap="round"/>
                        <circle cx="620" cy="50" r="5" fill="#7667ee" stroke="var(--panel)" stroke-width="3"/>
                    </svg>
                    <div class="chart-x-labels"><span>Черв</span><span>Лип</span><span>Серп</span><span>Вер</span><span>Жовт</span><span>Лист</span><span>Груд</span></div>
                </div>
            </div>
        </div>

        <div class="panel activity-panel">
            <div class="panel-heading"><div><h2>Остання активність</h2><p>Останні події у системі</p></div><a href="#" class="text-link">Усі події</a></div>
            <div class="activity-list">
                <div class="activity-item"><div class="activity-avatar activity-purple"><i data-lucide="user-plus"></i></div><div class="activity-copy"><strong>Новий користувач</strong><span>Олександр приєднався до системи</span><time>5 хв тому</time></div></div>
                <div class="activity-item"><div class="activity-avatar activity-green"><i data-lucide="credit-card"></i></div><div class="activity-copy"><strong>Оплата отримана</strong><span>Замовлення #ORD-2841 · $240.00</span><time>32 хв тому</time></div></div>
                <div class="activity-item"><div class="activity-avatar activity-blue"><i data-lucide="package-check"></i></div><div class="activity-copy"><strong>Замовлення виконано</strong><span>Замовлення #ORD-2839 успішне</span><time>1 год тому</time></div></div>
                <div class="activity-item"><div class="activity-avatar activity-orange"><i data-lucide="message-circle"></i></div><div class="activity-copy"><strong>Нове повідомлення</strong><span>Марія залишила відгук</span><time>2 год тому</time></div></div>
            </div>
        </div>
    </section>

    <section class="panel orders-panel">
        <div class="panel-heading"><div><h2>Останні замовлення</h2><p>Перегляд останніх транзакцій</p></div><a href="#" class="button button-secondary button-small">Усі замовлення <i data-lucide="arrow-up-right"></i></a></div>
        <div class="table-scroll"><table class="data-table">
                <thead><tr><th>ЗАМОВЛЕННЯ</th><th>КЛІЄНТ</th><th>ДАТА</th><th>СУМА</th><th>СТАТУС</th><th></th></tr></thead>
                <tbody>
                <tr><td class="order-id">#ORD-2841</td><td><div class="customer-cell"><span class="avatar avatar-blue">АК</span><span>Андрій Коваль</span></div></td><td>26 груд. 2026</td><td class="amount">$240.00</td><td><span class="status status-success">Виконано</span></td><td><button class="icon-button subtle row-more" aria-label="Дії"><i data-lucide="ellipsis"></i></button></td></tr>
                <tr><td class="order-id">#ORD-2840</td><td><div class="customer-cell"><span class="avatar avatar-orange">МП</span><span>Марія Петренко</span></div></td><td>26 груд. 2026</td><td class="amount">$125.50</td><td><span class="status status-pending">В обробці</span></td><td><button class="icon-button subtle row-more" aria-label="Дії"><i data-lucide="ellipsis"></i></button></td></tr>
                <tr><td class="order-id">#ORD-2839</td><td><div class="customer-cell"><span class="avatar avatar-green">ІШ</span><span>Іван Шевченко</span></div></td><td>25 груд. 2026</td><td class="amount">$890.00</td><td><span class="status status-success">Виконано</span></td><td><button class="icon-button subtle row-more" aria-label="Дії"><i data-lucide="ellipsis"></i></button></td></tr>
                <tr><td class="order-id">#ORD-2838</td><td><div class="customer-cell"><span class="avatar avatar-pink">ОН</span><span>Олена Назаренко</span></div></td><td>25 груд. 2026</td><td class="amount">$64.90</td><td><span class="status status-cancelled">Скасовано</span></td><td><button class="icon-button subtle row-more" aria-label="Дії"><i data-lucide="ellipsis"></i></button></td></tr>
                </tbody>
            </table></div>
    </section>
@endsection
