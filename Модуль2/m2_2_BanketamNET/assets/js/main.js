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