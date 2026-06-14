@props([
    'items' => collect(),
])

<div class="list-group list-group-flush">
    @forelse ($items as $item)
        <div class="list-group-item border-0 px-0 py-3">
            <div class="d-flex gap-3">
                <div class="flex-shrink-0">
                    <span class="btn btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="bi {{ $item['icon'] ?? 'bi-clock-history' }}"></i>
                    </span>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold">{{ $item['title'] }}</div>
                            <div class="text-muted small">{{ $item['description'] }}</div>
                        </div>
                        <div class="text-md-end">
                            <span class="badge text-bg-light border">{{ $item['badge'] ?? 'Event' }}</span>
                            <div class="text-muted small mt-1">
                                {{ optional($item['date'])->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">No timeline history available yet.</div>
    @endforelse
</div>
