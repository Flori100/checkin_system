@props(['members', 'team'])

<div class="p-2">
    <div class="mb-6 text-center">
        @if($team)
        <a href="{{ route('team.show', $team->id) }}" 
            class="text-4xl font-bold tracking-tight text-gray-800 transition-all duration-200 hover:text-blue-600">
            {{ $team->name ?? '' }}
        </a>
        <p class="mt-1 text-sm text-gray-500">Team Members & Leave Overview</p>
        @endif
    </div>
    @if(!$team || $members->isEmpty())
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
                <thead class="text-xs font-medium text-gray-700 uppercase bg-gray-100">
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
                    @foreach($members as $m)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $m->name }}</td>
                            <td class="px-6 py-4">{{ $m->email }}</td>
                            <td class="px-6 py-4">{{ $m->last_login }}</td>
                            <td class="px-6 py-4">
                                @if($m->status_label === 'On Leave')
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">On Leave</span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Active</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $m->status_label === 'On Leave' ? $m->return_date : '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $m->status_label === 'Active' ? ($m->next_leave_start ?? '-') : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>