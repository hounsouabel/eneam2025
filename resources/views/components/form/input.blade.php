@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => '', 'col' => '12','min' => 0, 'max' => null])

<div class="mb-3 col-lg-{{ $col }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }} @if($required) <span class="text-danger">*</span> @endif
    </label>
    <input type="{{ $type }}" name="{{ $name }}"
        value="{{ old($name, $value) }}"
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($min && $type === "number") min="{{$min}}" @endif   
        @if($max && $type ==="number" ) max="{{$max}}" @endif
    >
    @error($name)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
