@props(['team', 'members', 'manager', 'workers', 'managers'])

<div class="p-2">
    <div class="mb-6 text-center">
        <div class="py-2 space-x-2">
            @if($members->isNotEmpty())
                <a href="" 
                    class="px-6 py-2 text-sm text-blue-600 transition border border-gray-300 rounded-md hover:bg-gray-400">
                    Remove member
                </a>
            @endif
            @if($manager)
                <button
                    onclick="addWorkerTable('add-worker')"
                    class="px-6 py-2 text-sm text-blue-600 transition border border-gray-300 rounded-md hover:bg-gray-400">
                    Add member
                </button>
                <button 
                    onclick="showManagerTable('change-manager')" 
                    class="px-6 py-2 text-sm text-blue-600 transition border border-gray-300 rounded-md hover:bg-gray-400">
                    Change manager
                </button>
            @elseif(!$manager)
                <button
                    onclick="showManagerTable('add-manager')"
                    class="px-6 py-2 text-sm text-blue-600 transition border border-gray-300 rounded-md hover:bg-gray-400">
                    Add manager
                </button>
            @endif
        </div>
    </div>
    <div id="table" style="display: block;">
        @if($members->isEmpty() && !$manager)
            {{ $slot }}
        @else
        <div class="flex justify-end mb-4">
            <form action="{{ route('team.search', $team->id) }}" method="GET" class="flex items-center space-x-2">
                <input
                type="text"
                name="search"
                placeholder="Search member..."
                class="h-10 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <button type="submit">
                    <x-svg.search class="w-6 h-6 text-gray-600 hover:text-blue-600" />
                </button>
            </form>
        </div>
        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full text-sm text-left text-gray-700 bg-white table-auto">
                <thead class="text-xs font-medium text-gray-700 uppercase bg-blue-100 border border-top">
                    <tr>
                        <th class="px-6 py-3">Employee</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Last Login</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Return Date</th>
                        <th class="px-4 py-2">Next Leave</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <x-team-member-row :member="$manager" :isManager="$manager->role === App\UserRole::Manager->value"/>
                    @foreach($members as $m)
                        <x-team-member-row :member="$m"/>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    <div id="add-manager" style="display: none;">
        <x-select-table :users="$managers" title="manager" :team="$team"/>
    </div>
    <div id="change-manager" style="display: none;">
        <x-select-table :users="$managers" title="new manager" :team="$team"/>
    </div>
    <div id="add-worker" style="display: none;">
        <x-select-table :users="$workers" title="worker" :team="$team"/>
    </div>
</div>

<script>
    function showManagerTable(type) {
        document.getElementById(type).style.display = 'block';
        document.getElementById('table').style.display = 'none';
    }

    function addWorkerTable(type){
        document.getElementById('add-worker').style.display = 'block';
        document.getElementById('table').style.display = 'none';
    }
</script>