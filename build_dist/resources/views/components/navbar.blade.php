<header class="sticky top-0 z-30 bg-white dark:bg-dark-card border-b border-gray-200 dark:border-gray-800 shadow-sm transition-colors duration-300">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 -mb-px">
            <!-- Header: Left side -->
            <div class="flex items-center">
                <!-- Hamburger button -->
                <button class="text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 lg:hidden" @click="sidebarOpen = !sidebarOpen" aria-controls="sidebar" :aria-expanded="sidebarOpen">
                    <span class="sr-only">Open sidebar</span>
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Header: Right side -->
            <div class="flex items-center space-x-3">
                <!-- Theme Toggle -->
                <button @click="toggleTheme" class="w-8 h-8 flex items-center justify-center bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-full transition-colors">
                    <i class="fa-solid fa-moon text-gray-500 dark:hidden text-sm"></i>
                    <i class="fa-solid fa-sun text-yellow-400 hidden dark:block text-sm"></i>
                </button>

                <!-- Divider -->
                <hr class="w-px h-6 bg-gray-200 dark:bg-gray-700 border-none mx-3" />

                <!-- User button -->
                <div class="relative" x-data="{ userMenuOpen: false }">
                    <button class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-electric-blue transition-colors focus:outline-none" @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false">
                        <div class="w-8 h-8 rounded-full bg-electric-blue text-white flex items-center justify-center font-bold">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <span class="hidden sm:block">{{ Auth::user()->name ?? 'Usuário' }}</span>
                        <i class="fa-solid fa-chevron-down text-xs ml-1"></i>
                    </button>
                    
                    <!-- Dropdown -->
                    <div x-show="userMenuOpen" x-transition.opacity class="origin-top-right absolute right-0 mt-2 w-48 bg-white dark:bg-dark-card border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg py-1 z-50" style="display: none;">
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700 mb-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ Auth::user()->name ?? 'Usuário' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                        
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-electric-blue">
                            <i class="fa-solid fa-user-circle mr-2 w-4 text-center"></i> Perfil
                        </a>
                        
                        @can('admin')
                        <a href="{{ route('users.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-electric-blue">
                            <i class="fa-solid fa-users-cog mr-2 w-4 text-center"></i> Usuários
                        </a>
                        @endcan
                        
                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium">
                                <i class="fa-solid fa-right-from-bracket mr-2 w-4 text-center"></i> Sair
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Global alpine functions -->
<script>
    function toggleTheme() {
        if(document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.theme = 'light';
        } else {
            document.documentElement.classList.add('dark');
            localStorage.theme = 'dark';
        }
    }
</script>
