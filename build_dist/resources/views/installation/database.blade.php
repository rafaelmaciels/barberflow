@extends('installation.layout')
@section('step_title', 'Passo 2 de 5 - Banco de Dados')
@section('content')

<div class="mb-6 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-electric-blue mb-4">
        <i class="fa-solid fa-database text-2xl"></i>
    </div>
    <h4 class="text-xl font-bold text-gray-900 mb-2">Configuração do Banco de Dados</h4>
    <p class="text-sm text-gray-500">Insira as credenciais do seu servidor MySQL.</p>
</div>

<form action="{{ route('installation.database.setup') }}" method="POST" class="space-y-4">
    @csrf
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Host do Banco de Dados <span class="text-red-500">*</span></label>
        <input type="text" name="db_host" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" value="127.0.0.1" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Porta <span class="text-red-500">*</span></label>
        <input type="number" name="db_port" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" value="3306" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome do Banco de Dados <span class="text-red-500">*</span></label>
        <input type="text" name="db_database" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="ex: barberflow" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Usuário do Banco <span class="text-red-500">*</span></label>
        <input type="text" name="db_username" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="ex: root" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Senha do Banco</label>
        <input type="password" name="db_password" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="Deixe em branco se não houver senha">
    </div>

    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none transition-colors">
            Salvar e Continuar <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>
</form>

@endsection
