<nav class="bg-custom-gray/90 backdrop-blur border-b border-gray-200 dark:bg-gray-900/90 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="text-xl font-black tracking-tight text-custom-teal-dark dark:text-custom-teal-light">TaskBoard</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-md mx-4 flex items-center">
                <form id="searchForm" action="{{ route('dashboard') }}" method="GET" class="relative w-full">
                    <input type="text" 
                           id="searchInput"
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search tasks..." 
                           class="w-full px-4 py-2 pl-10 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-custom-gray dark:bg-gray-800 text-custom-teal-dark dark:text-gray-200 placeholder-custom-teal-medium dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-custom-teal-medium dark:focus:ring-custom-teal-light focus:border-transparent">
                    <svg class="absolute left-3 top-2.5 h-4 w-4 text-custom-teal-medium dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
            </div>

            <!-- Dark Mode Toggle -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <button onclick="toggleDarkMode()" id="darkModeToggle" class="inline-flex items-center justify-center p-2 rounded-md text-custom-teal-medium dark:text-gray-400 hover:text-custom-teal-dark dark:hover:text-custom-teal-light hover:bg-custom-gray dark:hover:bg-gray-800 focus:outline-none focus:bg-custom-gray dark:focus:bg-gray-800 focus:text-custom-teal-dark dark:focus:text-custom-teal-light transition duration-150 ease-in-out">
                    <!-- Sun icon for light mode -->
                    <svg id="sunIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Moon icon for dark mode -->
                    <svg id="moonIcon" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-custom-teal-dark dark:text-gray-300 dark:bg-gray-800 bg-custom-gray hover:text-custom-teal-dark dark:hover:text-custom-teal-light focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-custom-teal-medium dark:text-gray-400 hover:text-custom-teal-dark dark:hover:text-custom-teal-light hover:bg-custom-gray dark:hover:bg-gray-800 focus:outline-none focus:bg-custom-gray dark:focus:bg-gray-800 focus:text-custom-teal-dark dark:focus:text-custom-teal-light transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-700">
            <div class="px-4">
                <div class="font-medium text-base text-custom-teal-dark dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-custom-teal-medium dark:text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    
    if (searchInput && searchForm) {
        // Add debounced search functionality
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            // Debounce search - wait 500ms after user stops typing
            searchTimeout = setTimeout(function() {
                if (query.length > 0 || query.length === 0) {
                    // Update URL and submit form
                    const url = new URL(window.location);
                    if (query.length > 0) {
                        url.searchParams.set('search', query);
                    } else {
                        url.searchParams.delete('search');
                    }
                    window.location.href = url.toString();
                }
            }, 500);
        });
        
        // Also handle form submission normally
        searchForm.addEventListener('submit', function(e) {
            // Allow normal form submission
        });
    }
});
</script>
