<x-app-layout>
    <div class="flex flex-col items-center min-h-screen mt-24">
        <div class="md:w-5/6 w-full space-y-4 bg-white rounded-lg shadow-md">
            <div class="flex justify-center pt-8">
                <div>
                    @if($team)
                   <a href="{{ route('team.show', $id) }}" 
                        class="text-4xl font-bold tracking-tight text-gray-800 transition-all duration-200 hover:text-blue-600">
                        {{ $team->name ?? '' }}
                    </a>
                    <p class="mt-1 text-sm text-gray-500">Team Members & Leave Overview</p>
                    @endif 
                </div>
            </div>
                <x-hr-team-table :team="$team" :members="$members" :manager="$manager" :workers="$workers" :managers="$managers">
                    <div class="text-center">
                        <x-svg.team class="w-24 h-24 mx-auto text-gray-300" />
                        <p class="mt-4 text-sm text-gray-500">This team has no members!</p>
                    </div>
                </x-hr-team-table>
            </div>
        </div>
    </div>
</x-app-layout>