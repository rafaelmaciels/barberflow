<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agendamento') - {{ \App\Models\Setting::where('key', 'company_name')->value('value') ?? config('app.name', 'TH Barbearia') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- SweetAlert2 (Para Alertas) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        (function() {
            var theme = localStorage.getItem('barberflow-theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-gray-50 dark:bg-dark-bg text-gray-900 dark:text-gray-100 antialiased font-sans transition-colors duration-300 min-h-screen flex flex-col">
    
    <!-- Theme Toggle (Fixed top right) -->
    <div class="fixed top-4 right-4 z-50">
        <button id="theme-toggle" class="p-2.5 rounded-full bg-white/80 dark:bg-dark-card/80 border border-gray-200 dark:border-gray-700 shadow-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 backdrop-blur-sm transition-all">
            <i class="fa-solid fa-moon dark:hidden"></i>
            <i class="fa-solid fa-sun hidden dark:block text-yellow-400"></i>
        </button>
    </div>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-sm text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-800 mt-auto bg-white/50 dark:bg-dark-card/50 backdrop-blur-sm">
        <p class="font-medium text-gray-700 dark:text-gray-300">
            BarberFlow &copy; 2026 &bull; Desenvolvido por <a href="#" class="text-electric-blue hover:underline">Rafael Maciel</a>
        </p>
        <div class="mt-2">
            <a href="{{ route('login') }}" class="inline-flex items-center text-xs font-semibold text-electric-blue hover:underline">
                <i class="fa-solid fa-lock mr-1.5"></i> Acesso Restrito (Login / Dashboard)
            </a>
        </div>
    </footer>

    <!-- Theme Script logic -->
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        
        themeToggleBtn.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('barberflow-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('barberflow-theme', 'dark');
            }
        });
    </script>
</body>
</html>
