@extends('installation.layout')
@section('step_title', 'Tudo Pronto!')
@section('content')

<div class="text-center py-6">
    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-50 text-green-500 mb-6">
        <i class="fa-solid fa-check-circle text-5xl"></i>
    </div>
    
    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Instalação Concluída!</h2>
    
    <p class="text-gray-600 mb-8 max-w-md mx-auto">
        O sistema TH Barbearia SaaS foi configurado com sucesso. Seu banco de dados, e-mail e conta administrativa estão prontos para uso.
    </p>
    
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 text-left mb-8">
        <h4 class="font-bold text-electric-blue flex items-center mb-2">
            <i class="fa-solid fa-lightbulb mr-2"></i> Próximos Passos
        </h4>
        <ul class="text-sm text-gray-700 space-y-2 list-disc pl-5">
            <li>Cadastre os serviços oferecidos.</li>
            <li>Adicione outros profissionais (barbeiros) à equipe.</li>
            <li>Defina seus horários de funcionamento nas configurações.</li>
            <li>Compartilhe o link do agendamento com seus clientes!</li>
        </ul>
    </div>
    
    <a href="{{ route('dashboard') }}" class="inline-flex justify-center items-center px-8 py-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-all hover:-translate-y-1">
        Acessar Meu Painel <i class="fa-solid fa-arrow-right ml-2"></i>
    </a>
</div>

@endsection
