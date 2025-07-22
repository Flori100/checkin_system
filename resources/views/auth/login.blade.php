<x-guest-layout>
    <div class="flex items-center justify-end mt-4 mb-2">
        <a class="w-full px-4 py-3 text-xs font-semibold tracking-widest text-center text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-md dark:text-gray-800 hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800" href="{{ route('google.redirect') }}">
            {{ __('Sign in using Google 1UP Labs Email') }}
        </a>
        @if(session('error'))
    <div class="relative px-4 py-3 mt-4 text-red-700 bg-red-100 border border-red-400 rounded">
        <strong class="font-bold">Error:</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif
    </div>
</x-guest-layout>
