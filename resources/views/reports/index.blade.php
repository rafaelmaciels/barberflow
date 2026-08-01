@extends('layouts.app') 
@section('title', 'Relatórios Administrativos') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-chart-pie text-electric-blue mr-3"></i> Relatórios
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Analise o desempenho e finanças da barbearia.</p>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
        <form action="{{ route('reports.index') }}" method="GET" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Tipo de Relatório -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tipo de Relatório</label>
                    <select name="type" id="report_type" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" onchange="document.getElementById('filterForm').submit()">
                        <option value="appointments" {{ $type == 'appointments' ? 'selected' : '' }}>Agendamentos</option>
                        <option value="finance" {{ $type == 'finance' ? 'selected' : '' }}>Financeiro</option>
                        <option value="services" {{ $type == 'services' ? 'selected' : '' }}>Desempenho de Serviços</option>
                        <option value="barbers" {{ $type == 'barbers' ? 'selected' : '' }}>Desempenho de Barbeiros</option>
                    </select>
                </div>

                <!-- Data Inicial -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Data Inicial</label>
                    <input type="date" name="start_date" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" value="{{ $startDate }}">
                </div>

                <!-- Data Final -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Data Final</label>
                    <input type="date" name="end_date" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" value="{{ $endDate }}">
                </div>

                @if($type == 'appointments')
                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            <option value="">Todos</option>
                            <option value="agendado" {{ request('status') == 'agendado' ? 'selected' : '' }}>Agendado</option>
                            <option value="concluido" {{ request('status') == 'concluido' ? 'selected' : '' }}>Concluído</option>
                            <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                            <option value="nao_compareceu" {{ request('status') == 'nao_compareceu' ? 'selected' : '' }}>Não Compareceu</option>
                        </select>
                    </div>

                    <!-- Barbeiro -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Barbeiro</label>
                        <select name="barber_id" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            <option value="">Todos</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}" {{ request('barber_id') == $barber->id ? 'selected' : '' }}>{{ $barber->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($type == 'finance')
                    <!-- Tipo de Transação -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tipo</label>
                        <select name="transaction_type" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            <option value="">Todos</option>
                            <option value="entrada" {{ request('transaction_type') == 'entrada' ? 'selected' : '' }}>Receita</option>
                            <option value="saida" {{ request('transaction_type') == 'saida' ? 'selected' : '' }}>Despesa</option>
                        </select>
                    </div>

                    <!-- Forma de Pagamento -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Forma de Pagto</label>
                        <select name="forma_pagamento" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            <option value="">Todas</option>
                            <option value="Pix" {{ request('forma_pagamento') == 'Pix' ? 'selected' : '' }}>Pix</option>
                            <option value="Crédito" {{ request('forma_pagamento') == 'Crédito' ? 'selected' : '' }}>Cartão de Crédito</option>
                            <option value="Débito" {{ request('forma_pagamento') == 'Débito' ? 'selected' : '' }}>Cartão de Débito</option>
                            <option value="Espécie" {{ request('forma_pagamento') == 'Espécie' ? 'selected' : '' }}>Dinheiro (Espécie)</option>
                        </select>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-wrap gap-3 items-end">
                <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-electric-blue hover:bg-blue-700 focus:outline-none transition-colors">
                    <i class="fa-solid fa-search mr-2"></i> Buscar
                </button>

                @if(count($data) > 0)
                    <button type="submit" formaction="{{ route('reports.export') }}" name="format" value="pdf" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none transition-colors" formtarget="_blank">
                        <i class="fa-solid fa-file-pdf mr-2"></i> Baixar PDF
                    </button>
                    <button type="submit" formaction="{{ route('reports.export') }}" name="format" value="excel" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none transition-colors">
                        <i class="fa-solid fa-file-excel mr-2"></i> Baixar Excel
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Results Table -->
    <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h5 class="text-lg font-bold text-gray-900 dark:text-white">Resultados ({{ count($data) }} registros)</h5>
        </div>

        <div class="p-0">
            @if(count($data) == 0)
                <div class="text-center py-12">
                    <i class="fa-solid fa-inbox text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">Nenhum dado encontrado para os filtros selecionados.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <!-- Headings depending on type -->
                        @if($type == 'appointments')
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data/Hora</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cliente</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Barbeiro</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Serviço</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach($data as $row)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($row->data)->format('d/m/Y') }} às {{ \Carbon\Carbon::parse($row->hora)->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                        {{ $row->cliente_nome }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $row->barber->nome ?? 'N/D' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $row->service->nome ?? 'N/D' }} (R$ {{ number_format($row->service->valor ?? 0, 2, ',', '.') }})
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($row->status == 'agendado')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-electric-blue dark:bg-blue-900/30 dark:text-blue-400">Agendado</span>
                                        @elseif($row->status == 'em_atendimento')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">Em Atendimento</span>
                                        @elseif($row->status == 'concluido')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Concluído</span>
                                        @elseif($row->status == 'cancelado')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Cancelado</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">Não Compareceu</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        
                        @elseif($type == 'finance')
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipo</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Categoria</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Descrição</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Forma de Pagamento</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Valor (R$)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-200 dark:divide-gray-800">
                                @php $totalReceita = 0; $totalDespesa = 0; @endphp
                                @foreach($data as $row)
                                    @php
                                        if($row->tipo == 'entrada') $totalReceita += $row->valor;
                                        else $totalDespesa += $row->valor;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($row->data)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($row->tipo == 'entrada')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                    <i class="fa-solid fa-arrow-up mr-1"></i> Receita
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                    <i class="fa-solid fa-arrow-down mr-1"></i> Despesa
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $row->categoria }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $row->descricao }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $row->forma_pagamento ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right {{ $row->tipo == 'entrada' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                            R$ {{ number_format($row->valor, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 dark:bg-gray-900 border-t-2 border-gray-200 dark:border-gray-700">
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-right text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                                        Balanço do Período:
                                    </td>
                                    <td class="px-6 py-4 text-right text-lg font-black {{ ($totalReceita - $totalDespesa) >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        R$ {{ number_format($totalReceita - $totalDespesa, 2, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        
                        @elseif($type == 'services')
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Serviço</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Qtd Vendida</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Faturamento Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach($data as $index => $row)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-electric-blue dark:text-blue-400">{{ $row['nome'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium text-gray-900 dark:text-white">{{ $row['qtd'] }}x</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-green-600 dark:text-green-400">
                                        R$ {{ number_format($row['faturamento'], 2, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        @elseif($type == 'barbers')
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Barbeiro</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Atendimentos Concluídos</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Faturamento Gerado</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach($data as $index => $row)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-electric-blue dark:text-blue-400 flex items-center">
                                        <i class="fa-solid fa-user-tie mr-2 text-gray-400"></i> {{ $row['nome'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium text-gray-900 dark:text-white">
                                        {{ $row['qtd'] }} atendimentos
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-green-600 dark:text-green-400">
                                        R$ {{ number_format($row['faturamento'], 2, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
