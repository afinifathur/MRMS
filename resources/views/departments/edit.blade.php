@extends('layouts.app', [
    'title' => 'Edit Department | MRMS',
    'pageTitle' => 'Edit Department',
    'pageSubtitle' => 'Update department details'
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('departments.update', $department) }}">
                @csrf
                @method('PUT')
                @include('departments._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Department</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
