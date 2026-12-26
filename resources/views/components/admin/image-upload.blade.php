@props([
    'label',
    'name',
    'help' => null,
    'required' => false,
    'currentImage' => null,
    'currentAlt' => '',
    'shape' => 'landscape',
    'actionLabel' => 'Ganti Gambar',
    'removeLabel' => 'Hapus Gambar',
    'removable' => true,
    'placeholder' => 'Tarik gambar ke sini atau pilih file',
])

@php
    $inputId = 'field-'.$name;
    $hasError = $errors->has($name);
    $describedBy = $hasError ? $inputId.'-error' : ($help ? $inputId.'-help' : null);
@endphp

<div
    class="space-y-2"
    x-data="{ removeImage: {{ old('remove_'.$name) ? 'true' : 'false' }} }"
>
    <div class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </div>

    @if ($currentImage)
        <div class="rounded-card border {{ $hasError ? 'border-error' : 'border-outline-subtle' }} bg-surface-subtle p-4 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="{{ $shape === 'circle' ? 'w-20 h-20 rounded-full' : 'w-full sm:w-44 aspect-video rounded-control' }} overflow-hidden bg-primary-container border border-outline-subtle shrink-0">
                <img src="{{ $currentImage }}" alt="{{ $currentAlt }}" class="w-full h-full object-cover" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <label
                    for="{{ $inputId }}"
                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 rounded-control border border-slate-300 bg-surface-card text-primary hover:bg-primary-container focus-within:ring-2 focus-within:ring-secondary/40 font-label text-label-md cursor-pointer transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload</span>
                    <span>{{ $actionLabel }}</span>
                </label>
                <input
                    id="{{ $inputId }}"
                    type="file"
                    name="{{ $name }}"
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                    @if ($hasError) aria-invalid="true" @endif
                    @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                />
                @if ($removable)
                    <input type="hidden" name="remove_{{ $name }}" x-bind:value="removeImage ? '1' : '0'" value="{{ old('remove_'.$name, '0') }}" />
                    <button
                        type="button"
                        x-on:click="removeImage = !removeImage"
                        x-bind:aria-pressed="removeImage.toString()"
                        aria-pressed="false"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 rounded-control text-error hover:bg-error-container/50 focus-ring font-label text-label-md transition-colors duration-state-change"
                        x-bind:class="removeImage ? 'bg-error-container/60' : ''"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                        <span x-text="removeImage ? 'Batalkan Hapus' : '{{ $removeLabel }}'">{{ $removeLabel }}</span>
                    </button>
                @endif
            </div>
        </div>
    @else
        <label
            for="{{ $inputId }}"
            class="flex flex-col items-center justify-center gap-2 min-h-[140px] rounded-card border-2 border-dashed {{ $hasError ? 'border-error bg-error-container/20' : 'border-slate-300 bg-surface-subtle/60 hover:border-secondary hover:bg-secondary-container/30' }} px-4 py-6 text-center cursor-pointer focus-within:ring-2 focus-within:ring-secondary/40 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-[28px] text-secondary" aria-hidden="true">upload</span>
            <span class="font-label text-label-md text-on-surface">{{ $placeholder }}</span>
            <input
                id="{{ $inputId }}"
                type="file"
                name="{{ $name }}"
                accept="image/jpeg,image/png,image/webp"
                class="sr-only"
                @if ($required) required @endif
                @if ($hasError) aria-invalid="true" @endif
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            />
        </label>
    @endif

    @if ($hasError)
        <p id="{{ $inputId }}-error" role="alert" class="text-body-sm text-error">{{ $errors->first($name) }}</p>
    @endif
    @if ($help)
        <p id="{{ $inputId }}-help" class="text-body-sm text-on-surface-muted">{{ $help }}</p>
    @endif
</div>
