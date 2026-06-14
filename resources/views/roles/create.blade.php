@extends('layouts.app', [
    'title' => 'Create Role | MRMS',
    'pageTitle' => 'Create Role',
    'pageSubtitle' => 'Add a new administration role'
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('roles.store') }}">
                @csrf
                @include('roles._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Role</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
