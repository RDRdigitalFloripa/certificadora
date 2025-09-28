# Documentação do Sistema de Autenticação com CPF

## Visão Geral

Este documento descreve a implementação de um sistema de autenticação personalizado que utiliza CPF (Cadastro de Pessoa Física) ao invés de email como identificador principal do usuário.

## Estrutura do Projeto

O projeto foi desenvolvido utilizando Laravel 11 e implementa as seguintes funcionalidades:
- Autenticação baseada em CPF
- Interface de login moderna e responsiva
- Dashboard personalizado
- Validação e formatação de CPF

---

## 1. Configuração do Banco de Dados

### 1.1 Migração para Adicionar CPF

**Arquivo:** `database/migrations/2025_09_26_012205_add_cpf_to_users_table.php`

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('cpf')->unique()->after('email');
    });
}
```

**Características:**
- Campo `cpf` adicionado à tabela `users`
- Constraint `unique` para garantir unicidade
- Posicionado após o campo `email`

### 1.2 Seeder para Usuário de Teste

**Arquivo:** `database/seeders/RudneiUserSeeder.php`

Cria um usuário de teste com as seguintes credenciais:
- **Nome:** Rudnei
- **CPF:** 020.900.849-01
- **Email:** rudnei@rdrdigital.com.br
- **Senha:** Dafe##23121508

---

## 2. Modelo de Usuário

### 2.1 Configuração do Model User

**Arquivo:** `app/Models/User.php`

**Modificações realizadas:**
- Adicionado `cpf` ao array `$fillable`
- Configurado `cpf` como campo de autenticação através do método `username()`

```php
protected $fillable = [
    'name',
    'email',
    'cpf',
    'password',
];

public function username()
{
    return 'cpf';
}
```

---

## 3. Sistema de Autenticação

### 3.1 AuthController

**Arquivo:** `app/Http/Controllers/AuthController.php`

**Métodos implementados:**

#### `showLoginForm()`
- Exibe o formulário de login
- Retorna a view `auth.login`

#### `login(Request $request)`
- Valida CPF e senha
- Remove formatação do CPF (pontos e traços)
- Busca usuário comparando apenas números do CPF
- Autentica e redireciona para dashboard

**Lógica de busca por CPF:**
```php
$cpfNumbers = preg_replace('/[^0-9]/', '', $request->cpf);
$user = User::whereRaw('REPLACE(REPLACE(cpf, ".", ""), "-", "") = ?', [$cpfNumbers])->first();
```

#### `logout()`
- Realiza logout do usuário
- Redireciona para página de login

---

## 4. Interface do Usuário

### 4.1 Tela de Login

**Arquivo:** `resources/views/auth/login.blade.php`

**Características:**
- Design moderno com gradiente roxo
- Campo CPF que aceita apenas números
- Validação JavaScript para entrada numérica
- Placeholder informativo
- Responsivo e centralizado

**Campos do formulário:**
- CPF (apenas números)
- Senha
- Botão "Entrar"

### 4.2 Dashboard

**Arquivo:** `resources/views/dashboard.blade.php`

**Funcionalidades:**
- Exibe informações do usuário logado
- Mostra nome, CPF, email e último acesso
- Botão de logout
- Design consistente com a tela de login

---

## 5. Rotas

**Arquivo:** `routes/web.php`

**Rotas configuradas:**

```php
// Redireciona raiz para login
Route::get('/', function () {
    return redirect('/login');
});

// Rotas de autenticação
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard protegido
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
```

---

## 6. Funcionalidades Especiais

### 6.1 Tratamento de CPF

O sistema foi projetado para ser flexível no tratamento de CPF:

**No banco de dados:**
- CPF armazenado com formatação: `020.900.849-01`

**Na interface:**
- Usuário digita apenas números: `02090084901`
- JavaScript impede entrada de caracteres não numéricos

**Na autenticação:**
- Sistema remove formatação do CPF digitado
- Compara apenas os números com o CPF do banco
- Utiliza SQL para remover formatação: `REPLACE(REPLACE(cpf, ".", ""), "-", "")`

### 6.2 Segurança

- Senhas criptografadas com Hash do Laravel
- Middleware de autenticação protege rotas sensíveis
- Validação de entrada nos formulários
- Mensagens de erro padronizadas

---

## 7. Como Usar o Sistema

### 7.1 Credenciais de Teste

Para testar o sistema, utilize:
- **CPF:** `02090084901` (apenas números)
- **Senha:** `Dafe##23121508`

### 7.2 Fluxo de Autenticação

