@extends('layouts.app') 
@section('title', 'Barbeiros') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-scissors text-electric-blue mr-3"></i> Barbeiros
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gerencie a equipe e suas disponibilidades.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('barbers.create') }}" class="inline-flex items-center px-4 py-2 bg-electric-blue border border-transparent rounded-xl shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-all hover-lift">
                <i class="fa-solid fa-plus mr-2"></i> Novo Barbeiro
            </a>
        </div>
    </div>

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
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800" id="barbersTable">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Profissional</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Contato</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status Atual</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Acesso Web</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($barbers as $barber)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden border-2 border-white dark:border-gray-800 shadow-sm">
                                    @if($barber->foto)
                                        <img src="{{ asset($barber->foto) }}" alt="{{ $barber->nome }}" class="h-12 w-12 object-cover">
                                    @else
                                        <div class="h-12 w-12 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-lg font-bold text-gray-500 dark:text-gray-400">
                                            {{ substr($barber->nome, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $barber->nome }}</div>
                                    <div class="text-xs text-electric-blue">Ver Perfil</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-gray-300 mb-1 flex items-center">
                                <i class="fa-solid fa-envelope text-gray-400 w-4 mr-1"></i> {{ $barber->email }}
                            </div>
                            @if($barber->telefone)
                            <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                                <i class="fa-solid fa-phone text-gray-400 w-4 mr-1"></i> {{ $barber->telefone }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($barber->status == 'livre')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800/30">
                                    <span class="w-2 h-2 mr-1.5 bg-green-500 rounded-full"></span>
                                    Livre
                                </span>
                            @elseif($barber->status == 'ocupado')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800/30">
                                    <span class="w-2 h-2 mr-1.5 bg-red-500 rounded-full"></span>
                                    Ocupado
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800/30">
                                    <span class="w-2 h-2 mr-1.5 bg-yellow-500 rounded-full"></span>
                                    Ausente
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($barber->ativo)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-electric-blue dark:bg-blue-900/30 dark:text-blue-400">
                                    Ativo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                    Inativo
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end space-x-2">
                                <a href="{{ route('barbers.edit', $barber->id) }}" class="text-electric-blue hover:text-blue-800 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Editar
                                </a>
                                <form action="{{ route('barbers.destroy', $barber->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir este barbeiro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center">
                                        <i class="fa-solid fa-trash mr-1"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Estilos baseados no DataTables para o Tailwind, se utilizado. No entanto, por performance, o design já foi adaptado p/ listas normais. -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && $.fn.DataTable) {
        $('#barbersTable').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' },
            ordering: true,
            info: false,
            dom: '<"flex justify-between items-center p-4 border-b border-gray-100 dark:border-gray-800"f>t<"flex justify-between items-center p-4 border-t border-gray-100 dark:border-gray-800"p>',
            classes: {
                sWrapper: "dataTables_wrapper dt-tailwindcss",
                sFilterInput: "border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800 px-3 py-2 text-sm ml-2 outline-none focus:ring-2 focus:ring-electric-blue",
                sPaging: "flex justify-end items-center space-x-1"
            }
        });
    }
});
</script>
@endsection
