@props(['title','percent'=>0,'scale'=>[]])
@php
    $p = max(0, min(100, (int)$percent));
    // find first threshold color tuple
    $stroke = '#e5e7eb'; $text = 'text-gray-500';
    foreach ($scale as [$cond,$s,$t]) {
        [$op,$thr] = [substr($cond,0,2), (int)substr($cond,2)];
        if (($op==='<=') && $p <= $thr) { $stroke=$s; $text=$t; break; }
    }
    $circ = 2 * pi() * 45;
    $offset = $circ - ($p/100) * $circ;
@endphp
<div class="flex items-center gap-4 p-6 bg-white border shadow-sm rounded-2xl">
    <div class="relative w-24 h-24">
        <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="10" fill="none" />
            <circle cx="50" cy="50" r="45" stroke="{{ $stroke }}" stroke-width="10" fill="none"
                    stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $offset }}" stroke-linecap="round"/>
        </svg>
        <div class="absolute inset-0 grid place-items-center">
            <span class="text-lg font-bold {{ $text }}">{{ $p }}%</span>
        </div>
    </div>
    <div>
        <p class="text-sm text-gray-500">{{ $title }}</p>
        <p class="text-xs text-gray-400">Updated {{ now()->diffForHumans() }}</p>
    </div>
</div>
