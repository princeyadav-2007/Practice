// =========================================
// FreshCart Grocery - Frontend Interactions
// =========================================

document.addEventListener('DOMContentLoaded', () => {
    // Future: Load cart count, handle click events, etc.
    console.log('FreshCart Frontend Loaded Successfully.');
});
/* =========================================
   FreshCart Grocery - Main Script
   Frontend Interactions & UI Logic
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {
    console.log('%c🛒 FreshCart Grocery Loaded', 'color:#DC2626; font-weight:bold; font-size:14px;');

    // Initialize all components
    initCartCount();
    initImageUploadPreview();
    initFormValidation();
    initProductSearch();
    initDeleteConfirmation();
    initQtyControls();
    initNewsletterForm();
    initSmoothScroll();
    initTooltips();
});

/* =========================================
   1. CART COUNT (Visual Only)
   ========================================= */
function initCartCount() {
    // Simulated cart count stored in localStorage for UI demo
    let cartCount = parseInt(localStorage.getItem('fc_cart_count') || '3');
    updateCartBadge(cartCount);

    // Attach to all "Add to Cart" buttons
    document.querySelectorAll('.btn-danger-custom').forEach(btn => {
        if (btn.textContent.toLowerCase().includes('add to cart')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                cartCount++;
                localStorage.setItem('fc_cart_count', cartCount);
                updateCartBadge(cartCount);
                showToast('Item added to cart!', 'success');
            });
        }
    });
}

function updateCartBadge(count) {
    document.querySelectorAll('.cart-link .badge').forEach(badge => {
        badge.textContent = count;
        badge.style.transform = 'translate(50%, -50%) scale(1.2)';
        setTimeout(() => badge.style.transform = 'translate(50%, -50%) scale(1)', 200);
    });
}

/* =========================================
   2. IMAGE UPLOAD PREVIEW (Admin Add/Edit)
   ========================================= */
function initImageUploadPreview() {
    const uploadBoxes = document.querySelectorAll('.image-upload-box');
    
    uploadBoxes.forEach(box => {
        const input = box.querySelector('.image-upload-input');
        if (!input) return;

        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            // Validate size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                showToast('Image size must be less than 5MB', 'error');
                input.value = '';
                return;
            }

            // Validate type
            if (!file.type.startsWith('image/')) {
                showToast('Please upload a valid image file', 'error');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                box.innerHTML = `
                    <img src="${ev.target.result}" alt="Preview" 
                         style="max-height:180px;max-width:100%;border-radius:10px;object-fit:cover;">
                    <p class="mt-2 mb-0 fw-semibold text-success">
                        <i class="fa-solid fa-check-circle me-1"></i>Image selected
                    </p>
                    <input type="file" class="image-upload-input" accept="image/*">
                `;
                // Re-bind the listener after DOM change
                initImageUploadPreview();
            };
            reader.readAsDataURL(file);
        });
    });
}

/* =========================================
   3. FORM VALIDATION (Client-side)
   ========================================= */
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            let firstInvalid = null;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    if (!firstInvalid) firstInvalid = field;
                } else {
                    field.classList.remove('is-invalid');
                }

                // Password confirmation check
                if (field.type === 'password' && field.dataset.match) {
                    const matchField = document.getElementById(field.dataset.match);
                    if (matchField && matchField.value !== field.value) {
                        isValid = false;
                        field.classList.add('is-invalid');
                        showToast('Passwords do not match', 'error');
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
                firstInvalid?.focus();
            }
        });

        // Live validation on input
        form.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('input', () => {
                if (field.value.trim()) field.classList.remove('is-invalid');
            });
        });
    });
}

/* =========================================
   4. PRODUCT SEARCH (Live Filter)
   ========================================= */
function initProductSearch() {
    const searchInputs = document.querySelectorAll('input[placeholder*="Search"]');
    
    searchInputs.forEach(input => {
        input.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const table = input.closest('.card')?.querySelector('table tbody');
            const grid = document.querySelector('.product-grid, .row.g-4');

            // Filter admin table rows
            if (table) {
                const rows = table.querySelectorAll('tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                });
            }

            // Filter shop product cards
            if (grid) {
                const cards = grid.querySelectorAll('.product-card, .col-6, .col-md-4');
                cards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    card.style.display = text.includes(query) ? '' : 'none';
                });
            }
        });
    });
}

/* =========================================
   5. DELETE CONFIRMATION (Admin)
   ========================================= */
function initDeleteConfirmation() {
    document.querySelectorAll('button[title="Delete"]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                const row = btn.closest('tr');
                if (row) {
                    row.style.transition = 'opacity 0.3s, transform 0.3s';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    setTimeout(() => {
                        row.remove();
                        showToast('Product deleted successfully', 'success');
                    }, 300);
                }
            }
        });
    });
}

/* =========================================
   6. QUANTITY CONTROLS (Cart Page)
   ========================================= */
