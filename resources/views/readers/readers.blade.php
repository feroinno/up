@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Читатели</h1>

    <!-- Список читателей -->
    <div class="mb-2">
        <h2>Список читателей</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Тип</th>
                    <th>Группа</th>
                    <th>Может брать книги</th>
                </tr>
            </thead>
            <tbody>
                @foreach($readers as $reader)
                <tr>
                    <td>{{ $reader->id }}</td>
                    <td>{{ $reader->full_name }}</td>
                    <td>
                        @if($reader->type_of_reader === 'student')
                            Студент
                        @elseif($reader->type_of_reader === 'teacher')
                            Преподаватель
                        @else
                            Другой
                        @endif
                    </td>
                    <td>{{ $reader->group->name ?? '-' }}</td>
                    <td>{{ $reader->can_get_books ? 'Да' : 'Нет' }}</td>
                </tr>
                @endforeach
                @if($readers->count() == 0)
                <tr>
                    <td colspan="5" style="text-align: center;">Нет данных о читателях</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Форма добавления читателя -->
    <div class="mt-2">
        <h2>Добавить читателя</h2>
        <form id="readerForm" method="POST" action="{{ route('readers.store') }}">
            @csrf
            <div class="form-group">
                <label for="lastname">Фамилия *</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>

            <div class="form-group">
                <label for="firstname">Имя *</label>
                <input type="text" id="firstname" name="firstname" required>
            </div>

            <div class="form-group">
                <label for="patronymic">Отчество</label>
                <input type="text" id="patronymic" name="patronymic">
            </div>

            <div class="form-group">
                <label for="type_of_reader">Тип читателя *</label>
                <select id="type_of_reader" name="type_of_reader" required>
                    <option value="">Выберите тип</option>
                    <option value="student">Студент</option>
                    <option value="teacher">Преподаватель</option>
                    <option value="other">Другой</option>
                </select>
            </div>

            <div class="form-group hidden" id="groupField">
                <label for="group_id">Группа *</label>
                <select id="group_id" name="group_id">
                    <option value="">Выберите группу</option>
                    @foreach($groups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" id="can_get_books" name="can_get_books" checked>
                    Можно выдавать книги
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Добавить читателя</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const readerTypeSelect = document.getElementById('type_of_reader');
    const groupField = document.getElementById('groupField');

    readerTypeSelect.addEventListener('change', function() {
        if (this.value === 'student') {
            groupField.classList.remove('hidden');
        } else {
            groupField.classList.add('hidden');
        }
    });

    // Обработка отправки формы
    document.getElementById('readerForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Валидация
        const lastname = document.getElementById('lastname').value;
        const firstname = document.getElementById('firstname').value;
        const type = document.getElementById('type_of_reader').value;

        if (!lastname || !firstname || !type) {
            alert('Пожалуйста, заполните обязательные поля (отмечены *)');
            return;
        }

        if (type === 'student' && !document.getElementById('group_id').value) {
            alert('Для студента необходимо выбрать группу');
            return;
        }

        // В демо-режиме просто показываем сообщение
        alert('Читатель добавлен (демо-режим)');
        this.reset();
        groupField.classList.add('hidden');
    });
});
</script>
@endsection
