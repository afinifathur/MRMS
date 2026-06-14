@extends('layouts.app', [
    'title' => 'Machines | MRMS',
    'pageTitle' => 'Machine Register',
    'pageSubtitle' => 'Searchable machine master with QR token preparation'
])

@section('content')
    <x-page-header
        title="Machines"
        subtitle="Manage machine master data with responsive tables, search, badges, and QR token preparation."
    >
        <a href="{{ route('machines.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Create Machine
        </a>
    </x-page-header>

    <div class="card table-card">
        <div class="card-header">
            <div class="search-toolbar">
                <form method="GET" action="{{ route('machines.index') }}" class="row g-3 flex-grow-1">
                    <div class="col-md-7 col-lg-8">
                        <div class="form-floating">
                            <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by code or name">
                            <label for="search">Search by code, name, brand, model, or controller</label>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <button class="btn btn-primary h-100 px-4" type="submit">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>
                    </div>
                    <div class="col-md-auto">
                        <a href="{{ route('machines.index') }}" class="btn btn-light border h-100 px-4">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Criticality</th>
                            <th>QR Token</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($machines as $machine)
                            <tr>
                                <td>{{ $machine->code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $machine->name }}</div>
                                    <div class="text-muted small">{{ $machine->brand }} {{ $machine->model }}</div>
                                </td>
                                <td>{{ $machine->department?->name ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-soft {{ $machine->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                        {{ ucfirst($machine->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge @class([
                                        'badge-soft',
                                        'badge-critical' => $machine->criticality === 'critical',
                                        'badge-important' => $machine->criticality === 'important',
                                        'badge-standard' => $machine->criticality === 'standard',
                                    ])">
                                        {{ ucfirst($machine->criticality) }}
                                    </span>
                                </td>
                                <td><code>{{ \Illuminate\Support\Str::limit($machine->qr_token, 12, '...') }}</code></td>
                                <td class="text-end">
                                    <a href="{{ route('machines.show', $machine) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('machines.edit', $machine) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('machines.destroy', $machine) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this machine?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">No machines found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="text-muted small">
                Showing {{ $machines->firstItem() ?? 0 }} to {{ $machines->lastItem() ?? 0 }} of {{ $machines->total() }} machines
            </div>
            {{ $machines->links() }}
        </div>
    </div>
@endsection
