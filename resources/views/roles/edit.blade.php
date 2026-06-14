@extends('layouts.app', [
    'title' => 'Edit Role | MRMS',
    'pageTitle' => 'Edit Role',
    'pageSubtitle' => 'Update administration role details'
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('roles._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Role</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
