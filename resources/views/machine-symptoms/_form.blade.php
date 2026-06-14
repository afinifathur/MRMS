<div class="row g-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input
                type="datetime-local"
                class="form-control @error('symptom_date') is-invalid @enderror"
                id="symptom_date"
                name="symptom_date"
                value="{{ old('symptom_date', optional($machineSymptom->symptom_date)->format('Y-m-d\TH:i') ?? $machineSymptom->symptom_date) }}"
                required
            >
            <label for="symptom_date">Symptom Date</label>
            @error('symptom_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating">
            <select class="form-select @error('symptom_type') is-invalid @enderror" id="symptom_type" name="symptom_type" required>
                @foreach ($symptomTypeOptions as $value => $label)
                    <option value="{{ $value }}" @selected(old('symptom_type', $machineSymptom->symptom_type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="symptom_type">Symptom Type</label>
            @error('symptom_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating">
            <select class="form-select @error('severity') is-invalid @enderror" id="severity" name="severity" required>
                @foreach ($severityOptions as $value => $label)
                    <option value="{{ $value }}" @selected(old('severity', $machineSymptom->severity) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="severity">Severity</label>
            @error('severity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if ($isReviewMode)
        <div class="col-md-6">
            <div class="form-floating">
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $machineSymptom->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label for="status">Status</label>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    @endif

    <div class="col-12">
        <div class="form-floating">
            <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Description" id="description" name="description" style="height: 140px">{{ old('description', $machineSymptom->description) }}</textarea>
            <label for="description">Description</label>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <label for="photo" class="form-label fw-semibold">Photo Upload</label>
        <input class="form-control form-control-lg @error('photo') is-invalid @enderror" type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
        @error('photo')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        @if ($machineSymptom->photo_path)
            <div class="mt-3">
                <img src="{{ asset('storage/' . $machineSymptom->photo_path) }}" alt="Symptom photo" class="img-fluid rounded border" style="max-height: 260px;">
            </div>
        @endif
    </div>
</div>
