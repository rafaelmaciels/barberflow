<!-- Desktop sidebar -->
<div class="hidden lg:flex lg:flex-shrink-0">
    <div class="flex flex-col w-64 border-r border-gray-200 dark:border-gray-800 bg-white dark:bg-dark-card transition-colors duration-300">
        <!-- Sidebar header -->
        <div class="h-16 flex items-center px-6 border-b border-gray-200 dark:border-gray-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-bold text-gray-900 dark:text-white hover:text-electric-blue transition-colors">
                <i class="fa-solid fa-cut text-electric-blue"></i>
                <span class="truncate">{{ \App\Models\Setting::where('key', 'company_name')->value('value') ?? 'TH Barbearia' }}</span>
            </a>
        </div>

        <!-- Sidebar nav -->
        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-chart-pie w-6 text-center {{ request()->routeIs('dashboard') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Dashboard</span>
            </a>
            
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-calendar-days w-6 text-center {{ request()->routeIs('appointments.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Agenda</span>
            </a>
            
            <a href="{{ route('blocked-times.index') }}" class="{{ request()->routeIs('blocked-times.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-calendar-xmark w-6 text-center {{ request()->routeIs('blocked-times.*') ? 'text-red-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Bloqueios</span>
            </a>

            <a href="{{ route('barbers.index') }}" class="{{ request()->routeIs('barbers.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-user-tie w-6 text-center {{ request()->routeIs('barbers.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Barbeiros</span>
            </a>

            <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-list w-6 text-center {{ request()->routeIs('services.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Serviços</span>
            </a>

            <a href="{{ route('finance.index') }}" class="{{ request()->routeIs('finance.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-wallet w-6 text-center {{ request()->routeIs('finance.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Financeiro</span>
            </a>
            
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-chart-line w-6 text-center {{ request()->routeIs('reports.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Relatórios</span>
            </a>

            <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors">
                <i class="fa-solid fa-gear w-6 text-center {{ request()->routeIs('settings.*') ? 'text-electric-blue' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                <span class="ml-2">Configurações</span>
            </a>
        </nav>
    </div>
</div>

<!-- Mobile sidebar (Alpine.js controlled) -->
<div x-show="sidebarOpen" class="fixed inset-0 flex z-40 lg:hidden" style="display: none;" role="dialog" aria-modal="true">
    
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-gray-600 bg-opacity-75 backdrop-blur-sm" aria-hidden="true"></div>

    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-in-out duration-300 transform" 
         x-transition:enter-start="-translate-x-full" 
         x-transition:enter-end="translate-x-0" 
         x-transition:leave="transition ease-in-out duration-300 transform" 
         x-transition:leave-start="translate-x-0" 
         x-transition:leave-end="-translate-x-full" 
         class="relative flex-1 flex flex-col max-w-xs w-full bg-white dark:bg-dark-card border-r border-gray-200 dark:border-gray-800">
        
        <div class="absolute top-0 right-0 -mr-12 pt-2">
            <button @click="sidebarOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                <span class="sr-only">Close sidebar</span>
                <i class="fa-solid fa-xmark text-white text-xl"></i>
            </button>
        </div>

        <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto">
            <div class="flex-shrink-0 flex items-center px-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-bold text-gray-900 dark:text-white">
                    <i class="fa-solid fa-cut text-electric-blue"></i>
                    TH Barbearia
                </a>
            </div>
            <nav class="mt-5 px-2 space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-chart-pie w-6 text-center mr-3 {{ request()->routeIs('dashboard') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-calendar-days w-6 text-center mr-3 {{ request()->routeIs('appointments.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Agenda
                </a>

                <a href="{{ route('blocked-times.index') }}" class="{{ request()->routeIs('blocked-times.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl transition-colors">
                    <i class="fa-solid fa-calendar-xmark w-6 text-center mr-3 {{ request()->routeIs('blocked-times.*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                    <span class="ml-2">Bloqueios</span>
                </a>
                
                <a href="{{ route('barbers.index') }}" class="{{ request()->routeIs('barbers.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-user-tie w-6 text-center mr-3 {{ request()->routeIs('barbers.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Barbeiros
                </a>
                
                <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-list w-6 text-center mr-3 {{ request()->routeIs('services.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Serviços
                </a>
                
                <a href="{{ route('finance.index') }}" class="{{ request()->routeIs('finance.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-wallet w-6 text-center mr-3 {{ request()->routeIs('finance.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Financeiro
                </a>
                
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-chart-line w-6 text-center mr-3 {{ request()->routeIs('reports.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Relatórios
                </a>
                
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-electric-blue' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} group flex items-center px-3 py-2.5 text-base font-medium rounded-xl">
                    <i class="fa-solid fa-gear w-6 text-center mr-3 {{ request()->routeIs('settings.*') ? 'text-electric-blue' : 'text-gray-400' }}"></i>
                    Configurações
                </a>
            </nav>
        </div>
    </div>
    
    <div class="flex-shrink-0 w-14" aria-hidden="true">
        <!-- Force sidebar to shrink to fit close icon -->
    </div>
</div>
