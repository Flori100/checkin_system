<div
    x-show="showModal"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    @click.self="showModal = false"
>
    <div
        class="relative w-full max-w-md  p-4 sm:p-6 bg-white rounded-2xl shadow-xl border border-gray-200/50 backdrop-blur-sm bg-gradient-to-br from-white to-gray-50/30"
        @click.away="showModal = false"
        x-transition
    >
        <h2 class="mb-6 text-xl font-semibold text-gray-800 flex items-center gap-3">
             <div class="p-1 bg-red-100 text-red-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            Rejection Reason
        </h2>

        @php
            $rejectBase = route('leave.reject', ['id' => '__ID__']);
        @endphp

        <form :action="'{{ str_replace('__ID__','', $rejectBase) }}' + selectedId" method="POST">
            @csrf
            @method('PATCH')

            <input
                type="text"
                name="rejection_reason"
                placeholder="Enter reason..."
                class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-sm hover:border-blue-500 transition-colors mb-3"
                required
            >

            <div class="flex flex-col sm:flex-row justify-end space-x-2">
                <button
                    type="button"
                    @click="showModal = false"
                    class="px-5 py-2 text-gray-700 text-sm bg-gray-200 rounded-lg hover:bg-gray-300 transition order-2 sm:order-1 sm:mt-0 mt-3"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="btn-corporate-red w-full sm:w-auto px-6 py-3 font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow transition-colors flex items-center justify-center gap-2 order-1 sm:order-2"
                >
                    Confirm Reject
                </button>
            </div>
        </form>
    </div>
</div>