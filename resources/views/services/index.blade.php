@extends('layouts.app') 
@section('title', 'Serviços') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-list text-electric-blue mr-3"></i> Catálogo de Serviços
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gerencie os serviços oferecidos e seus valores.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('services.create') }}" class="inline-flex items-center px-4 py-2 bg-electric-blue border border-transparent rounded-xl shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-all hover-lift">
                <i class="fa-solid fa-plus mr-2"></i> Novo Serviço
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
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800" id="servicesTable">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Serviço</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Duração</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Valor</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-card divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($services as $service)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $service->nome }}</div>
                            @if($service->descricao)
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate max-w-xs">{{ \Illuminate\Support\Str::limit($service->descricao, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-gray-300 flex items-center">
                                <i class="fa-regular fa-clock text-gray-400 mr-2"></i> {{ $service->duracao }} min
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-extrabold text-green-600 dark:text-green-400">
                                R$ {{ number_format($service->valor, 2, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($service->ativo)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-electric-blue dark:bg-blue-900/30 dark:text-blue-400">
                                    <span class="w-2 h-2 mr-1.5 bg-electric-blue rounded-full"></span>
                                    Ativo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                    <span class="w-2 h-2 mr-1.5 bg-gray-400 rounded-full"></span>
                                    Inativo
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end space-x-2">
                                <a href="{{ route('services.edit', $service->id) }}" class="text-electric-blue hover:text-blue-800 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Editar
                                </a>
                                <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="inline-block form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete text-red-500 hover:text-red-700 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && $.fn.DataTable) {
        $('#servicesTable').DataTable({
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

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Excluir serviço?',
                    text:"Esta ação não pode ser desfeita!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', // Tailwind red-500
                    cancelButtonColor: '#6b7280', // Tailwind gray-500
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
                if (confirm('Tem certeza que deseja excluir?')) {
                    form.submit();
                }
            }
        });
    });
});
</script>
@endsection
