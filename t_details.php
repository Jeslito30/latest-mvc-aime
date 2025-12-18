<?php
session_start();
include "tour-data.php";

// Check if coming from tours-details.php (title and category parameters)
$title = isset($_GET['title']) ? trim($_GET['title']) : null;
$category = isset($_GET['category']) ? trim($_GET['category']) : null;

// Category content data (same as in tours-details.php)
$categoryContent = [
    'Attractions' => [
        'heading' => 'Popular Attractions',
        'description' => 'Explore top-rated attractions and landmarks',
        'items' => [
            ['title' => 'Hong Kong Disneyland', 'rating' => '4.7', 'reviews' => '79,128', 'price' => 'PHP 2,500', 'image' => 'image/hong-kong-disneyland.jpg', 'description' => 'Experience the magic of Hong Kong Disneyland with thrilling rides and enchanting attractions for the whole family.', 'services' => ['Park entry', 'Guided tour', 'Meal voucher'], 'attractions' => ['Castle of Magical Dreams', 'Space Mountain', 'Jungle River Cruise'], 'activities' => ['Meet Disney characters', 'Parade viewing', 'Interactive shows']],
            ['title' => 'Ocean Park Hong Kong', 'rating' => '4.6', 'reviews' => '45,632', 'price' => 'PHP 1,800', 'image' => 'image/ocean-park-hk.jpg', 'description' => 'Discover marine life and thrilling rides at Ocean Park, Hong Kong\'s premier theme park.', 'services' => ['Park entry', 'Cable car access', 'Aquarium access'], 'attractions' => ['Giant Panda habitat', 'Aquarium', 'Thrill rides'], 'activities' => ['Feed sea lions', 'Watch animal shows', 'Ride the cable car']],
            ['title' => 'Victoria Peak Tram', 'rating' => '4.6', 'reviews' => '7,903', 'price' => 'PHP 350', 'image' => 'image/victoria-peak-tram.jpg', 'description' => 'Take the iconic Peak Tram ride for stunning panoramic views of Hong Kong\'s skyline.', 'services' => ['Round-trip tram ticket', 'Peak Tower access', 'Photography spots'], 'attractions' => ['Peak Tower', 'Star Ferry view', 'Hong Kong skyline'], 'activities' => ['Photography', 'Sightseeing', 'Visit the wax museum']],
        ]
    ],
    'Day Tours' => [
        'heading' => 'Day Tours & Experiences',
        'description' => 'Guided day tours with experienced guides',
        'items' => [
            ['title' => 'Top-Rated Hong Kong Tour: Priority Peak Tram, Dim Sum Tasting, Harbour Cruise & Cultural Sights (PM departure)', 'rating' => '4.6', 'reviews' => '11', 'price' => 'PHP 3,200', 'image' => 'https://res.klook.com/images/fl_lossy.progressive,q_65/c_fill,w_1280,h_852/w_79,x_14,y_14,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/z107yjhni8kkj7hmv20q/DeluxeHongKongDayTour:PriorityPeakTram,CityWalkDimSum.jpg', 'description' => 'Experience the best of Hong Kong with priority peak tram access, authentic dim sum, and scenic harbour cruise.', 'services' => ['Peak Tram tickets', 'Dim sum lunch', 'Harbour cruise', 'Professional guide'], 'attractions' => ['Victoria Peak', 'Star Ferry', 'Chinese junk boat', 'Traditional neighborhoods'], 'activities' => ['Dim sum tasting', 'Harbour cruise', 'Cultural sightseeing', 'Photography']],
            ['title' => 'Central + Hong Kong Tramways (Ding Ding) + Victoria Harbour + The Star Ferry 1-day tour|Try the popular egg tarts', 'rating' => '4.5', 'reviews' => '15', 'price' => 'PHP 823.51', 'image' => 'https://res.klook.com/images/fl_lossy.progressive,q_65/c_fill,w_1000,h_667/w_80,x_15,y_15,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/jo8nmnacmw7ke9x7uxuf/HongKongCityTour-LandmarksVisit-KlookPhilippines.jpg', 'description' => 'Ride the iconic Hong Kong tramways, explore Central, and enjoy traditional egg tarts with Star Ferry views.', 'services' => ['Tram tour', 'Star Ferry ride', 'Egg tart tasting', 'Walking tour'], 'attractions' => ['Central District', 'Star Ferry', 'Victoria Harbour', 'Local markets'], 'activities' => ['Tram ride experience', 'Egg tart sampling', 'Photography', 'Shopping']],
            ['title' => 'Star Ferry & Temple Tour', 'rating' => '4.6', 'reviews' => '2,156', 'price' => 'PHP 1,900', 'image' => 'https://mywowo.net/media/images/cache/hong_kong_star_ferry_01_presentazione_jpg_1200_630_cover_85.jpg', 'description' => 'Sail across Victoria Harbour and visit historic temples in this spiritual and scenic tour.', 'services' => ['Star Ferry cruise', 'Temple entry', 'Expert guide', 'Transportation'], 'attractions' => ['Man Mo Temple', 'Tin Hau Temple', 'Victoria Harbour', 'Local neighborhoods'], 'activities' => ['Ferry cruise', 'Temple visits', 'Religious rituals', 'Local exploration']],
            ['title' => 'Lantau Island Tour: Ngong Ping 360, Tian Tan Buddha, Tai O Village & Dolphin Encounter', 'rating' => '4.5', 'reviews' => '23', 'price' => 'PHP 3,151.51', 'image' => 'https://emmajaneexplores.com/wp-content/uploads/2021/01/Blue-Tile-Pattern-Birthday-Gift-Tag-26.png', 'description' => 'Explore Lantau Island with cable car rides, visit the iconic Buddha statue, and encounter pink dolphins.', 'services' => ['Cable car tickets', 'Buddha statue entry', 'Lunch included', 'Dolphin watching boat', 'Professional guide'], 'attractions' => ['Tian Tan Buddha', 'Tai O floating village', 'Pink dolphins', 'Natural landscapes'], 'activities' => ['Cable car ride', 'Buddha temple visit', 'Village exploration', 'Dolphin spotting']],
        ]
    ],
    'Wi-Fi & SIM' => [
        'heading' => 'Connectivity Services',
        'description' => 'Get instant access to Wi-Fi and mobile data',
        'items' => [
            ['title' => 'Unlimited Wi-Fi Pass - 7 days', 'rating' => '4.5', 'reviews' => '1,234', 'price' => 'PHP 450', 'image' => 'image/wifi-pass.jpg', 'description' => 'Stay connected throughout Hong Kong with unlimited Wi-Fi access for 7 days.', 'services' => ['7-day unlimited access', 'High-speed connection', '24/7 support'], 'attractions' => ['Connects to 5000+ hotspots', 'Works in all districts'], 'activities' => ['Stay connected', 'Social media updates', 'Navigation']],
            ['title' => '4G SIM Card - Unlimited Data', 'rating' => '4.6', 'reviews' => '2,567', 'price' => 'PHP 599', 'image' => 'image/sim-card.jpg', 'description' => 'Get an unlimited data SIM card with fast 4G connection for your stay.', 'services' => ['Unlimited 4G data', 'Local number included', 'Easy activation'], 'attractions' => ['Coverage in all areas', 'Reliable network'], 'activities' => ['Call & text', 'Data browsing', 'Navigation']],
            ['title' => 'Portable WiFi Rental - Daily', 'rating' => '4.4', 'reviews' => '891', 'price' => 'PHP 250', 'image' => 'image/portable-wifi.jpg', 'description' => 'Rent a portable Wi-Fi device with daily rates, perfect for groups.', 'services' => ['Portable device', 'Daily rental', 'Return service'], 'attractions' => ['Connect 5+ devices', 'Battery life 10 hours'], 'activities' => ['Share connection', 'Group travel']],
        ]
    ],
    'Travel Services' => [
        'heading' => 'Travel & Transportation Services',
        'description' => 'Book transportation and travel assistance',
        'items' => [
            ['title' => 'Airport Pickup Service', 'rating' => '4.8', 'reviews' => '6,234', 'price' => 'PHP 1,200', 'image' => 'image/airport-pickup.jpg', 'description' => 'Reliable airport pickup service with professional drivers and comfortable vehicles.', 'services' => ['Driver waiting', 'Vehicle comfort', 'Fixed rate'], 'attractions' => ['Meets at arrival', 'Comfortable ride'], 'activities' => ['Hotel transfer', 'Safe arrival']],
            ['title' => 'Private Car Rental - Full Day', 'rating' => '4.7', 'reviews' => '4,567', 'price' => 'PHP 4,500', 'image' => 'image/car-rental.jpg', 'description' => 'Rent a private car with driver for full-day exploration of Hong Kong.', 'services' => ['Professional driver', 'Full-day rental', 'Flexible itinerary'], 'attractions' => ['Explore at your pace', 'Comfortable travel'], 'activities' => ['Sightseeing', 'Shopping', 'Dining']],
            ['title' => 'Travel Insurance Plan', 'rating' => '4.6', 'reviews' => '3,123', 'price' => 'PHP 800', 'image' => 'image/insurance-plan.jpg', 'description' => 'Comprehensive travel insurance covering medical, baggage, and cancellation.', 'services' => ['Medical coverage', 'Baggage protection', 'Cancellation insurance'], 'attractions' => ['24/7 emergency support'], 'activities' => ['Peace of mind', 'Full protection']],
        ]
    ],
    'Experiences' => [
        'heading' => 'Unique Local Experiences',
        'description' => 'Immerse yourself in local culture and traditions',
        'items' => [
            ['title' => 'Traditional Tea Ceremony', 'rating' => '4.9', 'reviews' => '2,345', 'price' => 'PHP 680', 'image' => 'image/tea-ceremony.jpg', 'description' => 'Learn and participate in traditional Chinese tea ceremonies with expert instruction.', 'services' => ['Tea master instruction', 'Premium tea selection', 'Ceremony kit'], 'attractions' => ['Traditional techniques', 'Tea tasting'], 'activities' => ['Learn preparation', 'Tasting session', 'Cultural immersion']],
            ['title' => 'Cooking Class with Local Chef', 'rating' => '4.8', 'reviews' => '1,876', 'price' => 'PHP 1,500', 'image' => 'image/cooking-class.jpg', 'description' => 'Learn to cook authentic Cantonese dishes from a local chef in an interactive class.', 'services' => ['Ingredients provided', 'Chef instruction', 'Recipe book'], 'attractions' => ['Traditional recipes', 'Cantonese cuisine'], 'activities' => ['Cook a meal', 'Taste dishes', 'Take recipes home']],
            ['title' => 'Street Art Walking Tour', 'rating' => '4.7', 'reviews' => '1,432', 'price' => 'PHP 520', 'image' => 'image/street-art-tour.jpg', 'description' => 'Explore Hong Kong\'s vibrant street art scene with a knowledgeable local guide.', 'services' => ['Expert guide', 'Walking route', 'Photography tips'], 'attractions' => ['Street art murals', 'Local neighborhoods'], 'activities' => ['Photography', 'Art discussion', 'Local exploration']],
        ]
    ],
    'Travel photography' => [
        'heading' => 'Travel Photography Services',
        'description' => 'Professional photography during your travels',
        'items' => [
            ['title' => 'Professional Photoshoot - 2 hours', 'rating' => '4.8', 'reviews' => '945', 'price' => 'PHP 2,200', 'image' => 'image/photoshoot.jpg', 'description' => 'Professional photographer for 2-hour photoshoot at your chosen locations.', 'services' => ['Professional photographer', 'Edited photos', 'Digital delivery'], 'attractions' => ['Multiple locations', 'High-quality editing'], 'activities' => ['Portrait sessions', 'Couple shoots', 'Group photos']],
            ['title' => 'Drone Photography Package', 'rating' => '4.7', 'reviews' => '567', 'price' => 'PHP 3,500', 'image' => 'image/drone-photo.jpg', 'description' => 'Aerial drone photography for stunning landscape and event coverage.', 'services' => ['Professional drone pilot', 'Aerial coverage', '4K footage'], 'attractions' => ['Aerial views', 'Unique perspectives'], 'activities' => ['Landscape shots', 'Event coverage', 'Video included']],
            ['title' => 'Travel Photo Workshop', 'rating' => '4.6', 'reviews' => '234', 'price' => 'PHP 1,800', 'image' => 'image/photo-workshop.jpg', 'description' => 'Learn photography skills during a guided workshop with professional tips.', 'services' => ['Expert instruction', 'Camera tips', 'Location scouting'], 'attractions' => ['Scenic locations', 'Photography basics'], 'activities' => ['Learn techniques', 'Practice shooting', 'Feedback session']],
        ]
    ],
];

// Find the tour/item from category content
$tour = null;
if ($title && $category) {
    $categoryKey = array_search($category, array_column($categoryContent, 0)) !== false ? $category : $category;
    if (isset($categoryContent[$categoryKey])) {
        foreach ($categoryContent[$categoryKey]['items'] as $item) {
            if ($item['title'] === $title) {
                $tour = [
                    'name' => $item['title'],
                    'rating' => floatval($item['rating']),
                    'reviews' => intval(str_replace(',', '', $item['reviews'])),
                    'price' => floatval(preg_replace('/[^0-9.]/', '', $item['price'])),
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'images' => [$item['image']],
                    'services' => $item['services'] ?? [],
                    'attractions' => $item['attractions'] ?? [],
                    'activities' => $item['activities'] ?? [],
                    'highlights' => ['Quality experience', 'Expert guides', 'Memorable moments'],
                    'packages' => [
                        ['name' => 'Standard', 'price' => floatval(preg_replace('/[^0-9.]/', '', $item['price']))],
                        ['name' => 'Premium', 'price' => floatval(preg_replace('/[^0-9.]/', '', $item['price'])) * 1.3],
                    ],
                ];
                break;
            }
        }
    }
}

// Fallback to old method if coming from tour-data.php
if (!$tour && isset($_GET['id']) && isset($tours[$_GET['id']])) {
    $tour = $tours[$_GET['id']];
}

// If still no tour found, show error
if (!$tour) {
    die("<h2>Invalid tour selected.</h2>");
}
$galleryImages = [];
// Support either `images` (array) or single `image` value. Ensure at least 4 images for the layout.
if (!empty($tour['images']) && is_array($tour['images'])) {
    $galleryImages = $tour['images'];
} elseif (!empty($tour['image'])) {
    $galleryImages = is_array($tour['image']) ? $tour['image'] : [$tour['image']];
} else {
    $galleryImages = ['image/placeholder.jpg'];
}
while (count($galleryImages) < 4) {
    $galleryImages[] = $galleryImages[0];
}
$highlights = $tour['highlights'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tour['name']) ?> - Tour Details</title>
    <link rel="stylesheet" href="css/t.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="https://img.icons8.com/ios-filled/50/FFD600/airplane-take-off.png" alt="Travelers Logo"> Traveler
            </div>
            <button class="back-btn" onclick="window.history.back()">
                <i class="fas fa-arrow-left"></i> Back
            </button>
        </div>
    </header>

    <div class="container">
        <div class="destination-hero">
            <div class="gallery-wrapper">
                <div class="main-photo">
                    <img src="<?= htmlspecialchars($galleryImages[0]) ?>" alt="<?= htmlspecialchars($tour['name']) ?>" class="hero-image">
                </div>
                <div class="side-photos">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="small-photo<?= $i === 3 ? ' last-photo' : '' ?>">
                            <img src="<?= htmlspecialchars($galleryImages[$i]) ?>" alt="<?= htmlspecialchars($tour['name']) ?>">
                            <?php if ($i === 3): ?>
                                <button class="view-all-btn open-gallery">See all photos</button>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="hero-content">
                <h1 class="destination-title"><?= htmlspecialchars($tour['name']) ?></h1>

                <div class="rating-section">
                    <div class="rating-stars">
                        <?php 
                        $rating = round($tour['rating']);
                        for ($i = 0; $i < 5; $i++) {
                            echo $i < $rating ? '<span class="star">★</span>' : '<span class="star" style="color: #ddd;">★</span>';
                        }
                        ?>
                    </div>
                    <span class="rating-score"><?= htmlspecialchars($tour['rating']) ?></span>
                    <span class="review-count"><?= number_format($tour['reviews']) ?> reviews</span>
                </div>

                <div class="price-section">
                    <div class="price-label">Starting from</div>
                    <div class="price">$<?= number_format($tour['price']) ?></div>
                </div>
            </div>
        </div>

        <div class="description">
            <p><?= htmlspecialchars($tour['description']) ?></p>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h3><i class="fas fa-bell-concierge"></i> Services Included</h3>
                <ul>
                    <?php foreach($tour['services'] as $service): ?>
                        <li><?= htmlspecialchars($service) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-landmark"></i> Main Attractions</h3>
                <ul>
                    <?php foreach($tour['attractions'] as $attraction): ?>
                        <li><?= htmlspecialchars($attraction) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-heart"></i> Activities</h3>
                <ul>
                    <?php foreach($tour['activities'] as $activity): ?>
                        <li><?= htmlspecialchars($activity) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (!empty($highlights)): ?>
        <div class="highlights-section">
            <h2>Why Choose This Destination?</h2>
            <div class="highlights-list">
                <?php foreach($highlights as $highlight): ?>
                    <div class="highlight-item">
                        <i class="fas fa-check-circle" style="color: #FFD600; margin-right: 10px;"></i>
                        <?= htmlspecialchars($highlight) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($tour['packages'])): ?>
        <div class="packages-section">
            <h2>Available Packages</h2>
            <div class="packages-grid">
                <?php foreach($tour['packages'] as $idx => $package): ?>
                    <div class="package-card">
                        <div class="package-name"><?= htmlspecialchars($package['name']) ?></div>
                        <div class="package-price">$<?= number_format($package['price']) ?></div>
                        <button class="book-btn open-booking" data-package-index="<?= $idx ?>">Book Now</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="cta-section">
            <h2>Ready for an Adventure?</h2>
            <p style="margin-bottom: 20px;">Book your unforgettable trip today!</p>
            <button type="button" class="cta-btn open-booking" data-package-index="-1">Book This Tour</button>
        </div>
    </div>

    <!-- Modal for gallery -->
    <div id="photoModal" class="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.95);z-index:1999;align-items:center;justify-content:center;">
        <div style="position:relative;width:90%;max-width:900px;height:80vh;display:flex;align-items:center;justify-content:center;">
            <button id="modalClose" style="position:absolute;top:20px;right:30px;background:transparent;border:none;color:#fff;font-size:32px;cursor:pointer;z-index:2001;">&times;</button>
            <button id="prevBtn" style="position:absolute;left:20px;background:transparent;border:none;color:#fff;font-size:40px;cursor:pointer;z-index:2001;"><i class="fas fa-chevron-left"></i></button>
            <img id="modalImage" src="" alt="Gallery Image" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;">
            <button id="nextBtn" style="position:absolute;right:20px;background:transparent;border:none;color:#fff;font-size:40px;cursor:pointer;z-index:2001;"><i class="fas fa-chevron-right"></i></button>
            <div id="photoCounter" style="position:absolute;bottom:30px;left:50%;transform:translateX(-50%);color:#fff;font-size:16px;background:rgba(0,0,0,0.6);padding:8px 16px;border-radius:20px;">
                <span id="currentPhoto">1</span> / <span id="totalPhotos">1</span>
            </div>
        </div>
    </div>
    
    <!-- Booking Modal -->
    <div id="bookingModal" class="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;align-items:center;justify-content:center;">
        <div style="background:#fff;width:90%;max-width:720px;border-radius:8px;padding:18px;position:relative;">
            <button id="closeBookingModal" style="position:absolute;right:12px;top:12px;border:none;background:transparent;font-size:20px;cursor:pointer;">&times;</button>
            <h2>Book: <?= htmlspecialchars($tour['name']) ?></h2>
            <form id="bookingForm" method="POST" action="process_booking_db.php">
                <?php if (isset($_GET['id'])): ?>
                    <input type="hidden" name="tour_key" value="<?= htmlspecialchars($_GET['id']) ?>">
                <?php else: ?>
                    <input type="hidden" name="tour_title" value="<?= htmlspecialchars($tour['name']) ?>">
                    <input type="hidden" name="tour_category" value="<?= htmlspecialchars($_GET['category'] ?? '') ?>">
                <?php endif; ?>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
                    <div style="flex:1;min-width:200px;">
                        <label>Package</label>
                        <select name="package_index" id="packageSelect" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                            <option value="-1">-- Select package (or default price) --</option>
                            <?php foreach(array_values($tour['packages']) as $idx => $package): ?>
                                <option value="<?= $idx ?>" data-price="<?= floatval($package['price']) ?>"><?= htmlspecialchars($package['name']) ?> - $<?= number_format($package['price'],2) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="flex:1;min-width:220px;">
                        <label>Full name</label>
                        <input type="text" name="customer_name" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    </div>
                    <div style="flex:1;min-width:220px;">
                        <label>Email</label>
                        <input type="email" name="customer_email" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    </div>
                    <div style="flex:1;min-width:160px;">
                        <label>Phone</label>
                        <input type="text" name="customer_phone" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    </div>
                    <div style="flex:1;min-width:160px;">
                        <label>Travel Date</label>
                        <input type="date" name="date" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    </div>
                    <div style="flex:1;min-width:120px;">
                        <label>Quantity</label>
                        <input type="number" name="quantity" id="bookingQuantity" value="1" min="1" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    </div>
                </div>

                <div style="margin-top:12px;padding:12px;background:#f9f9f9;border-radius:6px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Price per person:</strong><span id="bp_pricePer">$<?= number_format($tour['price'],2) ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Subtotal:</strong><span id="bp_subtotal">$<?= number_format($tour['price'],2) ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Discount:</strong><span id="bp_discount">$0.00</span></div>
                    <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:18px;"><strong>Total:</strong><span id="bp_total">$<?= number_format($tour['price'],2) ?></span></div>
                </div>

                <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end;">
                    <button type="button" id="cancelBooking" class="book-btn" style="background:#ccc;color:#000;">Cancel</button>
                    <button type="submit" class="book-btn">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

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
        // Gallery images from PHP
        const galleryImages = <?= json_encode(array_values($galleryImages)) ?>;
        let currentImageIndex = 0;

        function openGalleryModal(index = 0) {
            currentImageIndex = index;
            const modal = document.getElementById('photoModal');
            const imgEl = document.getElementById('modalImage');
            const totalEl = document.getElementById('totalPhotos');
            const currentEl = document.getElementById('currentPhoto');
            
            totalEl.textContent = galleryImages.length;
            imgEl.src = galleryImages[currentImageIndex];
            currentEl.textContent = currentImageIndex + 1;
            modal.style.display = 'flex';
        }

        function showImage(index) {
            if (index < 0) currentImageIndex = galleryImages.length - 1;
            else if (index >= galleryImages.length) currentImageIndex = 0;
            else currentImageIndex = index;
            
            const imgEl = document.getElementById('modalImage');
            const currentEl = document.getElementById('currentPhoto');
            imgEl.src = galleryImages[currentImageIndex];
            currentEl.textContent = currentImageIndex + 1;
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Open gallery from main image
            const mainImage = document.querySelector('.hero-image');
            if (mainImage) {
                mainImage.style.cursor = 'pointer';
                mainImage.addEventListener('click', () => openGalleryModal(0));
            }
            
            // Open gallery from button or side photos
            document.querySelectorAll('.open-gallery').forEach(el => {
                el.addEventListener('click', () => openGalleryModal(0));
            });
            
            // Open gallery from side photo thumbnails
            document.querySelectorAll('.small-photo img').forEach((img, idx) => {
                img.style.cursor = 'pointer';
                img.addEventListener('click', () => openGalleryModal(idx + 1));
            });
            
            // Modal navigation
            document.getElementById('modalClose').addEventListener('click', function(){ 
                document.getElementById('photoModal').style.display = 'none'; 
            });
            
            document.getElementById('prevBtn').addEventListener('click', function(){
                showImage(currentImageIndex - 1);
            });
            
            document.getElementById('nextBtn').addEventListener('click', function(){
                showImage(currentImageIndex + 1);
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e){
                const modal = document.getElementById('photoModal');
                if (modal.style.display === 'flex') {
                    if (e.key === 'ArrowLeft') showImage(currentImageIndex - 1);
                    if (e.key === 'ArrowRight') showImage(currentImageIndex + 1);
                    if (e.key === 'Escape') modal.style.display = 'none';
                }
            });
            
            // Close on click outside image
            window.addEventListener('click', function(e){ 
                const modal = document.getElementById('photoModal');
                if (e.target && e.target.id === 'photoModal') { 
                    modal.style.display = 'none'; 
                } 
            });
        });
    </script>
    <script>
        // Check if user is logged in
        const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
    </script>
    <script>
        // Booking modal handling & price calc
        (function(){
            const modal = document.getElementById('bookingModal');
            const openBtns = document.querySelectorAll('.open-booking');
            const closeBtn = document.getElementById('closeBookingModal');
            const cancelBtn = document.getElementById('cancelBooking');
            const qtyEl = document.getElementById('bookingQuantity');
            const pkgSelect = document.getElementById('packageSelect');
            const pricePerEl = document.getElementById('bp_pricePer');
            const subtotalEl = document.getElementById('bp_subtotal');
            const discountEl = document.getElementById('bp_discount');
            const totalEl = document.getElementById('bp_total');
            const basePrice = <?= json_encode(floatval($tour['price'])) ?>;

            function format(v){ return '$' + Number(v).toFixed(2); }

            function getSelectedPrice(){
                const idx = parseInt(pkgSelect.value);
                if (!isNaN(idx) && idx >= 0) {
                    const opt = pkgSelect.options[pkgSelect.selectedIndex];
                    const p = parseFloat(opt.getAttribute('data-price')) || basePrice;
                    return p;
                }
                return basePrice;
            }

            function calc(){
                const qty = Math.max(1, parseInt(qtyEl.value) || 1);
                const p = getSelectedPrice();
                const subtotal = p * qty;
                let disc = 0;
                if (qty >= 20) disc = 0.20;
                else if (qty >= 10) disc = 0.15;
                else if (qty >= 5) disc = 0.10;
                const discAmt = subtotal * disc;
                const total = subtotal - discAmt;
                pricePerEl.textContent = format(p);
                subtotalEl.textContent = format(subtotal);
                discountEl.textContent = format(discAmt);
                totalEl.textContent = format(total);
            }

            openBtns.forEach(b => b.addEventListener('click', function(e){
                e.preventDefault();
                
                // Check if user is logged in
                if (!isLoggedIn) {
                    window.location.href = 'login.php';
                    return;
                }
                
                const idx = this.getAttribute('data-package-index');
                if (idx !== null && idx !== undefined) {
                    // try to select package option
                    const opt = pkgSelect.querySelector('option[value="' + idx + '"]');
                    if (opt) opt.selected = true;
                }
                modal.style.display = 'flex';
                calc();
            }));
            closeBtn && closeBtn.addEventListener('click', function(){ modal.style.display = 'none'; });
            cancelBtn && cancelBtn.addEventListener('click', function(){ modal.style.display = 'none'; });
            qtyEl && qtyEl.addEventListener('input', calc);
            pkgSelect && pkgSelect.addEventListener('change', calc);

            // close on click outside content
            modal && modal.addEventListener('click', function(e){ if (e.target === modal) modal.style.display = 'none'; });

        })();
    </script>
</body>
</html>
