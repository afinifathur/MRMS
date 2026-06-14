<div class="row g-3">
    <div class="col-md-6">
        <label for="document_type" class="form-label">Document Type</label>
        <select class="form-select" id="document_type" name="document_type" required>
            @foreach ($documentTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('document_type', $machineDocument->document_type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $machineDocument->title) }}" required>
    </div>
    <div class="col-12">
        <label for="document" class="form-label">File</label>
        <input type="file" class="form-control" id="document" name="document" {{ $machineDocument->exists ? '' : 'required' }} accept=".pdf,.jpg,.jpeg,.png,.webp">
        <div class="form-text">Allowed file types: PDF, JPG, JPEG, PNG, WEBP. Maximum size: 10MB.</div>
        @if ($machineDocument->exists)
            <div class="text-muted small mt-2">Current file: {{ $machineDocument->original_name }}</div>
        @endif
    </div>
</div>
