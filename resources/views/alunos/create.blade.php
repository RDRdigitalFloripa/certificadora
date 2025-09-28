@extends('layouts.app')

@section('title', 'Cadastrar Aluno')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Cadastrar Aluno</h1>
            <p class="text-gray-600 dark:text-gray-400">Preencha os dados do novo aluno</p>
        </div>
        <a href="{{ route('alunos.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar
        </a>
    </div>

    <!-- Formulário -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('alunos.store') }}" class="p-6">
            @csrf

            <!-- Dados Pessoais -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados Pessoais
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Nome Completo <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('nome') border-red-500 @enderror">
                        @error('nome')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            CPF <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required
                               placeholder="000.000.000-00" maxlength="14"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cpf') border-red-500 @enderror">
                        @error('cpf')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rg" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">RG</label>
                        <input type="text" id="rg" name="rg" value="{{ old('rg') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('rg') border-red-500 @enderror">
                        @error('rg')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="data_nascimento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Data de Nascimento <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('data_nascimento') border-red-500 @enderror">
                        @error('data_nascimento')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sexo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sexo</label>
                        <select id="sexo" name="sexo" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('sexo') border-red-500 @enderror">
                            <option value="">Selecione</option>
                            <option value="M" {{ old('sexo') === 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo') === 'F' ? 'selected' : '' }}>Feminino</option>
                            <option value="O" {{ old('sexo') === 'O' ? 'selected' : '' }}>Outro</option>
                        </select>
                        @error('sexo')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado_civil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado Civil</label>
                        <select id="estado_civil" name="estado_civil" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('estado_civil') border-red-500 @enderror">
                            <option value="">Selecione</option>
                            <option value="solteiro" {{ old('estado_civil') === 'solteiro' ? 'selected' : '' }}>Solteiro(a)</option>
                            <option value="casado" {{ old('estado_civil') === 'casado' ? 'selected' : '' }}>Casado(a)</option>
                            <option value="divorciado" {{ old('estado_civil') === 'divorciado' ? 'selected' : '' }}>Divorciado(a)</option>
                            <option value="viuvo" {{ old('estado_civil') === 'viuvo' ? 'selected' : '' }}>Viúvo(a)</option>
                            <option value="uniao_estavel" {{ old('estado_civil') === 'uniao_estavel' ? 'selected' : '' }}>União Estável</option>
                        </select>
                        @error('estado_civil')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contato -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Contato
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telefone</label>
                        <input type="text" id="telefone" name="telefone" value="{{ old('telefone') }}"
                               placeholder="(11) 1234-5678"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('telefone') border-red-500 @enderror">
                        @error('telefone')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="celular" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Celular <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="celular" name="celular" value="{{ old('celular') }}" required
                               placeholder="(11) 99999-9999"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('celular') border-red-500 @enderror">
                        @error('celular')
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
                    <div>
                        <label for="cep" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">CEP</label>
                        <input type="text" id="cep" name="cep" value="{{ old('cep') }}"
                               placeholder="00000-000" maxlength="9"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cep') border-red-500 @enderror">
                        @error('cep')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label for="endereco" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Endereço</label>
                        <input type="text" id="endereco" name="endereco" value="{{ old('endereco') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('endereco') border-red-500 @enderror">
                        @error('endereco')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="numero" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Número</label>
                        <input type="text" id="numero" name="numero" value="{{ old('numero') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('numero') border-red-500 @enderror">
                        @error('numero')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label for="complemento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Complemento</label>
                        <input type="text" id="complemento" name="complemento" value="{{ old('complemento') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('complemento') border-red-500 @enderror">
                        @error('complemento')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bairro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bairro</label>
                        <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('bairro') border-red-500 @enderror">
                        @error('bairro')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cidade') border-red-500 @enderror">
                        @error('cidade')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                        <select id="estado" name="estado" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('estado') border-red-500 @enderror">
                            <option value="">Selecione</option>
                            <option value="AC" {{ old('estado') === 'AC' ? 'selected' : '' }}>AC</option>
                            <option value="AL" {{ old('estado') === 'AL' ? 'selected' : '' }}>AL</option>
                            <option value="AP" {{ old('estado') === 'AP' ? 'selected' : '' }}>AP</option>
                            <option value="AM" {{ old('estado') === 'AM' ? 'selected' : '' }}>AM</option>
                            <option value="BA" {{ old('estado') === 'BA' ? 'selected' : '' }}>BA</option>
                            <option value="CE" {{ old('estado') === 'CE' ? 'selected' : '' }}>CE</option>
                            <option value="DF" {{ old('estado') === 'DF' ? 'selected' : '' }}>DF</option>
                            <option value="ES" {{ old('estado') === 'ES' ? 'selected' : '' }}>ES</option>
                            <option value="GO" {{ old('estado') === 'GO' ? 'selected' : '' }}>GO</option>
                            <option value="MA" {{ old('estado') === 'MA' ? 'selected' : '' }}>MA</option>
                            <option value="MT" {{ old('estado') === 'MT' ? 'selected' : '' }}>MT</option>
                            <option value="MS" {{ old('estado') === 'MS' ? 'selected' : '' }}>MS</option>
                            <option value="MG" {{ old('estado') === 'MG' ? 'selected' : '' }}>MG</option>
                            <option value="PA" {{ old('estado') === 'PA' ? 'selected' : '' }}>PA</option>
                            <option value="PB" {{ old('estado') === 'PB' ? 'selected' : '' }}>PB</option>
                            <option value="PR" {{ old('estado') === 'PR' ? 'selected' : '' }}>PR</option>
                            <option value="PE" {{ old('estado') === 'PE' ? 'selected' : '' }}>PE</option>
                            <option value="PI" {{ old('estado') === 'PI' ? 'selected' : '' }}>PI</option>
                            <option value="RJ" {{ old('estado') === 'RJ' ? 'selected' : '' }}>RJ</option>
                            <option value="RN" {{ old('estado') === 'RN' ? 'selected' : '' }}>RN</option>
                            <option value="RS" {{ old('estado') === 'RS' ? 'selected' : '' }}>RS</option>
                            <option value="RO" {{ old('estado') === 'RO' ? 'selected' : '' }}>RO</option>
                            <option value="RR" {{ old('estado') === 'RR' ? 'selected' : '' }}>RR</option>
                            <option value="SC" {{ old('estado') === 'SC' ? 'selected' : '' }}>SC</option>
                            <option value="SP" {{ old('estado') === 'SP' ? 'selected' : '' }}>SP</option>
                            <option value="SE" {{ old('estado') === 'SE' ? 'selected' : '' }}>SE</option>
                            <option value="TO" {{ old('estado') === 'TO' ? 'selected' : '' }}>TO</option>
                        </select>
                        @error('estado')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Dados Profissionais -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados Profissionais
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="profissao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profissão</label>
                        <input type="text" id="profissao" name="profissao" value="{{ old('profissao') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('profissao') border-red-500 @enderror">
                        @error('profissao')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="empresa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Empresa</label>
                        <input type="text" id="empresa" name="empresa" value="{{ old('empresa') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('empresa') border-red-500 @enderror">
                        @error('empresa')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cargo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cargo</label>
                        <input type="text" id="cargo" name="cargo" value="{{ old('cargo') }}"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('cargo') border-red-500 @enderror">
                        @error('cargo')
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
                    <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observações</label>
                    <textarea id="observacoes" name="observacoes" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('observacoes') border-red-500 @enderror">{{ old('observacoes') }}</textarea>
                    @error('observacoes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Botões -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('alunos.index') }}" 
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Cancelar
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                    Cadastrar Aluno
                </button>
            </div>
        </form>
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

// Máscara para telefones
function phoneMask(input) {
    input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 10) {
            value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
        } else {
            value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
        e.target.value = value;
    });
}

phoneMask(document.getElementById('telefone'));
phoneMask(document.getElementById('celular'));

// Buscar CEP
document.getElementById('cep').addEventListener('blur', function(e) {
    const cep = e.target.value.replace(/\D/g, '');
    if (cep.length === 8) {
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                    document.getElementById('endereco').value = data.logradouro || '';
                    document.getElementById('bairro').value = data.bairro || '';
                    document.getElementById('cidade').value = data.localidade || '';
                    document.getElementById('estado').value = data.uf || '';
                }
            })
            .catch(error => console.log('Erro ao buscar CEP:', error));
    }
});
</script>
@endsection