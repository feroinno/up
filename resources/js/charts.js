// Логика для графиков на главной странице
class ChartsManager {
    constructor() {
        this.initCharts();
    }

    initCharts() {
        this.initBooksChart();
        this.initStatusChart();
    }

    initBooksChart() {
        const ctx = document.getElementById('booksChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь'],
                datasets: [{
                    label: 'Выдано книг',
                    data: [120, 150, 180, 200, 170, 190],
                    backgroundColor: '#3498db',
                    borderColor: '#2980b9',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Выдача книг за последние 6 месяцев'
                    }
                }
            }
        });
    }

    initStatusChart() {
        const ctx = document.getElementById('statusChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Выданы', 'В наличии', 'На ремонте'],
                datasets: [{
                    data: [300, 700, 50],
                    backgroundColor: [
                        '#e74c3c',
                        '#27ae60',
                        '#f39c12'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Состояние книжного фонда'
                    }
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    new ChartsManager();
});
