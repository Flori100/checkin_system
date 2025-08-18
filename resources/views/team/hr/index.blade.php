<x-app-layout>
  <div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 pt-10 px-6 pb-32">
    <div class="max-w-6xl mx-auto">

      <!-- Page Heading -->
      <div class="mb-10">
        <div class="flex items-center gap-3 pt-8">
          <div class="p-2 rounded-lg shadow-sm">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 10h4v11H3zM17 10h4v11h-4zM10 3h4v18h-4z" />
            </svg>
          </div>
          <h1 class="text-4xl font-bold text-slate-900 tracking-tight">Teams</h1>
        </div>
      </div>

  <div class="flex flex-col space-y-5">
  @forelse($teams as $team)
    <a href="{{ route('team.show', $team->id) }}"
       class="group flex items-center justify-between bg-white/90 backdrop-blur-md border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:border-blue-300 transition duration-300 transform hover:-translate-y-1 hover:scale-[1.02] w-full px-6 py-4 cursor-pointer">
      
      <div class="flex flex-col flex-grow">
        <h2 class="text-lg font-semibold text-slate-900 group-hover:text-blue-700 transition-colors duration-200">
          {{ $team->name }}
        </h2>
        <div class="flex items-center text-sm text-gray-500 space-x-4 mt-1">
          <span>
            Manager: <span class="font-medium text-gray-700">{{ $team->manager?->name ?? 'Unassigned' }}</span>
          </span>
          <span>•</span>
          <span class="font-medium text-gray-700">{{ $team->members_count }} member{{ $team->members_count !== 1 ? 's' : '' }}</span>
        </div>
      </div>
      
      <svg class="w-5 h-5 text-blue-500 group-hover:text-blue-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
    </a>

  @empty
    <div class="text-center py-16">
      <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
      </div>
      <h3 class="text-xl font-semibold text-slate-700 mb-2">No teams yet</h3>
      <p class="text-slate-500 mb-6">Get started by creating your first team</p>
      <a href="{{ route('team.create') }}"
         class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 hover:shadow-lg hover:shadow-blue-200/50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Create Team
      </a>
    </div>
  @endforelse
</div>

    </div>

    @if($teams->count() > 0)
      <a href="{{ route('team.create') }}"
         class="fixed bottom-8 right-8 w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center shadow-xl hover:shadow-2xl hover:shadow-blue-300/30 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1 group"
         title="Create New Team">
        <svg class="w-6 h-6 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
        </svg>
      </a>
    @endif
  </div>
</x-app-layout>
