<x-app-layout>
  <div class="flex items-center justify-center h-[90vh] px-4 bg-gradient-to-br from-blue-50 to-white">
    <div class="relative bg-white border border-gray-100 rounded-2xl shadow-lg p-8 w-full max-w-md text-center">
      <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
        <div class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center shadow-lg">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
      </div>
      <h2 class="mt-10 text-2xl font-semibold text-gray-800">Check-In Successful</h2>

      <p class="mt-2 text-sm text-gray-600">
        Logged for <span class="font-medium text-gray-800">{{ Auth::user()->name }}</span> at
        <span class="font-semibold text-blue-700">
          {{ Carbon\Carbon::parse(Auth::user()->checkins->last()->created_at)->format('d/m/Y H:i:s') }}
        </span>
      </p>
    </div>
  </div>
</x-app-layout>