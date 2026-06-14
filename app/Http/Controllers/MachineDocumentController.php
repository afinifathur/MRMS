<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMachineDocumentRequest;
use App\Http\Requests\UpdateMachineDocumentRequest;
use App\Models\Machine;
use App\Models\MachineDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MachineDocumentController extends Controller
{
    public function index(Machine $machine): View
    {
        $documents = $machine->documents()
            ->with('uploader')
            ->latest()
            ->paginate(10);

        return view('machine-documents.index', compact('machine', 'documents'));
    }

    public function create(Machine $machine): View
    {
        return view('machine-documents.create', [
            'machine' => $machine,
            'machineDocument' => new MachineDocument(),
            'documentTypes' => MachineDocument::documentTypeOptions(),
        ]);
    }

    public function store(StoreMachineDocumentRequest $request, Machine $machine): RedirectResponse
    {
        $file = $request->file('document');
        $storedPath = $file->store("machine-documents/{$machine->id}", 'public');

        $machine->documents()->create([
            'uploaded_by' => optional(auth()->user())->id,
            'document_type' => $request->validated('document_type'),
            'title' => $request->validated('title'),
            'file_name' => pathinfo($storedPath, PATHINFO_BASENAME),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return to_route('machines.documents.index', $machine)->with('success', 'Document uploaded successfully.');
    }

    public function show(MachineDocument $machineDocument): RedirectResponse
    {
        return redirect()->route('machine-documents.preview', $machineDocument);
    }

    public function edit(MachineDocument $machineDocument): View
    {
        return view('machine-documents.edit', [
            'machine' => $machineDocument->machine,
            'machineDocument' => $machineDocument,
            'documentTypes' => MachineDocument::documentTypeOptions(),
        ]);
    }

    public function update(UpdateMachineDocumentRequest $request, MachineDocument $machineDocument): RedirectResponse
    {
        $payload = $request->safe()->except('document');

        if ($request->hasFile('document')) {
            Storage::disk('public')->delete($machineDocument->file_path);

            $file = $request->file('document');
            $storedPath = $file->store("machine-documents/{$machineDocument->machine_id}", 'public');

            $payload = array_merge($payload, [
                'file_name' => pathinfo($storedPath, PATHINFO_BASENAME),
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $storedPath,
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        $machineDocument->update($payload);

        return to_route('machines.documents.index', $machineDocument->machine)->with('success', 'Document updated successfully.');
    }

    public function destroy(MachineDocument $machineDocument): RedirectResponse
    {
        Storage::disk('public')->delete($machineDocument->file_path);
        $machine = $machineDocument->machine;
        $machineDocument->delete();

        return to_route('machines.documents.index', $machine)->with('success', 'Document deleted successfully.');
    }

    public function preview(MachineDocument $machineDocument): BinaryFileResponse
    {
        abort_unless(Storage::disk('public')->exists($machineDocument->file_path), 404);
        abort_unless($machineDocument->isPreviewable(), 415, 'File type cannot be previewed.');

        return response()->file(Storage::disk('public')->path($machineDocument->file_path), [
            'Content-Type' => $machineDocument->mime_type,
            'Content-Disposition' => 'inline; filename="' . $machineDocument->original_name . '"',
        ]);
    }

    public function download(MachineDocument $machineDocument): BinaryFileResponse
    {
        abort_unless(Storage::disk('public')->exists($machineDocument->file_path), 404);

        return Storage::disk('public')->download($machineDocument->file_path, $machineDocument->original_name);
    }
}
