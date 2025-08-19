@props(['leaves'])

<div class="flex justify-center pb-8">
    <div class="w-3/4 p-6 mx-auto bg-white rounded-lg shadow-md">
        <h2 class="pb-2 mb-6 text-2xl font-bold text-center text-gray-800 border-b border-gray-400">My leaves</h2>

        @if($leaves->isEmpty())
            <div class="py-12 italic text-center text-gray-400">
                No leave requests.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700 bg-white border border-gray-200 rounded-md shadow-sm">
                    <thead class="text-xs font-semibold text-gray-600 uppercase bg-blue-50">
                        <tr>
                            <th class="px-6 py-3">Dates</th>
                            <th class="px-6 py-3">Leave Type</th>
                            <th class="px-6 py-3">Reason</th>
                            <th class="px-6 py-3">Rejection Reason</th>
                            <th class="px-6 py-3">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($leaves as $l)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-700">
                                    {{ \Carbon\Carbon::parse($l->start_date)->format('M d, Y') }}
                                    →
                                    {{ \Carbon\Carbon::parse($l->end_date)->format('M d, Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">
                                        {{ $l->type }}
                                    </span>
                                </td>

                                @if($l->type === 'pending')
                                    <td class="px-6 py-4 text-gray-600">{{ $l->reason }}</td>
                                @else
                                    <td class="px-6 py-4 text-gray-600">-</td>
                                @endif

                                @if($l->type === 'rejected')
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $l->rejection_reason ?? '—' }}
                                    </td>
                                @else
                                    <td class="px-6 py-4 text-gray-600">
                                        -
                                    </td>
                                @endif

                                @if($l->status === \App\LeaveStatus::Approved->value)
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">{{ $l->status }}</span>
                                    </td>
                                @elseif($l->status === \App\LeaveStatus::Rejected->value)
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">{{ $l->status }}</span>
                                    </td>
                                @else
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full">{{ $l->status }}</span>
                                    </td>
                                @endif

                                @if($l->status === \App\LeaveStatus::Pending->value)
                                <td class="py-4 pr-2">
                                    <form action="{{ route('leave.destroy', $l->id) }}" method="POST">
                                        @csrf
                                        @METHOD('DELETE')
                                        <button type="submit">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-red-500 size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @error('leave')
                <p class="mt-4 text-sm text-center text-red-500">{{ $message }}</p>
            @enderror
        @endif
    </div>
</div>
