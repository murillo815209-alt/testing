<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tastelee - Order Now</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Add Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
    <style>
        :root {
            --primary-color: #FF6B6B;
            --secondary-color: #4ECDC4;
            --accent-color: #FFE66D;
            --text-color: #2C3E50;
            --light-bg: #F7F9FC;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: var(--light-bg);
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .menu-item-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0,0,0,0.1);
            background: white;
        }

        .menu-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .menu-item-image {
            height: 200px;
            object-fit: cover;
        }

        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .quantity-input .form-control {
            border-left: 0;
            border-right: 0;
        }

        .quantity-input .btn {
            z-index: 0;
        }

        .category-slider {
            padding: 20px 0;
        }

        .swiper-slide {
            width: auto;
            padding: 10px;
        }

        .category-button {
            background: white;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .category-button.active {
            background: var(--primary-color);
            color: white;
        }

        #menuItemsSelect {
            margin-top: 20px;
        }

        .section-title {
            color: var(--text-color);
            font-weight: bold;
            margin-bottom: 2rem;
            text-align: center;
        }

        .col-2-4 {
            flex: 0 0 20%;
            max-width: 20%;
            padding: 0 8px;
        }

        .menu-item-card {
            margin-bottom: 16px;
        }

        .menu-item-image {
            height: 140px;
            object-fit: cover;
        }

        .card-body {
            padding: 0.8rem;
        }

        .price-tag {
            font-size: 1rem;
        }

        @media (max-width: 1200px) {
            .col-2-4 {
                flex: 0 0 25%;
                max-width: 25%;
            }
        }

        @media (max-width: 992px) {
            .col-2-4 {
                flex: 0 0 33.333%;
                max-width: 33.333%;
            }
        }

        @media (max-width: 768px) {
            .col-2-4 {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        @media (max-width: 576px) {
            .col-2-4 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="photos/logo.png" alt="Tastelee Logo" height="40">
                Tastelee
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="order.php">Order Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Order Section -->
    <section class="py-5 mt-5">
        <div class="container">
            <h2 class="section-title">Place Your Order</h2>
            
            <!-- Category Slider -->
            <div class="swiper category-slider">
                <div class="swiper-wrapper">
                    <?php
                    $categories_query = "SELECT DISTINCT category FROM menu_items WHERE is_available = 1 ORDER BY category";
                    $categories_result = mysqli_query($conn, $categories_query);
                    $first = true;
                    while ($category = mysqli_fetch_assoc($categories_result)) {
                        $activeClass = $first ? 'active' : '';
                        echo '<div class="swiper-slide">';
                        echo '<button class="category-button ' . $activeClass . '" data-category="' . htmlspecialchars($category['category']) . '">';
                        echo htmlspecialchars($category['category']);
                        echo '</button>';
                        echo '</div>';
                        $first = false;
                    }
                    ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>

            <!-- Order Form -->
            <form id="orderForm" class="mt-4">
                <div id="menuItemsSelect">
                    <?php
                    $menu_query = "SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name";
                    $menu_result = mysqli_query($conn, $menu_query);
                    
                    $current_category = '';
                    $first_category = true;
                    while ($item = mysqli_fetch_assoc($menu_result)) {
                        if ($current_category != $item['category']) {
                            if ($current_category != '') {
                                echo '</div>'; // Close previous category div
                            }
                            $current_category = $item['category'];
                            $display = $first_category ? 'block' : 'none';
                            echo '<div class="row g-3 menu-category mb-4" data-category="' . htmlspecialchars($item['category']) . '" style="display: ' . $display . ';">';
                            $first_category = false;
                        }

                        // Get the item name and use it to find the matching image
                        $item_name = $item['name'];
                        $image_found = false;
                        $image_path = "";
                        
                        // Directory where menu photos are stored
                        $menu_photos_dir = "photos/menuphotos/";
                        
                        // Try to find an exact match first
                        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/tastelee/' . $menu_photos_dir . $item_name . '.jpg')) {
                            $image_path = $menu_photos_dir . $item_name . '.jpg';
                            $image_found = true;
                        } elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . '/tastelee/' . $menu_photos_dir . $item_name . '.jpeg')) {
                            $image_path = $menu_photos_dir . $item_name . '.jpeg';
                            $image_found = true;
                        } elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . '/tastelee/' . $menu_photos_dir . $item_name . '.avif')) {
                            $image_path = $menu_photos_dir . $item_name . '.avif';
                            $image_found = true;
                        }
                        
                        // If no exact match found, use a default image
                        if (!$image_found) {
                            $image_path = "photos/pic3.jpg";
                        }
                        ?>
                        <div class="col-2-4"> <!-- Using a custom 20% width column -->
                            <div class="card menu-item-card h-100">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                     class="card-img-top menu-item-image" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fs-6"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <?php if (!empty($item['description'])): ?>
                                        <p class="card-text small text-muted mb-2"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <?php endif; ?>
                                    <div class="price-tag mb-2">₱<?php echo number_format($item['price'], 2); ?></div>
                                    <div class="d-flex align-items-center">
                                        <div class="form-check">
                                            <input class="form-check-input menu-item-checkbox" 
                                                   type="checkbox" 
                                                   value="<?php echo $item['id']; ?>" 
                                                   id="item<?php echo $item['id']; ?>"
                                                   data-price="<?php echo $item['price']; ?>"
                                                   name="menuItems[]">
                                            <label class="form-check-label small" for="item<?php echo $item['id']; ?>">
                                                Add to Order
                                            </label>
                                        </div>
                                        <div class="quantity-input ms-auto" style="display: none;">
                                            <div class="input-group input-group-sm" style="width: 100px;">
                                                <button type="button" class="btn btn-outline-secondary decrease-quantity">-</button>
                                                <input type="number" class="form-control text-center item-quantity" 
                                                       value="1" min="1" max="99"
                                                       name="quantity[<?php echo $item['id']; ?>]">
                                                <button type="button" class="btn btn-outline-secondary increase-quantity">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    if ($current_category != '') {
                        echo '</div>'; // Close last category div
                    }
                    ?>
                </div>

                <div class="row justify-content-center mt-4">
                    <div class="col-md-8">
                        <div id="orderSummary" class="card mb-4" style="display: none;">
                            <div class="card-header">
                                <h5 class="mb-0">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <div id="selectedItems"></div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Total:</strong>
                                    <strong id="orderTotal">₱0.00</strong>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="deliveryDate" class="form-label">Delivery/Pickup Date</label>
                                    <input type="datetime-local" class="form-control" id="deliveryDate" name="deliveryDate" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Order Type</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="orderType" id="delivery" value="delivery" checked>
                                        <label class="form-check-label" for="delivery">Delivery</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="orderType" id="pickup" value="pickup">
                                        <label class="form-check-label" for="pickup">Pickup</label>
                                    </div>
                                </div>
                                <div class="mb-3" id="addressField">
                                    <label for="address" class="form-label">Delivery Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mode of Payment</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paymentMode" id="cash" value="cash" required>
                                        <label class="form-check-label" for="cash">Cash</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paymentMode" id="gcash" value="gcash" required>
                                        <label class="form-check-label" for="gcash">GCash</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paymentMode" id="bankTransfer" value="bank_transfer" required>
                                        <label class="form-check-label" for="bankTransfer">Bank Transfer/BPO</label>
                                    </div>
                                </div>
                                <div class="mb-3" id="paymentDetails" style="display: none;">
                                    <label for="paymentDetailsText" class="form-label">Payment Details</label>
                                    <textarea class="form-control" id="paymentDetailsText" name="paymentDetails" rows="2" placeholder="Enter GCash number or bank account details"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Place Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Swiper
            const swiper = new Swiper('.category-slider', {
                slidesPerView: 'auto',
                spaceBetween: 10,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    320: {
                        slidesPerView: 2,
                    },
                    480: {
                        slidesPerView: 3,
                    },
                    768: {
                        slidesPerView: 4,
                    },
                    1024: {
                        slidesPerView: 5,
                    },
                }
            });

            // Category switching
            const categoryButtons = document.querySelectorAll('.category-button');
            const menuCategories = document.querySelectorAll('.menu-category');

            categoryButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active state of buttons
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    // Show/hide menu categories
                    const selectedCategory = button.getAttribute('data-category');
                    menuCategories.forEach(category => {
                        if (category.getAttribute('data-category') === selectedCategory) {
                            category.style.display = 'flex';
                        } else {
                            category.style.display = 'none';
                        }
                    });
                });
            });

            // Handle order type change
            const orderTypeInputs = document.querySelectorAll('input[name="orderType"]');
            const addressField = document.getElementById('addressField');
            const addressInput = document.getElementById('address');
            
            orderTypeInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value === 'delivery') {
                        addressField.style.display = 'block';
                        addressInput.setAttribute('required', 'required');
                    } else {
                        addressField.style.display = 'none';
                        addressInput.removeAttribute('required');
                        addressInput.value = '';
                    }
                });
            });

            // Handle payment mode change
            const paymentModeInputs = document.querySelectorAll('input[name="paymentMode"]');
            const paymentDetailsField = document.getElementById('paymentDetails');
            const paymentDetailsInput = document.getElementById('paymentDetailsText');
            
            paymentModeInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value === 'cash') {
                        paymentDetailsField.style.display = 'none';
                        paymentDetailsInput.removeAttribute('required');
                    } else {
                        paymentDetailsField.style.display = 'block';
                        paymentDetailsInput.setAttribute('required', 'required');
                    }
                });
            });

            // Handle menu item selection
            const menuItemCheckboxes = document.querySelectorAll('.menu-item-checkbox');
            const orderSummary = document.getElementById('orderSummary');
            const selectedItemsContainer = document.getElementById('selectedItems');
            const orderTotalElement = document.getElementById('orderTotal');

            menuItemCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const quantityInput = this.closest('.card-body').querySelector('.quantity-input');
                    if (this.checked) {
                        quantityInput.style.display = 'block';
                    } else {
                        quantityInput.style.display = 'none';
                    }
                    updateOrderSummary();
                });
            });

            // Handle quantity changes
            document.querySelectorAll('.decrease-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.item-quantity');
                    if (input.value > 1) {
                        input.value = parseInt(input.value) - 1;
                        updateOrderSummary();
                    }
                });
            });

            document.querySelectorAll('.increase-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.item-quantity');
                    if (input.value < 99) {
                        input.value = parseInt(input.value) + 1;
                        updateOrderSummary();
                    }
                });
            });

            function updateOrderSummary() {
                let hasSelectedItems = false;
                let total = 0;
                let summaryHTML = '';

                menuItemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        hasSelectedItems = true;
                        const card = checkbox.closest('.card');
                        const itemName = card.querySelector('.card-title').textContent;
                        const price = parseFloat(checkbox.getAttribute('data-price'));
                        const quantity = parseInt(card.querySelector('.item-quantity').value);
                        const itemTotal = price * quantity;
                        total += itemTotal;

                        summaryHTML += `
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    ${itemName} x ${quantity}
                                </div>
                                <div>₱${itemTotal.toFixed(2)}</div>
                            </div>
                        `;
                    }
                });

                if (hasSelectedItems) {
                    selectedItemsContainer.innerHTML = summaryHTML;
                    orderTotalElement.textContent = `₱${total.toFixed(2)}`;
                    orderSummary.style.display = 'block';
                } else {
                    orderSummary.style.display = 'none';
                }
            }

            // Handle form submission
            const orderForm = document.getElementById('orderForm');
            orderForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Collect all form data
                const formData = new FormData(this);
                
                // Add selected items and their quantities
                const selectedItems = [];
                menuItemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const itemId = checkbox.value;
                        const quantity = checkbox.closest('.card-body').querySelector('.item-quantity').value;
                        const itemName = checkbox.closest('.card').querySelector('.card-title').textContent;
                        const price = checkbox.getAttribute('data-price');
                        selectedItems.push({
                            id: itemId,
                            quantity: quantity,
                            name: itemName,
                            price: price
                        });
                    }
                });
                
                formData.append('items', JSON.stringify(selectedItems));
                formData.append('total_amount', orderTotalElement.textContent.replace('₱', ''));

                // Send order to the server
                fetch('process_order.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Order Placed!',
                            text: 'Your order has been successfully placed.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                orderForm.reset();
                                orderSummary.style.display = 'none';
                                // Reset quantity inputs
                                document.querySelectorAll('.quantity-input').forEach(input => {
                                    input.style.display = 'none';
                                });
                                // Uncheck all checkboxes
                                menuItemCheckboxes.forEach(checkbox => {
                                    checkbox.checked = false;
                                });
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message || 'There was an error placing your order. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error placing your order. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            });
        });
    </script>
</body>
</html> 