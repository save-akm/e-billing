/**
 * E-Billing Main JavaScript
 * Core functionality and utilities
 */

// DOM Ready
document.addEventListener('DOMContentLoaded', function () {
    initTheme();
    initAnimations();
    initTooltips();
});

/**
 * Theme Management
 */
function initTheme() {
    const themeController = document.querySelector('.theme-controller');
    const savedTheme = localStorage.getItem('theme') || 'light';

    // Apply saved theme
    document.documentElement.setAttribute('data-theme', savedTheme);
    if (themeController) {
        themeController.checked = savedTheme === 'dark';
    }

    // Theme toggle handler
    if (themeController) {
        themeController.addEventListener('change', function () {
            const theme = this.checked ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        });
    }
}

/**
 * Scroll Animations
 */
function initAnimations() {
    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    animatedElements.forEach(el => observer.observe(el));
}

/**
 * Initialize Tooltips
 */
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(el => {
        el.classList.add('tooltip');
        el.setAttribute('data-tip', el.getAttribute('data-tooltip'));
    });
}

/**
 * Toast Notifications
 */
const Toast = {
    container: null,

    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        }
    },

    show(message, type = 'info', duration = 3000) {
        this.init();

        const alertTypes = {
            'success': 'alert-success',
            'error': 'alert-error',
            'warning': 'alert-warning',
            'info': 'alert-info'
        };

        const toast = document.createElement('div');
        toast.className = `alert ${alertTypes[type]} toast-item shadow-lg`;
        toast.innerHTML = `
            <span>${message}</span>
            <button class="btn btn-ghost btn-xs" onclick="this.parentElement.remove()">✕</button>
        `;

        this.container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'fadeIn 0.3s ease-out reverse forwards';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },

    success(message) { this.show(message, 'success'); },
    error(message) { this.show(message, 'error'); },
    warning(message) { this.show(message, 'warning'); },
    info(message) { this.show(message, 'info'); }
};

/**
 * Confirm Dialog
 */
function confirmAction(message, callback) {
    const modal = document.createElement('dialog');
    modal.className = 'modal modal-open';
    modal.innerHTML = `
        <div class="modal-box">
            <h3 class="font-bold text-lg">ยืนยันการดำเนินการ</h3>
            <p class="py-4">${message}</p>
            <div class="modal-action">
                <button class="btn btn-ghost" onclick="this.closest('dialog').remove()">ยกเลิก</button>
                <button class="btn btn-primary" id="confirmBtn">ยืนยัน</button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    `;

    document.body.appendChild(modal);

    modal.querySelector('#confirmBtn').addEventListener('click', () => {
        modal.remove();
        if (callback) callback();
    });
}

/**
 * Loading Overlay
 */
const Loading = {
    overlay: null,

    show() {
        if (!this.overlay) {
            this.overlay = document.createElement('div');
            this.overlay.className = 'loading-overlay';
            this.overlay.innerHTML = '<span class="loading loading-spinner loading-lg text-primary"></span>';
        }
        document.body.appendChild(this.overlay);
    },

    hide() {
        if (this.overlay && this.overlay.parentNode) {
            this.overlay.parentNode.removeChild(this.overlay);
        }
    }
};

/**
 * Format Currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('th-TH', {
        style: 'currency',
        currency: 'THB'
    }).format(amount);
}

/**
 * Format Date
 */
function formatDate(date, locale = 'th-TH') {
    return new Date(date).toLocaleDateString(locale, {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

/**
 * Form Validation
 */
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('input-error');
            isValid = false;
        } else {
            input.classList.remove('input-error');
        }
    });

    return isValid;
}

/**
 * Debounce Function
 */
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

/**
 * Copy to Clipboard
 */
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        Toast.success('คัดลอกแล้ว!');
    } catch (err) {
        Toast.error('ไม่สามารถคัดลอกได้');
    }
}

// Export utilities for global use
window.Toast = Toast;
window.Loading = Loading;
window.confirmAction = confirmAction;
window.formatCurrency = formatCurrency;
window.formatDate = formatDate;
