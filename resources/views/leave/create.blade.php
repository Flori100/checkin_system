<x-app-layout>
    <div class="flex justify-center mt-10">
        <div class="flex items-center px-4 py-2 space-x-2 bg-white rounded-lg shadow">
            <x-svg.plane class="w-6 h-6 text-gray-700" />
            <div class="font-semibold text-gray-800">
                {{ $leavesLeft }} leave days left
            </div>
        </div>
    </div>



    
    <div class="flex items-center justify-center h-screen">
        <form action="{{ route('request-leaves.store') }}" method="POST" class="w-screen max-w-lg p-8 space-y-4 text-gray-600 bg-white rounded-lg shadow-md">
            @csrf
            <h2 class="text-lg font-semibold text-center">Request a leave</h2>
            <div>
                <label for="type" class="block">Leave Type</label>
                <select name="type" id="type" class="w-full border-gray-400 rounded focus:outline-none focus:ring-0">
                    <option value="" disabled selected>Choose:</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}">{{ ucfirst($type->value) }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="start_date" class="block">Start Date</label>
                <input type="text" id="start_date" name="start_date" min="{{ date('Y-m-d') }}" 
                class="w-full border-gray-400 rounded focus:outline-none focus:ring-0"
                value="{{ old('start_date') }}">
            </div>
            
            <div>
                <label for="end_date" class="block">End Date</label>
                <input type="text" id="end_date" name="end_date" min="{{ date('Y-m-d') }}" 
                class="w-full border-gray-400 rounded focus:outline-none focus:ring-0"
                value="{{ old('end_date') }}">
            </div>
            
            <div>
                <label for="reason" class="block">Reason</label>
                <input type="text" id="reason" name="reason" 
                class="w-full border-0 border-b border-gray-400 rounded focus:outline-none focus:ring-0"
                value="{{ old('reason') }}">
            </div>

            @error('start_date')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
                
            @error('end_date')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
                
            @error('type')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror

            @error('leave')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
            
            <div class="flex justify-center pt-4">
                <button type="submit" class="px-4 py-2 font-semibold text-white bg-green-600 rounded-2xl">Request</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>