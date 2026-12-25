@props([
    'label',
    'name',
    'options' => [],
    'selected' => '',
    'placeholder' => null,
    'help' => null,
    'required' => false,
    'id' => null,
])

@php
    $fieldId = $id ?? 'field-'.$name;
    $currentValue = old($name, $selected);
    $hasError = $errors->has($name);
    $describedBy = $hasError ? $fieldId.'-error' : ($help ? $fieldId.'-help' : null);
    $fieldClass = 'min-h-[44px] w-full rounded-control border bg-surface-card px-3.5 py-2.5 text-body-md text-on-surface focus:outline-none focus:ring-2 '
        .($hasError
            ? 'border-error focus:border-error focus:ring-error/20'
            : 'border-slate-500 focus:border-secondary focus:ring-secondary/20');
@endphp

<label for="{{ $fieldId }}" class="flex flex-col gap-1.5">
    <span class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </span>
    <select
        id="{{ $fieldId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge(['class' => $fieldClass]) }}
    >
        @if ($placeholder)
            <option value="" disabled @selected($currentValue === '' || $currentValue === null)>{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) $currentValue === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($hasError)
        <span id="{{ $fieldId }}-error" role="alert" class="text-body-sm text-error">{{ $errors->first($name) }}</span>
    @endif
    @if ($help)
        <span id="{{ $fieldId }}-help" class="text-body-sm text-on-surface-muted">{{ $help }}</span>
    @endif
</label>
