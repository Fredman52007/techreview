// main.js - клиентская логика сайта TechReview

// Ждём загрузки DOM
document.addEventListener('DOMContentLoaded', function() {
    // 1. Валидация формы регистрации
    const registerForm = document.querySelector('.register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const confirm = document.getElementById('confirm-password');
            const terms = document.getElementById('terms');
            let errorMsg = '';

            if (password.value.length < 8) {
                errorMsg = 'Пароль должен содержать минимум 8 символов';
                e.preventDefault();
            } else if (!/[A-Za-z]/.test(password.value) || !/[0-9]/.test(password.value)) {
                errorMsg = 'Пароль должен содержать буквы и цифры';
                e.preventDefault();
            } else if (password.value !== confirm.value) {
                errorMsg = 'Пароли не совпадают';
                e.preventDefault();
            } else if (!terms.checked) {
                errorMsg = 'Необходимо согласиться с условиями';
                e.preventDefault();
            }

            if (errorMsg) {
                showNotification(errorMsg, 'error');
            }
        });
    }

    // 2. Валидация формы авторизации (базовая)
    const authForm = document.querySelector('.auth-form');
    if (authForm) {
        authForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            if (!email.value || !password.value) {
                e.preventDefault();
                showNotification('Заполните все поля', 'error');
            }
        });
    }

    // 3. Подтверждение удаления в админ-панели
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить эту запись?')) {
                e.preventDefault();
            }
        });
    });

    // 4. Показ/скрытие пароля (для форм регистрации и входа)
    const passwordFields = document.querySelectorAll('input[type="password"]');
    passwordFields.forEach(field => {
        // Создаём кнопку-глаз
        const wrapper = field.parentElement;
        if (wrapper.classList.contains('input-group')) {
            const eyeBtn = document.createElement('i');
            eyeBtn.className = 'fas fa-eye-slash password-toggle';
            eyeBtn.style.position = 'absolute';
            eyeBtn.style.right = '15px';
            eyeBtn.style.top = '50%';
            eyeBtn.style.transform = 'translateY(-50%)';
            eyeBtn.style.cursor = 'pointer';
            eyeBtn.style.color = '#7f8c8d';
            wrapper.style.position = 'relative';
            wrapper.appendChild(eyeBtn);

            eyeBtn.addEventListener('click', function() {
                if (field.type === 'password') {
                    field.type = 'text';
                    eyeBtn.classList.remove('fa-eye-slash');
                    eyeBtn.classList.add('fa-eye');
                } else {
                    field.type = 'password';
                    eyeBtn.classList.remove('fa-eye');
                    eyeBtn.classList.add('fa-eye-slash');
                }
            });
        }
    });

    // 5. Уведомления (простой тост)
    function showNotification(message, type = 'info') {
        // Удаляем старое уведомление, если есть
        const oldToast = document.querySelector('.custom-toast');
        if (oldToast) oldToast.remove();

        const toast = document.createElement('div');
        toast.className = `custom-toast ${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close">&times;</button>
        `;
        document.body.appendChild(toast);

        // Стили уведомления (встроенные, чтобы не зависеть от CSS)
        toast.style.position = 'fixed';
        toast.style.bottom = '20px';
        toast.style.right = '20px';
        toast.style.backgroundColor = type === 'error' ? '#e74c3c' : '#3498db';
        toast.style.color = 'white';
        toast.style.padding = '12px 20px';
        toast.style.borderRadius = '8px';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '12px';
        toast.style.zIndex = '9999';
        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        toast.style.fontFamily = 'Roboto, sans-serif';
        
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.style.background = 'none';
        closeBtn.style.border = 'none';
        closeBtn.style.color = 'white';
        closeBtn.style.fontSize = '1.2rem';
        closeBtn.style.cursor = 'pointer';
        closeBtn.style.marginLeft = 'auto';
        
        closeBtn.addEventListener('click', () => toast.remove());
        setTimeout(() => toast.remove(), 4000);
    }

    // 6. Дополнительно: фильтрация новостей (для страницы news.php)
    const filterBtns = document.querySelectorAll('.filter-btn');
    const newsArticles = document.querySelectorAll('.news-article');
    if (filterBtns.length && newsArticles.length) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const category = this.innerText;
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                newsArticles.forEach(article => {
                    const catSpan = article.querySelector('.news-category');
                    if (category === 'Все новости' || (catSpan && catSpan.innerText === category)) {
                        article.style.display = 'grid';
                    } else {
                        article.style.display = 'none';
                    }
                });
            });
        });
    }
});