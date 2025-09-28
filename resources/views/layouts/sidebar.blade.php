<!-- Sidebar -->
<aside class="fixed inset-y-0 left-0 z-30 flex flex-col transition-all duration-300 transform bg-primary-500 dark:bg-primary-600"
       :class="{
           'w-64': (!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile),
           'w-16': sidebarCollapsed && !isMobile,
           '-translate-x-full': !sidebarOpen && isMobile,
           'translate-x-0': sidebarOpen && isMobile
       }">
    
    <!-- Logo Section -->
    <div class="flex items-center justify-left h-16 px-4 bg-primary-600 dark:bg-primary-700">
        <div class="flex items-center space-x-3" :class="{ 'justify-center': sidebarCollapsed && !isMobile }">
            <!-- Logo Icon -->
            <div class="flex-shrink-0">
                <img src="{{ asset('images/Loos-certificadora-horizontal-site.png') }}" 
                     alt="Faculdade Anasps - Certificadora RPPS" 
                     class="h-10 w-auto object-contain">
            </div>
            
            <!-- Logo Text -->
            <div x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                 x-transition:enter="transition-opacity ease-in duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-out duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="text-white">
                <!-- <div class="font-display font-semibold text-sm leading-tight">
                    <div class="text-white font-bold">Faculdade Anasps</div>
                    <div class="text-xs text-yellow-400 font-bold">CERTIFICADORA RPPS</div>
                </div> -->
            </div>
        </div>
        
        <!-- Close button for mobile -->
        <button x-show="isMobile && sidebarOpen" 
                @click="closeSidebar()"
                class="ml-auto p-1 text-white hover:bg-primary-700 rounded">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group {{ request()->routeIs('dashboard') ? 'bg-primary-600 dark:bg-primary-700' : '' }}"
           :title="sidebarCollapsed && !isMobile ? 'Dashboard' : ''">
            <i class="fas fa-tachometer-alt flex-shrink-0 w-5 h-5"></i>
            <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                  class="ml-3">Dashboard</span>
        </a>
        
        <!-- Gestão -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Gestão' : ''">
                <i class="fas fa-chart-bar flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Gestão</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-users-cog', 'text' => 'Administradores', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-user-graduate', 'text' => 'Alunos', 'route' => 'alunos.index'])
                @include('components.sidebar-item', ['icon' => 'fas fa-building', 'text' => 'Empresas', 'route' => 'empresas.index'])
                @include('components.sidebar-item', ['icon' => 'fas fa-tags', 'text' => 'Categorias', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-ticket-alt', 'text' => 'Cupons de Desconto', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-chalkboard-teacher', 'text' => 'Gerir Presenciais', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-quote-right', 'text' => 'Depoimentos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-pager', 'text' => 'Landing Pages', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-user-plus', 'text' => 'Leads', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-university', 'text' => 'Instituição', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-bookmark', 'text' => 'Marcadores', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-door-open', 'text' => 'Salas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-list', 'text' => 'Tipos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-shopping-cart', 'text' => 'Vendas', 'route' => '#'])
            </div>
        </div>

        <!-- Cursos Digitais -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Cursos Digitais' : ''">
                <i class="fas fa-laptop flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Cursos Digitais</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-crown', 'text' => 'Cursos Elite', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-box', 'text' => 'Meus Cursos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-external-link-alt', 'text' => 'Cursos Externos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-download', 'text' => 'Cursos Download', 'route' => '#'])
            </div>
        </div>

        <!-- Cursos Físicos -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Cursos Físicos' : ''">
                <i class="fas fa-building flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Cursos Físicos</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-chalkboard', 'text' => 'Cursos Presenciais', 'route' => '#'])
            </div>
        </div>

        <!-- Afiliados -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Afiliados' : ''">
                <i class="fas fa-handshake flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Afiliados</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-search', 'text' => 'Consulta', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-money-bill-wave', 'text' => 'Saques e Comissões', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-chart-line', 'text' => 'Vendas', 'route' => '#'])
            </div>
        </div>

        <!-- Tutor e Produtor -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Tutor e Produtor' : ''">
                <i class="fas fa-user-tie flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Tutor e Produtor</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-search', 'text' => 'Consulta', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-money-bill-wave', 'text' => 'Saques e Comissões', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-chart-line', 'text' => 'Vendas', 'route' => '#'])
            </div>
        </div>

        <!-- Email Marketing -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Email Marketing' : ''">
                <i class="fas fa-envelope flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Email Marketing</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-bullhorn', 'text' => 'Campanhas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-paper-plane', 'text' => 'Enviar', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-history', 'text' => 'Histórico', 'route' => '#'])
            </div>
        </div>

        <!-- Configurações -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Configurações' : ''">
                <i class="fas fa-cog flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Configurações</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-certificate', 'text' => 'Certificado', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-building', 'text' => 'Dados da Empresa', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-bars', 'text' => 'Menu', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-photo-video', 'text' => 'Mídias', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-file-alt', 'text' => 'Páginas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-plus-circle', 'text' => 'Sessões Extras', 'route' => '#'])
            </div>
        </div>

        <!-- Financeiro -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Financeiro' : ''">
                <i class="fas fa-dollar-sign flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Financeiro</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-file-contract', 'text' => 'Contratos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-file-invoice', 'text' => 'Boletos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-credit-card', 'text' => 'Cobranças', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-arrow-up', 'text' => 'Receitas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-arrow-down', 'text' => 'Despesas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-chart-pie', 'text' => 'Relatórios', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-receipt', 'text' => 'NF-e', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-gavel', 'text' => 'Políticas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-balance-scale', 'text' => 'Conciliação', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-tachometer-alt', 'text' => 'Dashboard', 'route' => '#'])
            </div>
        </div>

        <!-- Relatórios -->
        <div x-data="{ open: false }">
            <button @click="open = !open" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Relatórios' : ''">
                <i class="fas fa-chart-line flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3 flex-1 text-left">Relatórios</span>
                <i x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                   :class="open ? 'fa-chevron-down' : 'fa-chevron-right'" 
                   class="fas ml-auto text-xs"></i>
            </button>
            
            <div x-show="open && ((!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile))" 
                 x-transition:enter="transition-all ease-out duration-200"
                 x-transition:enter-start="opacity-0 max-h-0"
                 x-transition:enter-end="opacity-100 max-h-96"
                 x-transition:leave="transition-all ease-in duration-150"
                 x-transition:leave-start="opacity-100 max-h-96"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="ml-8 mt-1 space-y-1 overflow-hidden">
                @include('components.sidebar-item', ['icon' => 'fas fa-user-graduate', 'text' => 'Alunos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-book', 'text' => 'Cursos', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-shopping-cart', 'text' => 'Vendas', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-percentage', 'text' => 'Comissões', 'route' => '#'])
                @include('components.sidebar-item', ['icon' => 'fas fa-trophy', 'text' => 'Rankings', 'route' => '#'])
            </div>
        </div>

        <!-- Ferramentas -->
        <a href="#" 
           class="flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-primary-600 dark:hover:bg-primary-700 rounded-lg transition-colors group"
           :title="sidebarCollapsed && !isMobile ? 'Ferramentas' : ''">
            <i class="fas fa-tools flex-shrink-0 w-5 h-5"></i>
            <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                  class="ml-3">Ferramentas</span>
        </a>

    </nav>

    <!-- Footer/Logout -->
    <div class="p-4 border-t border-primary-600 dark:border-primary-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center px-3 py-2 text-sm font-medium text-white hover:bg-red-600 rounded-lg transition-colors group"
                    :title="sidebarCollapsed && !isMobile ? 'Sair' : ''">
                <i class="fas fa-sign-out-alt flex-shrink-0 w-5 h-5"></i>
                <span x-show="(!sidebarCollapsed && !isMobile) || (sidebarOpen && isMobile)" 
                      class="ml-3">Sair</span>
            </button>
        </form>
    </div>
</aside>