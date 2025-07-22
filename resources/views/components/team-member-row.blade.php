@props(['member', 'isManager' => false])

<tr class="transition {{ $isManager ? 'bg-gray-100  hover:bg-gray-100' : 'hover:bg-gray-50' }}">
    <td class="px-6 py-4">
        {{ $member->name }}
        @if ($isManager)    
        (Manager)
        @endif
    </td>
    <td class="px-6 py-4">{{ $member->email }}</td>
    <td class="px-6 py-4">{{ $member->last_login }}</td>
    <td class="px-6 py-4">
        @if($member->status_label === 'On Leave')
            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">On Leave</span>
        @else
            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Active</span>
        @endif
    </td>
    <td class="px-6 py-4 text-gray-700">
        {{ $member->status_label === 'On Leave' ? $member->return_date : '-' }}
    </td>
    <td class="px-6 py-4 text-gray-700">
        {{ $member->status_label === 'Active' ? ($member->next_leave_start ?? '-') : '-' }}
    </td>
</tr>