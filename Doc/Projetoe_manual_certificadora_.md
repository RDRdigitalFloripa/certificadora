# Certificadora Faculdade Anasps

**Guia Visual + Projeto de Sistema de Gestão de Alunos**  
Documento unificado para equipe, diretoria, design, dev e fornecedores.

**Versão 2025** | Documento gerado por IA

---

## Índice

- [Parte 1 - Guia Visual e Identidade](#parte-1---guia-visual-e-identidade)
- [Parte 2 - Projeto de Sistema Certificadora CFA](#parte-2---projeto-de-sistema-certificadora-cfa)

---

# Parte 1 - Guia Visual e Identidade

**Guia Visual - Certificadora Faculdade Anasps**

Manual resumido de identidade visual para sistemas, sites e materiais digitais.

**Versão 2025** | Documento gerado por IA

## 1. Paleta de Cores Oficial

| Cor                    | Código  | Uso Principal              |
|------------------------|---------|----------------------------|
| Azul (Primário)        | #0051A0 | Navbar, sidebar, botões    |
| Amarelo (Destaque)     | #FFE000 | Alertas, chamadas          |
| Verde (Confirmação)    | #006C31 | Sucesso, confirmações      |
| Cinza Fundo            | #F5F5F5 | Áreas de conteúdo          |
| Preto (Texto)          | #222222 | Textos principais          |

### Exemplo de declaração CSS para front-end:

```css
:root {
  --fa-azul: #0051a0;
  --fa-amarelo: #ffe000;
  --fa-verde: #006c31;
  --fa-cinza-fundo: #f5f5f5;
  --fa-preto: #222222;
}
```

## 2. Tipografia Oficial

- **Primária** (textos corridos, sistemas): **Inter**
- **Títulos, menus e destaque**: **Poppins**
- **Na logo**: 'Faculdade Anasps' em fonte arredondada (similar à Poppins)
- **CERTIFICADORA RPPS**: sempre em caixa alta, dentro do retângulo azul

## 3. Aplicação das Cores

- **Navbar e sidebar**: Fundo azul (#0051A0)
- **Botões principais**: 
  - Azul para ação primária
  - Verde para sucesso/confirmação
  - Amarelo para destaque ou alerta
- **Cards e áreas de conteúdo**: Fundo branco ou cinza claro (#F5F5F5)
- **Textos principais**: Preto (#222222) ou azul sobre fundo claro
- **Importante**: Evite sobrepor elementos em fundos sem contraste

## 4. Resumo das Proibições

- ❌ Nunca usar logo em monocromático, degradê, sombra, outline ou invertida
- ❌ Nunca escrever 'Anasps' diferente de 'Faculdade Anasps'
- ❌ Não alterar proporção, cor, inclinação, tipografia ou posicionamento da logo
- ❌ Não usar a faixa 'CERTIFICADORA RPPS' fora do retângulo azul ou sem caixa alta

## 5. Orientações para Dev e Design

- Use azul, amarelo e verde sempre que possível para destaque
- Fundos claros mantêm a marca leve e confiável
- Sidebar com azul ou cinza, menus com icons coloridos
- Botões e chamadas para ação devem usar amarelo ou verde para evidenciar ações importantes
- Sempre utilize as fontes Inter e Poppins
- Consulte o setor de marketing para dúvidas e baixe sempre as logos oficiais fornecidas

---

# Parte 2 - Projeto de Sistema Certificadora CFA

**Projeto de Sistema de Gestão de Alunos**

**Desenvolvimento**: Laravel 12, TailwindCSS, JavaScript

**Documento gerado por IA** - v1.0

## Sumário

1. [Resumo Executivo](#1-resumo-executivo)
2. [Arquitetura e Stack Tecnológica](#2-arquitetura-e-stack-tecnológica)
3. [Estrutura de Pastas e Módulos](#3-estrutura-de-pastas-e-módulos)
4. [Menus e Funcionalidades (Sidebar)](#4-menus-e-funcionalidades-sidebar)
5. [Descrição dos Principais Módulos](#5-descrição-dos-principais-módulos)
6. [Módulo Financeiro](#6-módulo-financeiro)
7. [Banco de Dados (Entidades)](#7-banco-de-dados-entidades)
8. [Design e UX/UI](#8-design-e-uxui)
9. [Roadmap e Próximos Passos](#9-roadmap-e-próximos-passos)

## 1. Resumo Executivo

Sistema robusto e modular para a gestão acadêmica e financeira de alunos, voltado para instituições certificadoras, com controle completo das jornadas, trilhas de estudo, vendas de cursos, controle financeiro, painéis administrativos, automação de processos e integração com gateways de pagamento. 

Totalmente baseado em Laravel 12, TailwindCSS e tecnologias modernas, proporcionando escalabilidade, segurança e facilidade de uso para alunos, gestores, afiliados, tutores e parceiros.

## 2. Arquitetura e Stack Tecnológica

### Backend
- **Framework**: Laravel 12 (PHP 8.3+)

### Frontend
- **Templates**: Blade
- **CSS**: TailwindCSS
- **JavaScript**: Alpine.js
- **Componentes dinâmicos**: Livewire ou FilamentPHP (opcional)

### Banco de Dados
- **Opções**: MySQL, MariaDB ou PostgreSQL

### Autenticação
- **Opções**: Laravel Breeze, Fortify ou Jetstream

### Comunicação
- **Notificações**: Email, SMS, WhatsApp
- **APIs**: Laravel Sanctum para autenticação externa

### Integrações
- **Uploads**: Laravel Media Library
- **Pagamentos**: Asaas, Gerencianet, Stripe, PagSeguro
- **Email Marketing**: Mailgun, Sendgrid, API externa

### Dashboards e Relatórios
- **Gráficos**: Chart.js ou ApexCharts

### Monitoramento e Segurança
- **Logs e Auditoria**: Laravel Auditing, Telescope
- **Permissões**: Spatie Laravel-Permission

## 3. Estrutura de Pastas e Módulos

```
/app
├── Controllers/
├── Models/
├── Services/
└── Policies/

/resources/views
├── layouts/
├── components/
├── dashboard/
├── financeiro/
├── aluno/
├── provas/
├── marketing/
└── ...

/public/assets

/database/migrations
```

## 4. Menus e Funcionalidades (Sidebar)

### 📊 Gestão
- Administradores
- Alunos
- Categorias
- Cupons de Desconto
- Gerir Presenciais
- Depoimentos
- Landing Pages
- Leads
- Instituição
- Marcadores
- Salas
- Tipos
- Vendas

### 💻 Produtos Digitais
- Produtos Elite
- Meus Produtos
- Produtos Externos
- Produtos Download

### 🏢 Produtos Físicos
- Cursos presenciais

### 🤝 Afiliados
- Consulta
- Saques e Comissões
- Vendas

### 👨‍🏫 Tutor e Produtor
- Consulta
- Saques e Comissões
- Vendas

### 📧 Email Marketing
- Campanhas
- Enviar
- Histórico

### ⚙️ Configurações
- Certificado
- Dados da Empresa
- Menu
- Mídias
- Páginas
- Sessões Extras

### 💰 Financeiro
- Contratos
- Boletos
- Cobranças
- Receitas
- Despesas
- Relatórios
- NF-e
- Políticas
- Conciliação
- Dashboard

### 📈 Relatórios
- Alunos
- Cursos
- Vendas
- Comissões
- Rankings

### 🔧 Ferramentas e Sair

## 5. Descrição dos Principais Módulos

### Portal de Vendas
- Landing pages
- Catálogo de produtos
- Filtros avançados
- Checkout otimizado
- Sistema de cupons
- Matrícula automática

### Painel do Aluno
- Acompanhamento de progresso
- Central de avisos
- Certificados digitais
- Histórico de pagamentos
- Biblioteca de documentos

### Portal de Estudo
- Trilhas de aprendizagem
- Aulas em vídeo/texto
- Materiais complementares
- Sistema de avaliações
- Controle de acesso por módulo

### Prova Online
- Geração automática de avaliações
- Timer configurável
- Sistema anti-fraude
- Logs detalhados
- Correção automática e manual

### Monitoramento
- Registro completo de ações do aluno
- Logs de acesso
- Progresso detalhado
- Histórico de provas
- Rastreamento de pagamentos

## 6. Módulo Financeiro

### Gestão de Contratos
- Contratos e mensalidades
- Sistema de reajustes
- Bolsas e descontos
- Gestão de inadimplência

### Cobrança e Pagamentos
- Boletos e faturas automáticos
- Integração CNAB
- Múltiplos gateways de pagamento
- Baixa automática
- Conciliação bancária

### Relatórios Financeiros
- Fluxo de caixa
- Aging de recebíveis
- DRE (Demonstrativo de Resultado)
- Ticket médio
- Indicadores financeiros

### Fiscal
- Emissão de NF-e e NFS-e
- Integrações fiscais
- Relatórios tributários

### Políticas e Configurações
- Juros e multas
- Políticas de desconto
- Regras de negociação
- Processo de cancelamento

### Controle de Acesso
- Perfis por setor
- Logs de auditoria
- Rastreabilidade completa

### Portal do Cliente
- Área financeira do aluno
- Portal do responsável financeiro
- Relatórios exportáveis
- Histórico de transações

### Dashboard
- Indicadores em tempo real
- Gráficos interativos
- Alertas automáticos

## 7. Banco de Dados (Entidades)

### Principais Tabelas
```
users, roles, courses, modules, lessons, products, orders, payments, 
contracts, invoices, coupons, affiliates, withdrawals, institutions, 
testimonials, categories, tags, rooms, types, leads, landing_pages, 
pages, sections, settings, logs, activities, documents
```

## 8. Design e UX/UI

### Características Visuais
- **Estilo**: Visual clean e moderno
- **Temas**: Modo claro e escuro
- **Layout**: Sidebar com ícones e tooltips
- **Dashboard**: Gráficos e indicadores interativos
- **Responsividade**: Totalmente responsivo (TailwindCSS)

### Estrutura Técnica
- **Componentização**: Blade components para sidebar, cards e alertas
- **Interatividade**: Livewire para recursos dinâmicos
- **Modo Noturno**: Toggle com ícones de sol/lua

## 9. Roadmap e Próximos Passos

### Fase 1: Preparação
1. ✅ Refinar funcionalidades (MVP e backlog)
2. 🔄 Criar repositório, instalar stack base (Laravel, Tailwind, Breeze)
3. 🔄 Modelagem inicial do banco de dados

### Fase 2: Desenvolvimento Base
4. 🔄 Montar layout base (Blade e Tailwind)
5. 🔄 Priorizar módulos do MVP:
   - Sistema de vendas
   - Painel do aluno
   - Painel financeiro
   - Sistema de provas
   - Sistema de logs

### Fase 3: Integrações
6. ⏳ Integrar pagamentos e relatórios
7. ⏳ Implementar monitoramento, automação e notificações

### Fase 4: Finalização
8. ⏳ Testes, segurança, documentação
9. ⏳ Lançamento MVP

### Funcionalidades Especiais
- ✅ Sistema deve ter modo noturno
- ✅ Mudança de modo através de ícone com "sol" e "lua"

---

**Documento gerado por IA - Certificadora Faculdade Anasps - 2025**