1. Acesse `http://127.0.0.1:8000`
2. Será redirecionado para `/login`
3. Digite o CPF (apenas números)
4. Digite a senha
5. Clique em "Entrar"
6. Será redirecionado para `/dashboard`

### 7.3 Comandos para Execução

```bash
# Executar migrações
php artisan migrate

# Executar seeders
php artisan db:seed --class=RudneiUserSeeder

# Iniciar servidor de desenvolvimento
php artisan serve
```

---

## 8. Arquivos Modificados/Criados

### Arquivos Criados:
- `database/migrations/2025_09_26_012205_add_cpf_to_users_table.php`
- `database/seeders/RudneiUserSeeder.php`
- `app/Http/Controllers/AuthController.php`
- `resources/views/auth/login.blade.php`
- `resources/views/dashboard.blade.php`

### Arquivos Modificados:
- `app/Models/User.php`
- `routes/web.php`

---

## 9. Considerações Técnicas

### 9.1 Compatibilidade
- Laravel 11
- PHP 8.1+
- MySQL/MariaDB

### 9.2 Melhorias Futuras
- Implementar recuperação de senha
- Adicionar validação de CPF mais robusta
- Implementar sistema de permissões
- Adicionar logs de auditoria
- Implementar autenticação de dois fatores

---

## 10. Troubleshooting

### Problema: Login não funciona
**Solução:** Verificar se:
- CPF está sendo digitado apenas com números
- Senha está correta
- Usuário existe no banco de dados

### Problema: Erro de migração
**Solução:** 
- Verificar conexão com banco de dados
- Executar `php artisan migrate:fresh` se necessário

### Problema: Página não carrega
**Solução:**
- Verificar se o servidor está rodando (`php artisan serve`)
- Verificar permissões de arquivo
- Limpar cache: `php artisan cache:clear`

---

## 11. Módulo de Gestão de Empresas

### 11.1 Visão Geral

O sistema foi expandido para incluir um módulo completo de gestão de empresas, permitindo o cadastro, listagem, edição e visualização de empresas parceiras.

### 11.2 Estrutura do Banco de Dados

#### Migration de Empresas
**Arquivo:** `database/migrations/2025_09_28_031126_create_empresas_table.php`

**Campos implementados:**
- `id` - Chave primária
- `cnpj` - CNPJ da empresa (único)
- `razao_social` - Razão social da empresa
- `nome_fantasia` - Nome fantasia (opcional)
- `inscricao_estadual` - Inscrição estadual (opcional)
- `inscricao_municipal` - Inscrição municipal (opcional)
- `email` - Email principal da empresa
- `telefone` - Telefone fixo (opcional)
- `celular` - Telefone celular (opcional)
- `website` - Website da empresa (opcional)
- `cep` - CEP do endereço
- `logradouro` - Endereço completo
- `numero` - Número do endereço
- `complemento` - Complemento (opcional)
- `bairro` - Bairro
- `cidade` - Cidade
- `estado` - Estado (UF)
- `responsavel_nome` - Nome do responsável
- `responsavel_cpf` - CPF do responsável
- `responsavel_email` - Email do responsável (opcional)
- `responsavel_telefone` - Telefone do responsável (opcional)
- `responsavel_cargo` - Cargo do responsável (opcional)
- `observacoes` - Observações gerais (opcional)
- `status` - Status da empresa (ativo, inativo, pendente)
- `timestamps` - Created_at e updated_at

### 11.3 Model Empresa

**Arquivo:** `app/Models/Empresa.php`

**Características:**
- Fillable com todos os campos necessários
- Cast para status como enum
- Relacionamentos preparados para futuras expansões
- Validações de CNPJ e CPF integradas

### 11.4 Controller EmpresaController

**Arquivo:** `app/Http/Controllers/EmpresaController.php`

**Métodos implementados:**
- `index()` - Listagem paginada com filtros
- `create()` - Exibe formulário de cadastro
- `store()` - Processa salvamento (em desenvolvimento)
- `show()` - Visualização detalhada (em desenvolvimento)
- `edit()` - Formulário de edição (em desenvolvimento)
- `update()` - Processa atualização (em desenvolvimento)
- `destroy()` - Exclusão de empresa (em desenvolvimento)
- `toggleStatus()` - Alteração de status (em desenvolvimento)

### 11.5 Sistema de Rotas

**Arquivo:** `routes/web.php`

**Rotas adicionadas:**
```php
// Rotas do módulo de empresas
Route::resource('empresas', EmpresaController::class)->middleware('auth');
Route::patch('empresas/{empresa}/toggle-status', [EmpresaController::class, 'toggleStatus'])
    ->name('empresas.toggle-status')->middleware('auth');
```

