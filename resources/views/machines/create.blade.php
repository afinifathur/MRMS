@extends('layouts.app', [
    'title' => 'Create Machine | MRMS',
    'pageTitle' => 'Create Machine',
    'pageSubtitle' => 'Add a machine to the register'
])

@section('content')
    <x-page-header
        title="Create Machine"
        subtitle="Register a new production asset into the machine master."
    >
        <a href="{{ route('machines.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to List
        </a>
    </x-page-header>

    <div class="card form-card">
        <div class="card-header">
            <h2 class="h5 mb-1">Machine Information</h2>
            <p class="text-muted mb-0">Fill in the core machine identity and classification fields.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('machines.store') }}">
                @csrf
                @include('machines._form')

                <div class="mt-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Save Machine</button>
                    <a href="{{ route('machines.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
