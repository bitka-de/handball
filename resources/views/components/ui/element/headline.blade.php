@props([
    'type' => 'h1',
    'class' => 'mb-6 text-3xl font-bold text-gray-900 md:text-4xl',
    'text' => null
])

@php
    $headlineType = in_array($type, ['h1','h2','h3','h4','h5','h6']) ? $type : 'h1';
    $headlineText = $text ?? $slot;
@endphp

<{{ $headlineType }} class="{{ $class }}">{{ $headlineText }}</{{ $headlineType }}>
