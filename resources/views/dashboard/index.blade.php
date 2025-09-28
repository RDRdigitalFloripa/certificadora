@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Cards de Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-dashboard-card 
            title="Total de Alunos" 
            value="2847" 
            icon="fas fa-users" 
            color="primary"
            trend="up"
            trend-value="12%" />
        
        <x-dashboard-card 
            title="Cursos Ativos" 
            value="156" 
            icon="fas fa-graduation-cap" 
            color="success"
            trend="up"
            trend-value="8%" />
        
        <x-dashboard-card 
            title="Receita Mensal" 
            value="R$ 89.450" 
            icon="fas fa-chart-line" 
            color="warning"
            trend="up"
            trend-value="15%" />
        
        <x-dashboard-card 
            title="Certificados Emitidos" 
            value="1234" 
            icon="fas fa-certificate" 
            color="danger"
            trend="down"
            trend-value="3%" />
    </div>

    <!-- Gráficos e Relatórios -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Gráfico de Vendas -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Vendas dos Últimos 6 Meses</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-primary-100 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400 rounded-full">
                        Mensal
                    </button>
                    <button class="px-3 py-1 text-xs text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full">
                        Semanal
                    </button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Gráfico de Cursos Mais Populares -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Cursos Mais Populares</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-primary-100 dark:bg-primary-900/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-code text-primary-600 dark:text-primary-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Desenvolvimento Web</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">1234 alunos</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ App\Helpers\CurrencyHelper::format(25890) }}</p>
                        <p class="text-xs text-green-600 dark:text-green-400">+12%</p>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-bar text-green-600 dark:text-green-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Marketing Digital</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">987 alunos</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ App\Helpers\CurrencyHelper::format(18450) }}</p>
                        <p class="text-xs text-green-600 dark:text-green-400">+8%</p>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-paint-brush text-yellow-600 dark:text-yellow-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Design Gráfico</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">756 alunos</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ App\Helpers\CurrencyHelper::format(14230) }}</p>
                        <p class="text-xs text-red-600 dark:text-red-400">-3%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Atividades Recentes -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Atividades Recentes</h3>
        <div class="space-y-4">
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-plus text-blue-600 dark:text-blue-400 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900 dark:text-white">
                        <span class="font-medium">João Silva</span> se inscreveu no curso 
                        <span class="font-medium">Desenvolvimento Web Completo</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Há 2 minutos</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-green-100 dark:bg-green-900/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-certificate text-green-600 dark:text-green-400 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900 dark:text-white">
                        <span class="font-medium">Maria Santos</span> concluiu o curso 
                        <span class="font-medium">Marketing Digital Avançado</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Há 15 minutos</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-dollar-sign text-yellow-600 dark:text-yellow-400 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900 dark:text-white">
                        Nova venda de <span class="font-medium">{{ App\Helpers\CurrencyHelper::format(297) }}</span> para o curso 
                        <span class="font-medium">Design UX/UI</span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Há 1 hora</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuração do gráfico de vendas
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Vendas (R$)',
                data: [45000, 52000, 48000, 61000, 55000, 67000],
                borderColor: '#0051A0',
                backgroundColor: 'rgba(0, 81, 160, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection