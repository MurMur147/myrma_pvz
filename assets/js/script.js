document.addEventListener('DOMContentLoaded', function() {
    const modals = document.querySelectorAll('.modal');
    const closeButtons = document.querySelectorAll('.close-modal');
    
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) modal.style.display = 'none';
        });
    });
    
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });
    
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'flex';
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'none';
}

function formatPhone(input) {
    let value = input.value.replace(/\D/g, '');
    
    if (value.length > 11) {
        value = value.slice(0, 11);
    }
    
    let formatted = '';
    
    if (value.length > 0) {
        formatted = '+7';
        
        if (value.length > 1) {
            formatted += ' (' + value.slice(1, 4);
        }
        if (value.length > 4) {
            formatted += ') ' + value.slice(4, 7);
        }
        if (value.length > 7) {
            formatted += '-' + value.slice(7, 9);
        }
        if (value.length > 9) {
            formatted += '-' + value.slice(9, 11);
        }
    }
    
    input.value = formatted;
}

function validatePhoneNumber(phone) {
    const cleaned = phone.replace(/[\s\-\(\)]/g, '');
    
    const phoneRegex = /^\+7\d{10}$/;
    return phoneRegex.test(cleaned);
}

document.addEventListener('DOMContentLoaded', function() {
    const phoneInputs = document.querySelectorAll('input[id="phone"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            formatPhone(this);
        });
        
        input.addEventListener('blur', function(e) {
            const phone = this.value;
            if (phone && !validatePhoneNumber(phone)) {
                this.style.borderColor = '#E67E22';
                this.style.boxShadow = '0 0 0 4px rgba(230, 126, 34, 0.1)';
                
                const errorContainer = this.parentElement.querySelector('.phone-error');
                if (errorContainer) {
                    errorContainer.textContent = 'Некорректный формат телефона. Используйте +7 (XXX) XXX-XX-XX';
                    errorContainer.style.color = '#E67E22';
                }
            } else {
                this.style.borderColor = '';
                this.style.boxShadow = '';
                
                const errorContainer = this.parentElement.querySelector('.phone-error');
                if (errorContainer) {
                    errorContainer.textContent = '';
                }
            }
        });
        
        input.addEventListener('focus', function(e) {
            this.style.borderColor = '';
            this.style.boxShadow = '';
            const errorContainer = this.parentElement.querySelector('.phone-error');
            if (errorContainer) {
                errorContainer.textContent = '';
            }
        });
    });
});

function isValidPhone(phone) {
    const cleaned = phone.replace(/[\s\-\(\)]/g, '');
    return /^\+7\d{10}$/.test(cleaned);
}