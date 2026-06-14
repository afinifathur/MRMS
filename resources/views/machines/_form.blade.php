<div class="row g-3">
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $machine->code) }}" placeholder="Machine Code" required>
            <label for="code">Machine Code</label>
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-floating">
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $machine->name) }}" placeholder="Machine Name" required>
            <label for="name">Machine Name</label>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id">
                <option value="">Select department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $machine->department_id) == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            <label for="department_id">Department</label>
            @error('department_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $machine->status ?? 'active') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="status">Status</label>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <select class="form-select @error('criticality') is-invalid @enderror" id="criticality" name="criticality" required>
                @foreach ($criticalityOptions as $value => $label)
                    <option value="{{ $value }}" @selected(old('criticality', $machine->criticality ?? 'standard') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="criticality">Criticality</label>
            @error('criticality')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" class="form-control @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $machine->brand) }}" placeholder="Brand">
            <label for="brand">Brand</label>
            @error('brand')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" class="form-control @error('model') is-invalid @enderror" id="model" name="model" value="{{ old('model', $machine->model) }}" placeholder="Model">
            <label for="model">Model</label>
            @error('model')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" class="form-control @error('controller') is-invalid @enderror" id="controller" name="controller" value="{{ old('controller', $machine->controller) }}" placeholder="Controller">
            <label for="controller">Controller</label>
            @error('controller')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="number" class="form-control @error('manufacture_year') is-invalid @enderror" id="manufacture_year" name="manufacture_year" value="{{ old('manufacture_year', $machine->manufacture_year) }}" min="1950" max="{{ date('Y') + 1 }}" placeholder="Manufacture Year">
            <label for="manufacture_year">Manufacture Year</label>
            @error('manufacture_year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
