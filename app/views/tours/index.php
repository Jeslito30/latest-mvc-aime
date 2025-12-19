<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attractions & Tours</title>
    <link rel="stylesheet" href="/css/tour.css">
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
                <a href="/">Home</a>
                <a href="/tours">Tour</a>
                <a href="/about">About Us</a>
            </nav>
            <div class="user-actions">
                <a href="/login">Sign In</a>
                <span class="separator">/</span>
                <a style="margin-left: 10px;" href="/register">Register</a>
            </div>
        </div>
    </div>
</header>

    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="search-container">
            <h1>Explore Attractions & Tours</h1>
            <p class="search-subtitle">Discover amazing destinations and experiences</p>
            <form method="GET" action="/tours" class="search-form">
                <div class="search-bar-enhanced">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="q" placeholder="Search by destination, activity, or attraction..." class="search-input">
                    </div>
                    <button type="submit" class="search-btn-enhanced">Search</button>
                </div>
            </form>
        </div>
    </section>

    <main class="content-wrapper">
        <section class="popular-attractions">
            <h2>Popular Attractions</h2>
            
            <div class="attraction-cards">
                <?php foreach ($data['items'] as $item): ?>
                    <a href="/tours/detail/<?php echo htmlspecialchars($item->slug); ?>" class="card" style="text-decoration: none; color: inherit;">
                        <img src="/<?php echo htmlspecialchars($item->image); ?>" alt="<?php echo htmlspecialchars($item->name); ?>" class="card-img">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($item->name); ?></h3>
                            <div class="rating">
                                <span class="score"><?php echo number_format($item->rating, 1); ?></span>
                                <span>| <?php echo number_format($item->reviews); ?> reviews</span>
                            </div>
                            <div class="price-tag">from $<?php echo number_format($item->price); ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!--footer-->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="/"> <i class="fas fa-angle-right"></i> home</a>
            <a href="/about"> <i class="fas fa-angle-right"></i> about</a>
            <a href="/tours"> <i class="fas fa-angle-right"></i> tour</a>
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
