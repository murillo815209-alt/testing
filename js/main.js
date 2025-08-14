document.addEventListener('DOMContentLoaded', function() {
    // Handle menu item selection and quantity changes
    const menuItemsSelect = document.getElementById('menuItemsSelect');
    const orderSummary = document.getElementById('orderSummary');
    const selectedItemsDiv = document.getElementById('selectedItems');
    const orderTotalElement = document.getElementById('orderTotal');
    
    if (menuItemsSelect) {
        // Handle checkbox changes
        menuItemsSelect.addEventListener('change', function(e) {
            if (e.target.classList.contains('menu-item-checkbox')) {
                const quantityInput = e.target.closest('.menu-item-row').querySelector('.quantity-input');
                if (e.target.checked) {
                    quantityInput.style.display = 'block';
                } else {
                    quantityInput.style.display = 'none';
                }
                updateOrderSummary();
            }
        });

        // Handle quantity changes
        menuItemsSelect.addEventListener('click', function(e) {
            if (e.target.classList.contains('decrease-quantity')) {
                const input = e.target.nextElementSibling;
                if (input.value > 1) {
                    input.value = parseInt(input.value) - 1;
                    updateOrderSummary();
                }
            } else if (e.target.classList.contains('increase-quantity')) {
                const input = e.target.previousElementSibling;
                if (input.value < 99) {
                    input.value = parseInt(input.value) + 1;
                    updateOrderSummary();
                }
            }
        });

        // Handle manual quantity input
        menuItemsSelect.addEventListener('input', function(e) {
            if (e.target.classList.contains('item-quantity')) {
                let value = parseInt(e.target.value);
                if (isNaN(value) || value < 1) {
                    e.target.value = 1;
                } else if (value > 99) {
                    e.target.value = 99;
                }
                updateOrderSummary();
            }
        });
    }

    // Function to update order summary
    function updateOrderSummary() {
        let total = 0;
        let hasSelectedItems = false;
        let summaryHTML = '';

        document.querySelectorAll('.menu-item-checkbox:checked').forEach(checkbox => {
            hasSelectedItems = true;
            const row = checkbox.closest('.menu-item-row');
            const itemName = row.querySelector('.form-check-label').childNodes[0].textContent.trim();
            const price = parseFloat(checkbox.dataset.price);
            const quantity = parseInt(row.querySelector('.item-quantity').value);
            const subtotal = price * quantity;
            total += subtotal;

            summaryHTML += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        ${itemName} x ${quantity}
                    </div>
                    <div>₱${subtotal.toFixed(2)}</div>
                </div>
            `;
        });

        if (hasSelectedItems) {
            selectedItemsDiv.innerHTML = summaryHTML;
            orderTotalElement.textContent = `₱${total.toFixed(2)}`;
            orderSummary.style.display = 'block';
        } else {
            orderSummary.style.display = 'none';
        }
    }

    // Handle order form submission
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(orderForm);
            
            // Get selected items and their quantities
            const selectedItems = [];
            document.querySelectorAll('.menu-item-checkbox:checked').forEach(checkbox => {
                const itemId = checkbox.value;
                const quantity = checkbox.closest('.menu-item-row').querySelector('.item-quantity').value;
                selectedItems.push({
                    id: itemId,
                    quantity: quantity
                });
            });
            
            if (selectedItems.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Please select at least one item',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Add selected items to formData
            selectedItems.forEach(item => {
                formData.append('orderItems[]', item.id);
                formData.append(`quantity[${item.id}]`, item.quantity);
            });
            
            submitOrder(formData);
        });

        // Handle order type change
        const orderTypeInputs = document.querySelectorAll('input[name="orderType"]');
        const addressField = document.getElementById('addressField');
        
        orderTypeInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value === 'delivery') {
                    addressField.style.display = 'block';
                    document.getElementById('address').setAttribute('required', 'required');
                } else {
                    addressField.style.display = 'none';
                    document.getElementById('address').removeAttribute('required');
                }
            });
        });

        // Handle payment mode change
        const paymentModeInputs = document.querySelectorAll('input[name="paymentMode"]');
        const paymentDetailsField = document.getElementById('paymentDetails');
        
        paymentModeInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value === 'cash') {
                    paymentDetailsField.style.display = 'none';
                    paymentDetailsField.querySelector('textarea').removeAttribute('required');
                } else {
                    paymentDetailsField.style.display = 'block';
                    paymentDetailsField.querySelector('textarea').setAttribute('required', 'required');
                }
            });
        });
    }

    // Handle contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(contactForm);
            submitContact(formData);
        });
    }

    // Load menu items
    loadMenuItems();
});

function loadMenuItems() {
    fetch('api/get_menu.php')
    .then(response => response.json())
    .then(data => {
        const menuContainer = document.getElementById('menuItems');
        const menuItemsSelect = document.getElementById('menuItemsSelect');
        
        if (data.items) {
            // Group items by category
            const itemsByCategory = data.items.reduce((acc, item) => {
                if (!acc[item.category]) {
                    acc[item.category] = [];
                }
                acc[item.category].push(item);
                return acc;
            }, {});

            // Create menu items for display
            if (menuContainer) {
                Object.entries(itemsByCategory).forEach(([category, items]) => {
                    const categorySection = document.createElement('div');
                    categorySection.className = 'menu-category';
                    categorySection.innerHTML = `
                        <h3 class="menu-category-title">${category}</h3>
                        <div class="row">
                            ${items.map(item => `
                                <div class="col-md-4">
                                    <div class="menu-item">
                                        <img src="${item.image || 'photos/default-food.jpg'}" alt="${item.name}" class="menu-item-image">
                                        <div class="menu-item-content">
                                            <h4 class="menu-item-title">${item.name}</h4>
                                            <p class="menu-item-description">${item.description}</p>
                                            <p class="menu-item-price">₱${item.price}</p>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                    menuContainer.appendChild(categorySection);
                });
            }

            // Create menu items for order form
            if (menuItemsSelect) {
                Object.entries(itemsByCategory).forEach(([category, items]) => {
                    const categoryDiv = document.createElement('div');
                    categoryDiv.className = 'mb-3';
                    categoryDiv.innerHTML = `
                        <h5 class="mb-2">${category}</h5>
                        ${items.map(item => `
                            <div class="form-check">
                                <input class="form-check-input menu-item-checkbox" type="checkbox" value="${item.id}" id="item${item.id}">
                                <label class="form-check-label" for="item${item.id}">
                                    ${item.name} - ₱${item.price}
                                </label>
                            </div>
                        `).join('')}
                    `;
                    menuItemsSelect.appendChild(categoryDiv);
                });
            }
        }
    })
    .catch(error => {
        console.error('Error loading menu:', error);
        // Show error message to user
        if (menuItemsSelect) {
            menuItemsSelect.innerHTML = '<div class="alert alert-danger">Error loading menu items. Please try again later.</div>';
        }
    });
}

function submitOrder(formData) {
    // Show loading state
    const submitButton = document.querySelector('#orderForm button[type="submit"]');
    const originalButtonText = submitButton.innerHTML;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
    submitButton.disabled = true;

    // Log form data for debugging
    console.log('Submitting order with data:', {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        deliveryDate: formData.get('deliveryDate'),
        orderType: formData.get('orderType'),
        address: formData.get('address'),
        items: formData.getAll('orderItems[]')
    });

    // Validate form data
    if (!formData.get('name') || !formData.get('email') || !formData.get('phone') || !formData.get('deliveryDate')) {
        Swal.fire({
            title: 'Error',
            text: 'Please fill in all required fields',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        return;
    }

    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.get('email'))) {
        Swal.fire({
            title: 'Error',
            text: 'Please enter a valid email address',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        return;
    }

    // Validate phone number
    const phoneRegex = /^[0-9+\-\s()]{10,}$/;
    if (!phoneRegex.test(formData.get('phone'))) {
        Swal.fire({
            title: 'Error',
            text: 'Please enter a valid phone number',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        return;
    }

    // Validate delivery date
    const deliveryDate = new Date(formData.get('deliveryDate'));
    if (deliveryDate < new Date()) {
        Swal.fire({
            title: 'Error',
            text: 'Delivery date must be in the future',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        return;
    }

    // Validate order type and address
    if (formData.get('orderType') === 'delivery' && !formData.get('address')) {
        Swal.fire({
            title: 'Error',
            text: 'Please provide a delivery address',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        return;
    }

    fetch('api/process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Show success message
            Swal.fire({
                title: 'Order Placed Successfully!',
                text: 'We will contact you shortly to confirm your order.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            document.getElementById('orderForm').reset();
            // Reset the address field display
            document.getElementById('addressField').style.display = 'none';
        } else {
            // Show error message with more details
            console.error('Order submission error:', data.error);
            Swal.fire({
                title: 'Error',
                text: data.error || 'Error placing order. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error submitting order:', error);
        Swal.fire({
            title: 'Error',
            text: 'Error placing order. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        // Reset button state
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
    });
}

function submitContact(formData) {
    // Show loading state
    const submitButton = document.querySelector('#contactForm button[type="submit"]');
    const originalButtonText = submitButton.innerHTML;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';
    submitButton.disabled = true;

    fetch('api/process_contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Message Sent!',
                text: 'We will get back to you soon.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            contactForm.reset();
        } else {
            Swal.fire({
                title: 'Error',
                text: data.error || 'Error sending message. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error',
            text: 'Error sending message. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        // Reset button state
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
    });
} 