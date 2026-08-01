@extends('layouts.app') 
@section('title', 'Editar Agendamento') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-calendar-check text-electric-blue mr-3"></i> Gerenciar Agendamento #{{ $appointment->id }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Altere detalhes ou atualize o status do atendimento.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('appointments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-700 shadow-sm text-sm font-medium rounded-xl text-gray-700 dark:text-gray-200 bg-white dark:bg-dark-card hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none transition-colors hover-lift">
                <i class="fa-solid fa-arrow-left mr-2"></i> Voltar à Agenda
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden p-6">
                
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl relative">
                        <ul class="list-disc pl-5 space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                        Status do Atendimento
                    </h5>
                    
                    <div class="mb-8">
                        @php
                            $bgClass = 'bg-blue-600 border-blue-600 text-white'; // agendado
                            if($appointment->status == 'em_atendimento') $bgClass = 'bg-yellow-500 border-yellow-500 text-white';
                            elseif($appointment->status == 'concluido') $bgClass = 'bg-green-600 border-green-600 text-white';
                            elseif($appointment->status == 'cancelado') $bgClass = 'bg-red-600 border-red-600 text-white';
                            elseif($appointment->status == 'remarcado') $bgClass = 'bg-purple-600 border-purple-600 text-white';
                        @endphp
                        
                        <select name="status" id="status_select" class="block w-full rounded-xl px-4 py-4 text-base font-bold shadow-sm focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-colors {{ $bgClass }} cursor-pointer appearance-none text-center" required>
                            <option value="agendado" {{ $appointment->status == 'agendado' ? 'selected' : '' }} class="bg-white text-gray-900 font-bold">AGENDADO</option>
                            <option value="em_atendimento" {{ $appointment->status == 'em_atendimento' ? 'selected' : '' }} class="bg-white text-gray-900 font-bold">EM ATENDIMENTO</option>
                            <option value="concluido" {{ $appointment->status == 'concluido' ? 'selected' : '' }} class="bg-white text-gray-900 font-bold">CONCLUÍDO (Serviço Realizado)</option>
                            <option value="cancelado" {{ $appointment->status == 'cancelado' ? 'selected' : '' }} class="bg-white text-gray-900 font-bold">CANCELADO</option>
                            <option value="remarcado" {{ $appointment->status == 'remarcado' ? 'selected' : '' }} class="bg-white text-gray-900 font-bold">REMARCADO</option>
                        </select>
                        <input type="hidden" name="forma_pagamento" id="forma_pagamento">
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Alterar o status atualizará a cor na agenda instantaneamente.</p>
                    </div>

                    <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                        Dados do Cliente
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nome do Cliente <span class="text-red-500">*</span></label>
                            <input type="text" name="cliente_nome" value="{{ old('cliente_nome', $appointment->cliente_nome) }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">WhatsApp <span class="text-red-500">*</span></label>
                            <div class="flex rounded-xl shadow-sm">
                                <input type="text" name="cliente_whatsapp" value="{{ old('cliente_whatsapp', $appointment->cliente_whatsapp) }}" class="flex-1 min-w-0 block w-full rounded-none rounded-l-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                                
                                @php
                                    $nomeBarbeiro = $appointment->barber->nome ?? 'nossa equipe';
                                    $nomeServico = $appointment->service->nome ?? 'o servico';
                                    $msg = "Olá, {$appointment->cliente_nome}! Seu agendamento está confirmado para o dia " . \Carbon\Carbon::parse($appointment->data)->format('d/m/Y') . " às " . substr($appointment->hora, 0, 5) . " na BarberFlow. Barbeiro: {$nomeBarbeiro} | Serviço: {$nomeServico}.";
                                    $num = preg_replace('/[^0-9]/', '', (string)$appointment->cliente_whatsapp);
                                    if(strlen($num) <= 11 && strlen($num) >= 10) {
                                        $num = '55' . $num;
                                    }
                                    $waLink = "https://wa.me/{$num}?text=" . urlencode($msg);
                                @endphp
                                <a href="{{ $waLink }}" target="_blank" class="inline-flex items-center px-4 py-3 border border-transparent rounded-r-xl bg-green-500 text-sm font-medium text-white hover:bg-green-600 focus:outline-none transition-colors" title="Confirmar pelo WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800 mt-8">
                        Detalhes do Agendamento
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Barbeiro <span class="text-red-500">*</span></label>
                            <select name="barber_id" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                                @foreach($barbers as $barber)
                                    <option value="{{ $barber->id }}" {{ old('barber_id', $appointment->barber_id) == $barber->id ? 'selected' : '' }}>{{ $barber->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Serviço <span class="text-red-500">*</span></label>
                            <select name="service_id" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
                                        {{ $service->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Data <span class="text-red-500">*</span></label>
                            <input type="date" name="data" value="{{ old('data', $appointment->data) }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Horário <span class="text-red-500">*</span></label>
                            <input type="time" name="hora" value="{{ old('hora', substr($appointment->hora, 0, 5)) }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t border-gray-100 dark:border-gray-800 mt-6">
                        @can('admin')
                            <button type="button" class="w-full sm:w-auto btn-delete inline-flex items-center px-4 py-3 border border-red-300 dark:border-red-800 text-red-600 dark:text-red-400 bg-transparent hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl shadow-sm text-sm font-medium transition-colors">
                                <i class="fa-solid fa-trash mr-2"></i> Excluir Registro
                            </button>
                        @else
                            <div></div>
                        @endcan
                        
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-colors hover-lift">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Salvar Alterações
                        </button>
                    </div>
                </form>

                @can('admin')
                    <!-- Form invisível para delete -->
                    <form id="delete-form" action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Dynamic color change for select
    const statusSelect = document.getElementById('status_select');
    statusSelect.addEventListener('change', function() {
        this.className = "block w-full rounded-xl px-4 py-4 text-base font-bold shadow-sm focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-colors cursor-pointer appearance-none text-center ";
        
        switch(this.value) {
            case 'agendado': this.classList.add('bg-blue-600', 'border-blue-600', 'text-white'); break;
            case 'em_atendimento': this.classList.add('bg-yellow-500', 'border-yellow-500', 'text-white'); break;
            case 'concluido': this.classList.add('bg-green-600', 'border-green-600', 'text-white'); break;
            case 'cancelado': this.classList.add('bg-red-600', 'border-red-600', 'text-white'); break;
            case 'remarcado': this.classList.add('bg-purple-600', 'border-purple-600', 'text-white'); break;
        }
    });

    const deleteBtn = document.querySelector('.btn-delete');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Excluir definitivamente?',
                    text: "Se for apenas um cancelamento, altere o status para CANCELADO.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Sim, excluir do banco!',
                    cancelButtonText: 'Manter registro',
                    background: document.documentElement.classList.contains('dark') ? '#1e1e1e' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form').submit();
                    }
                });
            } else {
                if (confirm('Tem certeza que deseja excluir do banco de dados?')) {
                    document.getElementById('delete-form').submit();
                }
            }
        });
    }

    const mainForm = document.querySelector('form[method="POST"][action*="appointments"]');
    if (mainForm && !mainForm.id) { // To distinguish from delete-form
        mainForm.addEventListener('submit', function(e) {
            const statusSelect = document.getElementById('status_select');
            const formaPagamentoInput = document.getElementById('forma_pagamento');
            
            if (statusSelect.value === 'concluido' && formaPagamentoInput.value === '') {
                e.preventDefault();
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Forma de Pagamento',
                        text: 'Selecione a forma de pagamento utilizada pelo cliente:',
                        icon: 'question',
                        input: 'select',
                        inputOptions: {
                            'Pix': 'Pix',
                            'Crédito': 'Cartão de Crédito',
                            'Débito': 'Cartão de Débito',
                            'Espécie': 'Dinheiro (Espécie)'
                        },
                        inputPlaceholder: 'Selecione...',
                        showCancelButton: true,
                        confirmButtonText: 'Confirmar Fechamento',
                        cancelButtonText: 'Cancelar',
                        background: document.documentElement.classList.contains('dark') ? '#1e1e1e' : '#ffffff',
                        color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                        inputValidator: (value) => {
                            return new Promise((resolve) => {
                                if (value !== '') {
                                    resolve();
                                } else {
                                    resolve('Você precisa selecionar uma forma de pagamento.');
                                }
                            });
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            formaPagamentoInput.value = result.value;
                            mainForm.submit();
                        }
                    });
                } else {
                    let method = prompt('Digite a forma de pagamento (Pix, Crédito, Débito, Espécie):');
                    if (method) {
                        formaPagamentoInput.value = method;
                        mainForm.submit();
                    }
                }
            }
        });
    }
});
</script>
@endsection
