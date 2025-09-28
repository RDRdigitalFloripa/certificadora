@extends('layouts.app')

@section('title', 'Cadastrar Empresa')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Cadastrar Empresa</h1>
            <p class="text-gray-600 dark:text-gray-400">Preencha os dados da nova empresa</p>
        </div>
        <a href="{{ route('empresas.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar
        </a>
    </div>

    <!-- Formulário -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('empresas.store') }}" class="p-6">
            @csrf

            <!-- Dados da Empresa -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados da Empresa
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- CNPJ -->
                    <div>
                        <label for="cnpj" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            CNPJ <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="cnpj" 
                               name="cnpj" 
                               value="{{ old('cnpj') }}"
                               placeholder="00.000.000/0000-00"
                               maxlength="18"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('cnpj') border-red-500 @enderror">
                        @error('cnpj')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Razão Social -->
                    <div class="lg:col-span-2">
                        <label for="razao_social" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Razão Social <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="razao_social" 
                               name="razao_social" 
                               value="{{ old('razao_social') }}"
                               placeholder="Razão Social da Empresa"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('razao_social') border-red-500 @enderror">
                        @error('razao_social')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nome Fantasia -->
                    <div class="lg:col-span-2">
                        <label for="nome_fantasia" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Nome Fantasia
                        </label>
                        <input type="text" 
                               id="nome_fantasia" 
                               name="nome_fantasia" 
                               value="{{ old('nome_fantasia') }}"
                               placeholder="Nome Fantasia da Empresa"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('nome_fantasia') border-red-500 @enderror">
                        @error('nome_fantasia')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('status') border-red-500 @enderror">
                            <option value="">Selecione o status</option>
                            <option value="ativo" {{ old('status') === 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="inativo" {{ old('status') === 'inativo' ? 'selected' : '' }}>Inativo</option>
                            <option value="pendente" {{ old('status') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Inscrição Estadual -->
                    <div>
                        <label for="inscricao_estadual" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Inscrição Estadual
                        </label>
                        <input type="text" 
                               id="inscricao_estadual" 
                               name="inscricao_estadual" 
                               value="{{ old('inscricao_estadual') }}"
                               placeholder="Inscrição Estadual"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('inscricao_estadual') border-red-500 @enderror">
                        @error('inscricao_estadual')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Inscrição Municipal -->
                    <div>
                        <label for="inscricao_municipal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Inscrição Municipal
                        </label>
                        <input type="text" 
                               id="inscricao_municipal" 
                               name="inscricao_municipal" 
                               value="{{ old('inscricao_municipal') }}"
                               placeholder="Inscrição Municipal"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('inscricao_municipal') border-red-500 @enderror">
                        @error('inscricao_municipal')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Dados de Contato -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados de Contato
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Email -->
                    <div class="lg:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="contato@empresa.com"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telefone -->
                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Telefone
                        </label>
                        <input type="text" 
                               id="telefone" 
                               name="telefone" 
                               value="{{ old('telefone') }}"
                               placeholder="(11) 3000-0000"
                               maxlength="15"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('telefone') border-red-500 @enderror">
                        @error('telefone')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Celular -->
                    <div>
                        <label for="celular" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Celular
                        </label>
                        <input type="text" 
                               id="celular" 
                               name="celular" 
                               value="{{ old('celular') }}"
                               placeholder="(11) 99000-0000"
                               maxlength="15"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('celular') border-red-500 @enderror">
                        @error('celular')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Website
                        </label>
                        <input type="url" 
                               id="website" 
                               name="website" 
                               value="{{ old('website') }}"
                               placeholder="https://www.empresa.com"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('website') border-red-500 @enderror">
                        @error('website')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Endereço -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Endereço
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- CEP -->
                    <div>
                        <label for="cep" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            CEP <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="cep" 
                               name="cep" 
                               value="{{ old('cep') }}"
                               placeholder="00000-000"
                               maxlength="9"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('cep') border-red-500 @enderror">
                        @error('cep')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logradouro -->
                    <div class="lg:col-span-2">
                        <label for="logradouro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Logradouro <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="logradouro" 
                               name="logradouro" 
                               value="{{ old('logradouro') }}"
                               placeholder="Rua, Avenida, etc."
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('logradouro') border-red-500 @enderror">
                        @error('logradouro')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Número -->
                    <div>
                        <label for="numero" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Número <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="numero" 
                               name="numero" 
                               value="{{ old('numero') }}"
                               placeholder="123"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('numero') border-red-500 @enderror">
                        @error('numero')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Complemento -->
                    <div>
                        <label for="complemento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Complemento
                        </label>
                        <input type="text" 
                               id="complemento" 
                               name="complemento" 
                               value="{{ old('complemento') }}"
                               placeholder="Sala, Andar, etc."
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('complemento') border-red-500 @enderror">
                        @error('complemento')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bairro -->
                    <div>
                        <label for="bairro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Bairro <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="bairro" 
                               name="bairro" 
                               value="{{ old('bairro') }}"
                               placeholder="Nome do Bairro"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('bairro') border-red-500 @enderror">
                        @error('bairro')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cidade -->
                    <div>
                        <label for="cidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Cidade <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="cidade" 
                               name="cidade" 
                               value="{{ old('cidade') }}"
                               placeholder="Nome da Cidade"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('cidade') border-red-500 @enderror">
                        @error('cidade')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Estado <span class="text-red-500">*</span>
                        </label>
                        <select id="estado" 
                                name="estado" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('estado') border-red-500 @enderror">
                            <option value="">Selecione o estado</option>
                            <option value="AC" {{ old('estado') === 'AC' ? 'selected' : '' }}>Acre</option>
                            <option value="AL" {{ old('estado') === 'AL' ? 'selected' : '' }}>Alagoas</option>
                            <option value="AP" {{ old('estado') === 'AP' ? 'selected' : '' }}>Amapá</option>
                            <option value="AM" {{ old('estado') === 'AM' ? 'selected' : '' }}>Amazonas</option>
                            <option value="BA" {{ old('estado') === 'BA' ? 'selected' : '' }}>Bahia</option>
                            <option value="CE" {{ old('estado') === 'CE' ? 'selected' : '' }}>Ceará</option>
                            <option value="DF" {{ old('estado') === 'DF' ? 'selected' : '' }}>Distrito Federal</option>
                            <option value="ES" {{ old('estado') === 'ES' ? 'selected' : '' }}>Espírito Santo</option>
                            <option value="GO" {{ old('estado') === 'GO' ? 'selected' : '' }}>Goiás</option>
                            <option value="MA" {{ old('estado') === 'MA' ? 'selected' : '' }}>Maranhão</option>
                            <option value="MT" {{ old('estado') === 'MT' ? 'selected' : '' }}>Mato Grosso</option>
                            <option value="MS" {{ old('estado') === 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option>
                            <option value="MG" {{ old('estado') === 'MG' ? 'selected' : '' }}>Minas Gerais</option>
                            <option value="PA" {{ old('estado') === 'PA' ? 'selected' : '' }}>Pará</option>
                            <option value="PB" {{ old('estado') === 'PB' ? 'selected' : '' }}>Paraíba</option>
                            <option value="PR" {{ old('estado') === 'PR' ? 'selected' : '' }}>Paraná</option>
                            <option value="PE" {{ old('estado') === 'PE' ? 'selected' : '' }}>Pernambuco</option>
                            <option value="PI" {{ old('estado') === 'PI' ? 'selected' : '' }}>Piauí</option>
                            <option value="RJ" {{ old('estado') === 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option>
                            <option value="RN" {{ old('estado') === 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option>
                            <option value="RS" {{ old('estado') === 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option>
                            <option value="RO" {{ old('estado') === 'RO' ? 'selected' : '' }}>Rondônia</option>
                            <option value="RR" {{ old('estado') === 'RR' ? 'selected' : '' }}>Roraima</option>
                            <option value="SC" {{ old('estado') === 'SC' ? 'selected' : '' }}>Santa Catarina</option>
                            <option value="SP" {{ old('estado') === 'SP' ? 'selected' : '' }}>São Paulo</option>
                            <option value="SE" {{ old('estado') === 'SE' ? 'selected' : '' }}>Sergipe</option>
                            <option value="TO" {{ old('estado') === 'TO' ? 'selected' : '' }}>Tocantins</option>
                        </select>
                        @error('estado')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Dados do Responsável -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados do Responsável
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Nome do Responsável -->
                    <div class="lg:col-span-2">
                        <label for="responsavel_nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Nome do Responsável <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="responsavel_nome" 
                               name="responsavel_nome" 
                               value="{{ old('responsavel_nome') }}"
                               placeholder="Nome completo do responsável"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('responsavel_nome') border-red-500 @enderror">
                        @error('responsavel_nome')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CPF do Responsável -->
                    <div>
                        <label for="responsavel_cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            CPF do Responsável <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="responsavel_cpf" 
                               name="responsavel_cpf" 
                               value="{{ old('responsavel_cpf') }}"
                               placeholder="000.000.000-00"
                               maxlength="14"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('responsavel_cpf') border-red-500 @enderror">
                        @error('responsavel_cpf')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email do Responsável -->
                    <div>
                        <label for="responsavel_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Email do Responsável
                        </label>
                        <input type="email" 
                               id="responsavel_email" 
                               name="responsavel_email" 
                               value="{{ old('responsavel_email') }}"
                               placeholder="responsavel@empresa.com"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('responsavel_email') border-red-500 @enderror">
                        @error('responsavel_email')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telefone do Responsável -->
                    <div>
                        <label for="responsavel_telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Telefone do Responsável
                        </label>
                        <input type="text" 
                               id="responsavel_telefone" 
                               name="responsavel_telefone" 
                               value="{{ old('responsavel_telefone') }}"
                               placeholder="(11) 99000-0000"
                               maxlength="15"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('responsavel_telefone') border-red-500 @enderror">
                        @error('responsavel_telefone')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cargo do Responsável -->
                    <div>
                        <label for="responsavel_cargo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Cargo do Responsável
                        </label>
                        <input type="text" 
                               id="responsavel_cargo" 
                               name="responsavel_cargo" 
                               value="{{ old('responsavel_cargo') }}"
                               placeholder="Diretor, Gerente, etc."
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('responsavel_cargo') border-red-500 @enderror">
                        @error('responsavel_cargo')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Observações -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Observações
                </h3>
                
                <div>
                    <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Observações Gerais
                    </label>
                    <textarea id="observacoes" 
                              name="observacoes" 
                              rows="4"
                              placeholder="Informações adicionais sobre a empresa..."
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('observacoes') border-red-500 @enderror">{{ old('observacoes') }}</textarea>
                    @error('observacoes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Botões -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('empresas.index') }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Cadastrar Empresa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Máscara para CNPJ
    const cnpjInput = document.getElementById('cnpj');
    cnpjInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/^(\d{2})(\d)/, '$1.$2');
        value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
        value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
        value = value.replace(/(\d{4})(\d)/, '$1-$2');
        e.target.value = value;
    });

    // Máscara para CPF do responsável
    const cpfInput = document.getElementById('responsavel_cpf');
    cpfInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    });

    // Máscara para CEP
    const cepInput = document.getElementById('cep');
    cepInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/^(\d{5})(\d)/, '$1-$2');
        e.target.value = value;
    });

    // Máscara para telefones
    function phoneMask(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 10) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            } else {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
            }
            e.target.value = value;
        });
    }

    phoneMask(document.getElementById('telefone'));
    phoneMask(document.getElementById('celular'));
    phoneMask(document.getElementById('responsavel_telefone'));

    // Busca CEP
    cepInput.addEventListener('blur', function() {
        const cep = this.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (!data.erro) {
                        document.getElementById('logradouro').value = data.logradouro;
                        document.getElementById('bairro').value = data.bairro;
                        document.getElementById('cidade').value = data.localidade;
                        document.getElementById('estado').value = data.uf;
                    }
                })
                .catch(error => console.log('Erro ao buscar CEP:', error));
        }
    });
});
</script>
@endsection