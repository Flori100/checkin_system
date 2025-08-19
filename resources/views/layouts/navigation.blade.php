<nav x-data="{ open: false }" class="top-0 bg-white border-b shadow-lg backdrop-blur-md border-gray-200/30 sm:sticky sm:z-50"> 
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ Auth::user()->checkIsHr() ? route('dashboard.index') : route('checkin.index') }}" class="transition-all duration-300 hover:scale-110 focus:scale-110 focus:outline-none">
                        <x-application-logo class="block w-auto text-gray-800 fill-current h-9 drop-shadow-sm" />
                    </a>
                </div>
                
                <!-- Navigation Links -->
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
                        <x-nav-link :href="route('checkin.success')" :active="request()->routeIs('checkin.index') || request()->routeIs('checkin.success')">
                            {{ __('Check In') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tasks.index')" :active="request()->routeIs('tasks.index')">
                                {{ __('Tasks') }}
                            </x-nav-link>
                    @endif

                    @if(!Auth::user()->checkIsAdmin())
                        <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">
                            {{ __('Projects') }}
                        </x-nav-link>
                        <x-nav-link :href="route('request-leaves.create')" :active="request()->routeIs('request-leaves.create')">
                            {{ __('Request Leave') }}
                        </x-nav-link>
                        <x-nav-link :href="route('leave.show')" :active="request()->routeIs('leave.show')">
                            {{ __('My leaves') }}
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

                    @if(Auth::user()->checkIsHr() || Auth::user()->checkIsManager())
                        <x-nav-link :href="route('request-leaves.index')" :active="request()->routeIs('request-leaves.index')">
                            {{ __('Leave Requests') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                      <button
                            class="group inline-flex items-center px-4 py-2.5 text-sm font-medium text-gray-700 bg-white/70 border border-gray-200/50 rounded-2xl shadow-lg hover:shadow-xl hover:bg-white transition-all duration-300 focus:outline-none focus:ring-0 focus:border-transparent focus:shadow-none backdrop-blur-sm"
                        >
                            <div class="relative">
                               <img src="{{ Auth::user()->avatar ? Auth::user()->avatar : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=3b82f6&color=fff' }}" 
                                alt="User Avatar"
                                class="mr-3 border-2 border-white rounded-full shadow-md w-9 h-9">

                            </div>
                            <span class="hidden font-semibold text-gray-800 transition-colors duration-300 md:inline group-hover:text-blue-600">
                                {{ Auth::user()->name }}
                            </span>
                            <svg class="w-4 h-4 ml-2 text-gray-500 transition-all duration-300 group-hover:text-blue-600 group-hover:rotate-180"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                    </x-slot>

                    <x-slot name="content">
                        <div class="p-2 duration-200 border shadow-2xl bg-white/95 rounded-2xl border-gray-100/50 backdrop-blur-md animate-in slide-in-from-top-2">
                            <div class="px-4 py-3 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-blue-50 to-indigo-50">
                                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                            </div>

                            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                @csrf
                                <x-dropdown-link :href="route('logout')" 
                                    class="flex items-center gap-3 px-4 py-3 m-1 text-sm font-medium text-red-600 transition-all duration-200 hover:text-red-700 hover:bg-red-50 rounded-xl group" 
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 11-4 0v-1m4-8V7a2 2 0 10-4 0v1" />
                                    </svg>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
            <!-- Hamburger Button -->
            <div class="flex items-center -mr-2 sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2.5 text-gray-500 transition-all duration-300 ease-in-out rounded-xl hover:text-gray-700 hover:bg-gray-100/80 focus:outline-none focus:bg-gray-100 focus:text-gray-700 focus:ring-4 focus:ring-blue-500/20 backdrop-blur-sm">
                    <svg class="w-6 h-6 transition-transform duration-300" :class="{ 'rotate-90': open }" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'opacity-0 scale-75': open, 'opacity-100 scale-100': ! open }" class="transition-all duration-300" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'opacity-100 scale-100': open, 'opacity-0 scale-75': ! open }" class="transition-all duration-300" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'max-h-96 opacity-100': open, 'max-h-0 opacity-0': ! open}" class="overflow-hidden transition-all duration-500 ease-in-out border-t sm:hidden border-gray-200/50 bg-white/90 backdrop-blur-md">
        <div class="px-4 pt-2 pb-3 space-y-1">
            @if(Auth::user()->checkIsHr())
                <x-responsive-nav-link :href="route('dashboard.index')" :active="request()->routeIs('dashboard.index')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('team.index')" :active="request()->routeIs('team.index')">
                    {{ __('Teams') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->checkIsWorker() || Auth::user()->checkIsManager())
                <x-responsive-nav-link :href="route('checkin.index')" :active="request()->routeIs('checkin.index') || request()->routeIs('checkin.success')">
                    {{ __('Check In') }}
                </x-responsive-nav-link>
            @endif

            @if(!Auth::user()->checkIsAdmin())
                <x-responsive-nav-link :href="route('request-leaves.create')" :active="request()->routeIs('request-leaves.create')">
                    {{ __('Request Leave') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->checkIsHr() || Auth::user()->checkIsManager())
                <x-responsive-nav-link :href="route('request-leaves.index')" :active="request()->routeIs('request-leaves.index')">
                    {{ __('Leave Requests') }}
                </x-responsive-nav-link>
            @endif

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
        
        <div class="pt-4 pb-4 border-t border-gray-200/50 bg-gradient-to-r from-gray-50/80 to-blue-50/80 backdrop-blur-sm">
            <div class="px-4 py-2">
                <div class="text-base font-bold text-gray-900">{{ Auth::user()->name }}</div>
                <div class="text-sm text-gray-600">{{ Auth::user()->email }}</div>
            </div>

            <div class="px-4 mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" 
                        class="flex items-center w-full gap-3 px-4 py-3 text-base font-medium text-left text-red-600 transition-all duration-300 hover:text-red-700 hover:bg-red-50/80 focus:outline-none focus:text-red-700 focus:bg-red-50 rounded-xl group" 
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 11-4 0v-1m4-8V7a2 2 0 10-4 0v1" />
                        </svg>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
