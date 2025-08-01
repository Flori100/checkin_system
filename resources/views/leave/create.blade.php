<x-app-layout >
  <div class="min-h-screen overflow-y-hidden bg-gradient-to-br from-gray-50 via-blue-50/20 to-gray-50 pt-12 px-6  ">
    <div class="flex justify-center ">
      <div class="flex items-center gap-3 bg-white rounded-xl shadow-md px-6 py-2">
        <div class="p-2 bg-blue-50 rounded-lg">
          <x-svg.plane class="w-6 h-6 text-blue-600" />
        </div>
        <div class="font-semibold text-gray-800 text-lg">
          <span class="text-blue-600">{{ $leavesLeft }}</span> leave days left
        </div>
      </div>
    </div>

    <div class="flex justify-center ">
      <form action="{{ route('request-leaves.store') }}" method="POST"
        class="w-full max-w-lg bg-white rounded-xl shadow-md px-8 py-10 space-y-6">
        @csrf

        <h2 class="text-2xl font-bold text-gray-800 text-center mb-6 flex items-center justify-center gap-2">
          Request a Leave
        </h2>
        <div>
          <label for="type" class="block mb-2 font-semibold text-gray-700">Leave Type</label>
          <select name="type" id="type"
            class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors">
            <option value="" disabled selected>Choose:</option>
            @foreach ($types as $type)
              <option value="{{ $type->value }}">{{ ucfirst($type->value) }}</option>
            @endforeach
          </select>
          @error('type')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="start_date" class="block mb-2 font-semibold text-gray-700">Start Date</label>
          <input type="date" id="start_date" name="start_date" min="{{ date('Y-m-d') }}"
            value="{{ old('start_date') }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors" />
          @error('start_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label for="end_date" class="block mb-2 font-semibold text-gray-700">End Date</label>
          <input type="date" id="end_date" name="end_date" min="{{ date('Y-m-d') }}"
            value="{{ old('end_date') }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors" />
          @error('end_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label for="reason" class="block mb-2 font-semibold text-gray-700">Reason</label>
          <input type="text" id="reason" name="reason" value="{{ old('reason') }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors" />
          @error('reason')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
        @error('leave')
          <p class="mt-1 text-sm text-red-600 text-center">{{ $message }}</p>
        @enderror
        <div class="flex justify-center pt-4">
          <button type="submit"
            class="btn-corporate w-full sm:w-auto px-6 py-3 font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow transition-colors flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Request
          </button>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>