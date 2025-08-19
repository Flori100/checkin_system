@props(['value'])
@php
    $map = [
        \App\TaskPriority::Urgent->value => 'bg-pink-100 text-pink-700',
        \App\TaskPriority::High->value   => 'bg-red-100 text-red-700',
        \App\TaskPriority::Medium->value => 'bg-yellow-100 text-yellow-700',
        \App\TaskPriority::Low->value    => 'bg-blue-100 text-blue-700',
    ];
@endphp
<span class="ml-1 px-2 py-1 text-xs font-semibold rounded {{ $map[$value] ?? 'bg-gray-100 text-gray-700' }}">
    {{ ucfirst($value) }}
</span>
