@extends('layouts.app') 
@section('title', 'Dashboard') 
@section('content')

<div class="space-y-6 flex flex-col">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center order-1">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-chart-line text-electric-blue mr-3"></i> Visão Geral
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Bem-vindo de volta! Aqui está o resumo da sua barbearia hoje.</p>
        </div>
        
        <div class="mt-4 md:mt-0">
            <a href="{{ route('appointments.index') }}" class="inline-flex items-center px-4 py-2 bg-electric-blue border border-transparent rounded-xl shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-all hover-lift">
                <i class="fa-solid fa-plus mr-2"></i> Novo Agendamento
            </a>
        </div>
    </div>

    <!-- Stats Grid (Receitas e Indicadores) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 order-3 md:order-2">
        <!-- Agendamentos Hoje -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Agendamentos (Hoje)</h3>
                <div class="w-10 h-10 rounded-full bg-blue-50 dark:bg-blue-900/20 text-electric-blue flex items-center justify-center">
                    <i class="fa-solid fa-calendar-day text-lg"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totalAgendamentosHoje }}</p>
            </div>
            <p class="mt-2 flex items-center text-sm">
                <span class="text-green-500 flex items-center font-medium">
                    <i class="fa-solid fa-check mr-1"></i> {{ $agendamentosConcluidos }}
                </span>
                <span class="ml-2 text-gray-500 dark:text-gray-400">concluídos</span>
            </p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-electric-blue"></div>
        </div>

        <!-- Receita Mensal -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Receita (Mês)</h3>
                <div class="w-10 h-10 rounded-full bg-green-50 dark:bg-green-900/20 text-green-500 flex items-center justify-center">
                    <i class="fa-solid fa-arrow-trend-up text-lg"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white">R$ {{ number_format($receitaMensal, 2, ',', '.') }}</p>
            </div>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Entradas brutas no mês atual</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-green-500"></div>
        </div>

        <!-- Despesa Mensal -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Despesas (Mês)</h3>
                <div class="w-10 h-10 rounded-full bg-red-50 dark:bg-red-900/20 text-red-500 flex items-center justify-center">
                    <i class="fa-solid fa-arrow-trend-down text-lg"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white">R$ {{ number_format($despesaMensal, 2, ',', '.') }}</p>
            </div>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Saídas e custos no mês atual</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-red-500"></div>
        </div>

        <!-- Lucro Líquido -->
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Lucro Líquido (Mês)</h3>
                <div class="w-10 h-10 rounded-full bg-purple-50 dark:bg-purple-900/20 text-purple-500 flex items-center justify-center">
                    <i class="fa-solid fa-sack-dollar text-lg"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <p class="text-3xl font-extrabold {{ $lucroMensal < 0 ? 'text-red-500' : 'text-purple-600 dark:text-purple-400' }}">R$ {{ number_format($lucroMensal, 2, ',', '.') }}</p>
            </div>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Receitas - Despesas</p>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-purple-500"></div>
        </div>
    </div>

    <!-- Live Queue Section (Fila de Atendimento) -->
    <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden order-2 md:order-3">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-people-arrows text-electric-blue mr-2"></i> Fila de Atendimento (Hoje)
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-electric-blue dark:bg-blue-900/30 dark:text-blue-400">
                {{ $filaAtendimentos->count() }} aguardando
            </span>
        </div>
        
        <div class="p-0 overflow-x-auto">
            @if($filaAtendimentos->isEmpty())
                <div class="text-center py-12">
                    <i class="fa-solid fa-mug-hot text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400 text-lg">Nenhum cliente na fila de espera para hoje.</p>
                </div>
            @else
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cliente</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Serviço</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Horário</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Profissional</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($filaAtendimentos as $apt)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-electric-blue font-bold text-lg">
                                            {{ substr($apt->cliente_nome, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $apt->cliente_nome }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $apt->cliente_whatsapp }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white font-medium">{{ $apt->service->nome }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-bold rounded-lg bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                                        {{ \Carbon\Carbon::parse($apt->hora)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @php
                                        $nomeBarbeiro = $apt->barber->nome ?? 'nossa equipe';
                                        $nomeServico = $apt->service->nome ?? 'o servico';
                                        $msg = "Olá, {$apt->cliente_nome}! Seu agendamento está confirmado para o dia " . \Carbon\Carbon::parse($apt->data)->format('d/m/Y') . " às " . substr($apt->hora, 0, 5) . " na BarberFlow. Barbeiro: {$nomeBarbeiro} | Serviço: {$nomeServico}.";
                                        $num = preg_replace('/[^0-9]/', '', (string)$apt->cliente_whatsapp);
                                        if(strlen($num) <= 11 && strlen($num) >= 10) {
                                            $num = '55' . $num;
                                        }
                                        $waLink = "https://wa.me/{$num}?text=" . urlencode($msg);
                                    @endphp
                                    <a href="{{ $waLink }}" target="_blank" class="text-green-500 hover:text-green-600 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/40 p-2 rounded-full inline-flex items-center justify-center transition-colors" title="Confirmar pelo WhatsApp">
                                        <i class="fa-brands fa-whatsapp text-lg"></i>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <select class="status-select block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 focus:outline-none focus:ring-electric-blue focus:border-electric-blue sm:text-sm rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white font-medium" data-id="{{ $apt->id }}" data-barber-id="{{ $apt->barber_id }}">
                                        <option value="agendado" {{ $apt->status == 'agendado' ? 'selected' : '' }}>Agendado</option>
                                        <option value="em_atendimento" {{ $apt->status == 'em_atendimento' ? 'selected' : '' }}>Em Atendimento</option>
                                        <option value="concluido" {{ $apt->status == 'concluido' ? 'selected' : '' }}>Concluído</option>
                                        <option value="cancelado" {{ $apt->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                        <option value="remarcado" {{ $apt->status == 'remarcado' ? 'selected' : '' }}>Remarcado</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                                        <i class="fa-solid fa-scissors mr-1.5 text-gray-400"></i>
                                        {{ explode(' ', trim($apt->barber->nome))[0] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Bottom Section: Latest & Sidebar widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 order-4">
        <!-- Últimos Agendamentos -->
        <div class="lg:col-span-2 bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-electric-blue mr-2"></i> Últimos Agendamentos
                </h3>
                <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-electric-blue hover:text-blue-700 bg-blue-50 dark:bg-blue-900/20 px-3 py-1.5 rounded-lg transition-colors">
                    Ver Todos
                </a>
            </div>
            
            <div class="p-0 overflow-x-auto">
                @if($recentAppointments->isEmpty())
                    <div class="text-center py-10">
                        <i class="fa-regular fa-calendar-xmark text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400">Nenhum agendamento registrado ainda.</p>
                    </div>
                @else
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-white dark:bg-dark-card">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cliente</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Serviço/Profissional</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data/Hora</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($recentAppointments as $apt)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $apt->cliente_nome }}
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        <div class="font-medium text-gray-900 dark:text-gray-300">{{ $apt->service->nome }}</div>
                                        <div class="text-xs">{{ $apt->barber->nome }}</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        <div class="font-medium">{{ \Carbon\Carbon::parse($apt->data)->format('d/m/Y') }}</div>
                                        <div class="text-xs">{{ \Carbon\Carbon::parse($apt->hora)->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        @if($apt->status == 'agendado')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-electric-blue dark:bg-blue-900/30 dark:text-blue-400">
                                                <i class="fa-solid fa-calendar-check mr-1"></i> Agendado
                                            </span>
                                        @elseif($apt->status == 'concluido')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                <i class="fa-solid fa-check-double mr-1"></i> Concluído
                                            </span>
                                        @elseif($apt->status == 'cancelado')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                <i class="fa-solid fa-xmark mr-1"></i> Cancelado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                                {{ ucfirst($apt->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="space-y-6">
            <!-- Equipe Widget -->
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-sm border border-transparent p-6 text-white relative overflow-hidden">
                <!-- Decorative elements -->
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-black opacity-10 rounded-full blur-xl"></div>
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <i class="fa-solid fa-users text-5xl text-blue-200 mb-4 drop-shadow-md"></i>
                    <h1 class="text-5xl font-extrabold mb-1 drop-shadow-md">{{ $totalBarbeirosAtivos }}</h1>
                    <h4 class="text-lg font-medium text-blue-100 mb-2">Profissionais Ativos</h4>
                    <p class="text-sm text-blue-200/80 mb-6 px-4">Sua equipe configurada e pronta para os atendimentos.</p>
                    
                    <a href="{{ route('barbers.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/30 rounded-xl shadow-sm text-sm font-bold text-white transition-all hover-lift">
                        Gerenciar Equipe
                    </a>
                </div>
            </div>

            <!-- TV Recepção Widget -->
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                    <i class="fa-brands fa-youtube text-red-500 mr-2"></i> TV da Recepção
                </h3>
                
                <form action="{{ route('dashboard.youtube') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Link do Vídeo (YouTube)</label>
                        <div class="flex rounded-xl shadow-sm">
                            <input type="url" name="youtube_link" class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-l-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white sm:text-sm focus:ring-electric-blue focus:border-electric-blue transition-colors" placeholder="https://youtube.com/watch?v=..." value="{{ $youtubeLink }}">
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-r-xl bg-electric-blue text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-colors">
                                Salvar
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Cole o link para exibir na tela de chamadas ao vivo.</p>
                    </div>
                </form>
                
                <a href="{{ route('queue.index') }}" target="_blank" class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 dark:border-gray-700 shadow-sm text-sm font-bold rounded-xl text-gray-700 dark:text-gray-200 bg-white dark:bg-dark-card hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none transition-colors hover-lift mt-2">
                    <i class="fa-solid fa-tv mr-2"></i> Abrir Tela da TV
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}"></script>
@endsection
