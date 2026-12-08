@props(['type' => 'default', 'size' => 'md'])

@php
    $config = \App\Support\NotificationIcons::config($type);
    $sizes = [
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
    ];
    $iconSizes = [
        'sm' => 'h-2 w-2',
        'md' => 'h-2.5 w-2.5',
        'lg' => 'h-3 w-3',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'flex items-center justify-center rounded-full '.$sizes[$size]]) }}
    style="background: {{ $config['bg'] }}">
    <x-icon.solar :name="$config['icon']" class="{{ $iconSizes[$size] }} text-white" />
</span>
