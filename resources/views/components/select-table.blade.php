@props(['users', 'title', 'team'])

<div class="inset-0 flex items-center justify-center backdrop-blue-sm">
    <div class="relative w-full p-6 bg-white rounded-lg shadow-lg">

        <h2  class="mb-4 text-xl font-semibold">Select {{$title}}</h2>
        <div class="divide-y divide-gray-200">
            @foreach($users as $user)
                @if ($title === 'new manager')
                <x-select-user-row :user="$user" :id="$team->id" case="update"/>
                @elseif($title === 'worker')
                <x-select-user-row :user="$user" :id="$team->id" case="worker"/>
                @endif
                <x-select-user-row :user="$user" :id="$team->id"/>
            @endforeach
        </div>
    </div>
</div>