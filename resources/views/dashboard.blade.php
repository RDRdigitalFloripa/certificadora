@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                Bem-vindo ao Sistema da Faculdade Anasps
            </h2>
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white"></i>
                </div>
            </div>
        </div>
        
        <p class="text-gray-600 dark:text-gray-400 mb-6">
            Você está logado com sucesso no sistema. Bem-vindo, <strong class="text-gray-900 dark:text-white">{{ Auth::user()->name }}</strong>!
        </p>
        
        <!-- User Details Card -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-lg p-4 border-l-4 border-blue-500 dark:border-blue-400">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                <i class="fas fa-user-circle mr-2 text-blue-500 dark:text-blue-400"></i>
                Informações do Usuário
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-600 dark:text-blue-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Nome Completo</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-id-card text-green-600 dark:text-green-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">CPF</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->cpf }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope text-purple-600 dark:text-purple-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">E-mail</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 dark:text-yellow-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Último Acesso</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>
            Ações Rápidas
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('profile.show') }}" class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors group">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-edit text-white"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Editar Perfil</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Atualizar informações</p>
                </div>
            </a>
            
            <button class="flex items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition-colors group">
                <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-certificate text-white"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Certificados</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Ver certificados</p>
                </div>
            </button>
            
            <button class="flex items-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition-colors group">
                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Configurações</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Ajustar preferências</p>
                </div>
            </button>
        </div>
    </div>
</div>
@endsection