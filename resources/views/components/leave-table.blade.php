@props(['title', 'requests', 'type'])

<div class="w-full max-w-5xl p-4 bg-white border border-gray-200 rounded-lg shadow-sm">
    <h2 class="mb-4 text-xl font-semibold text-gray-800">{{ $title }}</h2>

    @if($requests->isEmpty())
         <div class="py-6 italic text-center text-gray-400">
            No {{ strtolower($title) }}.
        </div>
    @else
        <div class="mb-8 overflow-x-auto rounded shadow-sm">
            <table class="w-full mb-8 text-sm text-left border border-gray-300 shadow-md table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Employee</th>
                        <th class="px-4 py-2 border">Leave Type</th>
                        <th class="px-4 py-2 border">Dates</th>
                        @if($type === App\LeaveStatus::Pending->value) <th class="px-4 py-2 border">Reason</th> @endif
                        @if($type === App\LeaveStatus::Rejected->value) <th class="px-4 py-2 border">Rejection Reason</th> @endif
                        @if($type === App\LeaveStatus::Pending->value) <th class="px-4 py-2 border">Actions</th> @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $r)
                        <tr class="transition-colors duration-150 hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $r->user->name }}</td>
                            <td class="px-4 py-2 border">{{ $r->type }}</td>
                            <td class="px-4 py-2 text-gray-700 border">
                                {{ \Carbon\Carbon::parse($r->start_date)->format('M d, Y') }} → {{ \Carbon\Carbon::parse($r->end_date)->format('M d, Y') }}
                            </td>

                            @if($type === 'pending')
                                <td class="px-4 py-2 border">{{ $r->reason }}</td>
                            @endif

                            @if($type === 'rejected')
                                <td class="px-4 py-2 border">
                                    {{ $r->rejection_reason ?? '—' }}
                                </td>
                            @endif

                            @if($type === 'pending')
                                <td class="px-4 py-2 space-x-2 border">
                                    <form action="{{ route('leave.approve', $r->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="px-3 py-1 text-sm font-medium text-white transition bg-green-500 rounded hover:bg-green-600">
                                            Approve
                                        </button>
                                    </form>

                                    <button 
                                        @click="showModal = true; selectedId = {{ $r->id }}"
                                        class="px-3 py-1 text-sm font-medium text-white transition bg-red-500 rounded hover:bg-red-600">
                                        Reject
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @error('leave')
            <p class="mt-1 text-center text-red-500">{{ $message }}</p>
        @enderror
    @endif
</div>