<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 dark:bg-gray-800 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ Auth::user()->checkIsHr() ? route('dashboard.index') : route('checkin.index') }}">
                        <x-application-logo class="block w-auto text-gray-800 fill-current h-9 dark:text-gray-200" />
                    </a>
                </div>
                
                <!-- Navigation Links - Desktop -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @if(Auth::user()->checkIsHr())
                        <x-nav-link :href="route('dashboard.index')" :active="request()->routeIs('dashboard.index')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <x-nav-link :href="route('team.index')" :active="request()->routeIs('team.index')">
                            {{ __('Teams') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->checkIsWorker() || Auth::user()->checkIsManager())
                        <x-nav-link :href="route('checkin.index')" :active="request()->routeIs('checkin.index') || request()->routeIs('checkin.success')">
                            {{ __('Check In') }}
                        </x-nav-link>
                    @endif

                    @if(!Auth::user()->checkIsAdmin())
                        <x-nav-link :href="route('request-leaves.create')" :active="request()->routeIs('request-leaves.create')">
                            {{ __('Request Leave') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->checkIsHr() || Auth::user()->checkIsManager())
                        <x-nav-link :href="route('request-leaves.index')" :active="request()->routeIs('request-leaves.index')">
                            {{ __('Leave Requests') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->checkIsManager())
                        @php
                            $team = Auth::user()->team;
                        @endphp

                        @if($team)
                            <x-nav-link :href="route('team.show', $team->id)" :active="request()->routeIs('team.show', $team->id)">
                                {{ __('My Team') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('noTeam')" :active="request()->routeIs('noTeam')">
                                {{ __('My Team') }}
                            </x-nav-link>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown - Desktop -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out bg-white border border-transparent rounded-md dark:text-gray-400 dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form> 
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button -->
            <div class="flex items-center -mr-2 sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-gray-400 transition duration-150 ease-in-out rounded-md dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu - Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <!-- HR Links -->
            @if(Auth::user()->checkIsHr())
                <x-responsive-nav-link :href="route('dashboard.index')" :active="request()->routeIs('dashboard.index')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('team.index')" :active="request()->routeIs('team.index')">
                    {{ __('Teams') }}
                </x-responsive-nav-link>
            @endif

            <!-- Worker/Manager Links -->
            @if(Auth::user()->checkIsWorker() || Auth::user()->checkIsManager())
                <x-responsive-nav-link :href="route('checkin.index')" :active="request()->routeIs('checkin.index') || request()->routeIs('checkin.success')">
                    {{ __('Check In') }}
                </x-responsive-nav-link>
            @endif

            <!-- Request Leave Link (all except admin) -->
            @if(!Auth::user()->checkIsAdmin())
                <x-responsive-nav-link :href="route('request-leaves.create')" :active="request()->routeIs('request-leaves.create')">
                    {{ __('Request Leave') }}
                </x-responsive-nav-link>
            @endif

            <!-- Leave Requests Link (HR/Manager) -->
            @if(Auth::user()->checkIsHr() || Auth::user()->checkIsManager())
                <x-responsive-nav-link :href="route('request-leaves.index')" :active="request()->routeIs('request-leaves.index')">
                    {{ __('Leave Requests') }}
                </x-responsive-nav-link>
            @endif

            <!-- My Team Link (Manager) -->
            @if(Auth::user()->checkIsManager())
                @php
                    $team = Auth::user()->team;
                @endphp

                @if($team)
                    <x-responsive-nav-link :href="route('team.show', $team->id)" :active="request()->routeIs('team.show', $team->id)">
                        {{ __('My Team') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('noTeam')" :active="request()->routeIs('noTeam')">
                        {{ __('My Team') }}
                    </x-responsive-nav-link>
                @endif
            @endif
        </div>

        <!-- Responsive Settings Options - Mobile -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
