// Main JavaScript for AkustikPanel Website

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            const icon = mobileMenuBtn.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.className = 'fas fa-bars text-xl';
            } else {
                icon.className = 'fas fa-times text-xl';
            }
        });
    }
    
    // Lazy loading for images
    const lazyImages = document.querySelectorAll('.lazy-load');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        lazyImages.forEach(img => img.classList.add('loaded'));
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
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
    
    // Form validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // Search functionality
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(this.value);
            }, 300);
        });
    }
    
    // Product filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            filterProducts(category);
        });
    });
    
    // Contact form enhancement
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Client-side validation first
            if (!validateForm(this)) { return; }
            // Additional message length check (>= 10)
            const msgField = document.getElementById('message');
            if (msgField) {
                const msg = (msgField.value || '').trim();
                if (msg.length < 10) {
                    showFieldError(msgField, 'Mesaj en az 10 karakter olmalıdır.');
                    return;
                }
            }
            // Compose phone
            const country = document.getElementById('phone_country');
            const local = document.getElementById('phone_local');
            const hidden = document.getElementById('phone_full');
            if (country && local && hidden) {
                const digits = (local.value || '').replace(/[^0-9]/g, '').slice(0, 10);
                hidden.value = (country.value || '+90') + digits;
            }
            submitContactForm(this);
        });
    }
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize animations
    initializeAnimations();

    // Initialize hero slider
    initHeroSlider();
});

// Form validation function
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Bu alan zorunludur.');
            isValid = false;
        } else {
            clearFieldError(field);
            
            // Email validation
            if (field.type === 'email' && !isValidEmail(field.value)) {
                showFieldError(field, 'Geçerli bir email adresi giriniz.');
                isValid = false;
            }
            
            // Phone (tel) validation removed; handled via composed fields if present
        }
    });

    // Additional phone check for local input length (optional field)
    const phoneLocal = document.getElementById('phone_local');
    if (phoneLocal && phoneLocal.value.trim()) {
        const digits = phoneLocal.value.replace(/[^0-9]/g, '');
        if (digits.length < 7 || digits.length > 10) {
            showFieldError(phoneLocal, 'Telefon en az 7, en fazla 10 hane olmalı.');
            isValid = false;
        } else {
            clearFieldError(phoneLocal);
        }
    }
    
    return isValid;
}

