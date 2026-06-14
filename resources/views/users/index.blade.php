@extends('layouts.app', [
    'title' => 'Users | MRMS',
    'pageTitle' => 'Users',
    'pageSubtitle' => 'Administration user management'
])

@section('content')
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search users</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by name or email">
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
                <div class="col-md-auto ms-md-auto">
                    <a href="{{ route('users.create') }}" class="btn btn-success">Create User</a>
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
                            <th>Name</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </td>
                                <td>{{ $user->role?->name ?? '—' }}</td>
                                <td>{{ $user->department?->name ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $user->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state p-4 text-center text-muted">No users found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
@endsection
