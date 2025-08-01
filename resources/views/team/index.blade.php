<x-app-layout>
    <div class="flex flex-col items-center min-h-screen mt-24">
        <div class="card-corporate card-gradient w-5/6 p-6 space-y-6">

            <x-team-table :members="$members" :team="$team">
                @if($noTeam)
                    <div class="text-center py-12">
                        <x-svg.team class="w-24 h-24 mx-auto text-gray-300" />
                        <p class="mt-4 text-sm text-gray-500">You have no team assigned!</p>
                    </div>
                @else
                    <div class="text-center py-12">
                        <x-svg.team class="w-24 h-24 mx-auto text-gray-300" />
                        <p class="font-semibold text-gray-500">No team members available.</p>
                    </div>
                @endif
            </x-team-table>
        </div>
    </div>
</x-app-layout>