function initQtyControls() {
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const isPlus = btn.textContent.trim() === '+';
            const qtySpan = btn.parentElement.querySelector('span');
            let qty = parseInt(qtySpan.textContent) || 1;

            qty = isPlus ? qty + 1 : Math.max(1, qty - 1);
            qtySpan.textContent = qty;

            // Update row total (visual only)
            const row = btn.closest('tr');
            if (row) {
                const priceCell = row.children[1];
                const totalCell = row.children[3];
                const price = parseFloat(priceCell.textContent.replace(/[^\d.]/g, '')) || 0;
                totalCell.textContent = `₹ ${(price * qty).toFixed(0)}`;
            }

            // Recalculate summary (visual only)
            updateCartSummary();
        });
    });
}

function updateCartSummary() {
    let subtotal = 0;
    document.querySelectorAll('.cart-table tbody tr').forEach(row => {
        const total = parseFloat(row.children[3].textContent.replace(/[^\d.]/g, '')) || 0;
        subtotal += total;
    });

    const subtotalEl = document.querySelector('.summary-card .fw-bold');
    const totalEl = document.querySelector('.summary-card .total-price');
    if (subtotalEl) subtotalEl.textContent = `₹ ${subtotal}`;
    if (totalEl) totalEl.textContent = `₹ ${subtotal}`;
}

/* =========================================
   7. NEWSLETTER FORM
   ========================================= */
function initNewsletterForm() {
    const form = document.querySelector('.newsletter-strip form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = form.querySelector('input[type="email"]');
        if (input && input.value.includes('@')) {
            showToast('Thank you for subscribing!', 'success');
            input.value = '';
        } else {
            showToast('Please enter a valid email address', 'error');
        }
    });
}

/* =========================================
   8. SMOOTH SCROLL (Anchor Links)
   ========================================= */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

/* =========================================
   9. TOOLTIPS (Bootstrap)
   ========================================= */
function initTooltips() {
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[title]').forEach(el => {
            if (!el.classList.contains('image-upload-input')) {
                new bootstrap.Tooltip(el);
            }
        });
    }
}

/* =========================================
   10. TOAST NOTIFICATIONS
   ========================================= */
function showToast(message, type = 'info') {
    // Remove existing toast
    document.querySelector('.fc-toast')?.remove();

    const colors = {
        success: '#10B981',
        error: '#DC2626',
        info: '#DC2626',
        warning: '#F59E0B'
    };
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-circle-exclamation',
        info: 'fa-info-circle',
        warning: 'fa-triangle-exclamation'
    };

    const toast = document.createElement('div');
    toast.className = 'fc-toast';
    toast.style.cssText = `
        position: fixed;
        top: 90px;
        right: 20px;
        z-index: 9999;
        background: ${colors[type] || colors.info};
        color: #fff;
        padding: 14px 22px;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateX(120%);
        transition: transform 0.35s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        max-width: 320px;
    `;
    toast.innerHTML = `<i class="fa-solid ${icons[type] || icons.info}"></i> ${message}`;
    document.body.appendChild(toast);

    // Animate in
    requestAnimationFrame(() => {
        toast.style.transform = 'translateX(0)';
    });

    // Auto remove
    setTimeout(() => {
        toast.style.transform = 'translateX(120%)';
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

/* =========================================
   11. ADMIN SIDEBAR TOGGLE (Mobile)
   ========================================= */
function toggleAdminSidebar() {
    document.querySelector('.admin-sidebar')?.classList.toggle('show');
}

/* =========================================
   12. PASSWORD STRENGTH INDICATOR (Register)
   ========================================= */
function initPasswordStrength() {
    const passFields = document.querySelectorAll('input[type="password"]');
    passFields.forEach(field => {
        field.addEventListener('input', () => {
            const strength = getPasswordStrength(field.value);
            field.style.borderColor = strength.color;
        });
    });
}

function getPasswordStrength(pass) {
    let score = 0;
    if (pass.length >= 8) score++;
    if (/[A-Z]/.test(pass)) score++;
    if (/[0-9]/.test(pass)) score++;
    if (/[^A-Za-z0-9]/.test(pass)) score++;

    if (score <= 1) return { color: '#DC2626', label: 'Weak' };
    if (score === 2) return { color: '#F59E0B', label: 'Medium' };
    if (score === 3) return { color: '#10B981', label: 'Strong' };
    return { color: '#047857', label: 'Very Strong' };
}

// Initialize password strength on load
document.addEventListener('DOMContentLoaded', initPasswordStrength);

/* =========================================
   13. FORM SUBMIT LOADING STATE
   ========================================= */
document.addEventListener('submit', (e) => {
    const submitBtn = e.target.querySelector('button[type="submit"]');
    if (submitBtn && !submitBtn.disabled) {
        const originalHTML = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-2"></i> Processing...`;
        
        // Re-enable after 2s (simulate async operation)
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        }, 2000);
    }
});

/* =========================================
   14. BACK TO TOP BUTTON
   ========================================= */
const backToTop = document.createElement('button');
backToTop.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
backToTop.style.cssText = `
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #DC2626;
    color: #fff;
    border: none;
    cursor: pointer;
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(220,38,38,0.35);
`;
backToTop.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
document.body.appendChild(backToTop);

window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
        backToTop.style.opacity = '1';
        backToTop.style.visibility = 'visible';
    } else {
        backToTop.style.opacity = '0';
        backToTop.style.visibility = 'hidden';
    }
});