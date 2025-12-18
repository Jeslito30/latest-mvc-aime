<?php require_once '../app/views/inc/header.php'; ?>

<link rel="stylesheet" href="/css/tour.css">

    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="search-container">
            <h1>Explore Attractions & Tours</h1>
            <p class="search-subtitle">Discover amazing destinations and experiences</p>
            <form method="GET" action="/tours" class="search-form">
                <div class="search-bar-enhanced">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="q" placeholder="Search by destination, activity, or attraction..." value="<?php echo htmlspecialchars($data['searchQuery']); ?>" class="search-input">
                    </div>
                    <button type="submit" class="search-btn-enhanced">Search</button>
                </div>
            </form>
        </div>
    </section>

    <main class="content-wrapper">
        <section class="category-icons">
            <div class="icon-list">
                <a href="/tours/category/Attractions" class="icon-item"><i class="fas fa-ticket-alt"></i> Attractions</a>
                <a href="/tours/category/Day%20Tours" class="icon-item"><i class="fas fa-bus"></i> Day Tours</a>
                <a href="/tours/category/Wi-Fi%20%26%20SIM" class="icon-item"><i class="fas fa-wifi"></i> Wi-Fi & SIM cards</a>
                <a href="/tours/category/Travel%20Services" class="icon-item"><i class="fas fa-map-marked-alt"></i> Travel Services</a>
                <a href="/tours/category/Experiences" class="icon-item"><i class="fas fa-user-friends"></i> Experiences</a>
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
            <h2><?php echo !empty($data['searchQuery']) ? 'Search Results for "' . htmlspecialchars($data['searchQuery']) . '"' : 'Popular Attractions'; ?></h2>
            
            <?php if(!empty($data['searchQuery']) && empty($data['tours'])): ?>
                <div style="text-align: center; padding: 40px 20px; color: #666;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 20px; display: block;"></i>
                    <p style="font-size: 1.1rem; margin: 10px 0;">No results found for "<?php echo htmlspecialchars($data['searchQuery']); ?>"</p>
                    <p style="color: #999;">Try a different search term or browse our popular attractions below.</p>
                    <a href="/tours" style="color: #1890ff; text-decoration: none; margin-top: 20px; display: inline-block;">← Back to All Tours</a>
                </div>
            <?php endif; ?>
            
            <div class="attraction-cards">
                <?php 
                $toursToDisplay = $data['tours'];
                if (empty($data['searchQuery'])) {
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
                    <a href="/tours/details/<?php echo htmlspecialchars($id); ?>" class="card" style="text-decoration: none; color: inherit;">
                        <?php if(empty($data['searchQuery']) && $place <= 10): ?>
                            <span class="top-tag">TOP <?php echo $place; ?></span>
                        <?php endif; ?>
                        <img src="/<?php echo htmlspecialchars($tour['image']); ?>" alt="<?php echo htmlspecialchars($tour['name']); ?>" class="card-img">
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


        <?php if(empty($data['searchQuery'])): ?>
        <section class="nearby-destinations">
            <h2>Nearby Destinations</h2>
            <div class="destination-grid">
                <?php // Nearby destinations use images from tour-data.php ?>
                <a href="/tours/details/huizhou" class="dest-card huizhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['huizhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['huizhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['huizhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="/tours/details/macau" class="dest-card macau" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['macau']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['macau']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['macau']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="/tours/details/huidong" class="dest-card huidong" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['huidong']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['huidong']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['huidong']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="/tours/details/guangzhou" class="dest-card guangzhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['guangzhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['guangzhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['guangzhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="/tours/details/qingyuan" class="dest-card qingyuan" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['qingyuan']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['qingyuan']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['qingyuan']['distance'] ?? ''); ?></p>
                    </div>
                </a>

                <a href="/tours/details/shaoguan" class="dest-card shaoguan" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['shaoguan']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['shaoguan']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['shaoguan']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="/tours/details/chaozhou" class="dest-card chaozhou" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['chaozhou']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['chaozhou']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['chaozhou']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                <a href="/tours/details/xinxing" class="dest-card xinxing" style="text-decoration: none; color: inherit; display: block; background-image: url('<?= htmlspecialchars($data['tours']['xinxing']['image']) ?>'); background-size: cover; background-position: center;">
                    <div class="dest-info">
                        <h3><?= htmlspecialchars($data['tours']['xinxing']['name']) ?></h3>
                        <p><?= htmlspecialchars($data['tours']['xinxing']['distance'] ?? ''); ?></p>
                    </div>
                </a>
                
                
            </div>
        </section>
        <?php endif; ?>

    </main>

<?php require_once '../app/views/inc/footer.php'; ?>
