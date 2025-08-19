@php
    use Illuminate\Support\Str;
@endphp
<x-app-layout>
    <div class="mx-auto sm:max-w-xl md:max-w-2xl lg:max-w-3xl">
        <div class="mt-4">
            @if(url()->previous() == route('projects.show', $task->project->id) || url()->previous() == route('tasks.show', $task->id))
                <a href="{{ route('projects.show', $task->project->id) }}"
                class="px-4 py-2 text-blue-500 bg-blue-100 rounded-md hover:bg-blue-200">
                    Back
                </a>
            @else
                <a href="{{ url()->previous() }}"
                class="px-4 py-2 text-blue-500 bg-blue-100 rounded-md hover:bg-blue-200">
                    Back
                </a>
            @endif
        </div>

        <div class="w-full p-10 mt-4 space-y-6 bg-white shadow-md rounded-xl">

            <div class="flex justify-between w-full p-2 border-b rounded-lg">
                <h1 class="text-2xl font-semibold">{{ $task->title }}</h1>
                <span class="px-2 py-1 text-sm font-semibold rounded-lg
                    {{ $task->status === App\TaskStatus::To_do->value ? 'bg-gray-200 text-gray-600' : '' }}
                    {{ $task->status === App\TaskStatus::In_progress->value ? 'bg-blue-200 text-blue-600' : '' }}
                    {{ $task->status === App\TaskStatus::Review->value ? 'bg-yellow-200 text-yellow-600' : '' }}
                    {{ $task->status === App\TaskStatus::Completed->value ? 'bg-green-200 text-green-600' : '' }}"
                >
                    {{ ucfirst($task->status) }}
                </span>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-sm font-medium text-gray-700">Priority:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold text-white
                        {{ $task->priority === App\TaskPriority::Urgent->value ? 'bg-pink-600' : '' }}
                        {{ $task->priority === App\TaskPriority::High->value ? 'bg-red-600' : '' }}
                        {{ $task->priority === App\TaskPriority::Medium->value ? 'bg-yellow-500 text-black' : '' }}
                        {{ $task->priority === App\TaskPriority::Low->value ? 'bg-blue-500' : '' }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </div>

                <x-task-progress :progress="$task->progress" />
                
                <p class="mt-1 text-sm text-gray-500">Part of: <strong>{{ $task->project->name ?? '-' }}</strong></p>
            </div>

            <div>
                <h2 class="mb-1 font-semibold text-gray-700 text-md">Description</h2>
                <p class="text-gray-600">{{ $task->description ?? 'No description provided.' }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                @php
                    $dueDate = \Carbon\Carbon::parse($task->due_date);
                    $now = \Carbon\Carbon::now();
                    $isOverdue = $dueDate->isPast() && $task->status !== App\TaskStatus::Completed->value;
                    $isDueSoon = $dueDate->diffInDays($now) <= 2 && !$isOverdue;
                @endphp

                <div>
                    <span class="font-medium text-gray-700">Due Date:</span><br>
                    <span>
                        {{ $dueDate->format('F j, Y') }}
                        @if($isOverdue)
                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-red-100 text-red-600">Overdue</span>
                        @elseif($isDueSoon)
                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-700">Due Soon</span>
                        @endif
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="font-medium text-gray-700">Assigned To:</span>
                    @if($task->assignedUser)
                        <img src="{{ $task->assignedUser->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($task->assignedUser->name) }}"
                            alt="Avatar"
                            class="w-6 h-6 rounded-full">
                        <span>{{ $task->assignedUser->name }}</span>
                    @else
                        <span>Unassigned</span>
                    @endif
                </div>
            </div>

            @if($task->subtasks->isNotEmpty())
            <form action="{{ route('subtask.update', $task->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-3 text-sm text-gray-600">
                    <span class="font-medium text-gray-700">Subtasks: </span>

                    @foreach ($task->subtasks as $subtask)
                        <div class="flex items-center gap-2">
                            <input
                                type="checkbox" 
                                name="subtasks[]" 
                                value="{{ $subtask->id }}"
                                id="subtask-{{ $subtask->id }}"
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                {{ $subtask->completed  ? 'checked' : '' }} 
                                {{ Auth::user()->id === $task->assignedUser->id ? '' : 'disabled' }}
                            >
                            <label for="subtask-{{ $subtask->id }}" 
                                class="{{ $subtask->completed ? 'line-through text-gray-400' : '' }}">
                                {{ $subtask->title }}
                            </label>
                        </div>
                    @endforeach
                </div>

                @if(Auth::user()->id === $task->assignedUser->id)
                    <button type="submit"
                            class="px-2 py-1 mt-4 text-sm font-medium text-white bg-blue-500 rounded hover:bg-blue-600">
                        Update Subtasks
                    </button>
                @endif
            </form>
            @endif

            @if(Auth::user()->id === $task->assignedUser->id)
                @if($task->status === App\TaskStatus::To_do->value)
                <form action="{{ route('mark.inProgress', $task->id) }}" method="POST" class="pt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 text-white bg-gray-600 rounded-md hover:bg-gray-700">
                        Start Task
                    </button>
                </form>
                @elseif($task->status === App\TaskStatus::In_progress->value)
                <form action="{{ route('mark.review', $task->id) }}" method="POST" class="pt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 text-white bg-yellow-600 rounded-md hover:bg-yellow-700">
                        Review
                    </button>
                </form>
                @elseif($task->status === App\TaskStatus::Review->value)
                <form action="{{ route('mark.done', $task->id) }}" method="POST" class="pt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 text-white bg-green-600 rounded-md hover:bg-green-700">
                        Mark as Completed
                    </button>
                </form>
                @elseif($task->status === App\TaskStatus::Completed->value)
                    <div class="flex justify-between">
                        <div class="mt-2 font-semibold text-green-700">✔ This task is marked as done.</div>
                        @if(now() <= $task->due_date)
                        <form action="{{ route('mark.inProgress', $task->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-4 py-1 text-white bg-blue-600 rounded-md hover:bg-blue-700">
                                Mark as In Progress
                            </button>
                        </form>
                        @else
                        <div>
                            <span class="text-sm text-gray-500">You can not mark it as to do because it is too late.</span>
                        </div>
                        @endif
                    </div>
                @endif
            @endif
            
        </div>

        <div class="w-full p-6 mx-auto mt-10 space-y-6 bg-white shadow-md sm:max-w-xl md:max-w-2xl lg:max-w-3xl rounded-xl">
            <h3 class="mb-2 text-sm font-semibold text-gray-700">Comments / Activity</h3>
            <div class="mt-4">
                @if($task->comments->isEmpty())
                    <div class="p-3 text-sm text-gray-500 border rounded">
                        No comments yet.
                    </div>
                @endif
                @foreach($task->comments as $comment)
                    <div class="flex p-4 mb-4 border-b border-gray-300 rounded-lg">
                        <img src="{{ $task->assignedUser->avatar 
                                        ? $task->assignedUser->avatar
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($task->assignedUser->name) }}" 
                            alt="{{ $task->assignedUser->name }}"
                            class="w-10 h-10 rounded-full">

                        {{-- Comment text --}}
                        <div class="mt-5 ml-5">
                            <p class="text-sm text-gray-800">{{ $comment->content }}</p>
                            @php
                                $attachment = $comment->attachment_path;
                                $isImage = $attachment && Str::endsWith($attachment, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                $isDocument = $attachment && Str::endsWith($attachment, ['pdf', 'docx', 'doc', 'xlsx', 'xls']);
                            @endphp

                            @if($isImage)
                                <div x-data="{ expanded: false }" class="mt-2">
                                    <img @click="expanded = !expanded"
                                        :class="expanded 
                                            ? 'w-full max-w-xl transition-all duration-300 cursor-zoom-out rounded shadow' 
                                            : 'w-24 cursor-zoom-in rounded shadow'"
                                        src="{{ $comment->attachmentUrl() }}" 
                                        alt="Image attachment">

                                    <p class="mt-1 text-sm text-gray-500">
                                        Click to <span x-text="expanded ? 'shrink' : 'expand'"></span>
                                    </p>
                                </div>
                            @elseif ($isDocument)
                                <a href="{{ $comment->attachmentUrl() }}" download
                                class="inline-flex items-center gap-2 px-3 py-2 mt-3 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                                    📄 {{ basename($comment->attachment_name) }}
                                </a>
                            @endif

                            <span class="block mt-2 text-xs text-gray-500">
                                by {{ $comment->user->name }} on {{ $comment->created_at->format('F j, Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div>
                <form action="{{ route('comments.store', $task) }}" method="POST" enctype="multipart/form-data" class="p-4 space-y-4 border rounded-lg bg-gray-50">
                    @csrf

                    <div>
                        <label for="content" class="block mb-1 text-sm font-medium text-gray-700">Add a comment</label>
                        <textarea name="content" id="content" rows="3"
                                class="w-full p-3 text-sm border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Write your thoughts..."></textarea>
                    </div>

                    <div>
                        <label for="attachment" class="block mb-1 text-sm font-medium text-gray-700">Attachment (optional)</label>
                        <input type="file" name="attachment" id="attachment"
                            class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-md file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200">
                    </div>

                    <div class="text-right">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Send
                        </button>
                    </div>
                </form>
            </div>

            @if($errors->any())
                <div class="mt-4 text-red-600">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>