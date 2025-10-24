@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Выдача экземпляров</h1>

    <form id="issuanceForm" method="POST" action="{{ route('accounting.issue') }}">
        @csrf
        <input type="hidden" id="selected_reader_id" name="reader_id">

        <div class="form-group search-container">
            <label for="reader_search">Поиск читателя *</label>
            <input type="text" id="reader_search" name="reader_search" placeholder="Введите ФИО читателя">
            <div id="reader_results" class="search-results"></div>
            <small>Появятся только читатели, которым можно выдавать книги</small>
        </div>

        <div class="form-group">
            <label for="selected_reader">Выбранный читатель</label>
            <input type="text" id="selected_reader" readonly>
        </div>

        <div class="form-group">
            <label for="books">Выберите книги для выдачи *</label>
            <select id="books" name="book_ids[]" multiple style="height: 200px;">
                @foreach($books as $book)
                    @if($book->is_available)
                    <option value="{{ $book->id }}">
                        {{ $book->fullname }} (ID: {{ $book->id }}) - {{ $book->author->full_name }} - Доступно: {{ $book->available_count }}
                    </option>
                    @endif
                @endforeach
            </select>
            <small>Для выбора нескольких книг удерживайте Ctrl</small>
        </div>

        <button type="submit" class="btn btn-success">Выдать книги</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const readers = @json($readers);
    const readerSearch = document.getElementById('reader_search');
    const readerResults = document.getElementById('reader_results');
    const selectedReader = document.getElementById('selected_reader');
    const selectedReaderId = document.getElementById('selected_reader_id');

    readerSearch.addEventListener('input', function() {
        const query = this.value.toLowerCase();

        if (query.length < 2) {
            readerResults.style.display = 'none';
            return;
        }

        const filteredReaders = readers.filter(reader =>
            reader.full_name.toLowerCase().includes(query) && reader.can_get_books
        );

        if (filteredReaders.length > 0) {
            readerResults.innerHTML = filteredReaders.map(reader =>
                `<div class="search-result-item" onclick="selectReader(${reader.id}, '${reader.full_name}')">
                    ${reader.full_name}
                </div>`
            ).join('');
            readerResults.style.display = 'block';
        } else {
            readerResults.innerHTML = '<div class="search-result-item">Читатели не найдены</div>';
            readerResults.style.display = 'block';
        }
    });

    window.selectReader = function(readerId, readerName) {
        selectedReader.value = readerName;
        selectedReaderId.value = readerId;
        readerResults.style.display = 'none';
        readerSearch.value = '';
    };

    // Обработка отправки формы
    document.getElementById('issuanceForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const readerId = selectedReaderId.value;
        const selectedBooks = Array.from(document.getElementById('books').selectedOptions)
            .map(option => option.value);

        if (!readerId) {
            alert('Пожалуйста, выберите читателя');
            return;
        }

        if (selectedBooks.length === 0) {
            alert('Выберите хотя бы одну книгу');
            return;
        }

        // В демо-режиме просто показываем сообщение
        const bookNames = Array.from(document.getElementById('books').selectedOptions)
            .map(option => option.text);

        alert(`Книги выданы читателю (демо-режим):\n${bookNames.join('\n')}`);
        this.reset();
        selectedReaderId.value = '';
    });
});
</script>
@endsection
