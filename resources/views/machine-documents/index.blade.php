@extends('layouts.app', [
    'title' => 'Machine Passport | MRMS',
    'pageTitle' => 'Machine Passport',
    'pageSubtitle' => $machine->name . ' · ' . $machine->code
])

@section('content')
    @php($documentTypes = \App\Models\MachineDocument::documentTypeOptions())

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('machines.show', $machine) }}" class="btn btn-outline-secondary">Back to Machine</a>
        <a href="{{ route('machines.documents.create', $machine) }}" class="btn btn-success">Upload Document</a>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Original File</th>
                            <th>Uploaded By</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td>{{ $documentTypes[$document->document_type] ?? $document->document_type }}</td>
                                <td>{{ $document->title }}</td>
                                <td>{{ $document->original_name }}</td>
                                <td>{{ $document->uploader?->name ?? 'System' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('machine-documents.preview', $document) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Preview</a>
                                    <a href="{{ route('machine-documents.download', $document) }}" class="btn btn-sm btn-outline-primary">Download</a>
                                    <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this document?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state p-4 text-center text-muted">No machine passport documents found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $documents->links() }}
        </div>
    </div>
@endsection
