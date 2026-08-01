@extends('layouts.app') 
@section('title', 'Financeiro') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-wallet text-electric-blue mr-3"></i> Controle Financeiro
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gerencie entradas, saídas e comissões.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('finance.create') }}" class="inline-flex items-center px-4 py-2 bg-electric-blue border border-transparent rounded-xl shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-all hover-lift">
                <i class="fa-solid fa-plus mr-2"></i> Novo Lançamento
            </a>
        </div>
    </div>

    <!-- Resumo Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Entradas -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border-l-4 border-l-green-500 border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Total de Entradas</div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold text-green-600 dark:text-green-500">R$ {{ number_format($summary['entradas'], 2, ',', '.') }}</p>
            </div>
            <div class="absolute right-4 bottom-4 opacity-10 text-green-500">
                <i class="fa-solid fa-arrow-trend-up text-5xl"></i>
            </div>
        </div>
        
        <!-- Saídas -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border-l-4 border-l-red-500 border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Total de Saídas</div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold text-red-600 dark:text-red-500">R$ {{ number_format($summary['saidas'], 2, ',', '.') }}</p>
            </div>
            <div class="absolute right-4 bottom-4 opacity-10 text-red-500">
                <i class="fa-solid fa-arrow-trend-down text-5xl"></i>
            </div>
        </div>

        <!-- Saldo -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border-l-4 {{ $summary['saldo'] >= 0 ? 'border-l-electric-blue' : 'border-l-yellow-500' }} border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Saldo Atual</div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold {{ $summary['saldo'] >= 0 ? 'text-electric-blue dark:text-blue-500' : 'text-yellow-600 dark:text-yellow-500' }}">R$ {{ number_format($summary['saldo'], 2, ',', '.') }}</p>
            </div>
            <div class="absolute right-4 bottom-4 opacity-10 {{ $summary['saldo'] >= 0 ? 'text-electric-blue' : 'text-yellow-500' }}">
                <i class="fa-solid fa-piggy-bank text-5xl"></i>
            </div>
        </div>
    </div>

    <!-- Tabela de Lançamentos -->
    <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        @if(session('success'))
            <div class="m-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl relative" role="alert" x-data="{ show: true }" x-show="show">
                <span class="block sm:inline">{{ session('success') }}</span>
                <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800" id="financeTable">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Descrição</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipo</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Forma de Pagto</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Valor</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($transactions as $trans)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            {{ $trans->data->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                            {{ $trans->descricao }}
                            @if($trans->barber_id && $trans->tipo == 'saida')
                                <div class="text-xs text-gray-500 font-normal mt-1"><i class="fa-solid fa-scissors mr-1"></i> Comissão ({{ $trans->barber->nome ?? 'Barbeiro' }})</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($trans->tipo == 'entrada')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                    <i class="fa-solid fa-arrow-up mr-1"></i> Entrada
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    <i class="fa-solid fa-arrow-down mr-1"></i> Saída
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            {{ $trans->forma_pagamento ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $trans->tipo == 'entrada' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                            {{ $trans->tipo == 'entrada' ? '+' : '-' }} R$ {{ number_format($trans->valor, 2, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @can('admin')
                                <form action="{{ route('finance.destroy', $trans->id) }}" method="POST" class="inline-block form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete text-red-500 hover:text-red-700 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center" title="Excluir">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && $.fn.DataTable) {
        $('#financeTable').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' },
            ordering: true,
            order: [], 
            info: false,
            dom: '<"flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-800"f>t<"flex justify-between items-center p-4 border-t border-gray-100 dark:border-gray-800"p>',
            classes: {
                sWrapper: "dataTables_wrapper dt-tailwindcss",
                sFilterInput: "border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800 px-3 py-2 text-sm ml-2 outline-none focus:ring-2 focus:ring-electric-blue",
                sPaging: "flex justify-end items-center space-x-1"
            }
        });
    }

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Excluir lançamento?',
                    text:"Isso alterará o seu saldo atual. Tem certeza?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', 
                    cancelButtonColor: '#6b7280', 
                    confirmButtonText: 'Sim, excluir!',
                    cancelButtonText: 'Cancelar',
                    background: document.documentElement.classList.contains('dark') ? '#1e1e1e' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('Excluir lançamento? Isso alterará o seu saldo atual. Tem certeza?')) {
                    form.submit();
                }
            }
        });
    });
});
</script>
@endsection
