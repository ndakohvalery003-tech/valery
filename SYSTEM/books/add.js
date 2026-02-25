// ===========================
// PROFESSIONAL SCRIPT.JS
// Book Management System
// ===========================

document.addEventListener('DOMContentLoaded', function() {
    initializeFormValidation();
    initializeFormEnhancements();
    handleFormSubmission();
    dismissAlerts();
});

// ===========================
// FORM VALIDATION
// ===========================

function initializeFormValidation() {
    const form = document.querySelector('form');
    
    if (!form) return;

    const inputs = form.querySelectorAll('input[required], textarea[required]');

    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });
}

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.getAttribute('placeholder') || field.name;
    let isValid = true;
    let errorMessage = '';

    // Empty field validation
    if (!value) {
        isValid = false;
        errorMessage = `${fieldName} is required`;
    }

    // Serial Number - alphanumeric check
    if (field.name === 'serial_num' && value && !/^[a-zA-Z0-9\-_]+$/.test(value)) {
        isValid = false;
        errorMessage = 'Serial number can only contain letters, numbers, hyphens, and underscores';
    }

    // Name validation
    if (field.name === 'name' && value && value.length < 2) {
        isValid = false;
        errorMessage = 'Book name must be at least 2 characters';
    }

    // Author validation
    if (field.name === 'author' && value && !/^[a-zA-Z\s\.]+$/.test(value)) {
        isValid = false;
        errorMessage = 'Author name can only contain letters and spaces';
    }

    // ISBN validation (basic check for 10 or 13 digits)
    if (field.name === 'isbn' && value && !/^[\d\-]+$/.test(value)) {
        isValid = false;
        errorMessage = 'ISBN can only contain numbers and hyphens';
    }

    // Quantity validation
    if (field.name === 'quantity' && value) {
        if (!/^\d+$/.test(value)) {
            isValid = false;
            errorMessage = 'Quantity must be a positive whole number';
        } else if (parseInt(value) < 0) {
            isValid = false;
            errorMessage = 'Quantity cannot be negative';
        }
    }

    // Apply validation state
    if (!isValid) {
        markFieldAsError(field, errorMessage);
    } else {
        clearFieldError(field);
    }

    return isValid;
}

function markFieldAsError(field, message) {
    field.classList.add('error');
    
    // Remove existing error message
    const existingError = field.parentElement.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }

    // Add error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    field.parentElement.appendChild(errorDiv);
    
    // Add error styling
    field.style.borderColor = '#ef4444';
    field.style.backgroundColor = '#fef2f2';
}

function clearFieldError(field) {
    field.classList.remove('error');
    field.style.borderColor = '';
    field.style.backgroundColor = '';
    
    const errorMessage = field.parentElement.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

// ===========================
// FORM ENHANCEMENTS
// ===========================

function initializeFormEnhancements() {
    // Add floating label effect
    const inputs = document.querySelectorAll('.form-group input, .form-group textarea');

    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });

        // Initialize state based on input value
        if (input.value) {
            input.parentElement.classList.add('focused');
        }
    });
}

// ===========================
// FORM SUBMISSION
// ===========================

function handleFormSubmission() {
    const form = document.querySelector('form');
    
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('input[required], textarea[required]');
        let allValid = true;

        // Validate all fields
        inputs.forEach(input => {
            if (!validateField(input)) {
                allValid = false;
            }
        });

        if (!allValid) {
            e.preventDefault();
            showNotification('Please fix all errors before submitting', 'warning');
        }
    });
}

// ===========================
// NOTIFICATIONS
// ===========================

function showNotification(message, type = 'info') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} show-notification`;
    alert.textContent = message;

    const container = document.querySelector('.container');
    container.insertBefore(alert, container.firstChild);

    setTimeout(() => {
        alert.classList.add('fade-out');
        setTimeout(() => alert.remove(), 300);
    }, 4000);
}

function dismissAlerts() {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(alert => {
        // Add close button
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'alert-close';
        closeBtn.innerHTML = '×';
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            alert.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(() => alert.remove(), 300);
        });

        alert.appendChild(closeBtn);

        // Auto-dismiss success alerts after 5 seconds
        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                if (alert.parentElement) {
                    alert.style.animation = 'fadeOut 0.3s ease forwards';
                    setTimeout(() => alert.remove(), 300);
                }
            }, 5000);
        }
    });
}

// ===========================
// INPUT FORMATTING
// ===========================

function formatQuantity(input) {
    input.value = input.value.replace(/[^\d]/g, '');
}

// ===========================
// UTILITY FUNCTIONS
// ===========================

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

// ===========================
// CSS ADDITIONS FOR JS
// ===========================

const styles = `
    .error-message {
        color: #ef4444;
        font-size: 12px;
        margin-top: 5px;
        display: block;
        animation: slideDown 0.2s ease;
    }

    .form-group input.error,
    .form-group textarea.error {
        border-color: #ef4444 !important;
        background-color: #fef2f2 !important;
    }

    .alert-close {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        font-size: 24px;
        padding: 0;
        margin-left: auto;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    .alert-close:hover {
        opacity: 1;
    }

    .show-notification {
        margin-top: 10px;
    }

    @keyframes fadeOut {
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }

    .focused label {
        color: #2563eb;
    }
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = styles;
document.head.appendChild(styleSheet);