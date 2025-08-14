<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Tastelee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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

        .about-section {
            padding: 120px 0 80px;
            background-color: var(--light-bg);
        }

        .owner-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .owner-info {
            padding: 20px;
        }

        .social-links a {
            color: var(--text-color);
            margin-right: 15px;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--primary-color);
        }

        .owner-title {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .owner-name {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        .footer {
            background-color: var(--light-bg);
            padding: 3rem 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="photos/logo.png" alt="Tastelee Logo">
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
                        <a class="nav-link" href="order.php">Order Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="owner-images mb-4">
                        <img src="photos/owner.jpg" alt="Owner" class="owner-image mb-3">
                        <img src="photos/owner1.jpg" alt="Owner" class="owner-image">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="owner-info">
                        <h1 class="owner-name">Tetzlee Salondaguit</h1>
                        <p class="owner-title">Entrepreneur</p>
                        <p class="owner-title">Owner and CEO at Tastelee</p>
                        
                        <div class="social-links mb-4">
                            <a href="https://instagram.com/tastelee.ph" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.facebook.com/tastelee.ph" target="_blank"><i class="fab fa-facebook"></i></a>
                        </div>

                        <div class="owner-description">
                            <p>Welcome to Tastelee, where passion meets culinary excellence. As the founder and CEO, I've dedicated myself to creating a unique dining experience that combines authentic flavors with modern innovation.</p>
                            <p>With a strong background in entrepreneurship and a deep love for food, I've built Tastelee from the ground up to become a beloved destination for food enthusiasts. Our commitment to quality, service, and innovation has helped us grow a community of over 82 followers who share our passion for exceptional dining.</p>
                            <p>At Tastelee, we believe in creating memorable experiences through food. Every dish we serve is crafted with care, using the finest ingredients and traditional recipes passed down through generations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; 2024 Tastelee. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 