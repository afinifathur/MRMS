@extends('layouts.app', [
    'title' => 'Machine Symptoms | MRMS',
    'pageTitle' => 'Machine Symptoms',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code,
])

@section('content')
    <x-page-header
        title="Machine Symptoms"
        subtitle="Full symptom history for the selected machine."
    >
        <a href="{{ route('machines.show', $machine) }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Machine
        </a>
        <a href="{{ route('machines.symptoms.create', $machine) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Report Symptom
        </a>
    </x-page-header>

    <div class="card table-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Severity</th>
                            <th>Status</th>
                            <th>Reporter</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($symptoms as $symptom)
                            <tr>
                                <td>{{ $symptom->symptom_date?->format('d M Y H:i') }}</td>
                                <td>{{ $symptomTypeOptions[$symptom->symptom_type] ?? $symptom->symptom_type }}</td>
                                <td>
                                    <span class="badge badge-soft @class([
                                        'badge-critical' => $symptom->severity === 'critical',
                                        'badge-important' => in_array($symptom->severity, ['medium', 'high'], true),
                                        'badge-standard' => $symptom->severity === 'low',
                                    ])">
                                        {{ $severityOptions[$symptom->severity] ?? ucfirst($symptom->severity) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-soft @class([
                                        'badge-active' => in_array($symptom->status, ['resolved', 'closed'], true),
                                        'badge-inactive' => $symptom->status === 'reported',
                                        'badge-important' => $symptom->status === 'under_review',
                                    ])">
                                        {{ $statusOptions[$symptom->status] ?? ucfirst($symptom->status) }}
                                    </span>
                                </td>
                                <td>{{ $symptom->reporter?->name ?? 'System' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('symptoms.edit', $symptom) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">No symptoms have been reported for this machine yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="text-muted small">
                Showing {{ $symptoms->firstItem() ?? 0 }} to {{ $symptoms->lastItem() ?? 0 }} of {{ $symptoms->total() }} symptom reports
            </div>
            {{ $symptoms->links() }}
        </div>
    </div>
@endsection
