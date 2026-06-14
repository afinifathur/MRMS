@extends('layouts.app', [
    'title' => 'Roles | MRMS',
    'pageTitle' => 'Roles',
    'pageSubtitle' => 'Administration master data'
])

@section('content')
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('roles.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search roles</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by code or name">
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
                <div class="col-md-auto ms-md-auto">
                    <a href="{{ route('roles.create') }}" class="btn btn-success">Create Role</a>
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
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>{{ $role->code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $role->name }}</div>
                                    <div class="text-muted small">{{ $role->description }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $role->is_active ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $role->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $role->users_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this role?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state p-4 text-center text-muted">No roles found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $roles->links() }}
        </div>
    </div>
@endsection
