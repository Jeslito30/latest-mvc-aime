<?php
session_start();
if (empty($_SESSION['user_id'])) header("Location: login.php");
require_once "config/db_connect.php"; // your PDO connection

$userId = $_SESSION['user_id'];

// Handle booking deletion
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    try {
        // Verify booking belongs to user and is cancelled
        $verify = $pdo->prepare("SELECT b.user_id, b.status FROM bookings b WHERE b.booking_id = ?");
        $verify->execute([$deleteId]);
        $booking = $verify->fetch();
        
        if (!$booking) {
            header("Location: my-bookings.php?error=not_found");
            exit;
        }
        if ($booking['user_id'] != $userId) {
            header("Location: my-bookings.php?error=unauthorized");
            exit;
        }
        if ($booking['status'] !== 'cancelled') {
            header("Location: my-bookings.php?error=not_cancelled");
            exit;
        }
        
        // Delete booking and related records
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM local_tour_bookings WHERE booking_id = ?")->execute([$deleteId]);
        $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?")->execute([$deleteId]);
        $pdo->commit();
        
        header("Location: my-bookings.php?success=deleted");
        exit;
    } catch(PDOException $e) {
        $pdo->rollBack();
        header("Location: my-bookings.php?error=database");
        exit;
    }
}

// Fetch bookings from DB
try {
    $stmt = $pdo->prepare("SELECT b.booking_id as id, ltb.travel_date as date, b.total_amount as price, ltb.tour_key, ltb.package_name, b.status,
                                  ltb.quantity, ltb.customer_name, ltb.customer_email, ltb.customer_phone, b.booking_reference, b.payment_status
                           FROM bookings b 
                           JOIN local_tour_bookings ltb ON b.booking_id = ltb.booking_id
                           WHERE b.user_id = ? 
                           ORDER BY ltb.travel_date ASC");
    $stmt->execute([$userId]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $bookings = [];
    // optionally log $e->getMessage()
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
</head>
<body>

<main class="bookings-page">
    <a href="<?php echo !empty($_GET['return']) && strpos($_GET['return'], 'http') === false && strpos($_GET['return'], '//') === false ? htmlspecialchars($_GET['return']) : 'banner.php'; ?>" class="back-btn">&#8592; Back</a>
    <h1>My Bookings</h1>

    <?php if(isset($_GET['success']) && $_GET['success'] === 'cancelled'): ?>
        <div id="success-message" style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> Booking cancelled successfully! You can now delete it.
        </div>
        <script>
            setTimeout(function() {
                const msg = document.getElementById('success-message');
                if (msg) {
                    msg.style.transition = 'opacity 0.5s ease-out';
                    msg.style.opacity = '0';
                    setTimeout(function() {
                        msg.style.display = 'none';
                    }, 5000);
                }
            }, 5000);
        </script>
    <?php elseif(isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
        <div id="success-message" style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> Booking deleted successfully!
        </div>
        <script>
            setTimeout(function() {
                const msg = document.getElementById('success-message');
                if (msg) {
                    msg.style.transition = 'opacity 0.5s ease-out';
                    msg.style.opacity = '0';
                    setTimeout(function() {
                        msg.style.display = 'none';
                    }, 500);
                }
            }, 5000);
        </script>
    <?php endif; ?>
    
    <?php if(isset($_GET['error'])): ?>
        <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-circle"></i> 
            <?php 
                $errors = [
                    'invalid_booking' => 'Invalid booking ID.',
                    'not_found' => 'Booking not found.',
                    'cannot_cancel' => 'This booking cannot be cancelled (only pending bookings can be cancelled).',
                    'database' => 'A database error occurred. Please try again.',
                    'unauthorized' => 'You do not have permission to delete this booking.',
                    'not_cancelled' => 'Only cancelled bookings can be deleted.'
                ];
                echo htmlspecialchars($errors[$_GET['error']] ?? 'An error occurred.');
            ?>
        </div>
    <?php endif; ?>

    <?php if(!empty($bookings)): ?>
        <?php foreach($bookings as $b): ?>
            <div class="booking-card <?php echo $b['status'] === 'cancelled' ? 'cancelled' : ''; ?>">
                <div class="booking-info">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <h2><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $b['tour_key']))); ?></h2>
                        <span class="booking-status <?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span>
                    </div>
                    
                    <div class="booking-details">
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-calendar-alt"></i> Travel Date</span>
                            <span class="booking-detail-value"><?php echo date("F j, Y", strtotime($b['date'])); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-dollar-sign"></i> Total Amount</span>
                            <span class="booking-detail-value"><?php echo number_format($b['price'], 2); ?> USD</span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-users"></i> Participants</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['quantity']); ?> Person(s)</span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-credit-card"></i> Payment Status</span>
                            <span class="booking-detail-value"><?php echo ucfirst($b['payment_status']); ?></span>
                        </div>
                        <?php if(!empty($b['package_name'])): ?>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-box"></i> Package</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['package_name']); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-ticket-alt"></i> Booking Reference</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['booking_reference']); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-user"></i> Name</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['customer_name']); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-envelope"></i> Email</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['customer_email']); ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="booking-detail-label"><i class="fas fa-phone"></i> Phone</span>
                            <span class="booking-detail-value"><?php echo htmlspecialchars($b['customer_phone']); ?></span>
                        </div>
                    </div>
                </div>
                <div class="booking-actions">
                    <?php if($b['status'] !== 'cancelled'): ?>
                        <a href="cancel_booking.php?id=<?php echo $b['id']; ?>" class="cancel-btn"><i class="fas fa-times"></i> Cancel Booking</a>
                    <?php else: ?>
                        <span style="color: #999; font-size: 0.9rem; text-align: center; margin-bottom: 8px;">Booking Cancelled</span>
                        <a href="my-bookings.php?delete_id=<?php echo $b['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to permanently delete this booking?');"><i class="fas fa-trash"></i> Delete</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-bookings">You have no bookings yet. Start exploring your favorite destinations!</p>
    <?php endif; ?>

</main>

</body>
</html>
