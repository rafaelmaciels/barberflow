<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::where('key', 'company_name')->value('value') ?? config('app.name', 'TH Barbearia') }}</title> 
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-dark-bg text-gray-900 dark:text-gray-100 font-sans antialiased transition-colors duration-300" x-data="{ sidebarOpen: false }"> 
    
    <div class="flex h-screen overflow-hidden"> 
        {{-- Sidebar --}} 
        @include('components.sidebar') 
        
        {{-- Page Content --}} 
        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden"> 
            @include('components.navbar') 
            
            <main class="w-full max-w-7xl mx-auto p-4 md:p-6 lg:p-8"> 
                @yield('content') 
            </main> 
            
            @include('components.footer') 
        </div> 
    </div> 
</body>
</html>
