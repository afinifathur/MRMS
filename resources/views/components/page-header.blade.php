@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->class(['page-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3']) }}>
    <div>
        <h1 class="page-title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    @if (trim($slot))
        <div class="d-flex flex-wrap gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
