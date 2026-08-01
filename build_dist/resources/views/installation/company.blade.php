@extends('installation.layout')
@section('step_title', 'Passo 4 de 5 - Dados da Barbearia')
@section('content')

<div class="mb-6 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-electric-blue mb-4">
        <i class="fa-solid fa-shop text-2xl"></i>
    </div>
    <h4 class="text-xl font-bold text-gray-900 mb-2">Informações da Barbearia</h4>
    <p class="text-sm text-gray-500">Defina o nome da sua barbearia para personalizar o sistema.</p>
</div>

<form action="{{ route('installation.company.setup') }}" method="POST" class="space-y-4">
    @csrf
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome da Barbearia <span class="text-red-500">*</span></label>
        <input type="text" name="company_name" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="Ex: TH Barbearia" required>
        <p class="mt-1 text-xs text-gray-500">Este nome aparecerá na tela de agendamento público e no painel.</p>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">WhatsApp Principal <span class="text-red-500">*</span></label>
        <input type="text" name="whatsapp" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="Ex: (11) 99999-9999" required>
    </div>

    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none transition-colors">
            Salvar e Continuar <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>
</form>

@endsection
