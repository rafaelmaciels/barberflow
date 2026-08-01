@extends('installation.layout')
@section('step_title', 'Passo 5 de 5 - Conta Administrativa')
@section('content')

<div class="mb-6 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-electric-blue mb-4">
        <i class="fa-solid fa-user-shield text-2xl"></i>
    </div>
    <h4 class="text-xl font-bold text-gray-900 mb-2">Administrador do Sistema</h4>
    <p class="text-sm text-gray-500">Crie a conta principal que terá acesso total ao painel de gestão.</p>
</div>

<form action="{{ route('installation.admin.setup') }}" method="POST" class="space-y-4">
    @csrf
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo <span class="text-red-500">*</span></label>
        <input type="text" name="name" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="Seu nome" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">E-mail (Login) <span class="text-red-500">*</span></label>
        <input type="email" name="email" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="admin@exemplo.com" required>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Senha <span class="text-red-500">*</span></label>
            <input type="password" name="password" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" required>
            <p class="mt-1 text-xs text-gray-500">Mínimo de 6 caracteres.</p>
        </div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Confirmar Senha <span class="text-red-500">*</span></label>
            <input type="password" name="password_confirmation" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" required>
        </div>
    </div>

    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none transition-colors">
            Concluir Instalação <i class="fa-solid fa-check ml-2"></i>
        </button>
    </div>
</form>

@endsection
