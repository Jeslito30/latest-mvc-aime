<?php
session_start(); // start session to access $_SESSION
require_once "config/db_connect.php"; // include DB connection for avatars
include "tour-data.php"; // include tour data

// Get search query from GET or POST
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
$searchResults = [];

// Perform search if query exists
if (!empty($searchQuery)) {
    $query = strtolower($searchQuery);
    foreach ($tours as $id => $tour) {
        // Search in tour name, description, attractions, activities, services
        $searchableFields = [
            $tour['name'],
            $tour['description'],
            implode(' ', $tour['attractions'] ?? []),
            implode(' ', $tour['activities'] ?? []),
            implode(' ', $tour['services'] ?? [])
        ];
        $searchableText = strtolower(implode(' ', $searchableFields));
        
        if (strpos($searchableText, $query) !== false) {
            $searchResults[$id] = $tour;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attractions & Tours </title>
    <link rel="stylesheet" href="css/tour.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        // Optional: log error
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
            <a href="my-profile.php?return=tours.php">My Profile</a>
            <a href="my-bookings.php?return=tours.php">My Bookings</a>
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

    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="search-container">
            <h1>Explore Attractions & Tours</h1>
            <p class="search-subtitle">Discover amazing destinations and experiences</p>
            <form method="GET" action="tours.php" class="search-form">
                <div class="search-bar-enhanced">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="q" placeholder="Search by destination, activity, or attraction..." value="<?php echo htmlspecialchars($searchQuery); ?>" class="search-input">
                    </div>
                    <button type="submit" class="search-btn-enhanced">Search</button>
                </div>
            </form>
        </div>
    </section>

    <main class="content-wrapper">
        <section class="category-icons">
            <div class="icon-list">
                <a href="tours-details.php?category=Attractions" class="icon-item"><i class="fas fa-ticket-alt"></i> Attractions</a>
                <a href="tours-details.php?category=Day%20Tours" class="icon-item"><i class="fas fa-bus"></i> Day Tours</a>
                <a href="tours-details.php?category=Wi-Fi%20%26%20SIM" class="icon-item"><i class="fas fa-wifi"></i> Wi-Fi & SIM cards</a>
                <a href="tours-details.php?category=Travel%20Services" class="icon-item"><i class="fas fa-map-marked-alt"></i> Travel Services</a>
                <a href="tours-details.php?category=Experiences" class="icon-item"><i class="fas fa-user-friends"></i> Experiences</a>
            </div>
        </section>

        <section class="new-user-banner">
            <div class="banner-content">
                <p class="new-tag">New user exclusive</p>
                <p class="discount">5% off</p>
                <p class="info">New user</p>
            </div>
            <button class="claim-btn" id="claim-button">Claim</button>
        </section>

        <section class="featured-carousel">
            <h2 class="hidden">Featured Attractions</h2>
            <div class="carousel-track">
                <div class="carousel-item">
                    <img src="https://images.esquiremag.ph/esquiremagph/images/2019/10/02/Glory-Days-of-Star-City-MAINIMAGE.jpg" alt="Star City" class="carousel-img">
                    <p class="item-title">Star City</p>
                </div>
                <div class="carousel-item">
                    <img src="https://cdn.i-scmp.com/sites/default/files/d8/images/canvas/2024/06/02/e37f8960-69c4-4b37-8fbf-4f77ca747d33_3081bee3.jpg" alt="Ngong Ping" class="carousel-img">
                    <p class="item-title">Ngong Ping 360</p>
                    <div class="promo">8%off</div>
                </div>
                <div class="carousel-item">
                    <img src="https://singaporefoodie.sgp1.digitaloceanspaces.com/2020/11/75566973_3503186553054671_2961744538775739447_n.jpg" alt="Christmas Wonderland" class="carousel-img">
                    <p class="item-title">Christmas Wonderland</p>
                </div>
                </div>
        </section>

        <section class="popular-attractions">
            <h2><?php echo !empty($searchQuery) ? 'Search Results for "' . htmlspecialchars($searchQuery) . '"' : 'Popular Attractions'; ?></h2>
            
            <?php if(!empty($searchQuery) && empty($searchResults)): ?>
                <div style="text-align: center; padding: 40px 20px; color: #666;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 20px; display: block;"></i>
                    <p style="font-size: 1.1rem; margin: 10px 0;">No results found for "<?php echo htmlspecialchars($searchQuery); ?>"</p>
                    <p style="color: #999;">Try a different search term or browse our popular attractions below.</p>
                    <a href="tours.php" style="color: #1890ff; text-decoration: none; margin-top: 20px; display: inline-block;">← Back to All Tours</a>
                </div>
            <?php endif; ?>
            
            <div class="attraction-cards">
                <?php 
                // Display search results if available, otherwise show popular attractions
                $toursToDisplay = !empty($searchResults) ? $searchResults : $tours;
                // Exclude specific locations from the Popular Attractions list when NOT searching
                if (empty($searchQuery)) {
                    $exclude = ['shaoguan', 'chaozhou', 'xinxing'];
                    foreach ($exclude as $ex) {
                        if (isset($toursToDisplay[$ex])) {
                            unset($toursToDisplay[$ex]);
                        }
                    }
                }
                $place = 1;
                foreach ($toursToDisplay as $id => $tour): 
                ?>
                    <a href="t_details.php?id=<?php echo htmlspecialchars($id); ?>" class="card" style="text-decoration: none; color: inherit;">
                        <?php if(empty($searchQuery) && $place <= 10): ?>
                            <span class="top-tag">TOP <?php echo $place; ?></span>
                        <?php endif; ?>
                        <img src="<?php echo htmlspecialchars($tour['image']); ?>" alt="<?php echo htmlspecialchars($tour['name']); ?>" class="card-img">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($tour['name']); ?></h3>
                            <div class="rating">
                                <span class="score"><?php echo number_format($tour['rating'], 1); ?></span>
                                <span>| <?php echo number_format($tour['reviews']); ?> reviews</span>
                            </div>
                            <div class="price-tag">from $<?php echo number_format($tour['price']); ?></div>
                        </div>
                    </a>
                <?php $place++; endforeach; ?>
            </div>
        </section>


        <?php if(empty($searchQuery)): ?>
        <section class="nearby-destinations">
            <h2>Nearby Destinations</h2>
            <div class="destination-grid">
                <?php // Nearby destinations use images from tour-data.php ?>
                <a href="t_details.php?id=huizhou" class="dest-card huizhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['huizhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['huizhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['huizhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="t_details.php?id=macau" class="dest-card macau" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['macau']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['macau']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['macau']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="t_details.php?id=huidong" class="dest-card huidong" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['huidong']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['huidong']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['huidong']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="t_details.php?id=guangzhou" class="dest-card guangzhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['guangzhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['guangzhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['guangzhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="t_details.php?id=qingyuan" class="dest-card qingyuan" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['qingyuan']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['qingyuan']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['qingyuan']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="t_details.php?id=shaoguan" class="dest-card shaoguan" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['shaoguan']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['shaoguan']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['shaoguan']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="t_details.php?id=chaozhou" class="dest-card chaozhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['chaozhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['chaozhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['chaozhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="t_details.php?id=xinxing" class="dest-card xinxing" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($tours['xinxing']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($tours['xinxing']['name']) ?></h3>
                        <p><?= htmlspecialchars($tours['xinxing']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                
            </div>
        </section>
        <?php endif; ?>

    </main>



    </main>

    <script src="script.js"></script>
    

    <!--footer-->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="banner.php"> <i class="fas fa-angle-right"></i> home</a>
            <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
            <a href="tour.php"> <i class="fas fa-angle-right"></i> tour</a>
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

</body>
</html>