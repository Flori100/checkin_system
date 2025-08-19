<x-app-layout>
    <div class="w-full p-6 mx-auto mt-10 bg-white shadow-md sm:max-w-xl md:max-w-2xl lg:max-w-3xl rounded-xl">
        <h2 class="mb-6 text-2xl font-bold">Create Project</h2>

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <!-- Project Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Project Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3"
                    value="{{ old('description') }}"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <!-- Start and End Dates -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date" id="starting_date"
                        value="{{ old('start_date') }}"
                        class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="end_date" id="ending_date"
                        value="{{ old('end_date') }}"
                        class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-2">
                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 text-gray-800 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                
                <button type="submit"
                    class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">
                    Create
                </button>
            </div>
        </form>

        @if($errors->any())
            <div class="mt-4 alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-red-500">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-app-layout>