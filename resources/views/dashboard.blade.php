@extends('layouts.app', [
    'title' => 'Dashboard | MRMS',
    'pageTitle' => 'Dashboard',
    'pageSubtitle' => 'Phase 1 foundation for Administration, Machine Register, and Machine Passport'
])

@section('content')
    <x-page-header
        title="Dashboard"
        subtitle="Modernized internal manufacturing dashboard for administration and asset register modules."
    />

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Users"
                :value="$userCount"
                description="Registered application users"
                icon="bi-people"
                variant="primary"
            />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Roles"
                :value="$roleCount"
                description="Administration role master"
                icon="bi-person-badge"
                variant="warning"
            />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Departments"
                :value="$departmentCount"
                description="Plant structure master data"
                icon="bi-diagram-3"
                variant="success"
            />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Machines"
                :value="$machineCount"
                description="Total machines in register"
                icon="bi-cpu"
                variant="primary"
            />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Critical Symptoms"
                :value="$criticalSymptomCount"
                description="Symptoms with critical severity"
                icon="bi-exclamation-triangle"
                variant="danger"
            />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card
                title="Awaiting Review"
                :value="$awaitingReviewCount"
                description="Symptoms still in reported status"
                icon="bi-hourglass-split"
                variant="warning"
            />
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card table-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 mb-1">System Scope</h2>
                            <p class="text-muted mb-0">Current frontend layer for the approved Phase 1 modules.</p>
                        </div>
                        <span class="badge text-bg-primary rounded-pill px-3 py-2">Phase 1</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Module</th>
                                    <th>Current capability</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Administration</td>
                                    <td>Users, roles, and departments with CRUD and validation</td>
                                </tr>
                                <tr>
                                    <td>Machine Register</td>
                                    <td>Searchable machine list, pagination, soft delete, criticality badges</td>
                                </tr>
                                <tr>
                                    <td>Machine Passport</td>
                                    <td>Machine document upload, preview, download, and file metadata</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card surface-card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Quick Overview</h2>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted">Active machines</span>
                        <span class="badge badge-soft badge-active">{{ $activeMachineCount }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted">Critical machines</span>
                        <span class="badge badge-soft badge-critical">{{ $criticalMachineCount }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header">
                    <h2 class="h5 mb-1">Recent Symptom Reports</h2>
                    <p class="text-muted mb-0">Latest machine symptoms waiting for maintenance attention.</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Machine</th>
                                    <th>Type</th>
                                    <th>Severity</th>
                                    <th>Status</th>
                                    <th>Reporter</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSymptomReports as $symptom)
                                    <tr>
                                        <td>{{ $symptom->symptom_date?->format('d M Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('machines.show', $symptom->machine) }}" class="fw-semibold text-decoration-none">
                                                {{ $symptom->machine?->code }}
                                            </a>
                                        </td>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">No symptom reports available yet.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
