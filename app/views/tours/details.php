<?php require_once '../app/views/inc/header.php'; ?>

<link rel="stylesheet" href="/css/t.css">

<div class="container">
        <div class="destination-hero">
            <div class="gallery-wrapper">
                <div class="main-photo">
                    <img src="/<?php echo htmlspecialchars($data['tour']['images'][0]); ?>" alt="<?php echo htmlspecialchars($data['tour']['name']); ?>" class="hero-image">
                </div>
                <div class="side-photos">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="small-photo<?php echo $i === 3 ? ' last-photo' : ''; ?>">
                            <img src="/<?php echo htmlspecialchars($data['tour']['images'][$i]); ?>" alt="<?php echo htmlspecialchars($data['tour']['name']); ?>">
                            <?php if ($i === 3): ?>
                                <button class="view-all-btn open-gallery">See all photos</button>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="hero-content">
                <h1 class="destination-title"><?php echo htmlspecialchars($data['tour']['name']); ?></h1>

                <div class="rating-section">
                    <div class="rating-stars">
                        <?php 
                        $rating = round($data['tour']['rating']);
                        for ($i = 0; $i < 5; $i++) {
                            echo $i < $rating ? '<span class="star">★</span>' : '<span class="star" style="color: #ddd;">★</span>';
                        }
                        ?>
                    </div>
                    <span class="rating-score"><?php echo htmlspecialchars($data['tour']['rating']); ?></span>
                    <span class="review-count"><?php echo number_format($data['tour']['reviews']); ?> reviews</span>
                </div>

                <div class="price-section">
                    <div class="price-label">Starting from</div>
                    <div class="price">$<?php echo number_format($data['tour']['price']); ?></div>
                </div>
            </div>
        </div>

        <div class="description">
            <p><?php echo htmlspecialchars($data['tour']['description']); ?></p>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h3><i class="fas fa-bell-concierge"></i> Services Included</h3>
                <ul>
                    <?php foreach($data['tour']['services'] as $service): ?>
                        <li><?php echo htmlspecialchars($service); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-landmark"></i> Main Attractions</h3>
                <ul>
                    <?php foreach($data['tour']['attractions'] as $attraction): ?>
                        <li><?php echo htmlspecialchars($attraction); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-heart"></i> Activities</h3>
                <ul>
                    <?php foreach($data['tour']['activities'] as $activity): ?>
                        <li><?php echo htmlspecialchars($activity); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (!empty($data['tour']['highlights'])): ?>
        <div class="highlights-section">
            <h2>Why Choose This Destination?</h2>
            <div class="highlights-list">
                <?php foreach($data['tour']['highlights'] as $highlight): ?>
                    <div class="highlight-item">
                        <i class="fas fa-check-circle" style="color: #FFD600; margin-right: 10px;"></i>
                        <?php echo htmlspecialchars($highlight); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($data['tour']['packages'])): ?>
        <div class="packages-section">
            <h2>Available Packages</h2>
            <div class="packages-grid">
                <?php foreach($data['tour']['packages'] as $idx => $package): ?>
                    <div class="package-card">
                        <div class="package-name"><?php echo htmlspecialchars($package['name']); ?></div>
                        <div class="package-price">$<?php echo number_format($package['price']); ?></div>
                        <button class="book-btn open-booking" data-package-index="<?php echo $idx; ?>">Book Now</button>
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
            <h2>Book: <?php echo htmlspecialchars($data['tour']['name']); ?></h2>
            <form id="bookingForm" method="POST" action="/bookings/process">
                <input type="hidden" name="tour_id" value="<?php echo htmlspecialchars($data['tour_id']); ?>">
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
                    <div style="flex:1;min-width:200px;">
                        <label>Package</label>
                        <select name="package_index" id="packageSelect" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                            <option value="-1">-- Select package (or default price) --</option>
                            <?php foreach(array_values($data['tour']['packages']) as $idx => $package): ?>
                                <option value="<?php echo $idx; ?>" data-price="<?php echo floatval($package['price']); ?>"><?php echo htmlspecialchars($package['name']); ?> - $<?php echo number_format($package['price'],2); ?></option>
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
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Price per person:</strong><span id="bp_pricePer">$<?php echo number_format($data['tour']['price'],2); ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Subtotal:</strong><span id="bp_subtotal">$<?php echo number_format($data['tour']['price'],2); ?></span></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><strong>Discount:</strong><span id="bp_discount">$0.00</span></div>
                    <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:18px;"><strong>Total:</strong><span id="bp_total">$<?php echo number_format($data['tour']['price'],2); ?></span></div>
                </div>

                <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end;">
                    <button type="button" id="cancelBooking" class="book-btn" style="background:#ccc;color:#000;">Cancel</button>
                    <button type="submit" class="book-btn">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
    
<?php require_once '../app/views/inc/footer.php'; ?>
