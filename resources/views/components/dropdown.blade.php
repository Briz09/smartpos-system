@props([
    'align' => 'right',
    'width' => '48',
])

@php
    $alignmentClasses = match ($align) {
        'left' => 'left-0 origin-top-left',
        'top' => 'origin-top',
        default => 'right-0 origin-top-right',
    };

    $widthClasses = match ($width) {
        '48' => 'w-48',
        '56' => 'w-56',
        '60' => 'w-60',
        '64' => 'w-64',
        '72' => 'w-72',
        default => $width,
    };
@endphp

<div class="relative" x-data="{ open: false }">
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    <div x-cloak
         x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.outside="open = false"
         class="absolute z-50 mt-2 {{ $widthClasses }} {{ $alignmentClasses }}"
         style="display: none;">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            {{ $content }}
        </div>
    </div>
</div>