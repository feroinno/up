@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Главная страница библиотечной системы</h1>

    <div class="chart-grid">
        <div class="chart-container">
            <h3>Статистика выдачи книг за последние 6 месяцев</h3>
            <canvas id="booksChart" width="400" height="200"></canvas>
        </div>

        <div class="chart-container">
            <h3>Состояние книжного фонда</h3>
            <canvas id="statusChart" width="400" height="200"></canvas>
        </div>
    </div>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 2rem;">
        <div class="stat-card" style="background: #3498db; color: white; padding: 1rem; border-radius: 8px; text-align: center;">
            <h3>Всего книг</h3>
            <p style="font-size: 2rem; margin: 0;">{{ $stats['total_books'] ?? 0 }}</p>
        </div>
        <div class="stat-card" style="background: #27ae60; color: white; padding: 1rem; border-radius: 8px; text-align: center;">
            <h3>Всего читателей</h3>
            <p style="font-size: 2rem; margin: 0;">{{ $stats['total_readers'] ?? 0 }}</p>
        </div>
        <div class="stat-card" style="background: #e74c3c; color: white; padding: 1rem; border-radius: 8px; text-align: center;">
            <h3>Выдано книг</h3>
            <p style="font-size: 2rem; margin: 0;">{{ $stats['issued_books'] ?? 0 }}</p>
        </div>
        <div class="stat-card" style="background: #f39c12; color: white; padding: 1rem; border-radius: 8px; text-align: center;">
            <h3>Доступно книг</h3>
            <p style="font-size: 2rem; margin: 0;">{{ $stats['available_books'] ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // График выдачи книг
    const booksCtx = document.getElementById('booksChart').getContext('2d');
    const booksChart = new Chart(booksCtx, {
        type: 'bar',
        data: {
            labels: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь'],
            datasets: [{
                label: 'Количество выданных книг',
                data: [120, 150, 180, 200, 170, 190],
                backgroundColor: '#3498db'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // График состояния книг
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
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
            responsive: true
        }
    });
});
</script>
@endsection
