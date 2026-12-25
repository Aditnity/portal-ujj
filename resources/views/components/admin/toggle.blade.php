@props([
    'name',
    'label',
    'help' => null,
    'checked' => false,
    'id' => null,
])

@php
    $fieldId = $id ?? 'field-'.$name;
    $currentChecked = (bool) old($name, $checked);
    $hasError = $errors->has($name);
    $describedBy = $hasError ? $fieldId.'-error' : ($help ? $fieldId.'-help' : null);
@endphp

<div class="flex flex-col gap-1.5">
    <input type="hidden" name="{{ $name }}" value="0" />
    <label for="{{ $fieldId }}" class="flex flex-col gap-1.5 cursor-pointer">
        <span class="inline-flex items-start gap-3">
            <input
                id="{{ $fieldId }}"
                type="checkbox"
                name="{{ $name }}"
                value="1"
                class="peer sr-only"
                @checked($currentChecked)
                @if ($hasError) aria-invalid="true" @endif
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            />
            <span
                class="relative inline-flex shrink-0 w-11 h-6 mt-0.5 rounded-full bg-slate-300 peer-checked:bg-secondary transition-colors duration-state-change peer-focus-visible:ring-2 peer-focus-visible:ring-secondary peer-focus-visible:ring-offset-2 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform after:duration-state-change peer-checked:after:translate-x-5"
                aria-hidden="true"
            ></span>
            <span class="font-label text-label-lg text-on-surface">{{ $label }}</span>
        </span>
        @if ($hasError)
            <span id="{{ $fieldId }}-error" role="alert" class="text-body-sm text-error pl-14">{{ $errors->first($name) }}</span>
        @endif
        @if ($help)
            <span id="{{ $fieldId }}-help" class="text-body-sm text-on-surface-muted pl-14">{{ $help }}</span>
        @endif
    </label>
</div>
