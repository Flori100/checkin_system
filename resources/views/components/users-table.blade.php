@props(['users'])

<div class="max-w-6xl p-6 mx-auto mt-10 bg-white rounded-lg shadow">
    <h2 class="mb-6 text-2xl font-bold">All Users</h2>

    <table class="min-w-full text-sm text-left border border-gray-200">
        <thead class="text-gray-700 uppercase bg-gray-100">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Team</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs text-gray-700 capitalize bg-gray-100 rounded">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $user->team?->name ?? '-' }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('edit.user', $user->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('user.delete', $user->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if($users->isEmpty())
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">No users found.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>