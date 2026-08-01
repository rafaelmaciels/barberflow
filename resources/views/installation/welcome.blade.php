@extends('installation.layout') @section('step_title', 'Passo 1: Bem-vindo') @section('content')
<div class="text-center mb-4">
    <h4 class="font-bold text-xl text-gray-800">Bem-vindo ao BarberFlow SaaS!</h4>
    <p class="text-gray-600 mt-2 text-sm">Verificando requisitos do servidor antes de iniciar.</p>
</div>

<div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6 text-left">
    <h5 class="font-semibold text-gray-700 mb-3 border-b pb-2">Requisitos do Sistema:</h5>
    <ul class="text-sm text-gray-600 space-y-2">
        <li class="flex items-center">
            @if($requirements['php']) <span class="text-green-500 mr-2">✅</span> @else <span class="text-red-500 mr-2">❌</span> @endif
            PHP >= 8.2.0
        </li>
        <li class="flex items-center">
            @if($requirements['pdo_mysql']) <span class="text-green-500 mr-2">✅</span> @else <span class="text-red-500 mr-2">❌</span> @endif
            Extensão PDO MySQL
        </li>
        <li class="flex items-center">
            @if($requirements['bcmath'] && $requirements['ctype'] && $requirements['fileinfo'] && $requirements['json'] && $requirements['mbstring'] && $requirements['openssl'] && $requirements['tokenizer'] && $requirements['xml']) 
                <span class="text-green-500 mr-2">✅</span> 
            @else 
                <span class="text-red-500 mr-2">❌</span> 
            @endif
            Extensões do Laravel (BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, Tokenizer, XML)
        </li>
        <li class="flex items-center">
            @if($requirements['storage_writable'] && $requirements['bootstrap_cache_writable']) 
                <span class="text-green-500 mr-2">✅</span> 
            @else 
                <span class="text-red-500 mr-2">❌</span> 
            @endif
            Permissões de Escrita (storage, bootstrap/cache)
        </li>
    </ul>
</div>

<div class="text-center">
    @if($allPass)
        <p class="text-sm text-gray-500 mb-4">Seu servidor atende a todos os requisitos. Você pode continuar com a instalação.</p>
        <a href="{{ route('installation.database') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition-colors inline-block text-center">
            Iniciar Instalação
        </a>
    @else
        <p class="text-sm text-red-500 mb-4 font-semibold">Por favor, resolva os problemas acima antes de continuar.</p>
        <button disabled class="w-full bg-gray-400 text-white font-bold py-3 px-4 rounded cursor-not-allowed">
            Iniciar Instalação
        </button>
    @endif
</div>

