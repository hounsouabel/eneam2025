<div class="row">
    <div class="mb-3">
        <label for="key" class="form-label">Clé <span class="text-danger">*</span></label>
        <input type="text" name="key" id="key" class="form-control @error('key') is-invalid @enderror" value="{{ old('key', $parametre->key ?? '') }}" required>
        @error('key') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="value" class="form-label">Valeur</label>
        <input type="text" name="value" id="value" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $parametre->value ?? '') }}">
        @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach(['string', 'boolean', 'integer', 'json'] as $type)
                <option value="{{ $type }}" {{ old('type', $parametre->type ?? '') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="group" class="form-label">Groupe</label>
        <input type="text" name="group" id="group" class="form-control @error('group') is-invalid @enderror" value="{{ old('group', $parametre->group ?? 'Generale') }}">
        @error('group') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $parametre->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>