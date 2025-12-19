<?php $item = $data['item']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($item->name) ?> - Tour Details</title>
    <link rel="stylesheet" href="/css/t.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="https://img.icons8.com/ios-filled/50/FFD600/airplane-take-off.png" alt="Travelers Logo"> Traveler
            </div>
            <button class="back-btn" onclick="window.location.href = '/tours'">
                <i class="fas fa-arrow-left"></i> Back to Tours
            </button>
        </div>
    </header>

    <div class="container">
        <div class="destination-hero">
            <div class="gallery-wrapper">
                <div class="main-photo">
                    <img src="/<?= htmlspecialchars($item->images[0]->image_path ?? $item->image) ?>" alt="<?= htmlspecialchars($item->name) ?>" class="hero-image">
                </div>
                <div class="side-photos">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="small-photo<?= $i === 3 ? ' last-photo' : '' ?>">
                            <img src="/<?= htmlspecialchars($item->images[$i]->image_path ?? ($item->images[0]->image_path ?? $item->image)) ?>" alt="<?= htmlspecialchars($item->name) ?>">
                            <?php if ($i === 3): ?>
                                <button class="view-all-btn open-gallery">See all photos</button>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="hero-content">
                <h1 class="destination-title"><?= htmlspecialchars($item->name) ?></h1>

                <div class="rating-section">
                    <div class="rating-stars">
                        <?php 
                        $rating = round($item->rating);
                        for ($i = 0; $i < 5; $i++) {
                            echo $i < $rating ? '<span class="star">★</span>' : '<span class="star" style="color: #ddd;">★</span>';
                        }
                        ?>
                    </div>
                    <span class="rating-score"><?= htmlspecialchars($item->rating) ?></span>
                    <span class="review-count"><?= number_format($item->reviews) ?> reviews</span>
                </div>

                <div class="price-section">
                    <div class="price-label">Starting from</div>
                    <div class="price">$<?= number_format($item->price) ?></div>
                </div>
            </div>
        </div>

        <div class="description">
            <p><?= htmlspecialchars($item->description) ?></p>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h3><i class="fas fa-bell-concierge"></i> Services Included</h3>
                <ul>
                    <?php foreach($item->services as $service): ?>
                        <li><?= htmlspecialchars($service) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-landmark"></i> Main Attractions</h3>
                <ul>
                    <?php foreach($item->attractions as $attraction): ?>
                        <li><?= htmlspecialchars($attraction) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-heart"></i> Activities</h3>
                <ul>
                    <?php foreach($item->activities as $activity): ?>
                        <li><?= htmlspecialchars($activity) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (!empty($item->highlights)): ?>
        <div class="highlights-section">
            <h2>Why Choose This Destination?</h2>
            <div class="highlights-list">
                <?php foreach($item->highlights as $highlight): ?>
                    <div class="highlight-item">
                        <i class="fas fa-check-circle" style="color: #FFD600; margin-right: 10px;"></i>
                        <?= htmlspecialchars($highlight) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($item->packages)): ?>
        <div class="packages-section">
            <h2>Available Packages</h2>
            <div class="packages-grid">
                <?php foreach($item->packages as $idx => $package): ?>
                    <div class="package-card">
                        <div class="package-name"><?= htmlspecialchars($package->name) ?></div>
                        <div class="package-price">$<?= number_format($package->price) ?></div>
                        <button class="book-btn open-booking" data-package-index="<?= $idx ?>">Book Now</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;align-items:center;justify-content:center;">
        <div style="background:#fff;width:90%;max-width:720px;border-radius:8px;padding:18px;position:relative;">
            <button id="closeBookingModal" style="position:absolute;right:12px;top:12px;border:none;background:transparent;font-size:20px;cursor:pointer;">&times;</button>
            <h2>Book: <?= htmlspecialchars($item->name) ?></h2>
            <form id="bookingForm" method="POST" action="/bookings/create">
                <input type="hidden" name="tour_key" value="<?= htmlspecialchars($item->slug) ?>">
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
                    <div style="flex:1;min-width:200px;">
                        <label>Package</label>
                        <select name="package_index" id="packageSelect" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                            <option value="-1">-- Select package (or default price) --</option>
                            <?php foreach(array_values($item->packages) as $idx => $package): ?>
                                <option value="<?= $idx ?>" data-price="<?= floatval($package->price) ?>"><?= htmlspecialchars($package->name) ?> - $<?= number_format($package->price,2) ?></option>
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
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Price per person:</strong><span id="bp_pricePer">$<?= number_format($item->price,2) ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Subtotal:</strong><span id="bp_subtotal">$<?= number_format($item->price,2) ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Discount:</strong><span id="bp_discount">$0.00</span></div>
                    <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:18px;"><strong>Total:</strong><span id="bp_total">$<?= number_format($item->price,2) ?></span></div>
                </div>

                <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end;">
                    <button type="button" id="cancelBooking" class="book-btn" style="background:#ccc;color:#000;">Cancel</button>
                    <button type="submit" class="book-btn">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>