document.addEventListener('DOMContentLoaded', function() {
    // تغيير شفافية الـ navbar عند التمرير
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // السلة المنسدلة
    const cartToggle = document.getElementById('cartToggle');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');
    const closeCart = document.getElementById('closeCart');
    
    // فتح السلة
    if (cartToggle) {
        cartToggle.addEventListener('click', function() {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('show');
            loadCartContent();
        });
    }
    
    // إغلاق السلة
    function closeCartSidebar() {
        cartSidebar.classList.remove('open');
        cartOverlay.classList.remove('show');
    }
    
    if (closeCart) {
        closeCart.addEventListener('click', closeCartSidebar);
    }
    
    if (cartOverlay) {
        cartOverlay.addEventListener('click', closeCartSidebar);
    }
    
    // تحميل محتوى السلة
    function loadCartContent() {
        const cartContent = document.getElementById('cartContent');
        const cartFooter = document.getElementById('cartFooter');
        
        // عرض رسالة تحميل
        if (cartContent) {
            cartContent.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">جاري التحميل...</p></div>';
        }
        
        fetch(BASE_URL + '/get_cart.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'حدث خطأ في تحميل السلة');
                }
                
                if (data.items && data.items.length > 0) {
                    // عرض المنتجات
                    let html = '';
                    data.items.forEach(item => {
                        html += `
                            <div class="cart-item" data-cart-key="${item.cart_key}">
                                <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                                <div class="cart-item-details">
                                    <h6 class="cart-item-title">${item.name}</h6>
                                    <div class="cart-item-price">${item.price} ₪</div>
                                    <div class="cart-item-quantity">
                                        <button class="qty-btn qty-minus" data-cart-key="${item.cart_key}">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <span class="qty-display">${item.quantity}</span>
                                        <button class="qty-btn qty-plus" data-cart-key="${item.cart_key}">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="btn-remove-item" data-cart-key="${item.cart_key}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        `;
                    });
                    cartContent.innerHTML = html;
                    
                    // الفوتر
                    cartFooter.innerHTML = `
                        <div class="cart-total">
                            <span class="cart-total-label">المجموع الكلي:</span>
                            <span class="cart-total-amount">${data.total} ₪</span>
                        </div>
                        <div class="cart-actions">
                            <a href="${BASE_URL}/checkout.php" class="btn-checkout">
                                <i class="bi bi-credit-card me-2"></i> إتمام الشراء
                            </a>
                            <button class="btn-continue" onclick="document.getElementById('closeCart').click()">
                                <i class="bi bi-arrow-right me-2"></i> متابعة التسوق
                            </button>
                        </div>
                    `;
                    
                    // إضافة event listeners للأزرار
                    attachCartEventListeners();
                } else {
                    // سلة فارغة
                    cartContent.innerHTML = `
                        <div class="cart-empty">
                            <i class="bi bi-cart-x"></i>
                            <h5>سلة التسوق فارغة</h5>
                            <p>لم تقم بإضافة أي منتجات بعد</p>
                        </div>
                    `;
                    cartFooter.innerHTML = '';
                }
            })
            .catch(error => {
                console.error('Error loading cart:', error);
                if (cartContent) {
                    cartContent.innerHTML = `
                        <div class="alert alert-danger m-3 text-center">
                            <i class="bi bi-exclamation-triangle fs-1 mb-2"></i>
                            <h5>حدث خطأ في تحميل السلة</h5>
                            <p class="mb-2">${error.message || 'يرجى المحاولة مرة أخرى'}</p>
                            <button class="btn btn-primary btn-sm" onclick="location.reload()">
                                <i class="bi bi-arrow-clockwise"></i> إعادة المحاولة
                            </button>
                        </div>
                    `;
                }
                if (cartFooter) {
                    cartFooter.innerHTML = '';
                }
            });
    }
    
    // إضافة event listeners لأزرار السلة
    function attachCartEventListeners() {
        // زر الحذف
        document.querySelectorAll('.btn-remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartKey = this.getAttribute('data-cart-key');
                updateCartItem(cartKey, 0);
            });
        });
        
        // زر زيادة الكمية
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartKey = this.getAttribute('data-cart-key');
                const qtyDisplay = this.previousElementSibling;
                const currentQty = parseInt(qtyDisplay.textContent);
                updateCartItem(cartKey, currentQty + 1);
            });
        });
        
        // زر تقليل الكمية
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartKey = this.getAttribute('data-cart-key');
                const qtyDisplay = this.nextElementSibling;
                const currentQty = parseInt(qtyDisplay.textContent);
                if (currentQty > 1) {
                    updateCartItem(cartKey, currentQty - 1);
                }
            });
        });
    }
    
    // تحديث عنصر في السلة
    function updateCartItem(cartKey, quantity) {
        fetch(BASE_URL + '/update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `cart_key=${cartKey}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCartContent();
                updateCartBadge(data.cart_count);
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // تحديث badge السلة
    function updateCartBadge(count) {
        const badge = document.getElementById('cartBadge');
        if (badge) {
            badge.textContent = count;
            if (count > 0) {
                badge.style.display = 'flex';
                // إضافة تأثير نبض عند التحديث
                badge.style.animation = 'none';
                setTimeout(() => {
                    badge.style.animation = 'pulse-badge 2s ease-in-out infinite';
                }, 10);
            } else {
                badge.style.display = 'none';
            }
        }
    }
    
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    const quantityInputs = document.querySelectorAll('input[name="quantity"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.value < 1) {
                this.value = 1;
            }
            if (this.value > 10) {
                this.value = 10;
            }
        });
    });
    
    const searchForm = document.querySelector('form[action*="category.php"]');
    if (searchForm) {
        const searchInput = searchForm.querySelector('input[name="search"]');
        if (searchInput && !searchInput.value.trim()) {
            searchForm.addEventListener('submit', function(e) {
                if (!searchInput.value.trim()) {
                    e.preventDefault();
                    window.location.href = getBaseUrl() + '/category.php';
                }
            });
        }
    }
    
    // Counter Animation للإحصائيات
    const counters = document.querySelectorAll('.counter');
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -100px 0px'
    };

    const counterObserver = new IntersectionObserver(function(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000; // 2 ثانية
                const increment = target / (duration / 16); // 60fps
                let current = 0;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString('ar-EG');
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString('ar-EG');
                    }
                };

                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
    
    // إضافة منتج للسلة بـ AJAX
    window.addToCartAjax = function(productId, quantity = 1) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        
        fetch(BASE_URL + '/add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // تحديث عداد السلة
                updateCartBadge(data.cart_count);
                
                // إظهار رسالة نجاح
                showNotification('success', data.message, data.product_name);
                
                // فتح السلة تلقائياً
                setTimeout(() => {
                    document.getElementById('cartToggle').click();
                }, 500);
            } else {
                showNotification('error', 'خطأ', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'خطأ', 'حدث خطأ في إضافة المنتج');
        });
    };
    
    // عرض إشعار
    function showNotification(type, title, message) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} notification-toast`;
        notification.style.cssText = 'position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 10000; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); animation: slideDown 0.3s ease;';
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} fs-4 me-3"></i>
                <div>
                    <strong>${title}</strong><br>
                    <small>${message}</small>
                </div>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
});

function getBaseUrl() {
    return window.location.origin + window.location.pathname.split('/').slice(0, -1).join('/');
}

function addToCart(productId, variantId, quantity) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = getBaseUrl() + '/cart.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'add';
    form.appendChild(actionInput);
    
    const productInput = document.createElement('input');
    productInput.type = 'hidden';
    productInput.name = 'product_id';
    productInput.value = productId;
    form.appendChild(productInput);
    
    if (variantId) {
        const variantInput = document.createElement('input');
        variantInput.type = 'hidden';
        variantInput.name = 'variant_id';
        variantInput.value = variantId;
        form.appendChild(variantInput);
    }
    
    const quantityInput = document.createElement('input');
    quantityInput.type = 'hidden';
    quantityInput.name = 'quantity';
    quantityInput.value = quantity;
    form.appendChild(quantityInput);
    
    document.body.appendChild(form);
    form.submit();
}

