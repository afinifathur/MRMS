@extends('layouts.app', [
    'title' => 'Upload Machine Document | MRMS',
    'pageTitle' => 'Upload Machine Document',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('machines.documents.store', $machine) }}" enctype="multipart/form-data">
                @csrf
                @include('machine-documents._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Upload Document</button>
                    <a href="{{ route('machines.documents.index', $machine) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
