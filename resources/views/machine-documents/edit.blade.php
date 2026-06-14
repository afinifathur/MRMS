@extends('layouts.app', [
    'title' => 'Edit Machine Document | MRMS',
    'pageTitle' => 'Edit Machine Document',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code
])

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('documents.update', $machineDocument) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('machine-documents._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Document</button>
                    <a href="{{ route('machines.documents.index', $machine) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
