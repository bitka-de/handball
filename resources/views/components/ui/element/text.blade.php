@props([
    'class' => 'mb-8 leading-relaxed text-gray-700',
    'text' => null
])

<p class="{{ $class }}">{{ $text ?? $slot }}</p>