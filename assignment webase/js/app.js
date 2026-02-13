// ============================================================================
// General Functions (jQuery)
// ============================================================================

$(() => {
    $('form :input:not(button):first').focus();
    $('.err:first').prev().focus();
    $('.err:first').prev().find(':input:first').focus();

    $('[data-confirm]').on('click', e => {
        const text = e.target.dataset.confirm || 'Are you sure?';
        if (!confirm(text)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    });

    $('[data-get]').on('click', e => {
        e.preventDefault();
        const url = e.target.dataset.get;
        location = url || location;
    });

    $('[data-post]').on('click', e => {
        e.preventDefault();
        const url = e.target.dataset.post;
        const f = $('<form>').appendTo(document.body)[0];
        f.method = 'POST';
        f.action = url || location;
        f.submit();
    });

    $('[type=reset]').on('click', e => {
        e.preventDefault();
        location = location;
    });

    $('[data-upper]').on('input', e => {
        const a = e.target.selectionStart;
        const b = e.target.selectionEnd;
        e.target.value = e.target.value.toUpperCase();
        e.target.setSelectionRange(a, b);
    });

    $('label.upload input[type=file]').on('change', e => {
        const f = e.target.files[0];
        const img = $(e.target).siblings('img')[0];
        if (!img) return;

        img.dataset.src ??= img.src;

        if (f?.type.startsWith('image/')) {
            img.src = URL.createObjectURL(f);
        } else {
            img.src = img.dataset.src;
            e.target.value = '';
        }
    });
});

// ============================================================================
// Shopping Cart (localStorage + session sync)
// ============================================================================

let iconCart = document.querySelector('.icon-cart');
let closeCart = document.querySelector('.close');
let body = document.querySelector('body');
let listProductHTML = document.querySelector('.listProduct');
let listCartHTML = document.querySelector('.listCart');
let iconCartSpan = document.querySelector('.icon-cart span');

let carts = [];

iconCart?.addEventListener('click', () => {
    body.classList.toggle('showCart');
});
closeCart?.addEventListener('click', () => {
    body.classList.toggle('showCart');
});

const addToCart = (item_id, item_name, item_price, item_image) => {
    try {
        let index = carts.findIndex(item => item.item_id === item_id);
        if (index >= 0) {
            carts[index].quantity += 1;
        } else {
            carts.push({
                item_id,
                name: item_name,
                price: parseFloat(item_price),
                image: item_image,
                quantity: 1
            });
        }
        saveCart();
        updateCartDisplay();
    } catch (error) {
        console.error('Error adding item to cart:', error);
        alert('Failed to add item to cart. Please try again.');
    }
};

const saveCart = () => {
    try {
        localStorage.setItem('cart', JSON.stringify(carts));
    } catch (error) {
        console.error('Error saving cart:', error);
        alert('Failed to save cart. Please try again.');
    }
};

const loadCart = () => {
    try {
        const storedCart = localStorage.getItem('cart');
        if (storedCart) {
            carts = JSON.parse(storedCart);
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        carts = [];
    }
};

const updateCartDisplay = () => {
    try {
        if (!listCartHTML) return;

        listCartHTML.innerHTML = '';
        let totalQuantity = 0;

        carts.forEach(cart => {
            totalQuantity += cart.quantity;

            let newCart = document.createElement('div');
            newCart.classList.add('item');
            newCart.dataset.id = cart.item_id;
            newCart.innerHTML = `
                <div class="image"><img src="${cart.image}" alt="${cart.name}"></div>
                <div class="name">${cart.name}</div>
                <div class="totalPrice">RM ${(cart.price * cart.quantity).toFixed(2)}</div>
                <div class="quantity">
                    <span class="minus"><</span>
                    <span>${cart.quantity}</span>
                    <span class="plus">></span>
                </div>
            `;
            listCartHTML.appendChild(newCart);
        });

        iconCartSpan.textContent = totalQuantity;
    } catch (error) {
        console.error('Error updating cart display:', error);
        alert('Failed to update cart display. Please refresh the page.');
    }
};

listProductHTML?.addEventListener('click', (e) => {
    if (e.target.classList.contains('addCart')) {
        const item = e.target.closest('.item');
        if (!item) return;

        const item_id = item.getAttribute('data-id');
        const item_name = item.getAttribute('data-name');
        const item_price = item.getAttribute('data-price');
        const item_image = item.getAttribute('data-image');

        if (!item_id || !item_name || !item_price || !item_image) {
            console.error("Missing product data:", { item_id, item_name, item_price, item_image });
            alert('Product information is incomplete. Please try again.');
            return;
        }

        addToCart(item_id, item_name, item_price, item_image);
    }
});

listCartHTML?.addEventListener('click', (e) => {
    if (e.target.classList.contains('plus') || e.target.classList.contains('minus')) {
        let item = e.target.closest('.item');
        let item_id = item.dataset.id;
        let index = carts.findIndex(c => c.item_id === item_id);

        if (index >= 0) {
            if (e.target.classList.contains('plus')) {
                carts[index].quantity += 1;
            } else {
                carts[index].quantity -= 1;
                if (carts[index].quantity <= 0) {
                    carts.splice(index, 1);
                }
            }
            saveCart();
            updateCartDisplay();
        }
    }
});

// ============================================================================
// Checkout Payment Form Handling (localStorage -> PHP)
// ============================================================================

document.getElementById('goToPayment')?.addEventListener('submit', function (e) {
    e.preventDefault();
    try {
        const cart = localStorage.getItem('cart');
        if (!cart) {
            alert('Your cart is empty.');
            return;
        }
        document.getElementById('cartData').value = cart;
        this.submit();
    } catch (error) {
        console.error('Error submitting checkout:', error);
        alert('Failed to proceed checkout.');
    }
});

// ============================================================================
// Init App
// ============================================================================

const initApp = () => {
    loadCart();
    updateCartDisplay();
};
initApp();
