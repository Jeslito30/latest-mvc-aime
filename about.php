<?php
session_start();
require_once "config/db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Travelers</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/about.css">
        
</head>

<body>
<header class="header">
    <div class="top-nav">
        <div class="logo">
            <img src="https://img.icons8.com/ios-filled/50/FFD600/airplane-take-off.png" alt="Travelers Logo"> Traveler
        </div>

        <div class="nav-end">
            <nav class="main-links">
                <a href="banner.php">Home</a>
                <a href="tours.php">Tour</a>
                <a href="about.php">About Us</a>
            </nav>

            <div class="user-actions">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <?php
                    $avatar = "image/default-avatar.png";

                    if (!empty($_SESSION['user_id'])) {
                        $userId = $_SESSION['user_id'];
                        $firstname = $_SESSION['firstname'] ?? 'User';

                        try {
                            $stmt = $pdo->prepare("SELECT avatar FROM users WHERE user_id = ?");
                            $stmt->execute([$userId]);
                            $row = $stmt->fetch();

                            if ($row && !empty($row['avatar'])) {
                                $avatar = "uploads/avatars/" . $row['avatar'];
                            }
                        } catch (PDOException $e) {
                        }
                    }
                    ?>

                    <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'User'); ?></span>

                    <img id="avatarBtn" 
                         src="<?php echo htmlspecialchars($avatar); ?>" 
                         class="user-avatar" 
                         onclick="toggleDropdown()">

                    <div id="dropdownMenu" class="user-dropdown">
                        <a href="my-profile.php?return=about.php">My Profile</a>
                        <a href="my-bookings.php?return=about.php">My Bookings</a>
                        <a href="logout.php" style="color:red;">Log Out</a>
                    </div>

                <?php else: ?>

                   
                    <a href="login.php">Sign In</a>
                    <span class="separator">/</span>
                    <a style="margin-left: 10px;" href="register.php">Register</a>

                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<section class="about-hero">
    <div class="hero-overlay"></div>
    <h1>About Travelers</h1>
    <p>Your trusted partner in creating unforgettable travel experiences around the world</p>
</section>

<div class="about-content">
    <!-- Our Story Section -->
    <section class="about-section">
        <h2><i class="fas fa-book"></i> Our Story</h2>
        <p>
            Travelers was founded with a simple yet powerful vision: to make travel accessible, affordable, and unforgettable for everyone. 
            What started as a small team of passionate travel enthusiasts has grown into a leading travel platform, serving thousands of 
            adventurers and explorers worldwide.
        </p>
        <p>
            We believe that travel is more than just visiting new places—it's about connecting with cultures, meeting new people, and 
            creating memories that last a lifetime. Our platform is designed to help you discover hidden gems, plan perfect itineraries, 
            and book experiences with confidence.
        </p>
    </section>

    <!-- Mission & Vision Section -->
    <section class="about-section">
        <h2><i class="fas fa-target"></i> Mission & Vision</h2>
        <div class="mission-vision-grid">
            <div class="mission-card">
                <h3>Our Mission</h3>
                <p>
                    To revolutionize the travel industry by providing seamless, personalized, and affordable travel solutions that empower 
                    travelers to explore the world with confidence and convenience.
                </p>
            </div>
            <div class="vision-card">
                <h3>Our Vision</h3>
                <p>
                    To become the world's most trusted and innovative travel platform, where every traveler can discover, plan, and book 
                    their perfect journey regardless of their budget or travel style.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="about-section">
        <h2><i class="fas fa-heart"></i> Our Core Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-handshake"></i>
                <h4>Trust & Integrity</h4>
                <p>We prioritize transparency and honesty in every interaction with our customers and partners.</p>
            </div>
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-lightbulb"></i>
                <h4>Innovation</h4>
                <p>We continuously evolve and improve our services to meet the changing needs of modern travelers.</p>
            </div>
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-users"></i>
                <h4>Customer First</h4>
                <p>Our customers are at the heart of everything we do. Your satisfaction is our success.</p>
            </div>
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-globe"></i>
                <h4>Global Perspective</h4>
                <p>We celebrate diversity and work to connect people across borders and cultures.</p>
            </div>
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-leaf"></i>
                <h4>Sustainability</h4>
                <p>We are committed to promoting responsible travel that protects our planet for future generations.</p>
            </div>
            <div class="value-card">
                <i style="color: #FFD600;" class="fas fa-rocket"></i>
                <h4>Excellence</h4>
                <p>We strive for excellence in every detail of our service, from booking to travel support.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
   <section id="features" class="features-section">
    <h2>Why Choose Us</h2>
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-shield-alt"></i>
            <h3>Safe Travel</h3>
            <p>Your safety is our top priority with trusted partners and 24/7 support</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-tag"></i>
            <h3>Best Deals</h3>
            <p>Get the best prices and exclusive offers on your dream destinations</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-map-marked-alt"></i>
            <h3>Expert Guidance</h3>
            <p>Local experts and professional guides for authentic experiences</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-clock"></i>
            <h3>Fast Booking</h3>
            <p>Quick and easy booking process with instant confirmation</p>
        </div>
    </div>
</section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>50K+</h3>
                <p>Happy Travelers</p>
            </div>
            <div class="stat-item">
                <h3>150+</h3>
                <p>Destinations</p>
            </div>
            <div class="stat-item">
                <h3>10K+</h3>
                <p>Experiences</p>
            </div>
            <div class="stat-item">
                <h3>98%</h3>
                <p>Satisfaction Rate</p>
            </div>
        </div>
    </section>


    <!-- Contact Section -->
    <section class="about-section">
        <h2><i class="fas fa-envelope"></i> Get In Touch</h2>
        <p>Have questions or feedback? We'd love to hear from you!</p>
        <p>
            <strong>Email:</strong> <a href="mailto:info@travelers.com" style="color: #667eea; text-decoration: none;">info@travelers.com</a><br>
            <strong>Phone:</strong> +63 9652292402<br>
            <strong>Address:</strong> Philippines, Luzon - 4000
        </p>
    </section>
</div>

<!-- Footer -->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="banner.php"> <i class="fas fa-angle-right"></i> home</a>
            <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
            <a href="tours.php"> <i class="fas fa-angle-right"></i> tour</a>
        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href="#"> <i class="fas fa-angle-right"></i> ask questions</a>
            <a href="#"> <i class="fas fa-angle-right"></i> about us</a>
            <a href="#"> <i class="fas fa-angle-right"></i> privacy policy</a>
            <a href="#"> <i class="fas fa-angle-right"></i> terms of use</a>
        </div>

        <div class="box">
            <h3>contact info</h3>
            <a href="#"> <i class="fas fa-phone"></i> +63 9652292402 </a>
            <a href="#"> <i class="fas fa-phone"></i> +111-222-3333 </a>
            <a href="#"> <i class="fas fa-envelope"></i> reyanolivar@gmail.com </a>
            <a href="#"> <i class="fas fa-map"></i> Philippines, Luzon - 4000 </a>
        </div>
        <div class="box">
            <h3>follow us</h3>
            <a href="#"> <i class="fab fa-facebook-f"></i> facebook </a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
            <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
        </div>
    </div>

    <div class="credit"> created by <span>Reyan Olivar</span> | all rights reserved! </div>
</section>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<script src="script.js"></script>

</body>
</html>
