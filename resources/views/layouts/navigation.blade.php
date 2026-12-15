<nav class="bg-white border-b border-gray-100">
    <div class="w-full px-4">
        <div class="flex justify-between items-center h-16">

            <div class="hidden sm:flex items-center gap-6">

                <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                    Projects
                </x-nav-link>

                <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')">
                    Tickets
                </x-nav-link>

                <x-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                    My Notifications
                </x-nav-link>

                <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    My Profile
                </x-nav-link>

                @can ('viewAny' , App\Models\User::class)
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        Users Management
                    </x-nav-link>
                @endcan    


            </div>

            <div class="hidden sm:flex items-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="text-gray-600 hover:text-red-600">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>
