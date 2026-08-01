@extends('installation.layout')
@section('step_title', 'Passo 3 de 5 - Servidor de E-mail')
@section('content')

<div class="mb-6 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-electric-blue mb-4">
        <i class="fa-solid fa-envelope-open-text text-2xl"></i>
    </div>
    <h4 class="text-xl font-bold text-gray-900 mb-2">Configuração de E-mail (SMTP)</h4>
    <p class="text-sm text-gray-500">Configure o servidor para o envio de e-mails (recuperação de senha, notificações).</p>
</div>

<form action="{{ route('installation.smtp.setup') }}" method="POST" class="space-y-4">
    @csrf
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Host SMTP <span class="text-red-500">*</span></label>
            <input type="text" name="mail_host" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="ex: smtp.mailtrap.io" required>
        </div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Porta <span class="text-red-500">*</span></label>
            <input type="number" name="mail_port" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="ex: 2525" required>
        </div>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Usuário SMTP <span class="text-red-500">*</span></label>
        <input type="text" name="mail_username" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" required>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Senha SMTP <span class="text-red-500">*</span></label>
        <input type="password" name="mail_password" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" required>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Criptografia</label>
            <select name="mail_encryption" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue">
                <option value="tls">TLS</option>
                <option value="ssl">SSL</option>
                <option value="">Nenhuma</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Remetente (E-mail) <span class="text-red-500">*</span></label>
            <input type="email" name="mail_from_address" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="no-reply@seusite.com" required>
        </div>
    </div>
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome do Remetente</label>
        <input type="text" name="mail_from_name" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-electric-blue focus:ring-electric-blue" placeholder="TH Barbearia">
    </div>

    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-between items-center">
        <a href="{{ route('installation.company') }}" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">
            Pular etapa
        </a>
        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none transition-colors">
            Salvar e Continuar <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>
</form>

@endsection
