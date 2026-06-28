// Файл: assets/js/main.js

// ============================================
// СЛАЙДЕР
// ============================================
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

function initSlider() {
    if (slides.length === 0) return;
    
    const dotsContainer = document.getElementById('sliderDots');
    if (dotsContainer) {
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('span');
            dot.className = 'dot' + (i === 0 ? ' active' : '');
            dot.addEventListener('click', function() {
                goToSlide(i);
            });
            dotsContainer.appendChild(dot);
        }
    }
    
    setInterval(function() {
        changeSlide(1);
    }, 3000);
}

function changeSlide(direction) {
    if (slides.length === 0) return;
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    updateSlider();
}

function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlide = index;
    updateSlider();
}

function updateSlider() {
    if (slides.length === 0) return;
    
    const slider = document.querySelector('.slider');
    if (slider) {
        slider.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
    }
    
    const dots = document.querySelectorAll('.dot');
    dots.forEach(function(dot, index) {
        if (index === currentSlide) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

document.addEventListener('DOMContentLoaded', initSlider);

// ============================================
// ВАЛИДАЦИЯ ФОРМЫ РЕГИСТРАЦИИ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const passwordConfirm = document.getElementById('password_confirm');
            
            if (password.value !== passwordConfirm.value) {
                e.preventDefault();
                alert('Пароли не совпадают');
                passwordConfirm.focus();
                return false;
            }
        });
    }
});

// ============================================
// АНИМАЦИЯ КАРТОЧЕК ПРИ СКРОЛЛЕ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });
        
        cards.forEach(function(card) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    } else {
        cards.forEach(function(card) {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }
});

// ============================================
// ВАЛИДАЦИЯ ТЕЛЕФОНА
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            let formatted = '';
            if (value.length > 0) {
                formatted = '8';
                if (value.length > 1) {
                    formatted += '(' + value.substring(1, 4);
                }
                if (value.length > 4) {
                    formatted += ')' + value.substring(4, 7);
                }
                if (value.length > 7) {
                    formatted += '-' + value.substring(7, 9);
                }
                if (value.length > 9) {
                    formatted += '-' + value.substring(9, 11);
                }
            }
            
            this.value = formatted;
        });
        
        phoneInput.addEventListener('blur', function() {
            if (this.value.length > 0 && this.value.length < 16) {
                this.style.borderColor = '#DC143C';
            } else if (this.value.length === 16) {
                this.style.borderColor = '#006400';
            }
        });
        
        phoneInput.addEventListener('focus', function() {
            this.style.borderColor = '#DAA520';
        });
    }
});

// ============================================
// ВАЛИДАЦИЯ ДАТЫ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('start_date');
    if (dateInput) {
        dateInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            
            if (value.length > 8) {
                value = value.substring(0, 8);
            }
            
            let formatted = '';
            if (value.length > 0) {
                formatted = value.substring(0, 2);
                if (value.length > 2) {
                    formatted += '.' + value.substring(2, 4);
                }
                if (value.length > 4) {
                    formatted += '.' + value.substring(4, 8);
                }
            }
            
            this.value = formatted;
        });
        
        dateInput.addEventListener('blur', function() {
            if (this.value.length > 0 && this.value.length < 10) {
                this.style.borderColor = '#DC143C';
            } else if (this.value.length === 10) {
                const parts = this.value.split('.');
                if (parts.length === 3) {
                    const day = parseInt(parts[0]);
                    const month = parseInt(parts[1]);
                    const year = parseInt(parts[2]);
                    const date = new Date(year, month - 1, day);
                    if (date.getDate() === day && date.getMonth() === month - 1 && date.getFullYear() === year) {
                        this.style.borderColor = '#006400';
                    } else {
                        this.style.borderColor = '#DC143C';
                    }
                }
            }
        });
        
        dateInput.addEventListener('focus', function() {
            this.style.borderColor = '#DAA520';
        });
    }
});

// ============================================
// УПРАВЛЕНИЕ ФОРМОЙ ОТЗЫВА
// ============================================
function showReviewForm(id) {
    var form = document.getElementById('reviewForm_' + id);
    var btn = document.getElementById('reviewBtn_' + id);
    
    if (form) {
        form.style.display = 'block';
        if (btn) {
            btn.style.display = 'none';
        }
        var textarea = form.querySelector('textarea');
        if (textarea) {
            setTimeout(function() {
                textarea.focus();
                textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            }, 100);
        }
    }
}

function hideReviewForm(id) {
    var form = document.getElementById('reviewForm_' + id);
    var btn = document.getElementById('reviewBtn_' + id);
    
    if (form) {
        form.style.display = 'none';
        if (btn) {
            btn.style.display = 'inline-block';
        }
        var textarea = form.querySelector('textarea');
        if (textarea) {
            textarea.value = '';
        }
    }
}

// ============================================
// ПЕРЕХВАТ ОТПРАВКИ ФОРМЫ ДЛЯ ОТЗЫВОВ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    var reviewForms = document.querySelectorAll('form[action=""]');
    reviewForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (this.querySelector('input[name="save_review"]')) {
                var textarea = this.querySelector('textarea[name="review"]');
                if (textarea && textarea.value.trim() === '') {
                    e.preventDefault();
                    alert('Введите текст отзыва');
                    textarea.focus();
                    return false;
                }
                var submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.textContent = 'Сохранение...';
                    submitBtn.disabled = true;
                }
            }
        });
    });
});

// ============================================
// ПОДТВЕРЖДЕНИЕ ДЕЙСТВИЙ (для админки)
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const statusSelects = document.querySelectorAll('select[name="status"]');
    statusSelects.forEach(function(select) {
        select.addEventListener('change', function(e) {
            if (!confirm('Вы уверены, что хотите изменить статус заявки?')) {
                e.preventDefault();
                this.value = this.dataset.oldValue || this.value;
                return false;
            }
            this.dataset.oldValue = this.value;
        });
    });
});

// ============================================
// ПЛАВНАЯ ПРОКРУТКА
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(function() {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 500);
        }
    }
});

// ============================================
// ПРЕДОТВРАЩЕНИЕ ДВОЙНОЙ ОТПРАВКИ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.dataset.originalText = submitBtn.textContent;
                setTimeout(function() {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.originalText || submitBtn.textContent;
                }, 5000);
            }
        });
    });
});

// ============================================
// ВАЛИДАЦИЯ EMAIL
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            if (email.length > 0) {
                const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                if (!emailRegex.test(email)) {
                    this.style.borderColor = '#DC143C';
                } else {
                    this.style.borderColor = '#006400';
                }
            }
        });
        
        emailInput.addEventListener('focus', function() {
            this.style.borderColor = '#DAA520';
        });
    }
});

// ============================================
// ВАЛИДАЦИЯ ЛОГИНА
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const loginInput = document.getElementById('login');
    if (loginInput) {
        loginInput.addEventListener('blur', function() {
            const login = this.value.trim();
            if (login.length > 0) {
                const loginRegex = /^[a-zA-Z0-9]{6,}$/;
                if (!loginRegex.test(login)) {
                    this.style.borderColor = '#DC143C';
                } else {
                    this.style.borderColor = '#006400';
                }
            }
        });
        
        loginInput.addEventListener('focus', function() {
            this.style.borderColor = '#DAA520';
        });
    }
});

console.log('Банкетам.Нет - приложение загружено успешно!');