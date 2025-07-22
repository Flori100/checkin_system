<x-app-layout>
    <div class="flex flex-col items-center lg:min-h-screen sm:justify-center">
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <form method="POST" action="{{ route('checkin.store') }}">
                    @csrf
                    <button type="submit" class="text-3xl font-black text-white">
                        <div class="relative flex items-center justify-center w-56 h-56 p-5 text-center bg-green-600 rounded-full shadow-xl">
                            <span class="text-3xl font-black text-white">
                                    CHECK IN
                            </span> 
                        </div>
                    </button>
                </form>
            </div>
        </div>
        @session('message')
            <p class="mb-4 font-semibold text-green-600">
                {{ session('message') }}
            </p>
        @endsession
    </div>
</x-app-layout>