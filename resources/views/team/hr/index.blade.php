<x-app-layout>
  <div class="relative min-h-screen bg-[#f9f9fb] pt-24 px-6 pb-32">
    <div class="max-w-5xl mx-auto">

      <!-- Page Heading -->
      <div class="mb-12 flex flex-col sm:flex-row sm:items-end sm:justify-between">
        <div class="flex items-center gap-2">
         <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h4v11H3zM17 10h4v11h-4zM10 3h4v18h-4z" />
         </svg>
          <h1 class="text-3xl font-bold text-black tracking-tight">Teams</h1>
        </div>
      </div>

      <!-- Team List -->
      <div class="space-y-4">
        @forelse($teams as $team)
          <div class="flex items-center justify-between group bg-white hover:shadow-md transition rounded-xl px-5 py-4 border border-gray-100">
            <div class="flex flex-col">
              <span class="text-lg font-semibold text-neutral-900 group-hover:text-blue-600 transition">
                {{ $team->name }}
              </span>
              <span class="text-sm text-neutral-500">
                Manager: {{ $team->manager?->name ?? '—' }} &nbsp;&middot;&nbsp;
                {{ $team->members_count }} member{{ $team->members_count !== 1 ? 's' : '' }}
              </span>
            </div>
            <a href="{{ route('team.show', $team->id) }}"
               class="text-sm font-medium text-blue-600 hover:underline transition">
              View →
            </a>
          </div>
        @empty
          <div class="text-center text-sm text-neutral-500 italic py-8">No teams found.</div>
        @endforelse
      </div>
    </div>

    <!-- Floating Create Button -->
    <a href="{{ route('team.create') }}"
       class="fixed bottom-6 right-6 w-14 h-14 bg-blue-600 text-white text-2xl rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition z-50"
       title="Create Team">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
    </a>
  </div>
</x-app-layout>
