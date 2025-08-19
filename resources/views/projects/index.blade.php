<x-app-layout>
    <div class="p-6 mx-auto mt-10 bg-white lg:max-w-5xl rounded-xl">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Projects</h1>
            <a href="{{ route('projects.create') }}" class="px-3 py-2 text-sm font-semibold text-white bg-gray-900 rounded-lg hover:bg-black">New Project</a>
        </div>

        <div class="flex pb-4 space-x-6">
            <div>
                <span class="block text-2xl font-bold">{{ $projects->where('status', \App\ProjectStatus::In_progress->value)->count() }}</span>
                <span class="text-gray-500">In Progress</span>
            </div>

            <div>
                <span class="block text-2xl font-bold">{{ $projects->where('status', \App\ProjectStatus::Finished->value)->count() }}</span>
                <span class="text-gray-500">Finished</span>
            </div>

            <div>
                <span class="block text-2xl font-bold">{{ $projects->count() }}</span>
                <span class="text-gray-500">All Projects</span>
            </div>
        </div>

        @php
            $statusMap = [
                App\ProjectStatus::In_progress->value  => ['bg' => 'bg-blue-200',  'text' => 'text-blue-700',  'dot' => 'bg-blue-500'],
                App\ProjectStatus::Finished->value  => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'dot' => 'bg-green-500'],
                App\ProjectStatus::Archived->value => ['bg' => 'bg-yellow-100',  'text' => 'text-yellow-800',  'dot' => 'bg-yellow-500'],
            ];
        @endphp

        @forelse ($projects as $project)
            @php
                $status = strtolower((string)$project->status);
                $styles = $statusMap[$status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'dot' => 'bg-gray-400'];
            @endphp

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <a href="{{ route('projects.show', $project) }}"
                    class="relative rounded-3xl bg-orange-100 border border-orange-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">

                    <div class="p-5 border-b border-white">
                        <div class="mb-3 text-lg leading-tight text-gray-400">
                        {{ \Carbon\Carbon::parse($project->created_at)->format('F d,') }}<br>
                        {{ \Carbon\Carbon::parse($project->created_at)->format('Y') }}
                        </div>
                        <h3 class="flex justify-center text-lg font-semibold text-gray-800">{{ $project->name }}</h3>
                        <p class="mb-4 text-sm text-gray-500">
                        {{ \Illuminate\Support\Str::limit($project->description, 40) }}
                        </p>

                        @php
                        $cnt = 0;
                        $progress = 0;
                        if($project->tasks->count() > 0){
                        foreach($project->tasks as $task){
                            if($task->status == \App\TaskStatus::Completed->value){
                                $cnt++;
                            }
                        }
                        $progress = ($cnt/$project->tasks->count()) * 100;
                        }
                        @endphp
                        <span><strong>Progress</strong></span>
                        <x-task-progress :progress="$progress" />
                    </div>

                    <div class="p-5">
                        @php
                        $end  = $project->end_date ? \Carbon\Carbon::parse($project->end_date)->startOfDay() : null;
                        $days = $end ? \Carbon\Carbon::today()->diffInDays($end, false) : null;
                        $daysLeft = $days !== null && $days >= 0 ? "{$days} Days Left" : null;
                        @endphp

                        <div class="flex items-center justify-between mt-2">
                            @if($daysLeft)
                                <span class="inline-flex items-center gap-2 px-3 py-1 text-xs text-gray-700 border border-orange-100 rounded-full bg-white/70">
                                <span class="inline-flex items-center justify-center w-4 h-4 bg-orange-200 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5v14m-7-7h14"/></svg>
                                </span>
                                {{ $daysLeft }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="p-10 text-center text-gray-500 bg-white border border-dashed rounded-2xl">
                No projects available.
            </div>
        @endforelse
    </div>
</x-app-layout>
