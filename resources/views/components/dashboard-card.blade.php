@props(['title', 'value', 'icon', 'color' => 'primary', 'trend' => null, 'trendValue' => null])

<div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-md transition-shadow">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
            
            @if($trend && $trendValue)
                <div class="flex items-center mt-2">
                    @if($trend === 'up')
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 dark:text-green-400">+{{ $trendValue }}</span>
                    @elseif($trend === 'down')
                        <i class="fas fa-arrow-down text-red-500 text-xs mr-1"></i>
                        <span class="text-xs text-red-600 dark:text-red-400">-{{ $trendValue }}</span>
                    @else
                        <i class="fas fa-minus text-gray-500 text-xs mr-1"></i>
                        <span class="text-xs text-gray-600 dark:text-gray-400">{{ $trendValue }}</span>
                    @endif
                    <span class="text-xs text-gray-500 dark:text-gray-400 ml-1">vs mês anterior</span>
                </div>
            @endif
        </div>
        
        <div class="flex-shrink-0">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center
                @if($color === 'primary') bg-primary-100 dark:bg-primary-900/20
                @elseif($color === 'success') bg-green-100 dark:bg-green-900/20
                @elseif($color === 'warning') bg-yellow-100 dark:bg-yellow-900/20
                @elseif($color === 'danger') bg-red-100 dark:bg-red-900/20
                @else bg-gray-100 dark:bg-gray-700
                @endif">
                <i class="{{ $icon }} text-lg
                    @if($color === 'primary') text-primary-600 dark:text-primary-400
                    @elseif($color === 'success') text-green-600 dark:text-green-400
                    @elseif($color === 'warning') text-yellow-600 dark:text-yellow-400
                    @elseif($color === 'danger') text-red-600 dark:text-red-400
                    @else text-gray-600 dark:text-gray-400
                    @endif"></i>
            </div>
        </div>
    </div>
</div>