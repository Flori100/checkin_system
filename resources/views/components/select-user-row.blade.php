@props(['user', 'id', 'case'=>'store'])

@if($case != 'update' || $case == 'worker')
    <form action="{{ route('teams.members.store', $id) }}" method="POST">
    @csrf
    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <button 
        type="submit"
        class="flex items-center justify-between w-full px-4 py-3 cursor-pointer hover:bg-gray-100">
        <div class="font-medium text-gray-800">{{ $user->name }}</div>
        <div class="text-sm text-gray-500">{{ $user->role }}</div>
    </button>
</form>
@else
    <form action="{{ route('teams.members.update', [$id, $user->id]) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <button 
            type="submit"
            class="flex items-center justify-between w-full px-4 py-3 cursor-pointer hover:bg-gray-100">
            <div class="font-medium text-gray-800">{{ $user->name }}</div>
            <div class="text-sm text-gray-500">{{ $user->role }}</div>
        </button>
    </form>
@endif