<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label">Code</label>
        <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $department->code) }}" required>
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $department->name) }}" required>
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $department->description) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $department->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active department</label>
        </div>
    </div>
</div>