// Show field error
function showFieldError(field, message) {
    clearFieldError(field);
    field.classList.add('border-red-500');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'text-red-500 text-sm mt-1 field-error';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

// Clear field error
function clearFieldError(field) {
    field.classList.remove('border-red-500');
    const errorDiv = field.parentNode.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Phone validation
function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
    return phoneRegex.test(phone);
}

// Search functionality
function performSearch(query) {
    if (query.length < 2) return;
    
    // Show loading state
    const searchResults = document.getElementById('search-results');
    if (searchResults) {
        searchResults.innerHTML = '<div class="text-center py-4"><div class="spinner mx-auto"></div></div>';
    }
    
    // Perform AJAX search
    fetch(`api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
        })
        .catch(error => {
            console.error('Search error:', error);
            if (searchResults) {
                searchResults.innerHTML = '<div class="text-center py-4 text-red-500">Arama sırasında bir hata oluştu.</div>';
            }
        });
}

// Display search results
function displaySearchResults(results) {
    const searchResults = document.getElementById('search-results');
    if (!searchResults) return;
    
    if (results.length === 0) {
        searchResults.innerHTML = '<div class="text-center py-4 text-gray-500">Sonuç bulunamadı.</div>';
        return;
    }
    
    let html = '<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">';
    results.forEach(result => {
        html += `
            <div class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition duration-300">
                <h3 class="font-semibold text-lg mb-2">${result.name}</h3>
                <p class="text-gray-600 text-sm mb-3">${result.description}</p>
                <a href="product-detail.php?id=${result.id}" class="text-primary hover:text-blue-700 font-medium">
                    Detayları Gör →
                </a>
            </div>
        `;
    });
    html += '</div>';
    
    searchResults.innerHTML = html;
}

// Filter products
function filterProducts(category) {
    const products = document.querySelectorAll('.product-item');
    
    products.forEach(product => {
        if (category === 'all' || product.dataset.category === category) {
            product.style.display = 'block';
            product.classList.add('fade-in-up');
        } else {
            product.style.display = 'none';
        }
    });
    
    // Update active filter button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-primary', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    const activeBtn = document.querySelector(`[data-category="${category}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('bg-gray-200', 'text-gray-700');
        activeBtn.classList.add('bg-primary', 'text-white');
    }
}

// Submit contact form
function submitContactForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Gönderiliyor...';
    
    fetch('api/contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.success) {
            showInlineFormMessage(form, 'success', 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.');
            form.reset();
        } else {
            const msg = data && data.message ? data.message : 'Mesaj gönderilirken bir hata oluştu.';
            showInlineFormMessage(form, 'error', msg);
        }
    })
    .catch(error => {
        console.error('Contact form error:', error);
        showInlineFormMessage(form, 'error', 'Mesaj gönderilirken bir hata oluştu.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });
}

// Show inline message under the submit button of a form
function showInlineFormMessage(form, type, message) {
    // Find or create container just after the submit button
    const submitBtn = form.querySelector('button[type="submit"]');
    if (!submitBtn) { showAlert(type, message); return; }
    let container = form.querySelector('.form-inline-status');
    if (!container) {
        container = document.createElement('div');
        container.className = 'form-inline-status mt-4';
        submitBtn.parentNode.appendChild(container);
    }
    container.innerHTML = `
        <div class="${type === 'success' ? 'alert alert-success' : 'alert alert-error'}">
            <div class="flex items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        </div>
    `;
    // Scroll into view for visibility
    container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    // Auto remove after 6 seconds
    setTimeout(() => {
        if (container) { container.innerHTML = ''; }
    }, 6000);
}

// Show alert message
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} fixed top-4 right-4 z-50 max-w-md`;
    alertDiv.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-lg">&times;</button>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-gray-800 text-white text-sm px-2 py-1 rounded shadow-lg z-50';
            tooltip.textContent = this.dataset.tooltip;
            tooltip.id = 'tooltip';
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.getElementById('tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}

// Initialize animations
function initializeAnimations() {
    if ('IntersectionObserver' in window) {
        const animationObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, {
            threshold: 0.1
        });
        
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            animationObserver.observe(el);
        });
    }
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Export functions for global use
window.AkustikPanel = {
    showAlert,
    validateForm,
    performSearch,
    filterProducts
};

// Hero slider logic
function initHeroSlider() {
    const container = document.getElementById('hero-slides');
    if (!container) return;
    const slides = Array.from(container.querySelectorAll('.hero-slide'));
    if (slides.length <= 1) return;

    let current = 0;
    const prevBtn = document.querySelector('.prev-slide');
    const nextBtn = document.querySelector('.next-slide');
    const dots = Array.from(document.querySelectorAll('.hero-dot'));

    function show(index){
        slides[current].classList.add('hidden');
        if (dots[current]) {
            dots[current].classList.remove('bg-white');
            dots[current].classList.add('bg-white/50');
        }
        current = (index + slides.length) % slides.length;
        slides[current].classList.remove('hidden');
        if (dots[current]) {
            dots[current].classList.remove('bg-white/50');
            dots[current].classList.add('bg-white');
        }
    }

    prevBtn && prevBtn.addEventListener('click', ()=> show(current - 1));
    nextBtn && nextBtn.addEventListener('click', ()=> show(current + 1));
    dots.forEach((d, i)=> d.addEventListener('click', ()=> show(i)));

    let timer = setInterval(()=> show(current + 1), 6000);
    [prevBtn, nextBtn, container].forEach(el=>{
        if (!el) return;
        el.addEventListener('mouseenter', ()=> clearInterval(timer));
        el.addEventListener('mouseleave', ()=> timer = setInterval(()=> show(current + 1), 6000));
    });
}
