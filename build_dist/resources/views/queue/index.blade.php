<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Atendimento - {{ $settings['company_name'] ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            background-color: #0f172a; /* Slate 900 for modern dark mode TV */
            color: #f8fafc;
            overflow: hidden; 
        }
        
        .pulse-border {
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4);
            animation: pulse-border 2s infinite;
        }
        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .blinking {
            animation: blinker 1.5s linear infinite;
        }
        @keyframes blinker {
            50% { opacity: 0; }
        }

        /* Custom Scrollbar */
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="h-screen flex flex-col antialiased">

    <!-- Header -->
    <header class="bg-slate-900 border-b-4 border-electric-blue p-6 shadow-2xl flex justify-between items-center z-10">
        <div class="flex items-center space-x-4">
            @if(isset($settings['company_logo']) && $settings['company_logo'])
                <img src="{{ asset($settings['company_logo']) }}" alt="Logo" class="rounded-full w-20 h-20 object-cover border-2 border-slate-700 shadow-lg">
            @else
                <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center border-2 border-slate-700 shadow-lg text-electric-blue">
                    <i class="fa-solid fa-scissors text-4xl"></i>
                </div>
            @endif
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">{{ $settings['company_name'] ?? 'TH Barbearia' }}</h1>
                <p class="text-slate-400 font-light text-lg">Fila de Atendimento</p>
            </div>
        </div>
        <div class="text-5xl font-extrabold text-electric-blue drop-shadow-[0_0_15px_rgba(0,87,255,0.5)]" id="relogio">
            00:00:00
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex overflow-hidden p-6 gap-6">
        <!-- Coluna Esquerda: Vídeo -->
        <div class="w-7/12 flex flex-col">
            <div class="relative w-full rounded-2xl overflow-hidden bg-black shadow-2xl border border-slate-800 flex-1">
                @if(isset($settings['youtube_queue_video']) && !empty($settings['youtube_queue_video']))
                    <iframe src="{{ $settings['youtube_queue_video'] }}" class="absolute top-0 left-0 w-full h-full" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-600">
                        <i class="fa-solid fa-film text-7xl mb-4"></i>
                        <h3 class="text-2xl font-semibold">Vídeo não configurado</h3>
                    </div>
                @endif
            </div>
            
            <!-- Banner Rotativo de Informações -->
            <div class="mt-6 bg-slate-800/50 rounded-2xl p-4 border border-slate-700/50 shadow-inner flex items-center h-20" x-data="{
                messages: [
                    'Aproveite nosso Wi-Fi gratuito: BARBER_GUEST',
                    'Fidelidade: A cada 10 cortes, ganhe 1 grátis!',
                    'Já segue nosso Instagram? @thbarbearia'
                ],
                currentIdx: 0
            }" x-init="setInterval(() => { currentIdx = (currentIdx + 1) % messages.length }, 10000)">
                <i class="fa-solid fa-bullhorn text-electric-blue text-2xl mr-4"></i>
                <div class="relative w-full h-8 overflow-hidden flex items-center">
                    <template x-for="(msg, index) in messages" :key="index">
                        <div x-show="currentIdx === index"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 transform translate-y-4"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-300 absolute w-full"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-4"
                             class="text-xl font-medium text-slate-300 absolute w-full" x-text="msg">
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Coluna Direita: Fila -->
        <div class="w-5/12 flex flex-col bg-slate-800/30 rounded-2xl border border-slate-700/50 shadow-inner p-5 overflow-hidden">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center">
                <i class="fa-solid fa-list-ul text-electric-blue mr-3"></i> Chamadas
            </h3>
            
            <div id="queue-list-container" class="flex-1 flex flex-col overflow-hidden">
                <div class="flex-1 flex items-center justify-center text-slate-500">
                    <div class="text-center">
                        <i class="fa-solid fa-circle-notch fa-spin text-4xl mb-3 text-electric-blue"></i>
                        <p class="text-lg">Sincronizando fila...</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    // Relógio
    setInterval(function() {
        var data = new Date();
        var hora = data.getHours().toString().padStart(2, '0');
        var min = data.getMinutes().toString().padStart(2, '0');
        var seg = data.getSeconds().toString().padStart(2, '0');
        $('#relogio').text(hora + ':' + min + ':' + seg);
    }, 1000);

    // Carregar Fila
    function carregarFila() {
        $.ajax({
            url: '{{ route('queue.data') }}',
            method: 'GET',
            success: function(response) {
                renderizarFila(response.em_atendimento, response.proximos);
            },
            error: function() {
                console.error('Erro ao buscar dados da fila.');
            }
        });
    }

    function renderizarFila(emAtendimento, proximos) {
        var html = '';
        
        if (emAtendimento.length === 0 && proximos.length === 0) {
            html = `
            <div class="flex-1 flex items-center justify-center text-slate-500 h-full">
                <div class="text-center opacity-50">
                    <i class="fa-solid fa-mug-hot text-6xl mb-4"></i>
                    <p class="text-xl">A fila está vazia no momento.</p>
                </div>
            </div>`;
            $('#queue-list-container').html(html);
            return;
        }

        // Em Atendimento
        if (emAtendimento.length > 0) {
            html += '<div class="flex-shrink-0 space-y-4 mb-4">';
            
            emAtendimento.forEach(function(item) {
                html += `
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 border-l-4 border-green-500 rounded-xl p-5 shadow-lg pulse-border relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-3 opacity-10">
                        <i class="fa-solid fa-volume-high text-6xl text-green-500"></i>
                    </div>
                    
                    <div class="flex items-center mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-400 border border-green-500/30">
                            <i class="fa-solid fa-circle-play blinking mr-2"></i> Em Atendimento
                        </span>
                    </div>
                    
                    <h1 class="text-4xl font-extrabold text-white mb-2 leading-tight break-words">${item.cliente_nome}</h1>
                    <div class="text-electric-blue font-medium text-lg mb-4 flex items-center">
                        <i class="fa-solid fa-cut mr-2"></i>${item.service.nome}
                    </div>
                    
                    <div class="flex items-center pt-3 border-t border-slate-700">
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-slate-400 mr-3 border border-slate-600">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="text-[0.65rem] uppercase tracking-wider text-slate-400 font-bold">Profissional</div>
                            <div class="text-white font-bold">${item.barber.nome}</div>
                        </div>
                    </div>
                </div>`;
            });
            
            html += '</div>';
        }
        
        // Próximos (scroll)
        if (proximos.length > 0) {
            html += '<div class="flex-1 overflow-y-auto custom-scroll pr-2 space-y-3 pb-4">';
            
            var limite = proximos.slice(0, 10);
            limite.forEach(function(item, index) {
                var horaFormatada = item.hora.substring(0, 5);
                
                var isNext = (index === 0 && emAtendimento.length === 0);
                var borderColor = isNext ? 'border-yellow-500' : 'border-slate-600';
                var timeColor = isNext ? 'text-yellow-400' : 'text-slate-400';
                var iconNext = isNext ? '<i class="fa-solid fa-angles-right blinking mr-2 text-yellow-500"></i>' : '';
                
                html += `
                <div class="bg-slate-800/80 border-l-4 ${borderColor} rounded-xl p-4 flex justify-between items-center shadow-md">
                    <div class="flex-1 min-w-0 pr-4">
                        <h5 class="text-xl font-bold text-white mb-1 truncate flex items-center">${iconNext}${item.cliente_nome}</h5>
                        <div class="text-sm text-slate-400 truncate flex items-center">
                            <i class="fa-solid fa-cut w-4 text-center mr-1 text-slate-500"></i> ${item.service.nome}
                        </div>
                        <div class="text-xs text-slate-500 truncate flex items-center mt-0.5">
                            <i class="fa-solid fa-user-tie w-4 text-center mr-1"></i> ${item.barber.nome}
                        </div>
                    </div>
                    
                    <div class="pl-4 border-l border-slate-700 flex flex-col items-end justify-center min-w-[80px]">
                        <div class="text-[0.6rem] uppercase tracking-wider text-slate-500 font-bold mb-1">Horário</div>
                        <div class="text-2xl font-black ${timeColor}">${horaFormatada}</div>
                    </div>
                </div>`;
            });
            
            html += '</div>';
        }

        $('#queue-list-container').html(html);
    }

    carregarFila();
    setInterval(carregarFila, 10000);
});
</script>
</body>
</html>
