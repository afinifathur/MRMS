@extends('layouts.app', [
    'title' => 'Create Department | MRMS',
    'pageTitle' => 'Create Department',
    'pageSubtitle' => 'Add a new department'
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('departments.store') }}">
                @csrf
                @include('departments._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Department</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
