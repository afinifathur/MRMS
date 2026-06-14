@extends('layouts.app', [
    'title' => 'Report Symptom | MRMS',
    'pageTitle' => 'Report Symptom',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code,
])

@section('content')
    <x-page-header
        title="Report Symptom"
        subtitle="Create a machine symptom report in less than one minute."
    >
        <a href="{{ route('machines.show', $machine) }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Machine
        </a>
    </x-page-header>

    <div class="card form-card">
        <div class="card-header">
            <h2 class="h5 mb-1">Symptom Report Form</h2>
            <p class="text-muted mb-0">Select the symptom, set severity, add an optional note, and upload a photo if needed.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('machines.symptoms.store', $machine) }}" enctype="multipart/form-data">
                @csrf
                @include('machine-symptoms._form')

                <div class="mt-4 d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-save me-1"></i>
                        Save Symptom Report
                    </button>
                    <a href="{{ route('machines.show', $machine) }}" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
