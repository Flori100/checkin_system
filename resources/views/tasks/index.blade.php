<x-app-layout>
    <div class="w-full p-6 mx-auto mt-10 bg-white rounded-lg shadow-md sm:max-w-xl md:max-w-2xl lg:max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold">My Tasks</h1>

        @foreach($tasks as $task)
            <x-task :task="$task"/>
        @endforeach
    </div>
</x-app-layout>