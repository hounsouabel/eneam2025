@props([
    'label',
    'name',
    'options' => [],
    'value' => '',
    'required' => false,
    'placeholder' => '-- Sélectionnez une option --',
    'col' => '12'
])

<div class="mb-3 col-lg-{{ $col }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }} @if($required) <span class="text-danger">*</span> @endif
    </label>
    <select name="{{ $name }}" id="{{ $name }}"
        class="form-select @error($name) is-invalid @enderror"
        @if($required) required @endif>
        <option value="" disabled {{ old($name, $value) == '' ? 'selected' : '' }}>
            {{ $placeholder }}
        </option>
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
