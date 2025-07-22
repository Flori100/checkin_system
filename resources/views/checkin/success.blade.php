<x-app-layout>
    <div class="flex flex-col items-center lg:min-h-screen sm:justify-center">
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <img src="{{ Auth::user()->avatar }}" class="block mx-auto rounded-full" alt="avatar">
 
                <div class="flex flex-col pt-4">
                    <p class="text-center">You have successfully checked for today!</p> 
                    <p class="">Today check-in time for 
                        <span class="font-bold">{{ Auth::user()->name }}</span>:
                        <span class="font-bold text-green-800">{{ Carbon\Carbon::parse(Auth::user()->checkins->last()->created_at)->format('d/m/Y H:i:s') }}</span>
                    </p> 
                </div>
            </div>
        </div>
    </div>
</x-app-layout>