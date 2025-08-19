<x-admin-layout>
    <div class="flex justify-center my-24">
        <div class="w-2/3 p-6 bg-white rounded-lg shadow-md">

            <h2 class="text-3xl font-semibold text-gray-600">Edit {{ $user->name }}</h2>
            <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')
                
                <div class="flex justify-center">
                    <img src="{{ $user->avatar }}" alt="Avatar" class="rounded-full">
                </div>
                <!-- Full name -->
                <div>
                    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Full name</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="w-full px-3 py-2 border border-gray-300 rounded">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                    <input type="text" name="email" value="{{ $user->email }}" class="w-full px-3 py-2 border border-gray-300 rounded">
                </div>

                <!-- Role Dropdown -->
                <div x-data="dropdown()" x-init="init('{{ $user->role }}', '{{ ucfirst($user->role) }}')" class="relative w-full mb-4">
                    <label for="role" class="block mb-1 text-sm font-medium text-gray-700">Role</label>
                    <input type="hidden" name="role" x-model="selectedValue">
                    <button type="button"
                        @click="toggle()"
                        class="flex items-center justify-between w-full px-4 py-2 text-sm text-left text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm">
                        <span x-text="selectedLabel || 'Choose:'" class="text-gray-700"></span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open"
                        @click.outside="close()"
                        class="absolute z-50 w-full mt-1 overflow-auto text-sm bg-white border border-gray-200 rounded-md shadow-lg max-h-60">
                        @foreach ($roles as $role)
                            <li>
                                <button type="button"
                                    @click="select('{{ $role->value }}', '{{ ucfirst($role->value) }}')"
                                    class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">
                                    {{ ucfirst($role->value) }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Team Dropdown -->
                <div x-data="dropdown()" x-init="init('{{ $user->team_id }}', '{{ $user->team->name ?? 'Choose:' }}')" class="relative w-full mb-4">
                    <label for="team_id" class="block mb-1 text-sm font-medium text-gray-700">Team</label>
                    <input type="hidden" name="team_id" x-model="selectedValue ?? null">
                    <button type="button"
                        @click="toggle()"
                        class="flex items-center justify-between w-full px-4 py-2 text-sm text-left text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm">
                        <span x-text="selectedLabel || 'Choose:'" class="text-gray-700"></span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open"
                        @click.outside="close()"
                        class="absolute z-50 w-full mt-1 overflow-auto text-sm bg-white border border-gray-200 rounded-md shadow-lg max-h-60">
                        @foreach ($teams as $team)
                            <li>
                                <button type="button"
                                    @click="select('{{ $team->id }}', '{{ $team->name }}')"
                                    class="w-full px-4 py-2 text-left text-gray-700 hover:bg-emerald-100">
                                    {{ $team->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Leave Days -->
                <div x-data="{
                    prev: {{ $user->leave_days_previous }},
                    curr: {{ $user->leave_days_current }},
                    increment() {
                        this.curr++;
                    },
                    decrement() {
                        if (this.prev > 0) {
                            this.prev--;
                        } else if (this.curr > 0) {
                            this.curr--;
                        }
                    }
                }" class="mb-4 space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Leave Days</label>
                    <div class="flex items-center space-x-2">
                        <button type="button" @click="decrement" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                        <div class="text-base font-semibold">
                            <span x-text="prev + curr"></span> days total
                        </div>
                        <button type="button" @click="increment" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                    </div>
                    <input type="hidden" name="leave_days_previous" :value="prev">
                    <input type="hidden" name="leave_days_current" :value="curr">
                </div>

                <button 
                    type="submit" 
                    class="px-2 py-1 text-gray-100 transition duration-200 rounded-md bg-emerald-400 hover:bg-emerald-600 active:bg-emerald-500"
                >
                    Confirm Edit
                </button>
            </form>
        </div>
         @if ($errors->any())
            <div 
                x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                x-transition.duration.500ms
                class="absolute bottom-0 w-full p-4 text-red-700 bg-red-100 border-l-4 border-red-500 lg:top-24 lg:right-0 lg:bottom-auto lg:w-1/3" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif
    </div>
    <script>
        function dropdown(initValue = '', initLabel = '') {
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
