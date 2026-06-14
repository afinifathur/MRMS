@extends('layouts.app', [
    'title' => 'Edit Machine | MRMS',
    'pageTitle' => 'Edit Machine',
    'pageSubtitle' => 'Update machine register details'
])

@section('content')
    <x-page-header
        title="Edit Machine"
        subtitle="Update machine identity, department, status, and criticality."
    >
        <a href="{{ route('machines.show', $machine) }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Details
        </a>
    </x-page-header>

    <div class="card form-card">
        <div class="card-header">
            <h2 class="h5 mb-1">Edit Machine Information</h2>
            <p class="text-muted mb-0">Keep machine master data accurate and consistent.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('machines.update', $machine) }}">
                @csrf
                @method('PUT')
                @include('machines._form')

                <div class="mt-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Update Machine</button>
                    <a href="{{ route('machines.show', $machine) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
