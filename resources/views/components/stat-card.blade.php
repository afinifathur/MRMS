@props([
    'title',
    'value',
    'description' => null,
    'icon' => 'bi-bar-chart',
    'variant' => 'primary',
])

@php
    $variantClass = match ($variant) {
        'danger' => 'icon-soft-danger',
        'warning' => 'icon-soft-warning',
        'success' => 'icon-soft-success',
        default => 'icon-soft-primary',
    };
@endphp

<div {{ $attributes->class(['stat-card card h-100']) }}>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
                <div class="stat-label">{{ $title }}</div>
                <div class="stat-value">{{ $value }}</div>
                @if ($description)
                    <p class="stat-desc">{{ $description }}</p>
                @endif
            </div>

            <div class="icon-wrap {{ $variantClass }}">
                <i class="bi {{ $icon }}"></i>
            </div>
        </div>
    </div>
</div>
