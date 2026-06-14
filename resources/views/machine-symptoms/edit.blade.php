@extends('layouts.app', [
    'title' => 'Review Symptom | MRMS',
    'pageTitle' => 'Maintenance Review',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code,
])

@section('content')
    <x-page-header
        title="Maintenance Review"
        subtitle="Review symptom details and update the maintenance status."
    >
        <a href="{{ route('machines.show', $machine) }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Machine
        </a>
    </x-page-header>

    <div class="card form-card">
        <div class="card-header">
            <h2 class="h5 mb-1">Symptom Review Form</h2>
            <p class="text-muted mb-0">Update the symptom status after maintenance review.</p>
        </div>
        <div class="card-body">
            <div class="alert alert-light border mb-4">
                <div class="fw-semibold">Reporter</div>
                <div class="text-muted">{{ $machineSymptom->reporter?->name ?? 'System' }}</div>
            </div>

            <form method="POST" action="{{ route('symptoms.update', $machineSymptom) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('machine-symptoms._form')

                <div class="mt-4 d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-check2-circle me-1"></i>
                        Update Symptom
                    </button>
                    <a href="{{ route('machines.show', $machine) }}" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
