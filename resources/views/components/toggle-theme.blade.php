<button @click="toggleDarkMode()" 
        class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700 transition-colors"
        title="Alternar tema">
    <i x-show="!darkMode" class="fas fa-moon text-lg"></i>
    <i x-show="darkMode" class="fas fa-sun text-lg"></i>
</button>