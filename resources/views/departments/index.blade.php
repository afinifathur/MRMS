@extends('layouts.app', [
    'title' => 'Departments | MRMS',
    'pageTitle' => 'Departments',
    'pageSubtitle' => 'Administration department master'
])

@section('content')
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('departments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search departments</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by code or name">
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
                <div class="col-md-auto ms-md-auto">
                    <a href="{{ route('departments.create') }}" class="btn btn-success">Create Department</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Users</th>
                            <th>Machines</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departments as $department)
                            <tr>
                                <td>{{ $department->code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $department->name }}</div>
                                    <div class="text-muted small">{{ $department->description }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $department->is_active ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $department->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $department->users_count }}</td>
                                <td>{{ $department->machines_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this department?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state p-4 text-center text-muted">No departments found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $departments->links() }}
        </div>
    </div>
@endsection
