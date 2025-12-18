<?php require_once '../app/views/inc/header.php'; ?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Unleash Your Wanderlust<br>Book Your Next Journey</h1>
        <div class="subtitle">Crafting Exceptional Journeys - Your Global Escape Planner</div>
        <div class="desc">Unleash Your Wanderlust - Seamless Travel, Extraordinary Adventures</div>
        <?php $discover_link = !empty($_SESSION['user_id']) ? 'tours' : 'users/login?return=tours'; ?>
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
    <a href="tours/details/paris">
        <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=600&q=80">
    </a>
    <div class="destination-info">
        <h3><a href="tours/details/paris">Paris, France</a></h3>
        <p>The city of love and lights</p>
        <div class="destination-meta">
            <span><i class="fas fa-star"></i> 4.8</span>
            <span>from $699</span>
        </div>
    </div>
</div>

<div class="destination-card">
    <a href="tours/details/santorini">
        <img src="https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    </a>
    <div class="destination-info">
        <h3><a href="tours/details/santorini">Santorini, Greece</a></h3>
        <p>Stunning views and sunsets</p>
        <div class="destination-meta">
            <span><i class="fas fa-star"></i> 4.9</span>
            <span>from $799</span>
        </div>
    </div>
</div>

<div class="destination-card">
    <a href="tours/details/tokyo">
        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=80">
    </a>
    <div class="destination-info">
        <h3><a href="tours/details/tokyo">Tokyo, Japan</a></h3>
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
                <a href="tours/details/maldives">
                    <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=900&q=80" alt="Maldives">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="tours/details/maldives">Maldives</a></h3>
                        <p>Paradise Found</p>
                        <div class="destination-price">From $1,299</div>
                        <a href="tours/details/maldives" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="tours/details/tuscany">
                    <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=80" alt="Italy">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="tours/details/tuscany">Tuscany, Italy</a></h3>
                        <p>Romance & History</p>
                        <div class="destination-price">From $899</div>
                        <a href="tours/details/tuscany" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="tours/details/swiss-alps">
                    <img src="https://s1.it.atcdn.net/wp-content/uploads/2015/11/shutterstock_279572969.jpg" alt="Switzerland">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="tours/details/swiss-alps">Swiss Alps</a></h3>
                        <p>Mountain Adventure</p>
                        <div class="destination-price">From $1,099</div>
                        <a href="tours/details/swiss-alps" class="explore-btn">Explore Now</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="featured-destination">
            <div class="destination-image">
                <a href="tours/details/phuket">
                    <img src="https://www.agoda.com/wp-content/uploads/2024/02/4-Big-Buddha-Phuket-Temples-in-Southern-Thailand.jpg" alt="Thailand">
                </a>
                <div class="destination-overlay">
                    <div class="destination-details">
                        <h3><a style="color:white; text-decoration:none" href="tours/details/phuket">Phuket, Thailand</a></h3>
                        <p>Tropical Paradise</p>
                        <div class="destination-price">From $799</div>
                        <a href="tours/details/phuket" class="explore-btn">Explore Now</a>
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

<?php require_once '../app/views/inc/footer.php'; ?>
