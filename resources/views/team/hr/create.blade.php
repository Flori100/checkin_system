<x-app-layout>
    <!-- Main Content with matching gradient background -->
    <div class="h-[80vh] bg-gradient-to-br from-gray-50 via-blue-50/20 to-gray-50 flex items-center justify-center">
        <div class="w-full max-w-lg px-4">
            <!-- Header Section -->
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center justify-center gap-2">
                    <x-svg.team class="w-6 h-6  text-blue-600" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    Create a New Team
                </h2>
            </div>

            <!-- Form Card -->
            <div class="card-corporate card-gradient p-8">
                <form action="{{ route('team.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Team Name
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name"
                            class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors"
                            placeholder="Enter team name"
                            required
                        >
                    </div>

                    <div class="pt-4">
                        <button 
                            type="submit" 
                            class="btn-corporate w-full h-[50px] gap-2 flex items-center justify-center">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span class="text-sm font-medium">Create Team</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>