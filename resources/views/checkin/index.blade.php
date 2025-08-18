<x-app-layout>
  <div class="min-h-[92vh] bg-gray-50 flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">

      <div class="text-center mb-5">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-2xl mb-6 shadow-lg">
          <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Daily Check-In</h1>
        <p class="text-gray-600">Mark your attendance for today</p>
      </div>
      <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 text-center">

        <form method="POST" action="{{ route('checkin.store') }}">
          @csrf
          <button
            type="submit"
            class="group w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-6 px-8 rounded-2xl transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-blue-500/30 active:scale-[0.98] shadow-lg hover:shadow-xl"
          >
            <div class="flex items-center justify-center space-x-3">
              <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="text-left">
                <div class="text-xl font-bold">Check In Now</div>
                <div class="text-sm text-blue-100">Tap to record attendance</div>
              </div>
            </div>
          </button>
        </form>
        <div class="mt-8 flex justify-center space-x-6 text-sm">
          <div class="flex items-center space-x-2 text-gray-500">
            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
            <span>On Time</span>
          </div>
          <div class="flex items-center space-x-2 text-gray-500">
            <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
            <span>Secure</span>
          </div>
        </div>
      </div>

      @if (session('message'))
        <div class="mt-6 bg-green-50 border-l-4 border-red-400 rounded-r-xl p-6 shadow-sm">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-red-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-red-800 font-medium">{{ session('message') }}</p>
            </div>
          </div>
        </div>
      @endif

      <!-- Footer info -->
      <div class="text-center mt-8 text-xs text-gray-400">
        <p>Your attendance is automatically recorded</p>
      </div>
    </div>
  </div>
</x-app-layout>