### 11.6 Interface do Usuário

#### 11.6.1 Menu Lateral
**Arquivo:** `resources/views/layouts/sidebar.blade.php`

**Adicionado:**
- Item "Empresas" no menu lateral
- Ícone: `fas fa-building`
- Posicionado na seção "Gestão" após "Alunos"
- Rota: `empresas.index`

#### 11.6.2 Listagem de Empresas
**Arquivo:** `resources/views/empresas/index.blade.php`

**Funcionalidades:**
- Listagem paginada de empresas
- Filtros de busca por nome/CNPJ
- Filtro por status (Todos, Ativo, Inativo, Pendente)
- Ordenação por diferentes campos
- Tabela responsiva com informações principais:
  - Empresa (Razão Social/Nome Fantasia)
  - CNPJ formatado
  - Contato (Email/Telefone)
  - Responsável
  - Status com badges coloridos
  - Ações (Visualizar, Editar, Excluir, Toggle Status)
- Botão "Nova Empresa" para cadastro
- Mensagem quando não há empresas cadastradas
- Paginação integrada

#### 11.6.3 Formulário de Cadastro
**Arquivo:** `resources/views/empresas/create.blade.php`

**Seções organizadas:**

**1. Dados da Empresa:**
- CNPJ (com máscara automática)
- Razão Social
- Nome Fantasia
- Status (dropdown)
- Inscrição Estadual
- Inscrição Municipal

**2. Dados de Contato:**
- Email principal
- Telefone (com máscara)
- Celular (com máscara)
- Website

**3. Endereço Completo:**
- CEP (com busca automática via ViaCEP)
- Logradouro, Número, Complemento
- Bairro, Cidade
- Estado (dropdown com todos os estados)

**4. Dados do Responsável:**
- Nome completo
- CPF (com máscara)
- Email
- Telefone
- Cargo

**5. Observações:**
- Campo de texto livre para informações adicionais

**Funcionalidades JavaScript:**
- Máscaras automáticas para CNPJ, CPF, CEP e telefones
- Busca automática de endereço via API ViaCEP
- Validação visual de campos obrigatórios
- Layout totalmente responsivo

### 11.7 Funcionalidades Implementadas

#### ✅ Concluído:
- [x] Migration da tabela empresas
- [x] Model Empresa com fillables e casts
- [x] Controller EmpresaController (estrutura básica)
- [x] Rotas resource para empresas
- [x] Menu lateral com item "Empresas"
- [x] View de listagem (index.blade.php)
- [x] View de cadastro (create.blade.php)
- [x] Máscaras JavaScript para campos
- [x] Integração com API ViaCEP
- [x] Layout responsivo com Tailwind CSS

#### 🔄 Em Desenvolvimento:
- [ ] Método store() no controller
- [ ] Views de edição (edit.blade.php)
- [ ] Views de visualização (show.blade.php)
- [ ] Validações de formulário (Form Requests)
- [ ] Sistema de toggle de status
- [ ] Relacionamento com módulo de alunos
- [ ] Sistema de pagamento específico para empresas
- [ ] Relatórios de acompanhamento

### 11.8 Tecnologias Utilizadas

**Backend:**
- Laravel 11
- Eloquent ORM
- Resource Controllers
- Form Requests (planejado)

**Frontend:**
- Blade Templates
- Tailwind CSS
- JavaScript ES6+
- API ViaCEP para busca de endereços

**Banco de Dados:**
- MySQL/MariaDB
- Migrations com relacionamentos

### 11.9 Padrões de Desenvolvimento

**Seguindo boas práticas:**
- Código PSR-12 compliant
- Arquitetura MVC
- Validações server-side e client-side
- Interface responsiva e acessível
- Máscaras de entrada para melhor UX
- Feedback visual para usuário
- Estrutura modular e escalável

### 11.10 Próximos Passos

1. **Implementar método store()** no EmpresaController
2. **Criar Form Request** para validação
3. **Desenvolver views** de edição e visualização
4. **Implementar sistema** de toggle de status
5. **Criar relacionamentos** com módulo de alunos
6. **Desenvolver relatórios** de acompanhamento
7. **Implementar sistema** de pagamento específico

---

**Data de criação:** Janeiro 2025  
**Última atualização:** Janeiro 2025  
**Versão:** 1.1  
**Desenvolvido por:** Sistema de Autenticação CPF + Gestão de Empresas - Laravel