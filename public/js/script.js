// Основной JavaScript файл

document.addEventListener('DOMContentLoaded', function() {
    // Автозакрытие алертов через 5 секунд
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Валидация форм
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Заполните все обязательные поля');
            }
        });
    });

    // Проверка размера файла перед загрузкой
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const maxSize = 100 * 1024 * 1024; // 100MB
            if (this.files && this.files[0]) {
                if (this.files[0].size > maxSize) {
                    alert('Размер файла превышает 100MB');
                    this.value = '';
                }
            }
        });
    });

    // Ограничение количества скриншотов
    const screenshotsInput = document.getElementById('screenshots');
    if (screenshotsInput) {
        screenshotsInput.addEventListener('change', function() {
            if (this.files.length > 5) {
                alert('Можно загрузить максимум 5 скриншотов');
                this.value = '';
            }
        });
    }

    // Улучшение UX для рейтинга
    const ratingInputs = document.querySelectorAll('.rating-stars input[type="radio"]');
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Можно добавить визуальную обратную связь
            const form = this.closest('form');
            if (form) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.style.animation = 'pulse 0.5s';
                    setTimeout(() => {
                        submitBtn.style.animation = '';
                    }, 500);
                }
            }
        });
    });

    // Плавная прокрутка для якорных ссылок
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Подтверждение удаления
    document.querySelectorAll('a[onclick*="confirm"]').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Вы уверены?')) {
                e.preventDefault();
            }
        });
    });
});

// Функция для показа модального окна (если понадобится)
function showModal(title, content) {
    // Простая реализация модального окна
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <h2>${title}</h2>
            <p>${content}</p>
            <button onclick="this.closest('.modal').remove()">Закрыть</button>
        </div>
    `;
    document.body.appendChild(modal);
}

