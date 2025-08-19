<x-admin-layout>
    <div class="p-6">
        <form action="{{ route('admin.show') }}" method="GET" class="flex flex-wrap items-end gap-4 mb-6">
            @php
                $role = request('role');
            @endphp

            <div x-data="dropdownFilter('{{ $role }}', '{{ ucfirst($role) ?: 'All Roles' }}')" class="relative w-60">
                <label class="block mb-1 text-sm font-medium text-gray-700">Filter by Role:</label>

                <input type="hidden" name="role" x-model="selectedValue">

                <button type="button"
                    @click="toggle"
                    class="flex items-center justify-between w-full px-4 py-2 text-sm bg-white border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 {{ $errors->has('role') ? 'border-red-500' : 'border-gray-300' }}">
                    <span x-text="selectedLabel" class="text-gray-700"></span>
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <ul x-show="open"
                    @click.outside="close"
                    class="absolute z-50 w-full mt-1 overflow-auto text-sm bg-white border border-gray-200 rounded-md shadow-lg max-h-60">
                    <li><button type="button" @click="select('', 'All Roles')" class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">All Roles</button></li>
                    <li><button type="button" @click="select('worker', 'Worker')" class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">Worker</button></li>
                    <li><button type="button" @click="select('manager', 'Manager')" class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">Manager</button></li>
                    <li><button type="button" @click="select('hr', 'HR')" class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">HR</button></li>
                    <li><button type="button" @click="select('admin', 'Admin')" class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">Admin</button></li>
                </ul>
            </div>


            <div>
                <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Search by Name:</label>
                <input type="text" name="name" id="name" value="{{ request('name') }}"
                       placeholder="Type a name..."
                       class="w-64 px-3 py-2 text-sm border border-gray-300 rounded-lg shadow-sm focus:ring-emerald-500 focus:border-emerald-500" />
            </div>

            <div class="mt-5">
                <button type="submit"
                        class="px-4 py-2 text-gray-100 transition duration-200 rounded-md bg-emerald-400 hover:bg-emerald-600 active:bg-emerald-500">
                    Apply
                </button>
            </div>
        </form>

        <x-users-table :users="$users"/>
    </div>
    <script>
        function dropdownFilter(initValue = '', initLabel = '') {
            return {
                open: false,
                selectedValue: initValue,
                selectedLabel: initLabel,
                toggle() {
                    this.open = !this.open;
                },
                close() {
                    this.open = false;
                },
                select(value, label) {
                    this.selectedValue = value;
                    this.selectedLabel = label;
                    this.close();
                    $nextTick(() => {
                        document.querySelector('form').submit();
                    });
                }
            }
        }
    </script>

</x-admin-layout>
