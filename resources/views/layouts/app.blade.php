<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотечная система</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .nav {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
            position: relative;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            color: #bdc3c7;
            text-decoration: none;
            padding: 0.5rem 1rem;
            transition: all 0.3s;
            display: block;
            border-radius: 4px;
            cursor: pointer;
        }

        .nav-link:hover {
            color: white;
            background-color: #34495e;
        }

        .nav-link.main-link {
            font-weight: bold;
            background-color: #34495e;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 4px;
            top: 100%;
            left: 0;
            /* Важно: добавляем отступ чтобы можно было переместить курсор */
            margin-top: 5px;
        }

        /* Создаем невидимый элемент для плавного перехода */
        .dropdown::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            height: 10px; /* Зазор для перехода курсора */
            background: transparent;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown:hover .nav-link {
            background-color: #34495e;
            color: white;
        }

        .dropdown-content a {
            color: #2c3e50;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            border-bottom: 1px solid #ecf0f1;
            transition: background-color 0.3s;
        }

        .dropdown-content a:last-child {
            border-bottom: none;
        }

        .dropdown-content a:hover {
            background-color: #3498db;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        h2 {
            color: #34495e;
            margin-bottom: 1rem;
        }

        h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-success {
            background-color: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background-color: #219a52;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #2c3e50;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        .hidden {
            display: none;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: normal;
        }

        .search-results {
            border: 1px solid #ddd;
            border-radius: 4px;
            max-height: 200px;
            overflow-y: auto;
            background: white;
            position: absolute;
            width: 100%;
            z-index: 1000;
            display: none;
        }

        .search-result-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .search-result-item:hover {
            background-color: #f8f9fa;
        }

        .search-container {
            position: relative;
        }

        .chart-container {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }

        .stat-card {
            color: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .stat-card:nth-child(1) { background: #3498db; }
        .stat-card:nth-child(2) { background: #27ae60; }
        .stat-card:nth-child(3) { background: #e74c3c; }
        .stat-card:nth-child(4) { background: #f39c12; }

        /* Стили для активной страницы */
        .nav-link.active {
            color: white;
            background-color: #3498db;
        }

        /* Анимация для выпадающих списков */
        .dropdown-content {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .nav {
                flex-direction: column;
                gap: 1rem;
            }

            .dropdown-content {
                position: static;
                box-shadow: none;
                background-color: transparent;
                margin-top: 0;
                display: none;
            }

            .dropdown-content a {
                color: #bdc3c7;
                padding: 0.5rem 1rem;
                border-bottom: 1px solid #34495e;
            }

            .dropdown-content a:hover {
                background-color: #34495e;
                color: white;
            }

            .dropdown.active .dropdown-content {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Библиотечная система</h1>
        <nav class="nav">
            <!-- Главная -->
            <div class="nav-item">
                <a href="{{ route('home') }}" class="nav-link main-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Главная
                </a>
            </div>

            <!-- Элементы -->
            <div class="dropdown">
                <a href="#" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                    Элементы ▼
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('items.authors') }}" class="{{ request()->routeIs('items.authors') ? 'active' : '' }}">Авторы</a>
                    <a href="{{ route('items.books') }}" class="{{ request()->routeIs('items.books') ? 'active' : '' }}">Экземпляры</a>
                    <a href="{{ route('items.publishings') }}" class="{{ request()->routeIs('items.publishings') ? 'active' : '' }}">Издательства</a>
                    <a href="{{ route('items.types-of-books') }}" class="{{ request()->routeIs('items.types-of-books') ? 'active' : '' }}">Типы экземпляров</a>
                </div>
            </div>

            <!-- Читатели -->
            <div class="dropdown">
                <a href="#" class="nav-link {{ request()->routeIs('readers.*') ? 'active' : '' }}">
                    Читатели ▼
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('readers.groups') }}" class="{{ request()->routeIs('readers.groups') ? 'active' : '' }}">Группы</a>
                    <a href="{{ route('readers.readers') }}" class="{{ request()->routeIs('readers.readers') ? 'active' : '' }}">Читатели</a>
                </div>
            </div>

            <!-- Учет -->
            <div class="dropdown">
                <a href="#" class="nav-link {{ request()->routeIs('accounting.*') ? 'active' : '' }}">
                    Учет ▼
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('accounting.issuance') }}" class="{{ request()->routeIs('accounting.issuance') ? 'active' : '' }}">Выдача</a>
                    <a href="{{ route('accounting.return') }}" class="{{ request()->routeIs('accounting.return') ? 'active' : '' }}">Возврат</a>
                </div>
            </div>
        </nav>
    </div>

    <div class="container">
        @yield('content')
    </div>

    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.dropdown');

            // На мобильных устройствах делаем выпадающие списки по клику
            if (window.innerWidth <= 768) {
                dropdowns.forEach(dropdown => {
                    const link = dropdown.querySelector('.nav-link');
                    const content = dropdown.querySelector('.dropdown-content');

                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        // Закрываем другие открытые dropdown
                        dropdowns.forEach(otherDropdown => {
                            if (otherDropdown !== dropdown) {
                                otherDropdown.classList.remove('active');
                            }
                        });
                        // Переключаем текущий
                        dropdown.classList.toggle('active');
                    });
                });

                // Закрываем выпадающие списки при клике вне их
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.dropdown')) {
                        dropdowns.forEach(dropdown => {
                            dropdown.classList.remove('active');
                        });
                    }
                });
            }

            // Добавляем небольшую задержку для плавного перехода на десктопе
            if (window.innerWidth > 768) {
                dropdowns.forEach(dropdown => {
                    let hideTimeout;

                    dropdown.addEventListener('mouseenter', function() {
                        clearTimeout(hideTimeout);
                        const content = this.querySelector('.dropdown-content');
                        content.style.display = 'block';
                    });

                    dropdown.addEventListener('mouseleave', function() {
                        const content = this.querySelector('.dropdown-content');
                        hideTimeout = setTimeout(() => {
                            content.style.display = 'none';
                        }, 150); // Небольшая задержка перед скрытием
                    });
                });
            }
        });
    </script>
</body>
</html>
