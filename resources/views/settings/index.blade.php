@extends('layouts.app')
@section('title', 'Configurações da Empresa')
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-gear text-electric-blue mr-3"></i> Configurações da Empresa
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gerencie informações e aparência do seu sistema.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
                @if(session('success'))
                    <div class="m-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl relative" role="alert" x-data="{ show: true }" x-show="show">
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif
                
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Seção Informações Principais -->
                    <div class="mb-8">
                        <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                            Informações Principais
                        </h5>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="company_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nome da Barbearia</label>
                                <input type="text" id="company_name" name="company_name" value="{{ $settings['company_name'] ?? 'TH Barbearia' }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" required>
                            </div>
                            
                            <div>
                                <label for="logo" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Logo da Empresa</label>
                                <div class="flex items-center space-x-6">
                                    <div class="flex-shrink-0">
                                        @if(isset($settings['company_logo']))
                                            <img src="{{ asset($settings['company_logo']) }}" alt="Logo Atual" class="h-16 w-16 object-cover rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                                        @else
                                            <div class="h-16 w-16 bg-gray-100 dark:bg-gray-800 rounded-xl border border-dashed border-gray-300 dark:border-gray-600 flex flex-col items-center justify-center text-gray-400">
                                                <i class="fa-solid fa-image text-xl mb-1"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-electric-blue hover:file:bg-blue-100 dark:file:bg-blue-900/20 dark:file:text-blue-400" type="file" id="logo" name="logo" accept="image/*">
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">Recomendado: 500x500px, PNG transparente.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Seção Dados Comerciais -->
                    <div class="mb-8">
                        <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                            Dados Comerciais
                        </h5>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="company_phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Telefone / WhatsApp</label>
                                <input type="text" id="company_phone" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            </div>
                            <div>
                                <label for="company_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">E-mail de Contato</label>
                                <input type="email" id="company_email" name="company_email" value="{{ $settings['company_email'] ?? '' }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">
                            </div>
                        </div>
                        
                        <div>
                            <label for="company_address" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Endereço Completo</label>
                            <textarea id="company_address" name="company_address" rows="3" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue">{{ $settings['company_address'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <!-- Seção Fila e TV -->
                    <div class="mb-8">
                        <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                            Integração Tela da TV
                        </h5>
                        
                        <div>
                            <label for="youtube_queue_video" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Vídeo de Fundo (YouTube Link)</label>
                            <input type="url" id="youtube_queue_video" name="youtube_queue_video" value="{{ $settings['youtube_queue_video'] ?? '' }}" class="block w-full rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-3 text-sm text-gray-900 dark:text-white focus:border-electric-blue focus:ring-electric-blue" placeholder="https://www.youtube.com/embed/XXXXX?autoplay=1&mute=1&loop=1">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Insira o link <b>embed</b> do YouTube para tocar na tela de recepção. Adicione <code>?autoplay=1&mute=1&loop=1&playlist=XXXXX</code> ao final da URL para tocar sozinho no mudo e repetir.</p>
                        </div>
                    </div>
                    
                    <div class="flex justify-end pt-4 border-t border-gray-100 dark:border-gray-800">
                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-electric-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-electric-blue transition-colors hover-lift">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Salvar Configurações
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="lg:col-span-1">
            <div class="bg-blue-50 dark:bg-blue-900/10 rounded-2xl border border-blue-100 dark:border-blue-900/30 p-6 shadow-sm">
                <div class="text-electric-blue text-4xl mb-4">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Dica de Segurança</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    As configurações feitas aqui refletem em todo o sistema (dashboard, agendamento público e painel da TV). Mantenha seus dados sempre atualizados para que seus clientes consigam contato fácil.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
