@extends('layouts.app', [
    'title' => 'Machine Details | MRMS',
    'pageTitle' => $machine->name,
    'pageSubtitle' => 'Machine register and passport overview'
])

@section('content')
    <x-page-header
        :title="$machine->name"
        subtitle="Machine register detail view with metadata and QR token."
    >
        <a href="{{ route('machines.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Machines
        </a>
        <a href="{{ route('machines.edit', $machine) }}" class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Machine
        </a>
    </x-page-header>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Total Symptoms"
                :value="$machine->symptoms->count()"
                description="All recorded symptom reports"
                icon="bi-activity"
                variant="primary"
            />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Critical Symptoms"
                :value="$machine->symptoms->where('severity', 'critical')->count()"
                description="Reports with critical severity"
                icon="bi-exclamation-triangle"
                variant="danger"
            />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Awaiting Review"
                :value="$machine->symptoms->where('status', 'reported')->count()"
                description="Reported symptoms still open"
                icon="bi-hourglass-split"
                variant="warning"
            />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Documents"
                :value="$machine->documents->count()"
                description="Machine passport files"
                icon="bi-folder2-open"
                variant="success"
            />
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card surface-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Machine Code</div>
                            <div class="h4 mb-0">{{ $machine->code }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge badge-soft {{ $machine->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ ucfirst($machine->status) }}
                            </span>
                            <span class="badge @class([
                                'badge-soft',
                                'badge-critical' => $machine->criticality === 'critical',
                                'badge-important' => $machine->criticality === 'important',
                                'badge-standard' => $machine->criticality === 'standard',
                            ])">
                                {{ ucfirst($machine->criticality) }}
                            </span>
                        </div>
                    </div>

                    <dl class="row mb-0 meta-list">
                        <dt class="col-sm-5">Department</dt>
                        <dd class="col-sm-7">{{ $machine->department?->name ?? '—' }}</dd>

                        <dt class="col-sm-5">Brand</dt>
                        <dd class="col-sm-7">{{ $machine->brand ?: '—' }}</dd>

                        <dt class="col-sm-5">Model</dt>
                        <dd class="col-sm-7">{{ $machine->model ?: '—' }}</dd>

                        <dt class="col-sm-5">Controller</dt>
                        <dd class="col-sm-7">{{ $machine->controller ?: '—' }}</dd>

                        <dt class="col-sm-5">Manufacture Year</dt>
                        <dd class="col-sm-7">{{ $machine->manufacture_year ?: '—' }}</dd>

                        <dt class="col-sm-5">QR Token</dt>
                        <dd class="col-sm-7"><code>{{ $machine->qr_token }}</code></dd>

                        <dt class="col-sm-5">Created Date</dt>
                        <dd class="col-sm-7">{{ $machine->created_at?->format('d M Y H:i') ?? '—' }}</dd>

                        <dt class="col-sm-5">Updated Date</dt>
                        <dd class="col-sm-7">{{ $machine->updated_at?->format('d M Y H:i') ?? '—' }}</dd>
                    </dl>

                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('machines.symptoms.create', $machine) }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Report Symptom
                        </a>
                        <a href="{{ route('machines.documents.index', $machine) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-folder2-open me-1"></i>
                            View Documents
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card table-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-1">Recent Symptoms</h2>
                        <p class="text-muted mb-0">Latest machine health issues reported by production.</p>
                    </div>
                    <a href="{{ route('machines.symptoms.index', $machine) }}" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    @if ($recentSymptoms->isEmpty())
                        <div class="empty-state">No symptoms have been reported for this machine yet.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Severity</th>
                                        <th>Status</th>
                                        <th>Reporter</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentSymptoms as $symptom)
                                        <tr>
                                            <td>{{ $symptom->symptom_date?->format('d M Y H:i') }}</td>
                                            <td>{{ \App\Models\MachineSymptom::symptomTypeOptions()[$symptom->symptom_type] ?? $symptom->symptom_type }}</td>
                                            <td>
                                                <span class="badge badge-soft @class([
                                                    'badge-critical' => $symptom->severity === 'critical',
                                                    'badge-important' => in_array($symptom->severity, ['medium', 'high'], true),
                                                    'badge-standard' => $symptom->severity === 'low',
                                                ])">
                                                    {{ \App\Models\MachineSymptom::severityOptions()[$symptom->severity] ?? ucfirst($symptom->severity) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-soft @class([
                                                    'badge-active' => in_array($symptom->status, ['resolved', 'closed'], true),
                                                    'badge-inactive' => $symptom->status === 'reported',
                                                    'badge-important' => $symptom->status === 'under_review',
                                                ])">
                                                    {{ \App\Models\MachineSymptom::statusOptions()[$symptom->status] ?? ucfirst($symptom->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $symptom->reporter?->name ?? 'System' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('symptoms.edit', $symptom) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card table-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 mb-1">Machine Passport Documents</h2>
                            <div class="text-muted small">Manuals, diagrams, photos, and supporting files</div>
                        </div>
                        <a href="{{ route('machines.documents.create', $machine) }}" class="btn btn-success btn-sm">
                            <i class="bi bi-upload me-1"></i>
                            Upload Document
                        </a>
                    </div>

                    @if ($machine->documents->isEmpty())
                        <div class="empty-state">
                            No machine passport documents uploaded yet.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Uploaded By</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($machine->documents as $document)
                                        <tr>
                                            <td>{{ \App\Models\MachineDocument::documentTypeOptions()[$document->document_type] ?? $document->document_type }}</td>
                                            <td>{{ $document->title }}</td>
                                            <td>{{ $document->uploader?->name ?? 'System' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('machine-documents.preview', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Preview</a>
                                                <a href="{{ route('machine-documents.download', $document) }}" class="btn btn-sm btn-outline-primary">Download</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header">
                    <h2 class="h5 mb-1">History Timeline</h2>
                    <p class="text-muted mb-0">Newest first. This timeline is the foundation of the machine medical record.</p>
                </div>
                <div class="card-body">
                    <x-timeline :items="$timelineItems" />
                </div>
            </div>
        </div>
    </div>
@endsection
