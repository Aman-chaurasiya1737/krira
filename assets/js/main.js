/**
 * Suhaan Ethnic Studio - Interactive Frontend Script
 */

document.addEventListener('DOMContentLoaded', () => {
    initAddToCartForms();
    initImageFallbacks();
    initProductGallery();
    initSizeSelectors();
    initCartQuantityUpdaters();
});

/**
 * Toast Notification System
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-5 right-5 z-50 flex flex-col space-y-3 pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-center px-5 py-4 rounded-xl shadow-2xl text-sm font-medium text-white toast-animate transition-all duration-300 max-w-md ${
        type === 'success' ? 'bg-[#800020] border-l-4 border-[#d4af37]' : 'bg-red-700'
    }`;

    const icon = type === 'success' 
        ? '<i class="fa-solid fa-circle-check text-[#d4af37] text-lg mr-3"></i>' 
        : '<i class="fa-solid fa-triangle-exclamation text-amber-300 text-lg mr-3"></i>';

    toast.innerHTML = `
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center">
                ${icon}
                <span>${message}</span>
            </div>
            <button class="ml-4 text-white/70 hover:text-white" onclick="this.parentElement.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/**
 * AJAX Add to Cart Handler
 */
function initAddToCartForms() {
    document.querySelectorAll('.ajax-add-to-cart').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalContent = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Adding...';
            }

            const formData = new FormData(form);
            formData.append('action', 'add');

            try {
                const response = await fetch('actions/cart-actions.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (data.success) {
                    showToast(data.message || 'Item added to your shopping bag!');
                    updateCartBadges(data.cart_count);
                } else {
                    showToast(data.message || 'Could not add to cart.', 'error');
                }
            } catch (err) {
                console.error(err);
                // Fallback to traditional form submit if fetch fails
                form.submit();
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalContent;
                }
            }
        });
    });
}

/**
 * Update cart count badge in header
 */
function updateCartBadges(count) {
    document.querySelectorAll('.cart-count-badge').forEach(badge => {
        badge.textContent = count;
        if (count > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    });
}

/**
 * Gallery Image Switching on Product Detail Page
 */
function initProductGallery() {
    const mainImg = document.getElementById('main-product-img');
    const thumbnails = document.querySelectorAll('.gallery-thumb');

    if (!mainImg || !thumbnails.length) return;

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', () => {
            const newSrc = thumb.getAttribute('data-full-src') || thumb.src;
            mainImg.src = newSrc;

            thumbnails.forEach(t => t.classList.remove('ring-2', 'ring-[#800020]', 'opacity-100'));
            thumb.classList.add('ring-2', 'ring-[#800020]', 'opacity-100');
        });
    });
}

/**
 * Interactive Size Selection
 */
function initSizeSelectors() {
    const sizeButtons = document.querySelectorAll('.size-select-btn');
    const hiddenInput = document.getElementById('selected-size-input');

    if (!sizeButtons.length || !hiddenInput) return;

    sizeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            sizeButtons.forEach(b => {
                b.classList.remove('bg-[#800020]', 'text-white', 'border-[#800020]');
                b.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });

            btn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            btn.classList.add('bg-[#800020]', 'text-white', 'border-[#800020]');

            hiddenInput.value = btn.getAttribute('data-size');
        });
    });
}

/**
 * Cart Quantity Stepper Updates
 */
function initCartQuantityUpdaters() {
    document.querySelectorAll('.cart-qty-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const cartKey = btn.getAttribute('data-key');
            const action = btn.getAttribute('data-action');
            const qtySpan = document.getElementById(`qty-${cartKey}`);
            let currentQty = parseInt(qtySpan ? qtySpan.textContent : '1', 10);

            let newQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('cart_key', cartKey);
            formData.append('quantity', newQty);

            try {
                const res = await fetch('actions/cart-actions.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();

                if (data.success) {
                    if (newQty <= 0) {
                        const row = document.getElementById(`cart-row-${cartKey}`);
                        if (row) row.remove();
                    } else if (qtySpan) {
                        qtySpan.textContent = newQty;
                    }

                    // Reload page if cart became empty or update numbers
                    if (data.cart_count === 0) {
                        window.location.reload();
                    } else {
                        updateCartBadges(data.cart_count);
                        const subtotalEl = document.getElementById('cart-subtotal-val');
                        const totalEl = document.getElementById('cart-total-val');
                        if (subtotalEl) subtotalEl.textContent = '₹' + Number(data.subtotal).toLocaleString('en-IN');
                        if (totalEl) totalEl.textContent = '₹' + Number(data.total).toLocaleString('en-IN');
                    }
                }
            } catch (e) {
                console.error(e);
            }
        });
    });
}

/**
 * Fallback for images if an external URL is slow or blocked
 */
function initImageFallbacks() {
    const fallbackSvg = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800" fill="%23fdfbf7"><rect width="600" height="800" fill="%23800020"/><text x="50%" y="48%" dominant-baseline="middle" text-anchor="middle" font-family="serif" font-size="28" fill="%23d4af37">Suhaan Ethnic Couture</text><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" font-family="sans-serif" font-size="16" fill="%23ffffff">Indian Ladies Designer Suit</text></svg>`;

    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', () => {
            img.src = fallbackSvg;
        });
    });
}

