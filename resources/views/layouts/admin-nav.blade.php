<nav class="w-1/4 bg-white p-6 border-r space-y-6 fixed h-screen">
    <h2 class="text-xl font-semibold text-gray-700">Admin Panel</h2>

    <ul class="space-y-3">
        <li>
            <x-responsive-nav-link :href="route('admin.show')" :action="route('admin.show')">
                {{ __('Manage Users') }}
            </x-responsive-nav-link>
        </li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <x-responsive-nav-link :href="route('logout')"
                onclick="event.preventDefault();
                            this.closest('form').submit();">
            {{ __('Log Out') }}
        </x-responsive-nav-link>
    </form>
</nav>
