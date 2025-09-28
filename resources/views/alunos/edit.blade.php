@extends('layouts.app')

@section('title', 'Editar Aluno')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Editar Aluno</h1>
                    <p class="text-gray-600 dark:text-gray-400">Atualize os dados do aluno</p>
                </div>
                <a href="{{ route('alunos.show', $aluno) }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Voltar
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <form action="{{ route('alunos.update', $aluno) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Dados Pessoais -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados Pessoais
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nome -->
                        <div>
                            <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Nome Completo *
                            </label>
                            <input type="text" id="nome" name="nome" value="{{ old('nome', $aluno->nome) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('nome') border-red-500 @enderror">
                            @error('nome')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- CPF -->
                        <div>
                            <label for="cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                CPF *
                            </label>
                            <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $aluno->cpf_formatado) }}" required
                                   placeholder="000.000.000-00" maxlength="14"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cpf') border-red-500 @enderror">
                            @error('cpf')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- RG -->
                        <div>
                            <label for="rg" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                RG
                            </label>
                            <input type="text" id="rg" name="rg" value="{{ old('rg', $aluno->rg) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('rg') border-red-500 @enderror">
                            @error('rg')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Data de Nascimento -->
                        <div>
                            <label for="data_nascimento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Data de Nascimento *
                            </label>
                            <input type="date" id="data_nascimento" name="data_nascimento" 
                                   value="{{ old('data_nascimento', $aluno->data_nascimento?->format('Y-m-d')) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('data_nascimento') border-red-500 @enderror">
                            @error('data_nascimento')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sexo -->
                        <div>
                            <label for="sexo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Sexo
                            </label>
                            <select id="sexo" name="sexo" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('sexo') border-red-500 @enderror">
                                <option value="">Selecione</option>
                                <option value="M" {{ old('sexo', $aluno->sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ old('sexo', $aluno->sexo) == 'F' ? 'selected' : '' }}>Feminino</option>
                            </select>
                            @error('sexo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado Civil -->
                        <div>
                            <label for="estado_civil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Estado Civil
                            </label>
                            <select id="estado_civil" name="estado_civil" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('estado_civil') border-red-500 @enderror">
                                <option value="">Selecione</option>
                                <option value="solteiro" {{ old('estado_civil', $aluno->estado_civil) == 'solteiro' ? 'selected' : '' }}>Solteiro(a)</option>
                                <option value="casado" {{ old('estado_civil', $aluno->estado_civil) == 'casado' ? 'selected' : '' }}>Casado(a)</option>
                                <option value="divorciado" {{ old('estado_civil', $aluno->estado_civil) == 'divorciado' ? 'selected' : '' }}>Divorciado(a)</option>
                                <option value="viuvo" {{ old('estado_civil', $aluno->estado_civil) == 'viuvo' ? 'selected' : '' }}>Viúvo(a)</option>
                            </select>
                            @error('estado_civil')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Dados de Contato -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados de Contato
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Email *
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', $aluno->email) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telefone -->
                        <div>
                            <label for="telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Telefone
                            </label>
                            <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $aluno->telefone) }}"
                                   placeholder="(00) 00000-0000"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('telefone') border-red-500 @enderror">
                            @error('telefone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Endereço -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Endereço
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- CEP -->
                        <div>
                            <label for="cep" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                CEP
                            </label>
                            <input type="text" id="cep" name="cep" value="{{ old('cep', $aluno->cep_formatado) }}"
                                   placeholder="00000-000" maxlength="9"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cep') border-red-500 @enderror">
                            @error('cep')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Logradouro -->
                        <div class="md:col-span-2">
                            <label for="logradouro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Logradouro
                            </label>
                            <input type="text" id="logradouro" name="logradouro" value="{{ old('logradouro', $aluno->logradouro) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('logradouro') border-red-500 @enderror">
                            @error('logradouro')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <!-- Número -->
                        <div>
                            <label for="numero" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Número
                            </label>
                            <input type="text" id="numero" name="numero" value="{{ old('numero', $aluno->numero) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('numero') border-red-500 @enderror">
                            @error('numero')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Complemento -->
                        <div>
                            <label for="complemento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Complemento
                            </label>
                            <input type="text" id="complemento" name="complemento" value="{{ old('complemento', $aluno->complemento) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('complemento') border-red-500 @enderror">
                            @error('complemento')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bairro -->
                        <div>
                            <label for="bairro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Bairro
                            </label>
                            <input type="text" id="bairro" name="bairro" value="{{ old('bairro', $aluno->bairro) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('bairro') border-red-500 @enderror">
                            @error('bairro')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Cidade -->
                        <div>
                            <label for="cidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Cidade
                            </label>
                            <input type="text" id="cidade" name="cidade" value="{{ old('cidade', $aluno->cidade) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cidade') border-red-500 @enderror">
                            @error('cidade')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Estado -->
                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Estado
                            </label>
                            <select id="estado" name="estado" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('estado') border-red-500 @enderror">
                                <option value="">Selecione</option>
                                <option value="AC" {{ old('estado', $aluno->estado) == 'AC' ? 'selected' : '' }}>Acre</option>
                                <option value="AL" {{ old('estado', $aluno->estado) == 'AL' ? 'selected' : '' }}>Alagoas</option>
                                <option value="AP" {{ old('estado', $aluno->estado) == 'AP' ? 'selected' : '' }}>Amapá</option>
                                <option value="AM" {{ old('estado', $aluno->estado) == 'AM' ? 'selected' : '' }}>Amazonas</option>
                                <option value="BA" {{ old('estado', $aluno->estado) == 'BA' ? 'selected' : '' }}>Bahia</option>
                                <option value="CE" {{ old('estado', $aluno->estado) == 'CE' ? 'selected' : '' }}>Ceará</option>
                                <option value="DF" {{ old('estado', $aluno->estado) == 'DF' ? 'selected' : '' }}>Distrito Federal</option>
                                <option value="ES" {{ old('estado', $aluno->estado) == 'ES' ? 'selected' : '' }}>Espírito Santo</option>
                                <option value="GO" {{ old('estado', $aluno->estado) == 'GO' ? 'selected' : '' }}>Goiás</option>
                                <option value="MA" {{ old('estado', $aluno->estado) == 'MA' ? 'selected' : '' }}>Maranhão</option>
                                <option value="MT" {{ old('estado', $aluno->estado) == 'MT' ? 'selected' : '' }}>Mato Grosso</option>
                                <option value="MS" {{ old('estado', $aluno->estado) == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option>
                                <option value="MG" {{ old('estado', $aluno->estado) == 'MG' ? 'selected' : '' }}>Minas Gerais</option>
                                <option value="PA" {{ old('estado', $aluno->estado) == 'PA' ? 'selected' : '' }}>Pará</option>
                                <option value="PB" {{ old('estado', $aluno->estado) == 'PB' ? 'selected' : '' }}>Paraíba</option>
                                <option value="PR" {{ old('estado', $aluno->estado) == 'PR' ? 'selected' : '' }}>Paraná</option>
                                <option value="PE" {{ old('estado', $aluno->estado) == 'PE' ? 'selected' : '' }}>Pernambuco</option>
                                <option value="PI" {{ old('estado', $aluno->estado) == 'PI' ? 'selected' : '' }}>Piauí</option>
                                <option value="RJ" {{ old('estado', $aluno->estado) == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option>
                                <option value="RN" {{ old('estado', $aluno->estado) == 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option>
                                <option value="RS" {{ old('estado', $aluno->estado) == 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option>
                                <option value="RO" {{ old('estado', $aluno->estado) == 'RO' ? 'selected' : '' }}>Rondônia</option>
                                <option value="RR" {{ old('estado', $aluno->estado) == 'RR' ? 'selected' : '' }}>Roraima</option>
                                <option value="SC" {{ old('estado', $aluno->estado) == 'SC' ? 'selected' : '' }}>Santa Catarina</option>
                                <option value="SP" {{ old('estado', $aluno->estado) == 'SP' ? 'selected' : '' }}>São Paulo</option>
                                <option value="SE" {{ old('estado', $aluno->estado) == 'SE' ? 'selected' : '' }}>Sergipe</option>
                                <option value="TO" {{ old('estado', $aluno->estado) == 'TO' ? 'selected' : '' }}>Tocantins</option>
                            </select>
                            @error('estado')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Dados Profissionais -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        Dados Profissionais
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Profissão -->
                        <div>
                            <label for="profissao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Profissão
                            </label>
                            <input type="text" id="profissao" name="profissao" value="{{ old('profissao', $aluno->profissao) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('profissao') border-red-500 @enderror">
                            @error('profissao')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Empresa -->
                        <div>
                            <label for="empresa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Empresa
                            </label>
                            <input type="text" id="empresa" name="empresa" value="{{ old('empresa', $aluno->empresa) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('empresa') border-red-500 @enderror">
                            @error('empresa')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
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
                        <textarea id="observacoes" name="observacoes" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('observacoes') border-red-500 @enderror">{{ old('observacoes', $aluno->observacoes) }}</textarea>
                        @error('observacoes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Botões -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('alunos.show', $aluno) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                        <i class="fas fa-save mr-2"></i>Atualizar Aluno
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Máscara para CPF
document.getElementById('cpf').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    // Aplicar máscara 000.000.000-00
    if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
        value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{1})$/, '$1.$2.$3-$4');
        value = value.replace(/(\d{3})(\d{3})(\d{2})$/, '$1.$2.$3');
        value = value.replace(/(\d{3})(\d{3})(\d{1})$/, '$1.$2.$3');
        value = value.replace(/(\d{3})(\d{2})$/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1})$/, '$1.$2');
    }
    
    e.target.value = value;
});

// Máscara para CEP
document.getElementById('cep').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    // Aplicar máscara 00000-000
    if (value.length <= 8) {
        value = value.replace(/(\d{5})(\d{3})/, '$1-$2');
        value = value.replace(/(\d{5})(\d{2})$/, '$1-$2');
        value = value.replace(/(\d{5})(\d{1})$/, '$1-$2');
    }
    
    e.target.value = value;
});

// Máscara para telefone
document.getElementById('telefone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        if (value.length <= 10) {
            value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
        } else {
            value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
    }
    e.target.value = value;
});

// Buscar CEP
document.getElementById('cep').addEventListener('blur', function(e) {
    const cep = e.target.value.replace(/\D/g, '');
    
    if (cep.length === 8) {
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                    document.getElementById('logradouro').value = data.logradouro || '';
                    document.getElementById('bairro').value = data.bairro || '';
                    document.getElementById('cidade').value = data.localidade || '';
                    document.getElementById('estado').value = data.uf || '';
                }
            })
            .catch(error => {
                console.error('Erro ao buscar CEP:', error);
            });
    }
});
</script>
@endsection