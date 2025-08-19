<x-app-layout>
    <div class="w-full p-6 mx-auto mt-10 bg-white shadow-md sm:max-w-xl md:max-w-2xl lg:max-w-3xl rounded-xl">
        <h2 class="mb-6 text-2xl font-bold text-gray-800">Create Task</h2>

        <form action="{{ route('tasks.store', $project) }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" name="title" id="title" required
                       class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"></textarea>
            </div>

            <!-- Priority with colored badges -->
            <div x-data="{ open: false, selected: '{{ App\TaskPriority::Low->value }}', options: [
                    { value: '{{ App\TaskPriority::Low->value }}', label: 'Low',    color: 'bg-blue-100 text-blue-700' },
                    { value: '{{ App\TaskPriority::Medium->value }}', label: 'Medium', color: 'bg-yellow-100 text-yellow-700' },
                    { value: '{{ App\TaskPriority::High->value }}', label: 'High',   color: 'bg-red-100 text-red-700' },
                    { value: '{{ App\TaskPriority::Urgent->value }}', label: 'Urgent', color: 'bg-pink-100 text-pink-700' }
                ]}">
                <label class="block text-sm font-medium text-gray-700">Priority</label>
                <input type="hidden" name="priority" :value="selected">
                <div @click="open = !open"
                     class="flex items-center justify-between px-3 py-2 mt-1 bg-white border border-gray-300 rounded-lg shadow-sm cursor-pointer focus:ring focus:ring-blue-200">
                    <template x-for="opt in options" :key="opt.value">
                        <span x-show="opt.value === selected"
                              :class="opt.color + ' px-2 py-1 text-xs font-semibold rounded-full'">
                            <span x-text="opt.label"></span>
                        </span>
                    </template>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                         d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div x-show="open" @click.away="open = false"
                     class="z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg">
                    <template x-for="opt in options" :key="opt.value">
                        <div @click="selected = opt.value; open = false"
                             class="flex items-center px-3 py-2 cursor-pointer hover:bg-gray-50">
                            <span :class="opt.color + ' px-2 py-1 text-xs font-semibold rounded-full'">
                                <span x-text="opt.label"></span>
                            </span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Status with colored badges -->
            <div x-data="{ open: false, selected: '{{ App\TaskStatus::To_do->value }}', options: [
                    { value: '{{ App\TaskStatus::To_do->value }}', label: 'To Do', color: 'bg-gray-200 text-gray-800' },
                    { value: '{{ App\TaskStatus::In_progress->value }}', label: 'In Progress', color: 'bg-blue-100 text-blue-800' },
                    { value: '{{ App\TaskStatus::Completed->value }}', label: 'Completed', color: 'bg-green-100 text-green-800' }
                ]}">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <input type="hidden" name="status" :value="selected">
                <div @click="open = !open"
                     class="flex items-center justify-between px-3 py-2 mt-1 bg-white border border-gray-300 rounded-lg shadow-sm cursor-pointer focus:ring focus:ring-blue-200">
                    <template x-for="opt in options" :key="opt.value">
                        <span x-show="opt.value === selected"
                              :class="opt.color + ' px-2 py-1 text-xs font-semibold rounded-full'">
                            <span x-text="opt.label"></span>
                        </span>
                    </template>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                         d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div x-show="open" @click.away="open = false"
                     class="z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg">
                    <template x-for="opt in options" :key="opt.value">
                        <div @click="selected = opt.value; open = false"
                             class="flex items-center px-3 py-2 cursor-pointer hover:bg-gray-50">
                            <span :class="opt.color + ' px-2 py-1 text-xs font-semibold rounded-full'">
                                <span x-text="opt.label"></span>
                            </span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Due Date -->
            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" name="due_date" id="starting_date"
                       class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
            </div>

            <!-- Assign To -->
            <div>
                <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assign To</label>
                <select name="assigned_to" id="assigned_to"
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <option value="">Unassigned</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Subtasks -->
            <div x-data="{ subtasks: [] }" class="space-y-2">
                <template x-for="(subtask, index) in subtasks" :key="index">
                    <div class="flex items-center space-x-2">
                        <input type="text" :name="'subtasks[' + index + ']'" placeholder="Subtask name"
                               class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <button type="button" @click="subtasks.splice(index, 1)"
                                class="text-sm font-medium text-red-600 hover:text-red-800">Remove</button>
                    </div>
                </template>
                <button type="button" @click="subtasks.push('')"
                        class="px-3 py-1 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-200">
                    + Add Subtask
                </button>
            </div>

            <!-- Actions -->
            <div class="flex justify-end pt-4 space-x-3 border-t border-gray-100">
                <a href="{{ route('projects.show', $project) }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-200">
                    Create Task
                </button>
            </div>
        </form>

        @if($errors->any())
            <div class="p-4 mt-4 border border-red-200 rounded-lg bg-red-50">
                <ul class="space-y-1 text-sm text-red-600 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-app-layout>
