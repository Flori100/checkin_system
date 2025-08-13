<x-app-layout>
  <div class="h-[80vh] bg-gradient-to-br from-gray-50 via-blue-50/10 to-white flex items-center justify-center px-8 py-20">
    <div class="w-full max-w-2xl">

      <div class="bg-white rounded-3xl shadow-xl border border-gray-200/60 p-14 backdrop-blur-sm bg-gradient-to-br from-white to-gray-50/30 text-center space-y-10">

        <div class="space-y-4">
          <h2 class="text-4xl font-bold text-gray-900">Welcome Back</h2>
          <p class="text-lg text-gray-600">Ready to start your productive day?</p>
        </div>

        <form method="POST" action="{{ route('checkin.store') }}" class="flex justify-center">
          @csrf
          <button
          type="submit"
          class="relative w-36 h-36 rounded-full border-2 border-blue-500 overflow-hidden group bg-blue-50 shadow-md hover:shadow-lg transition duration-300 focus:outline-none"
        >
          <div
            class="absolute inset-x-0 top-0 bg-gradient-to-b from-blue-600 to-blue-500 h-0 group-hover:h-full transition-[height] duration-300 ease-out z-0"
          ></div>

          <!-- Icon and text -->
          <div
            class="relative z-10 flex flex-col items-center justify-center h-full text-blue-600 group-hover:text-white transition-colors duration-300"
          >
            <svg
              class="w-10 h-10 mb-2 group-hover:rotate-6 transition-transform duration-300"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <span class="text-lg font-semibold">Check In</span>
          </div>
        </button>
        </form>

        @if (session('message'))
          <div class="bg-green-50 border border-red-200 rounded-xl p-5">
            <div class="flex items-center justify-center gap-3 text-red-800 text-base font-medium">
             
              {{ session('message') }}
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</x-app-layout>
