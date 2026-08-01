<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Horário - {{ $settings['company_name'] ?? config('app.name', 'TH Barbearia') }}</title> 
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    <!-- FontAwesome --> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-dark-bg text-gray-900 dark:text-gray-100 font-sans antialiased transition-colors duration-300 min-h-screen flex flex-col" x-data="{
    step: 1,
    cliente_nome: '{{ old('cliente_nome') }}',
    cliente_whatsapp: '{{ old('cliente_whatsapp') }}',
    service_id: '{{ old('service_id') }}',
    barber_id: '{{ $isSingleProfessional ? $singleBarber->id : old('barber_id') }}',
    data: '{{ old('data', date('Y-m-d')) }}',
    hora: '{{ old('hora') }}',
    isSingleProfessional: {{ $isSingleProfessional ? 'true' : 'false' }},
    nextStep() {
        if(this.step === 1 && (!this.cliente_nome || !this.cliente_whatsapp)) return;
        if(this.step === 2 && !this.service_id) return;
        if(this.step === 3 && !this.barber_id && !this.isSingleProfessional) return;
        this.step++;
    },
    prevStep() {
        this.step--;
    },
    toggleTheme() {
        if(document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.theme = 'light';
        } else {
            document.documentElement.classList.add('dark');
            localStorage.theme = 'dark';
        }
    },
    async fetchHorarios() {
        if (!this.data || !this.barber_id) return;
        try {
            let res = await fetch(`{{ route('api.available-times') }}?date=${this.data}&barber_id=${this.barber_id}`);
            let times = await res.json();
            
            let select = document.getElementById('hora_select');
            select.innerHTML = '';
            let defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.disabled = true;
            defaultOpt.selected = true;
            defaultOpt.textContent = 'Escolha um horário';
            select.appendChild(defaultOpt);
            
            times.forEach(t => {
                let opt = document.createElement('option');
                opt.value = t;
                opt.textContent = t;
                select.appendChild(opt);
            });
        } catch(e) {
            console.error(e);
        }
    }
}" x-init="$watch('data', () => fetchHorarios()); $watch('barber_id', () => fetchHorarios()); if(isSingleProfessional) { fetchHorarios(); }">

    <!-- Header / Hero -->
    <header class="bg-electric-blue text-white py-12 relative overflow-hidden shadow-lg border-b-4 border-blue-900">
        <!-- Abstract shape -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-white opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-black opacity-20 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="container mx-auto px-4 text-center relative z-10 flex flex-col items-center">
            <button @click="toggleTheme()" class="absolute top-0 right-4 p-2 bg-glass rounded-full hover-lift">
                <i class="fa-solid fa-moon dark:hidden"></i>
                <i class="fa-solid fa-sun hidden dark:block text-yellow-300"></i>
            </button>

            @if(isset($settings['company_logo']) && $settings['company_logo'])
                <img src="{{ asset($settings['company_logo']) }}" alt="Logo" class="w-24 h-24 object-cover rounded-full shadow-lg border-4 border-white dark:border-gray-800 mb-4">
            @else
                <div class="w-24 h-24 bg-white dark:bg-dark-card rounded-full flex items-center justify-center text-electric-blue text-4xl mb-4 shadow-lg hover-lift">
                    <i class="fa-solid fa-scissors"></i>
                </div>
            @endif
            
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $settings['company_name'] ?? 'TH Barbearia' }}</h1>
            <p class="text-blue-100 mt-2 font-light">A melhor experiência para o seu estilo.</p>
        </div>
    </header>

    <main class="container mx-auto px-4 flex-grow -mt-8 relative z-20 pb-20 md:pb-8">
        
        @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded-xl shadow-lg mb-6 flex items-center justify-between animate-bounce">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check text-2xl mr-3"></i>
                <div>
                    <h4 class="font-bold text-lg">Sucesso!</h4>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-white hover:text-green-200">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Coluna Principal (Agendamento) -->
            <div class="lg:col-span-8">
                <div class="bg-white dark:bg-dark-card rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-800">
                    <!-- Progress Bar -->
                    <div class="flex border-b border-gray-200 dark:border-gray-700">
                        <div class="flex-1 py-3 text-center text-xs font-bold uppercase tracking-wider transition-colors duration-300" :class="step >= 1 ? 'bg-electric-blue text-white' : 'text-gray-400 dark:text-gray-500'">1. Dados</div>
                        <div class="flex-1 py-3 text-center text-xs font-bold uppercase tracking-wider transition-colors duration-300" :class="step >= 2 ? 'bg-electric-blue text-white' : 'text-gray-400 dark:text-gray-500'">2. Serviço</div>
                        <div x-show="!isSingleProfessional" class="flex-1 py-3 text-center text-xs font-bold uppercase tracking-wider transition-colors duration-300" :class="step >= 3 ? 'bg-electric-blue text-white' : 'text-gray-400 dark:text-gray-500'">3. Profissional</div>
                        <div class="flex-1 py-3 text-center text-xs font-bold uppercase tracking-wider transition-colors duration-300" :class="step >= 4 ? 'bg-electric-blue text-white' : 'text-gray-400 dark:text-gray-500'">Final</div>
                    </div>

                    <form action="{{ route('public.booking.store') }}" method="POST" class="p-6 md:p-8" id="bookingForm">
                        @csrf
                        
                        <!-- Passo 1: Dados do Cliente -->
                        <div x-show="step === 1" x-transition.opacity>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                                <span class="bg-electric-blue text-white w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 shadow-lg">1</span>
                                Como podemos te chamar?
                            </h2>
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Seu Nome Completo <span class="text-red-500">*</span></label>
                                    <input type="text" name="cliente_nome" x-model="cliente_nome" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-electric-blue focus:border-transparent transition-all" placeholder="Ex: João da Silva">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Seu melhor WhatsApp <span class="text-red-500">*</span></label>
                                    <input type="tel" name="cliente_whatsapp" x-model="cliente_whatsapp" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-electric-blue focus:border-transparent transition-all" placeholder="(DD) 90000-0000">
                                </div>
                            </div>
                            
                            <div class="mt-8 flex justify-end">
                                <button type="button" @click="nextStep()" :disabled="!cliente_nome || !cliente_whatsapp" class="bg-electric-blue hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Próximo <i class="fa-solid fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Passo 2: Escolha de Serviço -->
                        <div x-show="step === 2" x-transition.opacity style="display: none;">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                                <span class="bg-electric-blue text-white w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 shadow-lg">2</span>
                                O que vamos fazer hoje?
                            </h2>
                            
                            <input type="hidden" name="service_id" :value="service_id">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($services as $service)
                                <div @click="service_id = '{{ $service->id }}'" 
                                     class="cursor-pointer border-2 rounded-xl p-4 transition-all duration-200 hover-lift flex flex-col"
                                     :class="service_id == '{{ $service->id }}' ? 'border-electric-blue bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-dark-bg'">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg dark:text-white">{{ $service->nome }}</h3>
                                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                             :class="service_id == '{{ $service->id }}' ? 'border-electric-blue bg-electric-blue text-white' : 'border-gray-300'">
                                            <i class="fa-solid fa-check text-xs" x-show="service_id == '{{ $service->id }}'"></i>
                                        </div>
                                    </div>
                                    <p class="text-electric-blue font-extrabold text-xl mt-auto">R$ {{ number_format($service->valor, 2, ',', '.') }}</p>
                                    <p class="text-sm text-gray-500 mt-1"><i class="fa-regular fa-clock"></i> {{ $service->duracao }} min</p>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-8 flex justify-between">
                                <button type="button" @click="prevStep()" class="text-gray-500 hover:text-gray-800 dark:hover:text-white font-bold py-3 px-6">
                                    <i class="fa-solid fa-arrow-left mr-2"></i> Voltar
                                </button>
                                <button type="button" @click="nextStep()" :disabled="!service_id" class="bg-electric-blue hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Próximo <i class="fa-solid fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Passo 3: Profissional -->
                        <div x-show="step === 3 && !isSingleProfessional" x-transition.opacity style="display: none;">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                                <span class="bg-electric-blue text-white w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 shadow-lg">3</span>
                                Quem vai te atender?
                            </h2>
                            
                            <input type="hidden" name="barber_id" :value="barber_id">
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($barbers as $barber)
                                <div @click="barber_id = '{{ $barber->id }}'" 
                                     class="cursor-pointer border-2 rounded-xl p-4 text-center transition-all duration-200 hover-lift"
                                     :class="barber_id == '{{ $barber->id }}' ? 'border-electric-blue bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-dark-bg'">
                                    @if($barber->foto)
                                        <img src="{{ asset($barber->foto) }}" class="w-16 h-16 rounded-full mx-auto object-cover mb-3 border-2 border-white shadow">
                                    @else
                                        <div class="w-16 h-16 rounded-full mx-auto bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-2xl text-gray-500 mb-3 border-2 border-white shadow">
                                            <i class="fa-solid fa-user-tie"></i>
                                        </div>
                                    @endif
                                    <h3 class="font-bold text-gray-800 dark:text-white">{{ $barber->nome }}</h3>
                                    
                                    <div class="mt-2 text-electric-blue" x-show="barber_id == '{{ $barber->id }}'">
                                        <i class="fa-solid fa-circle-check"></i> Selecionado
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-8 flex justify-between">
                                <button type="button" @click="prevStep()" class="text-gray-500 hover:text-gray-800 dark:hover:text-white font-bold py-3 px-6">
                                    <i class="fa-solid fa-arrow-left mr-2"></i> Voltar
                                </button>
                                <button type="button" @click="nextStep()" :disabled="!barber_id" class="bg-electric-blue hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Próximo <i class="fa-solid fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Passo Final: Data e Hora -->
                        <div x-show="step === 4 || (step === 3 && isSingleProfessional)" x-transition.opacity style="display: none;">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                                <span class="bg-electric-blue text-white w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 shadow-lg"><i class="fa-regular fa-calendar-check"></i></span>
                                Escolha Data e Horário
                            </h2>

                            @if($isSingleProfessional && $singleBarber)
                                <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-electric-blue text-white flex items-center justify-center mr-4">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Profissional selecionado</p>
                                        <p class="font-bold text-lg dark:text-white">{{ $singleBarber->nome }}</p>
                                    </div>
                                    <input type="hidden" name="barber_id" :value="barber_id">
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div>
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Data <span class="text-red-500">*</span></label>
                                    <input type="date" name="data" x-model="data" min="{{ date('Y-m-d') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-electric-blue focus:border-transparent transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Horário Disponível <span class="text-red-500">*</span></label>
                                    <select name="hora" id="hora_select" x-model="hora" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-electric-blue focus:border-transparent transition-all" required>
                                        <option value="" disabled selected>Escolha uma data primeiro</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Simple bot check or just submit -->
                            <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800 mb-6 flex items-start">
                                <i class="fa-solid fa-circle-info text-electric-blue mt-1 mr-3"></i>
                                <p class="text-sm text-gray-700 dark:text-gray-300">Ao confirmar, o horário será reservado exclusivamente para você. Chegue com 5 minutos de antecedência.</p>
                            </div>

                            <div class="flex justify-between items-center">
                                <button type="button" @click="prevStep()" class="text-gray-500 hover:text-gray-800 dark:hover:text-white font-bold py-3 px-6">
                                    <i class="fa-solid fa-arrow-left mr-2"></i> Voltar
                                </button>
                                
                                <button type="submit" :disabled="!data || !hora" class="bg-electric-blue hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed text-lg w-full md:w-auto">
                                    Confirmar Agendamento <i class="fa-solid fa-check ml-2"></i>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Coluna Sidebar (Fila Ao Vivo e Resumo) -->
            <div class="lg:col-span-4 hidden md:block">
                <!-- TV / Queue Panel -->
                <div class="bg-dark-bg rounded-2xl shadow-xl overflow-hidden border border-gray-800 sticky top-4">
                    <div class="bg-gray-900 p-4 border-b border-gray-800 flex justify-between items-center">
                        <h3 class="text-white font-bold"><i class="fa-solid fa-tv text-electric-blue mr-2"></i> Fila Ao Vivo</h3>
                        <span class="bg-green-500/20 text-green-400 text-xs font-bold px-2 py-1 rounded-full border border-green-500/30">
                            {{ $proximosAtendimentos->count() }} aguardando
                        </span>
                    </div>
                    
                    <div class="p-4 max-h-[400px] overflow-y-auto">
                        @if($proximosAtendimentos->isEmpty())
                            <div class="text-center py-8 text-gray-500">
                                <i class="fa-solid fa-mug-hot text-4xl mb-3 opacity-30"></i>
                                <p>Ninguém na fila ainda.</p>
                                <p class="text-sm">Seja o primeiro a agendar!</p>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($proximosAtendimentos as $apt)
                                <div class="bg-gray-800 rounded-xl p-3 flex items-center border border-gray-700">
                                    <div class="bg-electric-blue text-white font-bold px-3 py-1.5 rounded-lg mr-3 shadow-inner">
                                        {{ \Carbon\Carbon::parse($apt->hora)->format('H:i') }}
                                    </div>
                                    <div>
                                        <h4 class="text-gray-200 font-bold leading-tight">{{ explode(' ', $apt->cliente_nome)[0] }} <span class="text-gray-500 font-normal">...</span></h4>
                                        <p class="text-xs text-electric-blue mt-0.5"><i class="fa-solid fa-star mr-1"></i> {{ $apt->service->nome ?? 'Serviço' }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="py-8 text-center text-sm text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-800 mt-auto bg-white/50 dark:bg-dark-card/50 backdrop-blur-sm">
        <div class="container mx-auto px-4 space-y-2">
            <p class="font-semibold text-gray-700 dark:text-gray-300">
                BarberFlow &copy; 2026 &bull; Desenvolvido por Rafael Maciel
            </p>
            <div>
                <a href="{{ route('login') }}" class="inline-flex items-center text-xs font-semibold text-electric-blue hover:underline">
                    <i class="fa-solid fa-lock mr-1.5"></i> Acesso Restrito (Login / Dashboard)
                </a>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Bottom Navigation for SaaS Feel -->
    <nav class="md:hidden fixed bottom-0 w-full bg-white dark:bg-dark-card border-t border-gray-200 dark:border-gray-800 z-50 pb-safe">
        <div class="flex justify-around items-center h-16 px-4">
            <a href="#" class="flex flex-col items-center text-electric-blue">
                <i class="fa-solid fa-calendar-plus text-xl mb-1"></i>
                <span class="text-[10px] font-bold">Agendar</span>
            </a>
            <a href="{{ route('queue.index') }}" class="flex flex-col items-center text-gray-500 dark:text-gray-400 hover:text-electric-blue transition-colors">
                <i class="fa-solid fa-tv text-xl mb-1"></i>
                <span class="text-[10px] font-bold">Painel TV</span>
            </a>
            <a href="{{ route('login') }}" class="flex flex-col items-center text-gray-500 dark:text-gray-400 hover:text-electric-blue transition-colors">
                <i class="fa-solid fa-user-shield text-xl mb-1"></i>
                <span class="text-[10px] font-bold">Restrito</span>
            </a>
        </div>
    </nav>
    
    <!-- Padding extra for mobile nav -->
    <div class="h-16 md:hidden"></div>

</body>
</html>
