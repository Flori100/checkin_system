@props(['progress' => 0])

@php
    $progress = max(0, min(100, (int) $progress));

    $color = match (true) {
        $progress <= 25 => 'bg-red-500',
        $progress <= 50 => 'bg-yellow-500',
        $progress <= 75 => 'bg-blue-500',
        default         => 'bg-green-500',
    };
@endphp

<div class="w-full">
    <div class="w-full h-3 bg-gray-200 rounded-full">
        <div class="h-full rounded-full {{ $color }} transition-all duration-300"
             style="width: {{ $progress }}%;">
        </div>
    </div>
    <span class="block mt-1 text-xs text-gray-500">{{ $progress }}%</span>
</div>