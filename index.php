<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tastelee - Home of Savory and Treats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        }

        .hero-section {
            position: relative;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
            overflow: hidden;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: bold;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .nav-link {
            color: var(--text-color) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #ff5252;
            border-color: #ff5252;
        }

        .section-title {
            color: var(--text-color);
            font-weight: bold;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background-color: var(--primary-color);
            margin-top: 10px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .footer {
            background-color: var(--light-bg);
            padding: 3rem 0;
        }

        .social-links a {
            color: var(--text-color);
            font-size: 1.5rem;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--primary-color);
        }

        .contact-info i {
            color: var(--primary-color);
            margin-right: 10px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.3) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover::after {
            opacity: 1;
        }

        .menu-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .hero-slideshow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }

        .hero-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 500;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        .hero-description {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 400;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-brand img {
                height: 30px;
                margin-right: 8px;
            }

            .hero-section {
                height: 70vh;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.5rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .menu-image {
                margin-bottom: 1rem;
            }

            .gallery-item img {
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }

            .navbar-brand img {
                height: 25px;
                margin-right: 5px;
            }

            .hero-section {
                height: 60vh;
            }

            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 1rem;
            }
        }

        .menu-category {
            margin-bottom: 3rem;
        }

        .menu-category-title {
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .menu-category-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary-color);
        }

        #menuItemsSelect {
            max-height: none;
        }

        #menuItemsSelect h5 {
            color: var(--primary-color);
            font-weight: 600;
            margin-top: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--light-bg);
        }

        #menuItemsSelect .form-check {
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        #menuItemsSelect .form-check:hover {
            background-color: var(--light-bg);
        }

        #menuItemsSelect .form-check-label {
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        #menuItemsSelect .form-check-input {
            margin-right: 1rem;
        }

        #menuItemsSelect .form-check-input:checked + .form-check-label {
            color: var(--primary-color);
            font-weight: 500;
        }

        .menu-item-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0,0,0,0.1);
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
            height: auto;
        }

        .category-button {
            background: white;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            white-space: nowrap;
        }

        .category-button.active {
            background: var(--primary-color);
            color: white;
        }

        .menu-items-slider {
            padding: 20px 0;
        }

        .menu-item-card {
            height: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
            margin: 10px;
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
            margin-bottom: 1rem;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: var(--primary-color);
        }

        .swiper-pagination-bullet-active {
            background: var(--primary-color);
        }

        .category-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .category-tabs::-webkit-scrollbar {
            display: none;
        }

        .category-tabs .nav-link {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            border-radius: 25px;
            margin: 0 5px;
            padding: 8px 20px;
            white-space: nowrap;
        }

        .category-tabs .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .menu-swiper {
            padding: 20px 40px;
        }

        .menu-card {
            margin: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .menu-image {
            height: 200px;
            object-fit: cover;
        }

        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: var(--primary-color);
        }

        .swiper-pagination-bullet-active {
            background: var(--primary-color);
        }

        @media (max-width: 768px) {
            .menu-swiper {
                padding: 20px 30px;
            }

            .menu-image {
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="photos/logo.png" alt="Tastelee Logo">
                Tastelee
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="order.php">Order Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-slideshow">
            <div class="hero-slide active" style="background-image: url('photos/pic3.jpg');"></div>
            <div class="hero-slide" style="background-image: url('photos/gal3.jpg');"></div>
            <div class="hero-slide" style="background-image: url('photos/gal1.jpg');"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="container text-center hero-content">
            <h1 class="hero-title">HOME OF SAVORY AND TREATS✨</h1>
            <p class="hero-subtitle">Baking a better place🧡</p>
            <p class="hero-description">Our cakes and pasta are made with love</p>
            <a href="order.php" class="btn btn-primary btn-lg px-5 py-3">Order Now</a>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-5" id="menu">
        <div class="container">
            <h2 class="section-title text-center mb-4">Our Menu</h2>
            
            <!-- Category Tabs -->
            <ul class="nav nav-pills mb-4 justify-content-center category-tabs" id="menuTabs" role="tablist">
                <?php
                $categories_query = "SELECT DISTINCT category FROM menu_items WHERE is_available = 1 ORDER BY category";
                $categories_result = mysqli_query($conn, $categories_query);
                $first = true;
                while ($category = mysqli_fetch_assoc($categories_result)) {
                    $activeClass = $first ? 'active' : '';
                    $categoryId = str_replace(' ', '', $category['category']);
                    echo '<li class="nav-item" role="presentation">';
                    echo '<button class="nav-link ' . $activeClass . '" id="' . $categoryId . '-tab" data-bs-toggle="pill" ';
                    echo 'data-bs-target="#' . $categoryId . '" type="button" role="tab">';
                    echo htmlspecialchars($category['category']);
                    echo '</button>';
                    echo '</li>';
                    $first = false;
                }
                ?>
            </ul>

            <!-- Menu Items -->
            <div class="tab-content" id="menuTabContent">
                <?php
                mysqli_data_seek($categories_result, 0);
                $first = true;
                while ($category = mysqli_fetch_assoc($categories_result)) {
                    $activeClass = $first ? 'show active' : '';
                    $categoryId = str_replace(' ', '', $category['category']);
                    ?>
                    <div class="tab-pane fade <?php echo $activeClass; ?>" id="<?php echo $categoryId; ?>" role="tabpanel">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
                            <?php
                            $items_query = "SELECT * FROM menu_items WHERE category = '" . mysqli_real_escape_string($conn, $category['category']) . "' AND is_available = 1 LIMIT 10";
                            $items_result = mysqli_query($conn, $items_query);
                            while ($item = mysqli_fetch_assoc($items_result)) {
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
                                <div class="col">
                                    <div class="card menu-card h-100">
                                        <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                             class="card-img-top menu-image" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                            <p class="card-text text-muted small mb-2"><?php echo htmlspecialchars($item['description']); ?></p>
                                            <div class="price-tag mb-3">₱<?php echo number_format($item['price'], 2); ?></div>
                                            <a href="order.php" class="btn btn-primary mt-auto">Order Now</a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                    $first = false;
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5 bg-light" id="gallery">
        <div class="container">
            <h2 class="section-title text-center">Our Gallery</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="photos/gal1.jpg" alt="Gallery Image 1" class="img-fluid rounded">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="photos/gal2.jpg" alt="Gallery Image 2" class="img-fluid rounded">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="photos/gal3.jpg" alt="Gallery Image 3" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5" id="contact">
        <div class="container">
            <h2 class="section-title text-center">Contact Us</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-info">
                        <h4 class="mb-4">Location</h4>
                        <p><i class="fas fa-map-marker-alt"></i> Catalunan Pequeño, Davao City, Philippines</p>
                        <h4 class="mb-4">Contact Information</h4>
                        <p><i class="fas fa-phone"></i> 0962 604 6852</p>
                        <p><i class="fas fa-envelope"></i> tastelee.ph@gmail.com</p>
                        <div class="social-links mt-4">
                            <a href="https://instagram.com/tastelee.ph" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.facebook.com/tastelee.ph" target="_blank"><i class="fab fa-facebook"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <form id="contactForm" class="bg-white p-4 rounded shadow-sm" novalidate>
                        <div class="mb-3">
                            <label for="contactName" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="contactName" name="name" autocomplete="name" required>
                            <div class="invalid-feedback">Please enter your name.</div>
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="contactEmail" name="email" autocomplete="email" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                        <div class="mb-3">
                            <label for="contactPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="contactPhone" name="phone" autocomplete="tel" required>
                            <div class="invalid-feedback">Please enter your phone number.</div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                            <div class="invalid-feedback">Please enter your message.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Tastelee. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script>
        // Hero section slideshow
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;

            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            // Change slide every 5 seconds
            setInterval(nextSlide, 5000);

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
                        addressInput.value = ''; // Clear the address when switching to pickup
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
                        paymentDetailsField.removeAttribute('required');
                    } else {
                        paymentDetailsField.style.display = 'block';
                        paymentDetailsField.setAttribute('required', 'required');
                    }
                });
            });

            // Handle contact form submission
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Reset previous validation states
                    contactForm.classList.remove('was-validated');
                    
                    // Get form values
                    const name = document.getElementById('contactName').value.trim();
                    const email = document.getElementById('contactEmail').value.trim();
                    const phone = document.getElementById('contactPhone').value.trim();
                    const message = document.getElementById('message').value.trim();
                    
                    // Validate all fields
                    if (!name || !email || !phone || !message) {
                        contactForm.classList.add('was-validated');
                        return;
                    }
                    
                    // Validate email format
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        document.getElementById('contactEmail').classList.add('is-invalid');
                        return;
                    }

                    const formData = new FormData();
                    formData.append('name', name);
                    formData.append('email', email);
                    formData.append('phone', phone);
                    formData.append('message', message);

                    // Show loading state
                    const submitButton = contactForm.querySelector('button[type="submit"]');
                    const originalButtonText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';
                    submitButton.disabled = true;

                    fetch('api/process_contact.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Message Sent!',
                                text: 'We will get back to you soon.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });
                            contactForm.reset();
                            contactForm.classList.remove('was-validated');
                        } else {
                            throw new Error(data.error || 'Error sending message');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: 'Error',
                            text: error.message || 'Error sending message. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    })
                    .finally(() => {
                        // Reset button state
                        submitButton.innerHTML = originalButtonText;
                        submitButton.disabled = false;
                    });
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Swiper for each category
            document.querySelectorAll('.menu-swiper').forEach(function(swiperContainer) {
                new Swiper(swiperContainer, {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    navigation: {
                        nextEl: swiperContainer.querySelector('.swiper-button-next'),
                        prevEl: swiperContainer.querySelector('.swiper-button-prev'),
                    },
                    pagination: {
                        el: swiperContainer.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        1024: {
                            slidesPerView: 3,
                        },
                    }
                });
            });
        });
    </script>
    <script src="js/main.js"></script>
</body>
</html>
