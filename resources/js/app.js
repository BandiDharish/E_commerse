import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Product Details - Quantity Control
document.addEventListener('DOMContentLoaded', function () {
    // Product Details Quantity
    const decreaseBtns = document.querySelectorAll('.btn-decrease');
    const increaseBtns = document.querySelectorAll('.btn-increase');
    const quantityInput = document.getElementById('product-quantity');
    const stickyQuantityInput = document.getElementById('sticky-product-quantity');
    const quantityHiddenInput = document.getElementById('quantity-input');
    const stickyQuantityHiddenInput = document.getElementById('sticky-quantity-input');
    const colorSelect = document.getElementById('product-color');
    const stickyColorSelect = document.getElementById('sticky-product-color');
    const sizeSelect = document.getElementById('product-size');
    const stickySizeSelect = document.getElementById('sticky-product-size');

    function updateProductQuantity(value) {
        if (quantityInput) {
            quantityInput.value = value;
        }
        if (stickyQuantityInput) {
            stickyQuantityInput.value = value;
        }
        if (quantityHiddenInput) {
            quantityHiddenInput.value = value;
        }
        if (stickyQuantityHiddenInput) {
            stickyQuantityHiddenInput.value = value;
        }
    }

    // Sync color/size selects between main and sticky forms
    if (colorSelect && stickyColorSelect) {
        colorSelect.addEventListener('change', function () {
            stickyColorSelect.value = this.value;
        });
        stickyColorSelect.addEventListener('change', function () {
            colorSelect.value = this.value;
        });
    }

    if (sizeSelect && stickySizeSelect) {
        sizeSelect.addEventListener('change', function () {
            stickySizeSelect.value = this.value;
        });
        stickySizeSelect.addEventListener('change', function () {
            sizeSelect.value = this.value;
        });
    }

    decreaseBtns.forEach(button => {
        if (quantityInput) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                let currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    currentValue--;
                    updateProductQuantity(currentValue);
                }
            });
        }
    });

    increaseBtns.forEach(button => {
        if (quantityInput) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                let currentValue = parseInt(quantityInput.value);
                currentValue++;
                updateProductQuantity(currentValue);
            });
        }
    });

    // Cart View - Quantity Update
    const minusButtons = document.querySelectorAll('.minus-quantity');
    const plusButtons = document.querySelectorAll('.plus-quantity');

    minusButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const row = this.closest('tr');
            const quantityInput = row.querySelector('.quantity-product');
            const itemTotalCell = row.querySelector('.item-total');
            const priceCell = row.querySelector('.cart_price');
            const productId = this.dataset.cartKey || row.dataset.cartKey || this.dataset.productId || row.dataset.productId || getProdutIdFromRow(row);
            let currentValue = parseInt(quantityInput.value);

            if (currentValue > 1) {
                currentValue--;
                updateQuantityOnServer(productId, currentValue, row, priceCell, itemTotalCell);
            }
        });
    });

    plusButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const row = this.closest('tr');
            const quantityInput = row.querySelector('.quantity-product');
            const itemTotalCell = row.querySelector('.item-total');
            const priceCell = row.querySelector('.cart_price');
            const productId = this.dataset.cartKey || row.dataset.cartKey || this.dataset.productId || row.dataset.productId || getProductIdFromRow(row);
            let currentValue = parseInt(quantityInput.value);

            currentValue++;
            updateQuantityOnServer(productId, currentValue, row, priceCell, itemTotalCell);
        });
    });

    function getProductIdFromRow(row) {
        // Get product ID from the remove link's href
        const removeLink = row.querySelector('a[href*="/cart/remove/"]');
        if (removeLink) {
            const href = removeLink.getAttribute('href');
            return href.split('/').pop();
        }
        return null;
    }

    function getProdutIdFromRow(row) {
        return getProductIdFromRow(row);
    }

    function updateQuantityOnServer(productId, quantity, row, priceCell, itemTotalCell) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                         document.querySelector('[name="_token"]')?.value;

        fetch(`/cart/update/${encodeURIComponent(productId)}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                quantity: quantity,
            }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the quantity input
                row.querySelector('.quantity-product').value = quantity;
                // Update the item total
                itemTotalCell.textContent = '₹' + data.total.toFixed(2);
            }
        })
        .catch(error => console.error('Error:', error));
    }
});


