<?php
session_start();
require_once __DIR__ . '/config/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get booking ID from query parameter
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$booking_id) {
    header("Location: my-bookings.php?error=invalid_booking");
    exit;
}

try {
    // Verify booking belongs to user and get its current status
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_id = :booking_id AND user_id = :user_id');
    $stmt->execute(['booking_id' => $booking_id, 'user_id' => $_SESSION['user_id']]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        header("Location: my-bookings.php?error=not_found");
        exit;
    }
    
    // Check if booking can be cancelled (only pending bookings)
    if ($booking['status'] !== 'pending') {
        header("Location: my-bookings.php?error=cannot_cancel");
        exit;
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Update booking status to cancelled
    $stmt = $pdo->prepare('UPDATE bookings SET status = :status, updated_at = NOW() WHERE booking_id = :booking_id');
    $stmt->execute(['status' => 'cancelled', 'booking_id' => $booking_id]);
    
    // Commit transaction
    $pdo->commit();
    
    header("Location: my-bookings.php?success=cancelled");
    exit;
    
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header("Location: my-bookings.php?error=database");
    exit;
}
