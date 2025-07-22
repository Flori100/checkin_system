<div
    x-show="showModal"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    @click.self="showModal = false"
>
    <div
        class="relative w-full max-w-md p-6 bg-white rounded-lg shadow-lg"
        @click.away="showModal = false"
        x-transition
    >
        <h2 class="mb-4 text-xl font-semibold">Rejection Reason</h2>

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
                class="w-full px-3 py-2 mb-4 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-red-400"
                required
            >

            <div class="flex justify-end space-x-2">
                <button
                    type="button"
                    @click="showModal = false"
                    class="px-4 py-2 text-gray-800 bg-gray-300 rounded hover:bg-gray-400"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 text-white bg-red-600 rounded hover:bg-red-700"
                >
                    Confirm Reject
                </button>
            </div>
        </form>
    </div>
</div>