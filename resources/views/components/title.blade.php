@props([
    'text' => 'default Title',
    'size' => '2xl'
])

<h1 class="text-{{ $size }} text-lime-500">{{ $text }}</h1>