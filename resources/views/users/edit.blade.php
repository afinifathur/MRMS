@extends('layouts.app', [
    'title' => 'Edit User | MRMS',
    'pageTitle' => 'Edit User',
    'pageSubtitle' => 'Update application user details'
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('users._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
