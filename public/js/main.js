// Main JavaScript for Financial Literacy Project

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    initTooltips();
    
    // Initialize form validations
    initFormValidation();
    
    // Initialize progress tracking
    initProgressTracking();
});

// Tooltip functionality
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const tooltipText = e.target.getAttribute('data-tooltip');
    const tooltip = document.createElement('div');
    tooltip.className = 'custom-tooltip';
    tooltip.textContent = tooltipText;
    tooltip.style.position = 'absolute';
    tooltip.style.background = '#333';
    tooltip.style.color = 'white';
    tooltip.style.padding = '5px 10px';
    tooltip.style.borderRadius = '5px';
    tooltip.style.fontSize = '12px';
    tooltip.style.zIndex = '1000';
    
    const rect = e.target.getBoundingClientRect();
    tooltip.style.top = rect.top - 30 + 'px';
    tooltip.style.left = rect.left + 'px';
    
    document.body.appendChild(tooltip);
    e.target._tooltip = tooltip;
}

function hideTooltip(e) {
    if(e.target._tooltip) {
        e.target._tooltip.remove();
        delete e.target._tooltip;
    }
}

// Form validation
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', validateForm);
    });
}

function validateForm(e) {
    const form = e.target;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if(!input.value.trim()) {
            isValid = false;
            showError(input, 'This field is required');
        } else {
            clearError(input);
        }
        
        if(input.type === 'email' && input.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(input.value)) {
                isValid = false;
                showError(input, 'Please enter a valid email address');
            }
        }
        
        if(input.type === 'password' && input.value) {
            if(input.value.length < 6) {
                isValid = false;
                showError(input, 'Password must be at least 6 characters');
            }
        }
    });
    
    if(!isValid) {
        e.preventDefault();
    }
}

function showError(input, message) {
    clearError(input);
    input.style.borderColor = '#f44336';
    const error = document.createElement('div');
    error.className = 'error-message';
    error.style.color = '#f44336';
    error.style.fontSize = '12px';
    error.style.marginTop = '5px';
    error.textContent = message;
    input.parentNode.appendChild(error);
}

function clearError(input) {
    input.style.borderColor = '#e0e0e0';
    const error = input.parentNode.querySelector('.error-message');
    if(error) error.remove();
}

// Progress tracking
function initProgressTracking() {
    // Check if we're on a topic page
    if(window.location.pathname.includes('topic.php')) {
        trackReadingProgress();
    }
}

function trackReadingProgress() {
    const content = document.querySelector('.topic-content');
    if(!content) return;
    
    const totalHeight = content.scrollHeight;
    let progress = 0;
    
    window.addEventListener('scroll', function() {
        const scrolled = window.scrollY;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        
        progress = (scrolled / (documentHeight - windowHeight)) * 100;
        
        // Save progress to localStorage
        const topicTitle = document.querySelector('h1')?.textContent || 'Unknown';
        localStorage.setItem(`progress_${topicTitle}`, progress);
        
        // Update progress bar if exists
        const progressBar = document.querySelector('.progress-fill');
        if(progressBar) {
            progressBar.style.width = progress + '%';
        }
    });
}

// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

function formatDate(date) {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Local storage helper
const Storage = {
    set(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    },
    
    get(key) {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    },
    
    remove(key) {
        localStorage.removeItem(key);
    },
    
    clear() {
        localStorage.clear();
    }
};

// Export for use in other files
window.Storage = Storage;
window.formatCurrency = formatCurrency;
window.formatDate = formatDate;