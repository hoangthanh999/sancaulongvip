// ✅ Add to Cart
document.addEventListener('DOMContentLoaded', function () {
    console.log('Products.js loaded'); // ✅ Debug

    // Add to cart buttons
    const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');
    console.log('Found buttons:', addToCartButtons.length); // ✅ Debug

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault(); // ✅ Ngăn reload trang

            const productId = this.dataset.productId;
            const productName = this.dataset.productName;

            console.log('Clicked product:', productId, productName); // ✅ Debug

            addToCart(productId, 1, productName, event);
        });
    });

    // Sort products
    const sortSelect = document.getElementById('sortBy');
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            const value = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('sort', value);
            window.location.href = url.toString();
        });
    }
});

function addToCart(productId, quantity, productName, event) {
    const button = event.target.closest('.btn-add-to-cart'); // ✅ Lấy đúng button
    const originalText = button.innerHTML;

    // Disable button
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';

    console.log('Sending request...', { productId, quantity }); // ✅ Debug

    fetch('index.php?page=products&action=add-to-cart', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
    })
        .then(response => {
            console.log('Response status:', response.status); // ✅ Debug
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data); // ✅ Debug

            if (data.success) {
                // Update cart count
                const cartCount = document.getElementById('cartCount');
                if (cartCount) {
                    cartCount.textContent = data.cart_count;
                    cartCount.classList.add('animate-bounce');
                    setTimeout(() => cartCount.classList.remove('animate-bounce'), 1000);
                }

                // Show success message
                showToast('success', data.message);

                // Change button text temporarily
                button.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');

                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-success');
                    button.classList.add('btn-primary');
                    button.disabled = false;
                }, 2000);
            } else {
                showToast('error', data.message);
                button.innerHTML = originalText;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error); // ✅ Debug
            showToast('error', 'Có lỗi xảy ra, vui lòng thử lại');
            button.innerHTML = originalText;
            button.disabled = false;
        });
}

function showToast(type, message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideInRight 0.3s ease;
    `;

    toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        </div>
        <div class="toast-message">${message}</div>
    `;

    document.body.appendChild(toast);

    // Show toast
    setTimeout(() => toast.classList.add('show'), 100);

    // Hide and remove toast
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ✅ CSS Animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .animate-bounce {
        animation: bounce 0.5s ease;
    }
    
    @keyframes bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }
`;
document.head.appendChild(style);
