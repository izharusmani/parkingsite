<div class="form-group">
    <label for="name">Name <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name ?? '') }}" required>
</div>

<div class="form-group">
    <label for="model">Model</label>
    <input type="text" name="model" class="form-control" value="{{ old('model', $equipment->model ?? '') }}">
</div>

<div class="form-group">
    <label for="serial_no">Serial No</label>
    <input type="text" name="serial_no" class="form-control" value="{{ old('serial_no', $equipment->serial_no ?? '') }}">
</div>

<div class="form-group">
    <label for="location">Location</label>
    <input type="text" name="location" class="form-control" value="{{ old('location', $equipment->location ?? '') }}">
</div>

<div class="form-group">
    <label for="status">Status</label>
    <select name="status" class="form-control" required>
        @foreach(['active', 'inactive', 'maintenance'] as $status)
            <option value="{{ $status }}" {{ old('status', $equipment->status ?? 'active') == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="type">Type</label>
    <input type="text" name="type" class="form-control" value="{{ old('type', $equipment->type ?? '') }}">
</div>

<div class="form-group">
    <label for="iot_config">IoT Config (JSON)</label>
    <textarea name="iot_config" class="form-control" rows="3">{{ old('iot_config', $equipment->iot_config ?? '') }}</textarea>
</div>
