<?php
session_start();
require_once "config/db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travelers</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
            // Avatar (default if none)
            $avatar = "image/default-avatar.png"; // default avatar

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

        <!-- Avatar Button -->
        <img id="avatarBtn" 
             src="<?php echo htmlspecialchars($avatar); ?>" 
             class="user-avatar" 
             onclick="toggleDropdown()">

        <!-- Dropdown -->
        <div id="dropdownMenu" class="user-dropdown">
            <a href="my-profile.php?return=banner.php">My Profile</a>
            <a href="my-bookings.php?return=banner.php">My Bookings</a>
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

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Unleash Your Wanderlust<br>Book Your Next Journey</h1>
        <div class="subtitle">Crafting Exceptional Journeys - Your Global Escape Planner</div>
        <div class="desc">Unleash Your Wanderlust - Seamless Travel, Extraordinary Adventures</div>
        <?php $discover_link = !empty($_SESSION['user_id']) ? 'tours.php' : 'login.php?return=tours.php'; ?>
        <button class="discover-btn"><a href="<?php echo htmlspecialchars($discover_link); ?>">Discover the World</a></button>
    </div>

    <aside class="sidebar">
        <div class="sidebar-img">
            <img src="image/dahican-02.jpg" alt="Dahican">
        </div>
        <div class="sidebar-img">
            <img src="image/Pujada.jpg" alt="Pujada">
        </div>
        <div class="sidebar-img">
            <img src="image/sleeping dinasours.jpg" alt="sleeping dinasours">
        </div>
    </aside>
</section>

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

<section id="popular" class="destinations-section">
    <h2>Popular Destinations</h2>
    <div class="destination-grid">
        <div class="destination-card">
    <a href="t_details.php?id=paris">
        <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=600&q=80">
    </a>
    <div class="destination-info">
        <h3><a href="t_details.php?id=paris">Paris, France</a></h3>
        <p>The city of love and lights</p>
        <div class="destination-meta">
            <span><i class="fas fa-star"></i> 4.8</span>
            <span>from $699</span>
        </div>
    </div>
</div>

<div class="destination-card">
    <a href="t_details.php?id=santorini">
        <img src="https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    </a>
    <div class="destination-info">
        <h3><a href="t_details.php?id=santorini">Santorini, Greece</a></h3>
        <p>Stunning views and sunsets</p>
        <div class="destination-meta">
            <span><i class="fas fa-star"></i> 4.9</span>
            <span>from $799</span>
        </div>
    </div>
</div>

<div class="destination-card">
    <a href="t_details.php?id=tokyo">
        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=80">
    </a>
    <div class="destination-info">
        <h3><a href="t_details.php?id=tokyo">Tokyo, Japan</a></h3>
        <p>Modern meets traditional</p>
        <div class="destination-meta">
            <span><i class="fas fa-star"></i> 4.7</span>
            <span>from $899</span>
        </div>
    </div>
</div>

    </div>
</section>

<section id="featured-destinations" class="featured-destinations-section">
    <h2>Explore Dream Destinations</h2>
    <div class="featured-destinations-grid">

        <article class="featured-destination">
            <div class="destination-image">
                <a href="t_details.php?id=maldives">
                    <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=900&q=80" alt="Maldives">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="t_details.php?id=maldives">Maldives</a></h3>
                        <p>Paradise Found</p>
                        <div class="destination-price">From $1,299</div>
                        <a href="t_details.php?id=maldives" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="t_details.php?id=tuscany">
                    <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=80" alt="Italy">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="t_details.php?id=tuscany">Tuscany, Italy</a></h3>
                        <p>Romance & History</p>
                        <div class="destination-price">From $899</div>
                        <a href="t_details.php?id=tuscany" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="t_details.php?id=swiss-alps">
                    <img src="https://s1.it.atcdn.net/wp-content/uploads/2015/11/shutterstock_279572969.jpg" alt="Switzerland">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="t_details.php?id=swiss-alps">Swiss Alps</a></h3>
                        <p>Mountain Adventure</p>
                        <div class="destination-price">From $1,099</div>
                        <a href="t_details.php?id=swiss-alps" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="t_details.php?id=phuket">
                    <img src="https://www.agoda.com/wp-content/uploads/2024/02/4-Big-Buddha-Phuket-Temples-in-Southern-Thailand.jpg" alt="Thailand">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="t_details.php?id=phuket">Phuket, Thailand</a></h3>
                        <p>Tropical Paradise</p>
                        <div class="destination-price">From $799</div>
                        <a href="t_details.php?id=phuket" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

    </div>
</section>


<section class="testimonials-section">
    <h2>What Our Travelers Say</h2>
    <div class="testimonials-grid">
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson">
            <p>"Amazing experience! The trip was perfectly organized and the destinations were breathtaking."</p>
            <h4>Sarah Johnson</h4>
            <span>Paris Tour</span>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Mike Williams">
            <p>"Professional service and great value for money. Will definitely book again!"</p>
            <h4>Mike Williams</h4>
            <span>Japan Adventure</span>
        </div>
    </div>
</section>


 <!--footer-->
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


<script src="script.js"></script>

</body>
</html>
