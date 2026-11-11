@props([
    'active' => true,
    'genre' => null,
])

@php
    $classes = 'inline-block rounded-full border px-2 py-1 text-xs font-medium';

    if($genre) {
        $classes .= 'bg-blue-500/10 text-blue-500 border-blue-500/20';
    } elseif ($active == false) {
        $classes .= 'bg-red-500/10 text-red-500 border-red-500/20';
    } else {
        $classes .= 'bg-green-500/10 text-green-500 border-green-500/20';
    }
@endphp
<span {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</span>
