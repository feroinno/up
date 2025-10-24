// Основной файл JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация всех компонентов
    console.log('Библиотечная система загружена');
});

// Утилиты
const utils = {
    showElement: (element) => {
        element.classList.remove('hidden');
    },

    hideElement: (element) => {
        element.classList.add('hidden');
    },

    toggleElement: (element) => {
        element.classList.toggle('hidden');
    },

    formatDate: (date) => {
        return new Date(date).toLocaleDateString('ru-RU');
    }
};
