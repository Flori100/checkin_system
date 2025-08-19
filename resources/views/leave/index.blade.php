<x-app-layout>
    <div class="pb-6">
        <div x-data="{ showModal: false, selectedId: null }">
            <div x-data="{ tab: 'pending'}">
                <div class="flex justify-center mb-6 space-x-4">
                    <div class="flex justify-center mb-6 space-x-4 border-b border-gray-200">
                        <button
                            @click="tab = 'pending'"
                            :class="tab === 'pending' 
                                ? 'border-emerald-600 text-emerald-600' 
                                : 'border-transparent text-gray-400 hover:text-gray-600'"
                            class="px-4 py-2 text-sm font-medium transition border-b-2"
                        >
                            Pending
                        </button>
                        <button
                            @click="tab = 'approved'"
                            :class="tab === 'approved' 
                                ? 'border-emerald-600 text-emerald-600' 
                                : 'border-transparent text-gray-400 hover:text-gray-600'"
                            class="px-4 py-2 text-sm font-medium transition border-b-2"
                        >
                            Approved
                        </button>
                        <button
                            @click="tab = 'rejected'"
                            :class="tab === 'rejected' 
                                ? 'border-emerald-600 text-emerald-600' 
                                : 'border-transparent text-gray-400 hover:text-gray-600'"
                            class="px-4 py-2 text-sm font-medium transition border-b-2"
                        >
                            Rejected
                        </button>
                    </div>
                </div>

                <div class="flex justify-center pb-2 mt-6 space-x-4">
                    @php
                        $name = request('name');
                    @endphp

                    <form action="{{ route('request-leaves.index') }}" method="GET" class="flex items-center gap-3 p-4 bg-white rounded-lg shadow">
                        <label for="name" class="text-sm font-medium text-gray-700">Search by name:</label>
                        <input type="text" name="name" id="name" required
                            class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500"
                            placeholder="Enter employee name">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold text-white rounded-md bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring focus:ring-emerald-300">
                            Search
                        </button>
                    </form>


                    @if(request()->has('name'))
                        <a href="{{ url()->current() }}"
                        class="self-center ml-4 text-xs text-gray-400 underline hover:text-gray-600">
                            Reset
                        </a>
                    @endif
                </div>

                <div class="my-3 space-y-2 text-sm text-center text-gray-500">
                    <p>
                        Search for any user.
                    </p>
                    <p>
                        Displays leave requests submitted by users associated with you—either your direct team members (if you're a manager) or all employees (if you're HR).
                    </p>
                </div>

                <div x-show="tab === 'pending'">
                    <x-leave-table 
                        title="Pending Leave Requests"
                        :requests="$pending"
                        :type="App\LeaveStatus::Pending->value"
                    />
                </div>
                
                <div x-show="tab === 'approved'">
                    <x-leave-table 
                        title="Approved Leave Requests" 
                        :requests="$approved" 
                        :type="App\LeaveStatus::Approved->value" 
                    />
                </div>

                <div x-show="tab === 'rejected'">
                    <x-leave-table 
                        title="Rejected Leave Requests" 
                        :requests="$rejected" 
                        :type="App\LeaveStatus::Rejected->value" 
                    />
                </div>
            </div>

            <x-rejection-reason-modal />
        </div>
    </div>
</x-app-layout>
