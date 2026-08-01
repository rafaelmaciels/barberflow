@extends('layouts.guest') 
@section('title', 'Login') 
@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-dark-bg py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Decorative background elements -->
    <div class="absolute top-0 -left-4 w-72 h-72 bg-electric-blue rounded-full mix-blend-multiply filter blur-3xl opacity-20 dark:opacity-10 animate-blob"></div>
    <div class="absolute top-0 -right-4 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 dark:opacity-10 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-20 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 dark:opacity-10 animate-blob animation-delay-4000"></div>

    <div class="max-w-md w-full space-y-8 relative z-10">
        
        <!-- Header -->
        <div class="text-center">
            @php 
                $companyName = \App\Models\Setting::where('key', 'company_name')->value('value') ?? config('app.name', 'TH Barbearia'); 
                $companyLogo = \App\Models\Setting::where('key', 'company_logo')->value('value'); 
            @endphp 
            
            <div class="flex justify-center mb-6">
                @if($companyLogo) 
                    <img src="{{ asset($companyLogo) }}" alt="Logo" class="h-24 w-24 rounded-full object-cover shadow-xl border-4 border-white dark:border-gray-800"> 
                @else
                    <div class="h-24 w-24 bg-gradient-to-tr from-electric-blue to-blue-400 rounded-full flex items-center justify-center shadow-xl border-4 border-white dark:border-gray-800 text-white">
                        <i class="fa-solid fa-scissors text-3xl"></i>
                    </div>
                @endif
            </div>
            
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">{{ $companyName }}</h1> 
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Acesso Administrativo</p> 
        </div> 
        
        <!-- Login Card -->
        <div class="bg-white dark:bg-dark-card rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-800 p-8 sm:p-10 backdrop-blur-sm bg-white/90 dark:bg-dark-card/90"> 
            
            @if ($errors->any()) 
                <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl relative"> 
                    <ul class="list-disc pl-5 space-y-1 text-sm font-medium"> 
                        @foreach ($errors->all() as $error) 
                            <li>{{ $error }}</li> 
                        @endforeach 
                    </ul> 
                </div> 
            @endif 
            
            <form method="POST" action="{{ route('login') }}" class="space-y-6"> 
                @csrf 
                
                <div> 
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">E-mail</label> 
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" class="block w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-electric-blue focus:border-electric-blue transition-colors shadow-sm" value="{{ old('email') }}" required autofocus placeholder="admin@exemplo.com"> 
                    </div>
                </div> 
                
                <div> 
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Senha</label> 
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" class="block w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-electric-blue focus:border-electric-blue transition-colors shadow-sm" required placeholder="••••••••"> 
                    </div>
                </div> 
                
                <div class="pt-2"> 
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-all hover:-translate-y-0.5"> 
                        Entrar no Sistema 
                    </button> 
                </div> 
            </form> 
        </div> 

        <div class="text-center mt-6 text-sm text-gray-500 dark:text-gray-400 font-medium"> 
            <p>BarberFlow &copy; {{ date('Y') }}</p>
            <p class="mt-1">Desenvolvido por Rafael Maciel</p>
        </div> 
    </div>
</div>

<style>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
.animation-delay-4000 {
  animation-delay: 4s;
}
</style>
@endsection
