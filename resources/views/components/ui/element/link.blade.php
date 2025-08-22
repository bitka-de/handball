@props([
    'href' => '#',
    'route' => null,
    'class' => 'inline-block rounded-lg bg-gray-900 px-6 py-3 font-semibold text-white transition hover:bg-gray-800',
    'text' => null
])

@php
    $link = $route ? route($route) : $href;
@endphp

<a href="{{ $link }}" class="{{ $class }}">{{ $text ?? $slot }}</a>
