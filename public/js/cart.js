// Ensure CSRF token is set for all AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function addToCart(id, title, price, image) {
    const data = {
        id: id,
        title: title,
        price: price,
        image: image
    };

    $.ajax({
        url: '/add-to-cart',
        method: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                updateCartCount();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: response.message || 'Error adding product to cart'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Error adding product to cart'
            });
        }
    });
}

function updateCartCount() {
    $.ajax({
        url: '/cart-count',
        method: 'GET',
        success: function(response) {
            if (response.success) {
                $('.cart-count').text(response.count);
                if (response.total) {
                    updateCartTotals(response);
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error updating cart count:', error);
        }
    });
}

function updateQuantity(id, change) {
    const quantityElement = document.getElementById(`quantity-${id}`);
    if (!quantityElement) return;

    let currentQuantity = parseInt(quantityElement.textContent);
    let newQuantity = currentQuantity + change;
    
    if (newQuantity < 1) return;

    $.ajax({
        url: '/update-cart',
        method: 'POST',
        data: {
            id: id,
            quantity: newQuantity
        },
        success: function(response) {
            if (response.success) {
                quantityElement.textContent = newQuantity;
                updateCartTotals(response);
                
                // Update item total
                const cartItem = document.getElementById(`cart-item-${id}`);
                if (cartItem) {
                    const price = parseFloat(cartItem.dataset.price.replace(/[$,]/g, ''));
                    const itemTotal = price * newQuantity;
                    const itemTotalElement = cartItem.querySelector('.item-total');
                    if (itemTotalElement) {
                        itemTotalElement.textContent = `$${(itemTotal).toFixed(2)}`;
                    }
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: response.message || 'Error updating cart'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Error updating cart'
            });
        }
    });
}

function removeFromCart(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to remove this item from cart?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/remove-from-cart',
                method: 'DELETE',
                data: { id: id },
                success: function(response) {
                    if (response.success) {
                        $(`#cart-item-${id}`).remove();
                        updateCartCount();
                        updateCartTotals(response);
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // If cart is empty, refresh the page
                        if (response.cartCount === 0) {
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: response.message || 'Error removing item from cart'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Error removing item from cart'
                    });
                }
            });
        }
    });
}

function updateCartTotals(response) {
    if (response.subtotal !== undefined) {
        $('#cart-subtotal').text(`$${response.subtotal.toFixed(2)}`);
    }
    if (response.tax !== undefined) {
        $('#cart-tax').text(`$${response.tax.toFixed(2)}`);
    }
    if (response.total !== undefined) {
        $('#cart-total').text(`$${response.total.toFixed(2)}`);
    }
}

// Update cart count on page load
$(document).ready(function() {
    updateCartCount();
});