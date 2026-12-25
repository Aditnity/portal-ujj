@props(['tone' => 'info'])

@php
    $styles = [
        'success' => [
            'wrapper' => 'bg-success-container text-on-success-container border-success/20',
            'icon' => 'check_circle',
            'iconClass' => 'text-success',
        ],
        'error' => [
            'wrapper' => 'bg-error-container text-on-error-container border-error/20',
            'icon' => 'error',
            'iconClass' => 'text-error',
        ],
        'warning' => [
            'wrapper' => 'bg-warning-container text-on-warning-container border-warning/20',
            'icon' => 'schedule',
            'iconClass' => 'text-warning',
        ],
        'info' => [
            'wrapper' => 'bg-info-container text-on-info-container border-info/20',
            'icon' => 'info',
            'iconClass' => 'text-info',
        ],
    ];

    $style = $styles[$tone] ?? $styles['info'];
@endphp

<div
    role="{{ $tone === 'error' ? 'alert' : 'status' }}"
    class="flex items-start gap-3 p-4 rounded-card border {{ $style['wrapper'] }}"
>
    <span class="material-symbols-outlined text-[20px] {{ $style['iconClass'] }} shrink-0 mt-0.5" aria-hidden="true">{{ $style['icon'] }}</span>
    <span class="text-body-sm flex-1">{{ $slot }}</span>
</div>
