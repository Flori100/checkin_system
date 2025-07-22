<x-app-layout>
     <div class="flex flex-col items-center min-h-screen mt-24">
        <div class="w-5/6 space-y-4 bg-white rounded-lg shadow-md">
            <x-team-table :members="$members" :team="$team ?? null">
                <div class="text-center">
                    <x-svg.search class="w-24 h-24 mx-auto text-gray-300" />
                    <p class="mt-4 text-sm text-gray-500">No members matched this search.</p>
                </div>
            </x-team-table> 
        </div>
    </div> 
</x-app-layout>
