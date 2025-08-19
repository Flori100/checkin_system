<x-app-layout>
    <div class="flex justify-center pb-4 mt-6 space-x-4">
        @php
            $activeRange = request('range');
        @endphp

        @foreach (['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $range => $label)
            <a href="{{ route('leave.show', ['range' => $range]) }}"
            class="px-4 py-2 rounded-md text-sm font-medium
                    {{ $activeRange === $range ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-emerald-100' }}">
                {{ $label }}
            </a>
        @endforeach

        @if(request()->has('range'))
            <a href="{{ url()->current() }}"
            class="self-center ml-4 text-xs text-gray-400 underline hover:text-gray-600">
                Reset
            </a>
        @endif
    </div>

    <div class="flex justify-center pb-4">
        <span class="text-sm text-gray-400">Filter the leave request by the date they were created.</span>
    </div>

    <div class="flex justify-center mb-6">
        <form action="{{ route('leave.search') }}" method="GET" class="flex flex-wrap items-end space-x-4">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                <input type="date" name="start_date" id="starting_date"
                    class="block w-full py-1 border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    value="{{ request('start_date') }}">
            </div>

            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                <input type="date" name="end_date" id="ending_date"
                    class="block w-full py-1 border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    value="{{ request('end_date') }}">
            </div>

            <div>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md bg-emerald-600 hover:bg-emerald-700 focus:outline-none">
                    Search
                </button>
            </div>
        </form>
    </div>

    <div class="flex justify-center pb-4">
        <span class="text-sm text-gray-400">Search a leave by the starting and ending date.</span>
    </div>

    
    <x-my-leaves-table
        :leaves="$leaves"
    />
</x-app-layout>