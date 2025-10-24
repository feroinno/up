// Логика для экрана выдачи
class IssuanceManager {
    constructor() {
        this.readers = [
            { id: 1, name: 'Иванов Иван Иванович', canBorrow: true },
            { id: 2, name: 'Петров Петр Петрович', canBorrow: true },
            { id: 3, name: 'Сидоров Алексей Владимирович', canBorrow: false },
            { id: 4, name: 'Кузнецова Мария Сергеевна', canBorrow: true }
        ];

        this.initEventListeners();
    }

    initEventListeners() {
        const readerSearch = document.getElementById('reader_search');
        if (readerSearch) {
            readerSearch.addEventListener('input', this.handleReaderSearch.bind(this));
        }

        const issuanceForm = document.getElementById('issuanceForm');
        if (issuanceForm) {
            issuanceForm.addEventListener('submit', this.handleIssuanceSubmit.bind(this));
        }
    }

    handleReaderSearch(event) {
        const query = event.target.value.toLowerCase();
        const resultsContainer = document.getElementById('reader_results');

        if (query.length < 2) {
            utils.hideElement(resultsContainer);
            return;
        }

        const filteredReaders = this.readers.filter(reader =>
            reader.name.toLowerCase().includes(query) && reader.canBorrow
        );

        this.displaySearchResults(filteredReaders, resultsContainer);
    }

    displaySearchResults(readers, container) {
        if (readers.length === 0) {
            container.innerHTML = '<div class="search-result-item">Читатели не найдены</div>';
        } else {
            container.innerHTML = readers.map(reader =>
                `<div class="search-result-item" onclick="issuanceManager.selectReader(${reader.id}, '${reader.name}')">
                    ${reader.name}
                </div>`
            ).join('');
        }
        utils.showElement(container);
    }

    selectReader(readerId, readerName) {
        document.getElementById('selected_reader').value = readerName;
        document.getElementById('selected_reader_id').value = readerId;
        utils.hideElement(document.getElementById('reader_results'));
        document.getElementById('reader_search').value = '';
    }

    handleIssuanceSubmit(event) {
        event.preventDefault();

        const selectedReaderId = document.getElementById('selected_reader_id').value;
        const selectedBooks = Array.from(document.getElementById('books').selectedOptions)
            .map(option => option.text);

        if (!selectedReaderId) {
            alert('Пожалуйста, выберите читателя');
            return;
        }

        if (selectedBooks.length === 0) {
            alert('Выберите хотя бы одну книгу');
            return;
        }

        // В реальном приложении здесь был бы AJAX запрос
        console.log('Выдача книг:', {
            readerId: selectedReaderId,
            books: selectedBooks
        });

        alert(`Книги успешно выданы: ${selectedBooks.join(', ')}`);
        event.target.reset();
    }
}

const issuanceManager = new IssuanceManager();
