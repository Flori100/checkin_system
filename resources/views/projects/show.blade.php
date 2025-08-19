<x-app-layout>
    <div class="grid-cols-3 pb-10 mx-10 mt-10 space-x-8 lg:grid">
        <div class="col-span-2 space-y-8">
            <!-- Project Info Card -->
            <div class="p-6 bg-white shadow-md rounded-xl">
                <div class="flex items-center justify-between">
                    <h2 class="mb-1 text-2xl font-semibold">{{ $project->name }}</h2>
                    <div class="space-x-2">
                        <a href="{{ route('projects.edit', $project) }}"
                        class="px-4 py-2 text-gray-800 bg-gray-200 rounded-md hover:bg-gray-300">Edit</a>

                        <form action="{{ route('projects.delete', $project) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 text-red-600 bg-red-100 rounded-md hover:bg-red-200">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
                <p class="mb-4 text-gray-600">{{ $project->description }}</p>

                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                    <div>
                        <span class="font-semibold">Created By:</span><br>
                        {{ $project->team->manager->name ?? 'N/A' }}<br>
                        {{ $project->created_at->format('F j, Y') }}
                    </div>
                    <div>
                        <span class="font-semibold">Start Date:</span><br>
                        {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('F j, Y') : '-' }}
                    </div>
                    <div>
                        <span class="font-semibold">Status:</span><br>
                        <span class="inline-block mt-1 px-3 py-1 text-sm rounded-full
                            {{ $project->status === 'pending' ? 'bg-gray-200 text-gray-700' : ''}}
                            {{ $project->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : ''}}
                            {{ $project->status === 'completed' ? 'bg-green-100 text-green-800' : ''}}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                    <div>
                        <span class="font-semibold">Assigned Team:</span><br>
                        {{ $project->team->name ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 p-6 mt-4 bg-white rounded-lg shadow-md">
                <div class="col-span-1 text-center">
                    <p class="mb-4 text-2xl font-semibold text-gray-800">Completed Tasks</p>
                    <!-- Total number -->
                    <h2 class="mt-12 font-bold text-8xl">{{ $completedTasks }}</h2>
                </div>

                <!-- Chart -->
                <div class="w-full col-span-2">
                    <canvas id="completedTasksChart" class="w-max"></canvas>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 mt-4 gap-x-5">
                <div class="flex justify-center py-10 text-center bg-white rounded-lg shadow-lg">
                    <div class="space-y-8">
                        <span class="text-xl font-semibold">Working Rate</span>
                        <div x-data="{ percent: {{(int) $workingRate }} }" class="relative w-28 h-28">
                            <!-- Background circle -->
                            @php
                                    $strokeColor = match(true) {
                                        $workingRate == 0 => '#e5e7eb',
                                        $workingRate <= 25 => '#ef4444',
                                        $workingRate <= 50 => '#eab308',
                                        $workingRate <= 75 => '#3b82f6',
                                        $workingRate <= 100 => '#22c55e',
                                    };

                                    $textColor = match (true) {
                                        $workingRate == 0     => 'text-gray-200',
                                        $workingRate <= 25    => 'text-red-500',
                                        $workingRate <= 50    => 'text-yellow-500',
                                        $workingRate <= 75    => 'text-blue-500',
                                        default               => 'text-green-500',
                                    };
                            @endphp
                            <div class="relative w-28 h-28">
                                <!-- SVG Circle -->
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="10" fill="none" />
                                    <circle
                                        cx="50" cy="50" r="45"
                                        stroke="{{ $strokeColor }}"
                                        stroke-width="10"
                                        fill="none"
                                        stroke-dasharray="282.6"
                                        stroke-dashoffset="{{ 282.6 - ($workingRate / 100 * 282.6) }}"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <!-- Centered % Text -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-xl font-bold {{ $textColor }}">
                                            {{ (int)$workingRate }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center py-10 text-center bg-white rounded-lg shadow-lg">
                    <div class="space-y-8">
                        <span class="text-lg font-semibold">Performance</span>
                        <div x-data="{ percent: {{ $averagePerformance }} }" class="relative w-28 h-28">
                            <!-- Background circle -->
                            @php
                                    $strokeColor = match(true) {
                                        $averagePerformance == 0       => '#a1a1aa',
                                        $averagePerformance <= 25      => '#8b5cf6',
                                        $averagePerformance <= 50      => '#0ea5e9',
                                        $averagePerformance <= 75      => '#10b981',
                                        $averagePerformance <= 100     => '#facc15',
                                    };

                                    $textColor = match (true) {
                                        $averagePerformance == 0     => 'text-gray-400',
                                        $averagePerformance <= 25    => 'text-purple-500',
                                        $averagePerformance <= 50    => 'text-sky-500',
                                        $averagePerformance <= 75    => 'text-emerald-500',
                                        $averagePerformance <=100    => 'text-yellow-500',
                                    };
                            @endphp
                            <div class="relative w-28 h-28">
                                <!-- SVG Circle -->
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="10" fill="none" />
                                    <circle
                                        cx="50" cy="50" r="45"
                                        stroke="{{ $strokeColor }}"
                                        stroke-width="10"
                                        fill="none"
                                        stroke-dasharray="282.6"
                                        stroke-dashoffset="{{ 282.6 - ($averagePerformance / 100 * 282.6) }}"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <!-- Centered % Text -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-xl font-bold {{ $textColor }}">
                                            {{ (int)$averagePerformance }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks Section -->
            <div class="my-8 bg-white rounded-lg shadow-lg">
                <div class="py-12 mx-12">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-4xl font-semibold">Tasks</h2>
                        @if(Auth::user()->checkIsManager())
                            <a href="{{ route('tasks.create', $project) }}"
                            class="px-4 py-2 font-semibold shadow bg-emerald-300 rounded-2xl hover:bg-emerald-400">
                                + Add Task
                            </a>
                        @endif
                    </div>

                    @if($project->tasks->count())
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach($project->tasks as $task)
                            <x-task :task="$task"/>
                        @endforeach
                    </div>
                    @else
                        <p class="text-gray-500">No tasks added yet.</p>
                    @endif
                </div>
            </div>
        </div>
        <!-- SIDEBAR -->
        <aside class="mt-8 lg:mt-0">
            <section class="sticky p-6 bg-white border shadow-sm rounded-2xl top-6">
                <h2 class="text-xl font-semibold">Activity</h2>
                @if(isset($activity) && $activity->count())
                    <ol class="mt-4 space-y-4">
                        @foreach($activity->groupBy(fn($a)=>\Carbon\Carbon::parse($a->created_at)->format('F j, Y')) as $date => $items)
                            <li>
                                <p class="mb-2 text-xs text-gray-500">{{ $date }}</p>
                                <ul class="ml-3 space-y-3">
                                    @foreach($items as $a)
                                        <x-activity-item :activity="$a"/>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="mt-3 text-sm text-gray-500">No activity yet.</p>
                @endif
            </section>
        </aside>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('completedTasksChart').getContext('2d');
        const completedTasksChart = new Chart(ctx, {
            type: 'line', // or 'line'
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Completed Tasks',
                    data: @json($data),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.2)', // translucent fill
                    tension: 0.3, // smooth curves
                    fill: true,
                    pointBackgroundColor: '#10b981',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>