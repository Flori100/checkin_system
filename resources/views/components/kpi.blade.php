@props(['title','value','hint'=>null])
<div class="flex items-center justify-between p-6 bg-white border shadow-sm rounded-2xl">
    <div>
        <p class="text-sm text-gray-500">{{ $title }}</p>
        <p class="mt-1 text-4xl font-bold">{{ $value }}</p>
        @if($hint)<p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>@endif
    </div>
</div>
