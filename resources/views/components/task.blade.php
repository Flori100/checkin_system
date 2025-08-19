@props(['task'])

<a href="{{ route('tasks.show', $task) }}" class="block p-4 transition duration-200 border rounded-lg hover:shadow-lg">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-lg font-semibold text-gray-800">{{ $task->title }}</h3>
        <span class="px-3 py-1 text-xs font-bold rounded-full
            {{ $task->status === \App\TaskStatus::To_do->value ? 'bg-gray-200 text-gray-700' : '' }}
            {{ $task->status === \App\TaskStatus::In_progress->value ? 'bg-blue-100 text-blue-800' : '' }}
            {{ $task->status === \App\TaskStatus::Review->value ? 'bg-yellow-100 text-yellow-700' : '' }}
            {{ $task->status === \App\TaskStatus::Completed->value ? 'bg-green-100 text-green-700' : '' }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </div>
    <x-task-progress :progress="$task->progress" />
    <div class="flex items-center justify-between mt-3 text-sm text-gray-500">
        <!-- Assigned To -->
        <div class="flex items-center gap-2">
            <span class="font-medium">Assigned:</span>
            @if($task->assignedUser)
                <img src="{{ $task->assignedUser->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($task->assignedUser->name) }}"
                    alt="{{ $task->assignedUser->name }}" class="object-cover w-6 h-6 rounded-full">
                <span>{{ $task->assignedUser->name }}</span>
            @else
                <span>Unassigned</span>
            @endif
        </div>

        <!-- Due Date -->
        <div>
            <span class="font-medium">Due:</span>
            {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M j, Y') : '-' }}
        </div>
    </div>

    <!-- Priority (optional) -->
    @if($task->priority)
    <div class="mt-2">
        <span class="text-sm font-medium">Priority:</span>
        <span class="ml-1 px-2 py-1 text-xs font-semibold rounded
            {{ $task->priority === \App\TaskPriority::Urgent->value ? 'bg-pink-100 text-pink-700' : '' }}
            {{ $task->priority === \App\TaskPriority::High->value ? 'bg-red-100 text-red-700' : '' }}
            {{ $task->priority === \App\TaskPriority::Medium->value ? 'bg-yellow-100 text-yellow-700' : '' }}
            {{ $task->priority === \App\TaskPriority::Low->value ? 'bg-blue-100 text-blue-700' : '' }}">
            {{ ucfirst($task->priority) }}
        </span>
    </div>
    @endif
</a>