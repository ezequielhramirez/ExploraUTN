@props(['label', 'name', 'id' => null, 'required' => false])

@php
    $fieldId = $id ?? $name;
@endphp

<div>
    <label for="{{ $fieldId }}" class="field-label">
        {{ $label }}
        @if ($required)
            <span class="text-red-400 ml-0.5">*</span>
        @endif
    </label>
    {{ $slot }}
    @error($name)
        <span class="field-error">
            <i class="fas fa-circle-exclamation text-[10px]" aria-hidden="true"></i>
            {{ $message }}
        </span>
    @enderror
</div>
