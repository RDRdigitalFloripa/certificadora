@extends('layouts.app')

@section('title', 'Detalhes do Aluno')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $aluno->nome }}</h1>
                    <p class="text-gray-600 dark:text-gray-400">Matrícula: {{ $aluno->matricula }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('alunos.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Voltar
                    </a>
                    @if($aluno->isEditable())
                        <a href="{{ route('alunos.edit', $aluno) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                            <i class="fas fa-edit mr-2"></i>Editar
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Badge -->
        <div class="mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                {{ $aluno->status === 'ativo' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : '' }}
                {{ $aluno->status === 'inativo' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : '' }}
                {{ $aluno->status === 'formado' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : '' }}
                {{ $aluno->status === 'trancado' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : '' }}">
                <i class="fas fa-circle mr-2 text-xs"></i>
                {{ ucfirst($aluno->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Dados Pessoais -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados Pessoais
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nome Completo</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->nome }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">CPF</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->cpf_formatado }}</p>
                        </div>
                        
                        @if($aluno->rg)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">RG</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->rg }}</p>
                        </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Data de Nascimento</label>
                            <p class="text-gray-900 dark:text-white">
                                {{ $aluno->data_nascimento?->format('d/m/Y') }}
                                @if($aluno->data_nascimento)
                                    <span class="text-sm text-gray-500">({{ $aluno->idade }} anos)</span>
                                @endif
                            </p>
                        </div>
                        
                        @if($aluno->sexo)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Sexo</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->sexo === 'M' ? 'Masculino' : 'Feminino' }}</p>
                        </div>
                        @endif
                        
                        @if($aluno->estado_civil)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Estado Civil</label>
                            <p class="text-gray-900 dark:text-white">{{ ucfirst($aluno->estado_civil) }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Dados de Contato -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados de Contato
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Email</label>
                            <p class="text-gray-900 dark:text-white">
                                <a href="mailto:{{ $aluno->email }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                    {{ $aluno->email }}
                                </a>
                            </p>
                        </div>
                        
                        @if($aluno->telefone)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Telefone</label>
                            <p class="text-gray-900 dark:text-white">
                                <a href="tel:{{ $aluno->telefone }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                    {{ $aluno->telefone_formatado }}
                                </a>
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Endereço -->
                @if($aluno->logradouro || $aluno->cidade || $aluno->estado)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Endereço
                    </h3>
                    
                    <div class="space-y-2">
                        @if($aluno->logradouro)
                        <p class="text-gray-900 dark:text-white">
                            {{ $aluno->logradouro }}
                            @if($aluno->numero), {{ $aluno->numero }}@endif
                            @if($aluno->complemento) - {{ $aluno->complemento }}@endif
                        </p>
                        @endif
                        
                        @if($aluno->bairro)
                        <p class="text-gray-900 dark:text-white">{{ $aluno->bairro }}</p>
                        @endif
                        
                        @if($aluno->cidade || $aluno->estado)
                        <p class="text-gray-900 dark:text-white">
                            @if($aluno->cidade){{ $aluno->cidade }}@endif
                            @if($aluno->cidade && $aluno->estado) - @endif
                            @if($aluno->estado){{ $aluno->estado }}@endif
                        </p>
                        @endif
                        
                        @if($aluno->cep)
                        <p class="text-gray-500 dark:text-gray-400">CEP: {{ $aluno->cep_formatado }}</p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Dados Profissionais -->
                @if($aluno->profissao || $aluno->empresa)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados Profissionais
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($aluno->profissao)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Profissão</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->profissao }}</p>
                        </div>
                        @endif
                        
                        @if($aluno->empresa)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Empresa</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->empresa }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Observações -->
                @if($aluno->observacoes)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Observações
                    </h3>
                    <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $aluno->observacoes }}</p>
                </div>
                @endif
            </div>

            <!-- Sidebar com informações acadêmicas -->
            <div class="lg:col-span-1">
                <!-- Informações Acadêmicas -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Informações Acadêmicas
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Matrícula</label>
                            <p class="text-gray-900 dark:text-white font-mono">{{ $aluno->matricula }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Data de Matrícula</label>
                            <p class="text-gray-900 dark:text-white">{{ $aluno->data_matricula?->format('d/m/Y') }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Status</label>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                {{ $aluno->status === 'ativo' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : '' }}
                                {{ $aluno->status === 'inativo' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : '' }}
                                {{ $aluno->status === 'formado' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : '' }}
                                {{ $aluno->status === 'trancado' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : '' }}">
                                {{ ucfirst($aluno->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Ações -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Ações
                    </h3>
                    
                    <div class="space-y-3">
                        @if($aluno->isEditable())
                            <a href="{{ route('alunos.edit', $aluno) }}" 
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors flex items-center justify-center">
                                <i class="fas fa-edit mr-2"></i>Editar Dados
                            </a>
                        @endif
                        
                        @if($aluno->status !== 'formado')
                            <form action="{{ route('alunos.toggle-status', $aluno) }}" method="POST" class="w-full">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="w-full {{ $aluno->isActive() ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white px-4 py-2 rounded-md transition-colors flex items-center justify-center">
                                    <i class="fas {{ $aluno->isActive() ? 'fa-pause' : 'fa-play' }} mr-2"></i>
                                    {{ $aluno->isActive() ? 'Inativar' : 'Ativar' }}
                                </button>
                            </form>
                        @endif
                        
                        @if($aluno->status !== 'formado')
                            <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" 
                                  onsubmit="return confirm('Tem certeza que deseja excluir este aluno? Esta ação não pode ser desfeita.')" 
                                  class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors flex items-center justify-center">
                                    <i class="fas fa-trash mr-2"></i>Excluir
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection