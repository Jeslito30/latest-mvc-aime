<?php
session_start();
require_once __DIR__ . '/config/db_connect.php';
// capture category from querystring and sanitize
$category = isset($_GET['category']) ? trim($_GET['category']) : null;

// tabs map: display label => query value
$tabs = [
    'All' => '',
    'Attractions' => 'Attractions',
    'Day tours' => 'Day Tours',
    'Travel photography' => 'Travel photography',
    'Wi-Fi & SIM cards' => 'Wi-Fi & SIM',
    'Experiences' => 'Experiences',
    'Travel services' => 'Travel Services',
];
// include tour-data and prepare simplified places arrays for JS append
require_once __DIR__ . '/tour-data.php';

$places = [];
foreach ($tours as $key => $t) {
    $places[] = [
        'id' => $key,
        'title' => isset($t['name']) ? $t['name'] : $key,
        'rating' => isset($t['rating']) ? (string)$t['rating'] : '4.5',
        'reviews' => isset($t['reviews']) ? number_format($t['reviews']) : '0',
        'price' => isset($t['price']) ? 'PHP ' . $t['price'] : 'PHP 0',
        'image' => isset($t['image']) ? $t['image'] : 'image/placeholder.jpg'
    ];
}

$half = (int) ceil(count($places) / 2);
$attractions_js = array_slice($places, 0, $half);
$daytours_js = array_slice($places, $half);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attractions & Tours - details</title>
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
                <a style="color: black;" href="banner.php">Home</a>
                <a style="color: black;" href="tours.php">Tour</a>
                <a style="color: black;" href="about.php">About Us</a>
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

        <span style="color: black;" class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'User'); ?></span>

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

        <a style="color: black;" href="#">Customer Support</a>
        <a style="color: black;" href="login.php">Sign In</a>
        <span style="color: black;" class="separator">/</span>
        <a style="margin-left: 10px; color: black;" href="register.php">Register</a>

    <?php endif; ?>
</div>


        </div>
    </div>
</header>

    <section class="search-hero">
        <div class="search-container-inner">
            <div class="breadcrumb">
                <?php if ($category): ?>
                    Home &gt; <?= htmlspecialchars($category) ?> &gt; Search results
                <?php else: ?>
                    Home &gt; Huizhou local experience &gt; Search results
                <?php endif; ?>
            </div>

            <div style="width: 700px; margin: 0 auto;" class="search-bar-inner">
                <!-- Live search: removed separate destination field per request -->
                <div class="search-input-group keywords">
                    <label>Search</label>
                    <input id="searchInput" type="text" placeholder="Type to search attractions and tours...">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category ?? '') ?>">
                </div>
                <button class="search-btn"><i class="fas fa-search"></i></button>
            </div>
        </div>
    </section>

    <section class="category-tabs">
        <div class="tabs-wrapper" id="categoryTabs">
            <!-- Tabs will be rendered by JS -->
        </div>
    </section>

    <main class="content-layout">

        <aside class="sidebar">
            
            <div class="new-user-banner-small">
                <div class="banner-content">
                    <span class="discount-tag">5% off</span>
                    <span style="margin-left:5px;">For new User </span>
                </div>
                <button class="claim-btn-small">Claim</button>
            </div>

            <div class="filter-group">
                <h3>Attractions</h3>
                <div class="checkbox-list">
                    <label><input type="checkbox"> Huizhou West Lake</label>
                    <label><input type="checkbox"> Shenzhen Bay Park</label>
                    <label><input type="checkbox"> Dameisha Coastal Park</label>
                    <label><input type="checkbox"> Yangmeikeng</label>
                    <label><input type="checkbox"> Aotou Hot Spring Life</label>
                    <label><input type="checkbox"> Bay Glory Ferry Wheel</label>
                    <label><input type="checkbox"> Aiyudacha Beach</label>
                    <label><input type="checkbox"> Dapeng Ancient City</label>
                </div>
                <a href="#" class="more-link">More</a>
            </div>
            
            <div class="filter-group">
                <h3>Activity Location</h3>
                <div class="checkbox-list">
                    <label><input type="checkbox"> Huizhou</label>
                    <label><input type="checkbox"> Huidong</label>
                    <label><input type="checkbox"> Boluo</label>
                    <label><input type="checkbox"> Longmen</label>
                    <label><input type="checkbox"> Guangzhou</label>
                    <label><input type="checkbox"> Shenzhen</label>
                    <label><input type="checkbox"> Foshan</label>
                    <label><input type="checkbox"> Dongguan</label>
                </div>
                <a href="#" class="more-link">More</a>
            </div>

            <div class="filter-group">
                <h3>Departure Date</h3>
                <div class="radio-list">
                    <label><input type="radio" name="date" checked> Today</label>
                    <label><input type="radio" name="date"> Tomorrow</label>
                    <label><input type="radio" name="date"> Day after tomorrow</label>
                </div>
                <div class="date-picker-box">
                    <select><option>Select date</option></select>
                    <i class="fas fa-angle-down"></i>
                </div>
            </div>

        </aside>

        <section class="results-content" id="resultsContent">
            <!-- Content will be rendered by JS -->
        </section>
    </main>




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

    <script>
    const tabs = {
        'All': '',
        'Attractions': 'Attractions',
        'Day tours': 'Day Tours',
        'Travel photography': 'Travel photography',
        'Wi-Fi & SIM cards': 'Wi-Fi & SIM',
        'Experiences': 'Experiences',
        'Travel services': 'Travel Services',
    };

    // Category content data
    const categoryContent = {
        'Attractions': {
            heading: 'Popular Attractions',
            description: 'Explore top-rated attractions and landmarks',
            items: [
                {title: 'Hong Kong Disneyland', rating: '4.7', reviews: '79,128', price: 'PHP 2,500', image: 'image/hong-kong-disneyland.jpg'},
                {title: 'Ocean Park Hong Kong', rating: '4.6', reviews: '45,632', price: 'PHP 1,800', image: 'image/ocean-park-hk.jpg'},
                {title: 'Victoria Peak Tram', rating: '4.6', reviews: '7,903', price: 'PHP 350', image: 'image/victoria-peak-tram.jpg'},
            ]
        },
        'Day Tours': {
            heading: 'Day Tours & Experiences',
            description: 'Guided day tours with experienced guides',
            items: [
                {title: 'Top-Rated Hong Kong Tour: Priority Peak Tram, Dim Sum Tasting, Harbour Cruise & Cultural Sights (PM departure)', rating: '4.6', reviews: '11', price: 'PHP 3,200', image: 'https://res.klook.com/images/fl_lossy.progressive,q_65/c_fill,w_1280,h_852/w_79,x_14,y_14,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/z107yjhni8kkj7hmv20q/DeluxeHongKongDayTour:PriorityPeakTram,CityWalkDimSum.jpg'},
                {title: 'Central + Hong Kong Tramways (Ding Ding) + Victoria Harbour + The Star Ferry 1-day tour|Try the popular egg tarts', rating: '4.5', reviews: '15', price: 'PHP 823.51', image: 'https://res.klook.com/images/fl_lossy.progressive,q_65/c_fill,w_1000,h_667/w_80,x_15,y_15,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/jo8nmnacmw7ke9x7uxuf/HongKongCityTour-LandmarksVisit-KlookPhilippines.jpg'},
                {title: 'Star Ferry & Temple Tour', rating: '4.6', reviews: '2,156', price: 'PHP 1,900', image: 'https://mywowo.net/media/images/cache/hong_kong_star_ferry_01_presentazione_jpg_1200_630_cover_85.jpg'},
                {title: 'Lantau Island Tour: Ngong Ping 360, Tian Tan Buddha, Tai O Village & Dolphin Encounter', rating: '4.5', reviews: '23', price: 'PHP 3,151.51', image: 'https://emmajaneexplores.com/wp-content/uploads/2021/01/Blue-Tile-Pattern-Birthday-Gift-Tag-26.png'},
            ]
        },
        'Wi-Fi & SIM': {
            heading: 'Connectivity Services',
            description: 'Get instant access to Wi-Fi and mobile data',
            items: [
                {title: 'Unlimited Wi-Fi Pass - 7 days', rating: '4.5', reviews: '1,234', price: 'PHP 450', image: 'image/wifi-pass.jpg'},
                {title: '4G SIM Card - Unlimited Data', rating: '4.6', reviews: '2,567', price: 'PHP 599', image: 'image/sim-card.jpg'},
                {title: 'Portable WiFi Rental - Daily', rating: '4.4', reviews: '891', price: 'PHP 250', image: 'image/portable-wifi.jpg'},
            ]
        },
        'Travel Services': {
            heading: 'Travel & Transportation Services',
            description: 'Book transportation and travel assistance',
            items: [
                {title: 'Airport Pickup Service', rating: '4.8', reviews: '6,234', price: 'PHP 1,200', image: 'image/airport-pickup.jpg'},
                {title: 'Private Car Rental - Full Day', rating: '4.7', reviews: '4,567', price: 'PHP 4,500', image: 'image/car-rental.jpg'},
                {title: 'Travel Insurance Plan', rating: '4.6', reviews: '3,123', price: 'PHP 800', image: 'image/insurance-plan.jpg'},
            ]
        },
        'Experiences': {
            heading: 'Unique Local Experiences',
            description: 'Immerse yourself in local culture and traditions',
            items: [
                {title: 'Traditional Tea Ceremony', rating: '4.9', reviews: '2,345', price: 'PHP 680', image: 'image/tea-ceremony.jpg'},
                {title: 'Cooking Class with Local Chef', rating: '4.8', reviews: '1,876', price: 'PHP 1,500', image: 'image/cooking-class.jpg'},
                {title: 'Street Art Walking Tour', rating: '4.7', reviews: '1,432', price: 'PHP 520', image: 'image/street-art-tour.jpg'},
            ]
        },
        'Travel photography': {
            heading: 'Travel Photography Services',
            description: 'Professional photography during your travels',
            items: [
                {title: 'Professional Photoshoot - 2 hours', rating: '4.8', reviews: '945', price: 'PHP 2,200', image: 'image/photoshoot.jpg'},
                {title: 'Drone Photography Package', rating: '4.7', reviews: '567', price: 'PHP 3,500', image: 'image/drone-photo.jpg'},
                {title: 'Travel Photo Workshop', rating: '4.6', reviews: '234', price: 'PHP 1,800', image: 'image/photo-workshop.jpg'},
            ]
        },
    };

        // Append server-side tour-data items (from PHP) to the existing JS category lists
        (function appendPhpTours() {
            const phpAttractions = <?= json_encode($attractions_js ?? [], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
            const phpDayTours = <?= json_encode($daytours_js ?? [], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;

            if (!categoryContent['Attractions']) categoryContent['Attractions'] = { items: [] };
            if (!categoryContent['Day Tours']) categoryContent['Day Tours'] = { items: [] };

            try {
                phpAttractions.forEach(item => categoryContent['Attractions'].items.push(item));
                phpDayTours.forEach(item => categoryContent['Day Tours'].items.push(item));
            } catch (e) {
                console.error('Error appending PHP tour-data:', e);
            }
        })();

    // Get initial category from PHP
    const initialCategory = <?= json_encode($category) ?>;

    // Live search: aggregate all items and filter while typing
    function getAllItems() {
        let all = [];
        Object.keys(categoryContent).forEach(key => {
            const c = categoryContent[key];
            if (c && Array.isArray(c.items)) {
                // keep category reference for potential future use
                c.items.forEach(it => all.push(Object.assign({ _category: key }, it)));
            }
        });
        return all;
    }

    function performSearch(query) {
        const q = String(query || '').trim().toLowerCase();
        const contentDiv = document.getElementById('resultsContent');
        let html = '';

        if (!q) {
            // restore normal view for the current/initial category
            renderTabs(initialCategory);
            renderContent(initialCategory);
            return;
        }

        // Ensure All tab is active
        renderTabs('');

        const allItems = getAllItems();
        const results = allItems.filter(i => (i.title || '').toLowerCase().includes(q));

        html += `<h2 class="results-heading">Search results for "${escapeHtml(query)}"</h2>`;
        html += `<p class="category-description">Showing matches across all categories</p>`;
        html += `<p class="activity-count"><strong>${results.length}</strong> activities found</p>`;
        html += `<div class="sort-tabs">
            <a href="#" class="sort-tab active">Recommended</a>
            <a href="#" class="sort-tab">Top-rated</a>
            <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
        </div>`;

        if (results.length > 0) {
            results.forEach(item => {
                const titleParam = encodeURIComponent(item.title);
                const detailUrl = item.id ? `t_details.php?id=${encodeURIComponent(item.id)}&category=` : `t_details.php?title=${titleParam}&category=`;
                html += `<div class="result-card">
                    <a href="${detailUrl}">
                        <img src="${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                    </a>
                    <div class="result-info">
                        <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                        <div class="rating">
                            <span class="score">${escapeHtml(item.rating)}</span>
                            <span>| ${escapeHtml(item.reviews)} reviews</span>
                        </div>
                        <p class="location-details">Category: ${escapeHtml(item._category || '')}</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">${escapeHtml(item.price)}</span>
                    </div>
                </div>`;
            });
        } else {
            html += `<div class="result-card">
                <img src="image/placeholder.jpg" alt="No results" class="result-img">
                <div class="result-info">
                    <h3>No matches found</h3>
                    <p class="location-details">Try a different keyword or clear the search box to view all items.</p>
                </div>
            </div>`;
        }

        contentDiv.innerHTML = html;
    }

    // Attach input listener after DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        const si = document.getElementById('searchInput');
        if (si) {
            si.addEventListener('input', function(e) {
                performSearch(e.target.value);
            });
        }
    });

    // Render tabs
    function renderTabs(selectedCategory) {
        const tabsWrapper = document.getElementById('categoryTabs');
        tabsWrapper.innerHTML = '';
        Object.entries(tabs).forEach(([label, value]) => {
            const isActive = (value === '' && !selectedCategory) || (selectedCategory && selectedCategory.toLowerCase() === value.toLowerCase());
            const tab = document.createElement('a');
            tab.className = 'tab' + (isActive ? ' active' : '');
            tab.textContent = label;
            tab.href = '#';
            tab.onclick = (e) => {
                e.preventDefault();
                renderTabs(value);
                renderContent(value);
            };
            tabsWrapper.appendChild(tab);
        });
    }

    // Render content area
    function renderContent(category) {
        const contentDiv = document.getElementById('resultsContent');
        let html = '';

        // If category is falsy (empty string or null) treat as "All" and aggregate items
        if (!category) {
            // Gather all items from every category
            let allItems = [];
            Object.keys(categoryContent).forEach(key => {
                const c = categoryContent[key];
                if (c && Array.isArray(c.items)) {
                    allItems = allItems.concat(c.items);
                }
            });

            html += `<h2 class="results-heading">All Activities</h2>`;
            html += `<p class="category-description">Browse all available attractions and tours</p>`;
            html += `<p class="activity-count"><strong>${allItems.length}</strong> activities found</p>`;
            html += `<div class="sort-tabs">
                <a href="#" class="sort-tab active">Recommended</a>
                <a href="#" class="sort-tab">Top-rated</a>
                <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
            </div>`;

            if (allItems.length > 0) {
                allItems.forEach(item => {
                    const titleParam = encodeURIComponent(item.title);
                    const catParam = '';
                    const detailUrl = item.id ? `t_details.php?id=${encodeURIComponent(item.id)}&category=${catParam}` : `t_details.php?title=${titleParam}&category=${catParam}`;
                    html += `<div class="result-card">
                        <a href="${detailUrl}">
                            <img src="${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                        </a>
                        <div class="result-info">
                            <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                            <div class="rating">
                                <span class="score">${escapeHtml(item.rating)}</span>
                                <span>| ${escapeHtml(item.reviews)} reviews</span>
                            </div>
                            <p class="location-details">Premium experience | Instant booking available</p>
                        </div>
                        <div class="result-price-box">
                            <span class="price-label">${escapeHtml(item.price)}</span>
                        </div>
                    </div>`;
                });
            } else {
                html += `<div class="result-card">
                    <img src="image/placeholder.jpg" alt="Sample" class="result-img">
                    <div class="result-info">
                        <h3>Sample Experience</h3>
                        <div class="rating">
                            <span class="score">4.5</span>
                            <span>| 1,234 reviews</span>
                        </div>
                        <p class="location-details">Explore more options available</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">PHP 1,000</span>
                    </div>
                </div>`;
            }

            contentDiv.innerHTML = html;
            return;
        }

        // Specific category rendering (unchanged behavior)
        let content = categoryContent[category] || null;
        let items = content ? content.items : [];

        if (category && content) {
            html += `<h2 class="results-heading">${escapeHtml(content.heading)}</h2>`;
            html += `<p class="category-description">${escapeHtml(content.description)}</p>`;
        } else if (category) {
            html += `<h2 class="results-heading">Showing: ${escapeHtml(category)}</h2>`;
        }

        html += `<p class="activity-count"><strong>${items.length > 0 ? items.length : '168,655'}</strong> activities found</p>`;
        html += `<div class="sort-tabs">
            <a href="#" class="sort-tab active">Recommended</a>
            <a href="#" class="sort-tab">Top-rated</a>
            <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
        </div>`;

        if (items.length > 0) {
            items.forEach(item => {
                const titleParam = encodeURIComponent(item.title);
                const catParam = encodeURIComponent(category || '');
                const detailUrl = item.id ? `t_details.php?id=${encodeURIComponent(item.id)}&category=${catParam}` : `t_details.php?title=${titleParam}&category=${catParam}`;
                html += `<div class="result-card">
                    <a href="${detailUrl}">
                        <img src="${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                    </a>
                    <div class="result-info">
                        <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                        <div class="rating">
                            <span class="score">${escapeHtml(item.rating)}</span>
                            <span>| ${escapeHtml(item.reviews)} reviews</span>
                        </div>
                        <p class="location-details">Premium experience | Instant booking available</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">${escapeHtml(item.price)}</span>
                    </div>
                </div>`;
            });
        } else {
            html += `<div class="result-card">
                <img src="image/placeholder.jpg" alt="Sample" class="result-img">
                <div class="result-info">
                    <h3>Sample Experience</h3>
                    <div class="rating">
                        <span class="score">4.5</span> 
                        <span>| 1,234 reviews</span>
                    </div>
                    <p class="location-details">Explore more options available</p>
                </div>
                <div class="result-price-box">
                    <span class="price-label">PHP 1,000</span>
                </div>
            </div>`;
        }
        contentDiv.innerHTML = html;
    }

    // Simple HTML escape
    function escapeHtml(str) {
        return String(str).replace(/[&<>"]/g, function(m) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]);
        });
    }

    // Initial render
    renderTabs(initialCategory);
    renderContent(initialCategory);
    </script>
    <script src="script.js"></script>
</body>
</html>