@props(['variant' => 'neutral'])
@php
    $map = [
        App\TaskStatus::To_do->value => 'bg-gray-200 text-gray-800',
        App\TaskStatus::In_progress->value => 'bg-blue-100 text-blue-800',
        App\TaskStatus::Review->value => 'bg-yellow-100 text-yellow-800',
        App\TaskStatus::Completed->value => 'bg-green-100 text-green-800',
        // fallback
        'neutral' => 'bg-gray-100 text-gray-700',
    ];
@endphp
<span {{ $attributes->merge(['class' => "px-2.5 py-1 text-xs font-semibold rounded-full ".$map[$variant] ?? $map['neutral']]) }}>
    {{ $slot }}
</span>
