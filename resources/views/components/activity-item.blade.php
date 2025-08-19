@props(['activity'])
@php

@endphp
<li class="flex items-start gap-3">
    <!-- Leading icon -->
    <div class="mt-0.5 w-8 h-8 shrink-0 rounded-full bg-blue-100 grid place-items-center">
        <svg viewBox="0 0 24 24" class="w-4 h-4 text-blue-600" fill="currentColor" aria-hidden="true">
            <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.33 0-8 1.92-8 4.29V20a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-1.71C20 15.92 16.33 14 12 14Z"/>
        </svg>
    </div>

    <div class="w-full text-sm">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-semibold text-gray-800">{{ $activity->user->name }}</span>

            @if($activity->attachment_path && $activity->attachment_name)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="currentColor" aria-hidden="true">
                        <path d="M16.5 6.5 7.94 15.06a3 3 0 1 0 4.24 4.24l7.07-7.07a4 4 0 0 0-5.66-5.66L6.22 9.94"/>
                    </svg>
                    Posted a file on <span class="font-medium"><strong>{{ $activity->task->title }}</strong></span>
                </span>
            @endif

            <span class="text-xs text-gray-400">• {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</span>
        </div>

        <p class="p-3 mt-2 leading-relaxed text-gray-800 rounded-lg bg-gray-50">
            {!! $activity->content !!}
        </p>
    </div>
</li>
