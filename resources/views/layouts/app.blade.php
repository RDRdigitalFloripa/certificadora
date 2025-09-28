<!DOCTYPE html>
<html lang="pt-BR" x-data="{ 
    sidebarOpen: false, 
    sidebarCollapsed: false, 
    isMobile: window.innerWidth < 1024,
    darkMode: localStorage.getItem('darkMode') === 'true' || (localStorage.getItem('darkMode') === null ? window.matchMedia('(prefers-color-scheme: dark)').matches : false),
    
    init() {
        this.updateTheme();
        this.handleResize();
        window.addEventListener('resize', () => this.handleResize());
    },
    
    handleResize() {
        this.isMobile = window.innerWidth < 1024;
        if (!this.isMobile) {
            this.sidebarOpen = false;
        }
    },
    
    toggleSidebar() {
        if (this.isMobile) {
            this.sidebarOpen = !this.sidebarOpen;
        } else {
            this.sidebarCollapsed = !this.sidebarCollapsed;
        }
    },
    
    closeSidebar() {
        this.sidebarOpen = false;
    },
    
    toggleDarkMode() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('darkMode', this.darkMode);
        this.updateTheme();
    },
    
    updateTheme() {
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}" :class="darkMode ? 'dark' : ''" x-init="init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Prevenção de flash de conteúdo não-estilizado (FOUC) -->
    <script>
        // Aplica o tema imediatamente para evitar flash
        (function() {
            const darkMode = localStorage.getItem('darkMode') === 'true' || 
                           (localStorage.getItem('darkMode') === null && 
                            window.matchMedia('(prefers-color-scheme: dark)').matches);
            
            if (darkMode) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    
    <title>{{ config('app.name', 'Faculdade Anasps') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|poppins:300,400,500,600,700" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js - Carregado após os outros scripts -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        
        <!-- Overlay para mobile -->
        <div x-show="sidebarOpen && isMobile" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeSidebar()"
             class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
             style="display: none;"></div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden transition-all duration-300"
             :class="{
                 'lg:ml-64': !sidebarCollapsed && !isMobile,
                 'lg:ml-16': sidebarCollapsed && !isMobile,
                 'ml-0': isMobile
             }">
            
            <!-- Header -->
            @include('partials.header')
            
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
                <div class="p-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts adicionais -->
    @stack('scripts')
</body>
</html>