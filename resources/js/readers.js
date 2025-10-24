// Логика для экрана читателей
class ReadersManager {
    constructor() {
        this.initEventListeners();
    }

    initEventListeners() {
        const readerTypeSelect = document.getElementById('reader_type');
        if (readerTypeSelect) {
            readerTypeSelect.addEventListener('change', this.handleReaderTypeChange.bind(this));
        }

        const readerForm = document.getElementById('readerForm');
        if (readerForm) {
            readerForm.addEventListener('submit', this.handleReaderSubmit.bind(this));
        }
    }

    handleReaderTypeChange(event) {
        const groupField = document.getElementById('groupField');
        if (event.target.value === 'student') {
            utils.showElement(groupField);
        } else {
            utils.hideElement(groupField);
        }
    }

    handleReaderSubmit(event) {
        event.preventDefault();

        const formData = new FormData(event.target);
        const readerData = {
            name: formData.get('name'),
            type: formData.get('reader_type'),
            group: formData.get('group'),
            canBorrow: formData.get('can_borrow') === 'on'
        };

        // В реальном приложении здесь был бы AJAX запрос
        console.log('Данные читателя:', readerData);
        alert('Читатель успешно добавлен!');
        event.target.reset();
        utils.hideElement(document.getElementById('groupField'));
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    new ReadersManager();
});
