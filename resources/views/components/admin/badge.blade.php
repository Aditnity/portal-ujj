@props(['tone' => 'neutral'])

@php
    $tones = [
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'danger' => 'bg-error-container text-on-error-container',
        'neutral' => 'bg-surface-subtle text-on-surface-muted',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex px-3 py-1 rounded-full font-label text-label-sm '.($tones[$tone] ?? $tones['neutral'])]) }}>
    {{ $slot }}
</span>
