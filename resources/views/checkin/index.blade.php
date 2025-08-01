<x-app-layout>
  <!-- Main Content -->
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50/20 to-gray-50">
    <div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
      <div class="w-full max-w-lg">
        
        <!-- Check-in Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200/50 p-8 space-y-8 backdrop-blur-sm bg-gradient-to-br from-white to-gray-50/30">
          
          <!-- Header -->
          <div class="text-center space-y-3">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Welcome Back</h2>
            <p class="text-gray-600">Ready to start your productive day?</p>
          </div>

          <!-- Check-in Button -->
          <div class="space-y-6">
            <form method="POST" action="{{ route('checkin.store') }}">
              @csrf
              <button 
                type="submit"
                class="group relative w-full bg-gradient-to-r from-blue-600 to-blue-500 text-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 ease-out hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-blue-500/25 overflow-hidden"
              >
                <!-- Animated background overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <!-- Button content -->
                <div class="relative z-10 flex items-center justify-center gap-4">
                  <div class="flex items-center justify-center w-12 h-12 bg-white/20 rounded-xl group-hover:bg-white/30 transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="text-left">
                    <div class="text-xl font-semibold">Check In Now</div>
                    <div class="text-blue-100 text-sm">Tap to record your arrival</div>
                  </div>
                  <svg class="w-6 h-6 ml-auto group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                </div>

                <!-- Pulse effect -->
                <div class="absolute inset-0 rounded-2xl bg-blue-400/20 animate-pulse opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              </button>
            </form> 
          </div>

          <!-- Success Message -->
          @if (session('message'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
              <div class="flex items-center justify-center gap-2 text-green-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm font-medium">{{ session('message') }}</p>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
