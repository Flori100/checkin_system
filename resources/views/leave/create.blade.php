<x-app-layout>
  <div class="h-[90vh] pt-10 px-4 ">
    <div class="flex justify-center mb-5">
      <div class="flex items-center gap-4 bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 px-8 py-4 transition-all duration-300 hover:shadow-xl hover:scale-105">
        <div class="p-3">
          <x-svg.plane class="w-7 h-7 text-blue-600 drop-shadow-sm" />
        </div>
        <div class="font-semibold text-slate-800">
          <div class="text-sm text-slate-600 uppercase tracking-wide">Available Days</div>
          <div class="text-2xl font-bold">
            <span class="bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">{{ $leavesLeft }}</span>
            <span class="text-slate-700 text-lg ml-1">remaining</span>
          </div>
        </div>
      </div>
    </div>

    <div class="flex justify-center">
      <form action="{{ route('request-leaves.store') }}" method="POST"
        class="w-full max-w-md bg-white/95 backdrop-blur-sm md:rounded-3xl md:shadow-2xl border md:border-white/30 p-8 space-y-6 transition-all duration-500 hover:shadow-3xl">
        @csrf

        <div class="text-center">
          <h2 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent mb-11">
            Request Leave
          </h2>
        </div>

        <!-- Leave Type Field -->
        <div class="space-y-2">
          <label for="type" class="block text-sm font-semibold text-slate-700 mb-2">
            Leave Type
          </label>
          <select name="type" id="type"
            class='w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-slate-700 bg-white/90 backdrop-blur-sm focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm hover:border-slate-300 transition-all duration-200 appearance-none bg-[url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'16\' height=\'16\' fill=\'%23475569\' viewBox=\'0 0 256 256\'%3E%3Cpath d=\'M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z\'/%3E%3C/svg%3E")] bg-no-repeat bg-right-4 bg-center'>
            <option value="" disabled selected class="text-slate-400">Choose leave type...</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" class="text-slate-700">{{ ucfirst($type->value) }}</option>
            @endforeach
        </select>

          @error('type')
            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              {{ $message }}
            </p>
          @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
          <!-- Start Date -->
          <div class="space-y-2">
            <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
              Start Date
            </label>
            <input type="date" id="start_date" name="start_date" min="{{ date('Y-m-d') }}"
              value="{{ old('start_date') }}"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-slate-700 bg-white/90 backdrop-blur-sm focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm hover:border-slate-300 transition-all duration-200" />
            @error('start_date')
              <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- End Date -->
          <div class="space-y-2">
            <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">
              End Date
            </label>
            <input type="date" id="end_date" name="end_date" min="{{ date('Y-m-d') }}"
              value="{{ old('end_date') }}"
              class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-slate-700 bg-white/90 backdrop-blur-sm focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm hover:border-slate-300 transition-all duration-200" />
            @error('end_date')
              <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Reason Field -->
        <div class="space-y-2">
          <label for="reason" class="block text-sm font-semibold text-slate-700 mb-2">
            Reason for Leave
          </label>
          <input type="text" id="reason" name="reason" value="{{ old('reason') }}"
            placeholder="Please provide a reason for your request"
            class="w-full border-2 border-slate-200 rounded-xl px-4 py-3.5 text-slate-700 bg-white/90 backdrop-blur-sm focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm hover:border-slate-300 transition-all duration-200 placeholder:text-slate-400" />
          @error('reason')
            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              {{ $message }}
            </p>
          @enderror
        </div> 
        @error('leave')
          <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
            <p class="text-sm text-red-600 text-center flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              {{ $message }}
            </p>
          </div>
        @enderror
        <div class="pt-4">
          <button type="submit"
            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-3 group">
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span>Submit Request</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>