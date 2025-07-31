<x-app-layout>
    <div class="flex justify-center w-full">
        <div class="w-full max-w-lg px-12 py-12 mt-24 bg-white shadow-lg rounded-xl">
            <h2 class="mb-6 text-2xl font-semibold text-center">Create a New Team</h2>
            
            <form action="{{ route('team.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Team Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter team name"
                        required
                    >
                </div>

                <div class="text-center">
                    <button 
                        type="submit" 
                        class="px-6 py-2 text-white transition bg-emerald-500 rounded-lg hover:bg-emerald-600 active:bg-emerald-700">
                        Create Team
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>