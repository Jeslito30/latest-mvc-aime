<?php
session_start();
require_once __DIR__ . '/config/db_connect.php';
include __DIR__ . '/tour-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$tour_key = $_POST['tour_key'] ?? '';
$tour_title = $_POST['tour_title'] ?? '';
$tour_category = $_POST['tour_category'] ?? '';
$package_index = isset($_POST['package_index']) ? intval($_POST['package_index']) : -1;
$date = $_POST['date'] ?? '';
$quantity = max(1, intval($_POST['quantity'] ?? 1));
$customer_name = trim($_POST['customer_name'] ?? '');
$customer_email = trim($_POST['customer_email'] ?? '');
$customer_phone = trim($_POST['customer_phone'] ?? '');

if ($customer_name === '' || $customer_email === '' || $customer_phone === '' || $date === '') {
    die('Please fill required fields.');
}

// Handle both old tour_key and new title/category format
$tour = null;
if ($tour_key !== '' && isset($tours[$tour_key])) {
    $tour = $tours[$tour_key];
} elseif ($tour_title !== '' && $tour_category !== '') {
    // For new format from tours-details.php, create a generic tour object
    $base_price = 100; // Default price
    $tour = [
        'name' => $tour_title,
        'price' => $base_price,
        'rating' => 4.5,
        'reviews' => 100,
        'packages' => [
            ['name' => 'Standard', 'price' => $base_price],
            ['name' => 'Premium', 'price' => $base_price * 1.3],
        ]
    ];
    // Use title as tour_key for database
    $tour_key = $tour_title;
} else {
    die('Invalid tour.');
}

$base_price = floatval($tour['price']);
$selected_package = null;
$price_per = $base_price;
$package_name = null;
if ($package_index >= 0 && isset($tour['packages'][$package_index])) {
    $selected_package = $tour['packages'][$package_index];
    $price_per = floatval($selected_package['price']);
    $package_name = $selected_package['name'];
}

$subtotal = $price_per * $quantity;
$discount_percent = 0.0;
if ($quantity >= 20) $discount_percent = 0.20;
elseif ($quantity >= 10) $discount_percent = 0.15;
elseif ($quantity >= 5) $discount_percent = 0.10;
$discount_amount = $subtotal * $discount_percent;
$total = $subtotal - $discount_amount;

// Determine user_id: if logged in use session, else find or create user by email
$user_id = null;
if (!empty($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
} else {
    // Try to find by email
    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $customer_email]);
    $row = $stmt->fetch();
    if ($row && !empty($row['user_id'])) {
        $user_id = $row['user_id'];
    } else {
        // Insert guest user
        $names = explode(' ', $customer_name, 2);
        $firstname = $names[0] ?? 'Guest';
        $lastname = $names[1] ?? '';
        $password_hash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (firstname, lastname, email, password, created_at) VALUES (:fn, :ln, :email, :pwd, NOW())');
        $ins->execute(['fn' => $firstname, 'ln' => $lastname, 'email' => $customer_email, 'pwd' => $password_hash]);
        $user_id = $pdo->lastInsertId();
    }
}

// Create a booking record
$booking_ref = 'BK' . time() . rand(100,999);
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO bookings (user_id, booking_type, booking_reference, status, total_amount, payment_status, created_at) VALUES (:uid, :type, :ref, :status, :total, :payment, NOW())');
    $stmt->execute([
        'uid' => $user_id,
        'type' => 'tour',
        'ref' => $booking_ref,
        'status' => 'pending',
        'total' => $total,
        'payment' => 'pending'
    ]);
    $booking_id = $pdo->lastInsertId();

    $stmt2 = $pdo->prepare('INSERT INTO local_tour_bookings (booking_id, tour_key, package_name, price_per, quantity, travel_date, customer_name, customer_email, customer_phone) VALUES (:bid, :tkey, :pname, :price, :qty, :tdate, :cname, :cemail, :cphone)');
    $stmt2->execute([
        'bid' => $booking_id,
        'tkey' => $tour_key,
        'pname' => $package_name,
        'price' => $price_per,
        'qty' => $quantity,
        'tdate' => $date,
        'cname' => $customer_name,
        'cemail' => $customer_email,
        'cphone' => $customer_phone
    ]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo 'Booking failed: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Redirect to confirmation
header('Location: booking_success_db.php?ref=' . urlencode($booking_ref));
exit;
