<?php require_once '../app/views/inc/header.php'; ?>
<style>
    body { font-family: 'Montserrat', sans-serif; background-color: #f0f2f5; margin:0; }
    .bookings-page { max-width: 1100px; margin: 80px auto 40px; padding: 0 20px; }
    .bookings-page h1 { text-align: center; margin-bottom: 40px; color: #333; font-weight: 700; }
    
    .booking-card { 
        background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 20px; 
        display: flex; justify-content: space-between; align-items: flex-start; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .booking-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }
    .booking-card.cancelled { 
        background-color: #f5f5f5; opacity: 0.8; border-left: 5px solid #ff4d4f;
    }
    .booking-card.cancelled .booking-info h2 {
        text-decoration: line-through;
        color: #999;
    }
    
    .booking-info { display: flex; flex-direction: column; flex: 1; }
    .booking-info h2 { margin: 0 0 12px; font-size: 1.3rem; color: #222; font-weight: 600; }
    .booking-details { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px; }
    .booking-detail-item { display: flex; flex-direction: column; }
    .booking-detail-label { font-weight: 600; color: #666; font-size: 0.85rem; text-transform: uppercase; }
    .booking-detail-value { color: #333; font-size: 0.95rem; margin-top: 3px; }
    
    .booking-info p { margin: 0; color: #555; font-size: 0.95rem; }
    .booking-info .date, .booking-info .price { font-weight: 500; }
    
    .booking-status { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-right: 8px; }
    .booking-status.pending { background-color: #ffd4d0; color: #ff4d4f; }
    .booking-status.cancelled { background-color: #f5f5f5; color: #999; }

    .booking-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-left: 20px;
        min-width: 120px;
    }

    .cancel-btn { 
        padding: 10px 16px; background-color: #ff4d4f; color: #fff; border-radius: 8px; 
        text-decoration: none; font-weight: 500; transition: 0.3s; text-align: center; font-size: 0.9rem;
    }
    .cancel-btn:hover { background-color: #e04344; }

    .delete-btn {
        padding: 10px 16px; background-color: #a61d4d; color: #fff; border-radius: 8px;
        text-decoration: none; font-weight: 500; transition: 0.3s; text-align: center; font-size: 0.9rem;
        border: none; cursor: pointer;
    }
    .delete-btn:hover { background-color: #8b1538; }

    @media(max-width:768px){
        .booking-card { flex-direction: column; }
        .booking-details { grid-template-columns: 1fr; }
        .booking-actions { margin-left: 0; margin-top: 15px; min-width: auto; }
        .cancel-btn { width: 100%; }
    }

    .no-bookings { text-align: center; color: #777; font-size: 1.1rem; margin-top: 50px; }
    
    .back-btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #1890ff;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 20px;
        transition: 0.3s;
    }
    .back-btn:hover { background-color: #0050b3; }
</style>
<main class="bookings-page">
    <a href="<?php echo URLROOT; ?>" class="back-btn">&#8592; Back</a>
    <h1>My Bookings</h1>

    <?php if(!empty($data['bookings'])): ?>
        <?php foreach($data['bookings'] as $b): ?>
            <div class="booking-card <?php echo $b->status === 'cancelled' ? 'cancelled' : ''; ?>">
                <div class="booking-info">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <h2><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $b->tour_key))); ?></h2>
                        <span class="booking-status <?php echo $b->status; ?>"><?php echo ucfirst($b->status); ?></span>
                    </div>
                    
                    <div class="booking-details">
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-calendar-alt"></i> Travel Date</span>
                            <span class="booking-detail-value"><?php echo date("F j, Y", strtotime($b->date)); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-dollar-sign"></i> Total Amount</span>
                            <span class="booking-detail-value"><?php echo number_format($b->price, 2); ?> USD</span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-users"></i> Participants</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->quantity); ?> Person(s)</span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-credit-card"></i> Payment Status</span>
                            <span class="booking-detail-value"><?php echo ucfirst($b->payment_status); ?></span>
                        </div>
                        <?php if(!empty($b->package_name)): ?>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-box"></i> Package</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->package_name); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-ticket-alt"></i> Booking Reference</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->booking_reference); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-user"></i> Name</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->customer_name); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-envelope"></i> Email</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->customer_email); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-phone"></i> Phone</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b->customer_phone); ?></span>
                        </div>
                    </div>
                </div>
                <div class="booking-actions">
                    <?php if($b->status !== 'cancelled'): ?>
                        <a href="/bookings/cancel/<?php echo $b->id; ?>" class="cancel-btn"><i class="fas fa-times"></i> Cancel Booking</a>
                    <?php else: ?>
                        <span style="color: #999; font-size: 0.9rem; text-align: center; margin-bottom: 8px;">Booking Cancelled</span>
                        <a href="/bookings/delete/<?php echo $b->id; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to permanently delete this booking?');"><i class="fas fa-trash"></i> Delete</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-bookings">You have no bookings yet. Start exploring your favorite destinations!</p>
    <?php endif; ?>

</main>
<?php require_once '../app/views/inc/footer.php'; ?>
