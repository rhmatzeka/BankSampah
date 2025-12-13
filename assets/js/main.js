// ===== FEATHER ICONS SETUP =====
feather.replace();

// ===== SMOOTH SCROLL & ANIMATIONS ON SCROLL =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'slideInUp 0.8s ease forwards';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe sections for scroll animation
document.querySelectorAll('.step, .struktur-card, .visi, .misi').forEach(el => {
    el.style.opacity = '0';
    observer.observe(el);
});

// ===== HAMBURGER MENU =====
const hamburgerMenu = document.getElementById('hamburger-menu');
const navRight = document.querySelector('.nav-right');
const menuOverlay = document.querySelector('.menu-overlay');
const navLinks = document.querySelectorAll('.nav-right a');

if (hamburgerMenu) {
    hamburgerMenu.addEventListener('click', function(e) {
        e.stopPropagation();
        navRight.classList.toggle('active');
        menuOverlay.classList.toggle('active');
        
        // Animate icon
        const icon = this.querySelector('i');
        if (navRight.classList.contains('active')) {
            icon.setAttribute('data-feather', 'x');
        } else {
            icon.setAttribute('data-feather', 'menu');
        }
        feather.replace();
    });
}

// Close menu when clicking on a link
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navRight.classList.remove('active');
        menuOverlay.classList.remove('active');
        const icon = hamburgerMenu.querySelector('i');
        icon.setAttribute('data-feather', 'menu');
        feather.replace();
    });
});

// Close menu when clicking on overlay
if (menuOverlay) {
    menuOverlay.addEventListener('click', () => {
        navRight.classList.remove('active');
        menuOverlay.classList.remove('active');
        const icon = hamburgerMenu.querySelector('i');
        icon.setAttribute('data-feather', 'menu');
        feather.replace();
    });
}

// ===== CAROUSEL FUNCTIONALITY =====
const prevBtn = document.querySelector('.arrow.prev');
const nextBtn = document.querySelector('.arrow.next');
const track = document.querySelector('.struktur-track');

let currentPosition = 0;

if (prevBtn && nextBtn && track) {
    prevBtn.addEventListener('click', () => {
        const cardWidth = document.querySelector('.struktur-card').offsetWidth + 25;
        currentPosition = Math.min(currentPosition + cardWidth, 0);
        track.style.transform = `translateX(${currentPosition}px)`;
    });

    nextBtn.addEventListener('click', () => {
        const cardWidth = document.querySelector('.struktur-card').offsetWidth + 25;
        const maxScroll = track.scrollWidth - track.parentElement.offsetWidth;
        currentPosition = Math.max(currentPosition - cardWidth, -maxScroll);
        track.style.transform = `translateX(${currentPosition}px)`;
    });

    // Auto-scroll carousel
    let autoScrollInterval;
    
    function startAutoScroll() {
        autoScrollInterval = setInterval(() => {
            nextBtn.click();
        }, 5000);
    }

    function stopAutoScroll() {
        clearInterval(autoScrollInterval);
    }

    startAutoScroll();
    track.addEventListener('mouseenter', stopAutoScroll);
    track.addEventListener('mouseleave', startAutoScroll);
}

// ===== TABLE PAGINATION =====
const table = document.getElementById('jenisSampahTableBody');
const prevButton = document.getElementById('prevButton');
const nextButton = document.getElementById('nextButton');
const pageInfo = document.getElementById('pageInfo');

const rowsPerPage = 5;
let currentPage = 1;

function displayPage(page) {
    const rows = table.querySelectorAll('tr');
    const totalPages = Math.ceil(rows.length / rowsPerPage);
    
    // Validate page number
    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;
    
    currentPage = page;
    
    // Hide all rows
    rows.forEach(row => row.classList.add('hidden-row'));
    
    // Show rows for current page
    const startIdx = (page - 1) * rowsPerPage;
    const endIdx = startIdx + rowsPerPage;
    
    for (let i = startIdx; i < endIdx && i < rows.length; i++) {
        rows[i].classList.remove('hidden-row');
    }
    
    // Update button states
    prevButton.disabled = page === 1;
    nextButton.disabled = page === totalPages;
    
    // Update page info
    pageInfo.textContent = `Halaman ${page} dari ${totalPages}`;
}

// Event listeners for pagination
if (prevButton && nextButton) {
    prevButton.addEventListener('click', () => displayPage(currentPage - 1));
    nextButton.addEventListener('click', () => displayPage(currentPage + 1));
    
    // Initialize pagination
    displayPage(1);
}

// ===== SMOOTH SCROLL FOR NAVIGATION LINKS =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});

// ===== ADD SCROLL ANIMATION TO NAVBAR =====
let lastScrollTop = 0;
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollTop > 100) {
        navbar.style.boxShadow = '0 20px 25px rgba(0, 0, 0, 0.1)';
    } else {
        navbar.style.boxShadow = '0 10px 15px rgba(0, 0, 0, 0.05)';
    }
    
    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
});

// ===== BUTTON RIPPLE EFFECT =====
document.querySelectorAll('.cta-btn, .login-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });
});

// ===== PARALLAX EFFECT FOR HERO IMAGES =====
window.addEventListener('scroll', () => {
    const heroImage = document.querySelector('.hero-image img');
    if (heroImage) {
        const scrollPosition = window.pageYOffset;
        heroImage.style.transform = `translateY(${scrollPosition * 0.5}px)`;
    }
});

// ===== COUNTER ANIMATION =====
function animateCounters() {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const increment = target / 100;
        
        const updateCounter = () => {
            const count = +counter.innerText;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCounter, 50);
            } else {
                counter.innerText = target;
            }
        };
        
        updateCounter();
    });
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', () => {
    // Add ripple CSS
    const style = document.createElement('style');
    style.textContent = `
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            animation: rippleEffect 0.6s ease-out;
        }
        
        @keyframes rippleEffect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Start animations
    animateCounters();
});

// ===== SCROLL TO TOP BUTTON =====
function createScrollToTopButton() {
    const button = document.createElement('button');
    button.innerHTML = '<i data-feather="arrow-up"></i>';
    button.id = 'scrollToTopBtn';
    button.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        z-index: 999;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        transition: all 0.3s ease;
    `;
    
    document.body.appendChild(button);
    feather.replace();
    
    window.addEventListener('scroll', () => {
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            button.style.display = 'block';
        } else {
            button.style.display = 'none';
        }
    });
    
    button.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    button.addEventListener('mouseenter', () => {
        button.style.transform = 'scale(1.2)';
        button.style.boxShadow = '0 8px 25px rgba(16, 185, 129, 0.6)';
    });
    
    button.addEventListener('mouseleave', () => {
        button.style.transform = 'scale(1)';
        button.style.boxShadow = '0 4px 15px rgba(16, 185, 129, 0.4)';
    });
}

createScrollToTopButton();
