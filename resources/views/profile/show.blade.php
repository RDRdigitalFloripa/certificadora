@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<div class="space-y-6">
    <!-- Header do Perfil -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center space-x-4">
            <div class="w-20 h-20 bg-primary-100 dark:bg-primary-900/20 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-primary-600 dark:text-primary-400 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</h1>
                <p class="text-gray-600 dark:text-gray-400">Administrador do Sistema</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    <i class="fas fa-id-card mr-2"></i>
                    CPF: {{ App\Helpers\CpfHelper::format(Auth::user()->cpf) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Informações Pessoais -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informações Pessoais</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nome Completo</label>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <p class="text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">CPF</label>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <p class="text-gray-900 dark:text-white font-mono">{{ App\Helpers\CpfHelper::format(Auth::user()->cpf) }}</p>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">E-mail</label>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <p class="text-gray-900 dark:text-white">{{ Auth::user()->email }}</p>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Data de Cadastro</label>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <p class="text-gray-900 dark:text-white">{{ Auth::user()->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ações</h2>
        
        <div class="flex flex-wrap gap-4">
            <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Editar Perfil
            </button>
            
            <button class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors">
                <i class="fas fa-key mr-2"></i>
                Alterar Senha
            </button>
            
            <button class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                <i class="fas fa-download mr-2"></i>
                Baixar Dados
            </button>
        </div>
    </div>

    <!-- Informações de Segurança -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informações de Segurança</h2>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-shield-alt text-green-600 dark:text-green-400"></i>
                    <div>
                        <p class="text-sm font-medium text-green-800 dark:text-green-200">Conta Verificada</p>
                        <p class="text-xs text-green-600 dark:text-green-400">Sua conta está ativa e verificada</p>
                    </div>
                </div>
                <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-clock text-blue-600 dark:text-blue-400"></i>
                    <div>
                        <p class="text-sm font-medium text-blue-800 dark:text-blue-200">Último Acesso</p>
                        <p class="text-xs text-blue-600 dark:text-blue-400">Hoje às {{ now()->format('H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Exemplo de como o CPF é exibido vs como deve ser digitado -->
<div class="mt-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
    <div class="flex items-start space-x-3">
        <i class="fas fa-info-circle text-yellow-600 dark:text-yellow-400 mt-0.5"></i>
        <div>
            <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200 mb-2">Informação sobre CPF</h3>
            <div class="text-xs text-yellow-700 dark:text-yellow-300 space-y-1">
                <p><strong>CPF exibido no perfil:</strong> {{ App\Helpers\CpfHelper::format(Auth::user()->cpf) }}</p>
                <p><strong>CPF para digitar no login:</strong> {{ App\Helpers\CpfHelper::unformat(Auth::user()->cpf) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection