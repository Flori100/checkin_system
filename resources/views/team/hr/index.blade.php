<x-app-layout>
    <div>
        <div class="w-5/6 px-6 py-6 mx-auto mt-24 bg-white rounded-lg shadow-md">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold">Teams</h2>
                <a href="" class="px-2 text-4xl text-white transition bg-blue-500 rounded-full hover:bg-blue-700">
                    +
                </a>
            </div>
            
            <div class="grid grid-cols-4 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @foreach($teams as $team)
                    <div class="flex flex-col justify-between px-4 py-4 border border-gray-300 rounded-md shadow-lg">
                        <div class="mb-4 space-y-2">
                            <h3 class="text-lg font-semibold">{{ $team->name }}</h3>
                            <p class="text-sm text-gray-700">Manager: {{ $team->manager?->name ?? 'No manager' }}</p>
                            <p class="text-sm text-gray-600">{{ $team->members_count }} members</p>
                        </div>
                        <div class="flex justify-center">
                            <a href="{{ route('team.show', $team->id) }}" class="px-6 py-2 text-sm text-blue-600 transition border border-gray-300 rounded-md hover:bg-gray-400">
                                View Team
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
</x-app-layout>