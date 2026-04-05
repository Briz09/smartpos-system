@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full px-4 py-2 rounded-xl bg-blue-50 text-blue-700 font-semibold'
    : 'block w-full px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>