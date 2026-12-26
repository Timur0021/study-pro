@props(['label', 'value', 'change', 'icon', 'tone' => 'violet', 'caption' => 'порівняно з минулим місяцем'])
<div class="stat-card">
    <div class="stat-top">
        <span class="stat-label">
            {{ $label }}
        </span>
        <span class="stat-icon {{ $tone }}">
            <i data-lucide="{{ $icon }}"></i>
        </span>
    </div>
    <div class="stat-value">
        {{ $value }}
    </div>
    <div class="stat-bottom">
        <span class="trend positive">
            <i data-lucide="trending-up"></i>
            {{ $change }}
        </span>
        <span>
            {{ $caption }}
        </span>
    </div>
</div>
