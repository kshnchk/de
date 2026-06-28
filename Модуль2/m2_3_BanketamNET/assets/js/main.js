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
// ВАЛИДАЦИЯ ФОРМЫ 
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

// ВАЛИДАЦИЯ ТЕЛЕФОНА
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
    }
});

// ВАЛИДАЦИЯ ДАТЫ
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
    }
});