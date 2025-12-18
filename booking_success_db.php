<?php
require_once __DIR__ . '/config/db_connect.php';
$ref = $_GET['ref'] ?? '';
if (!$ref) die('Missing reference');

$stmt = $pdo->prepare('SELECT b.*, u.firstname, u.lastname, u.email FROM bookings b LEFT JOIN users u ON b.user_id = u.user_id WHERE b.booking_reference = :ref LIMIT 1');
$stmt->execute(['ref' => $ref]);
$booking = $stmt->fetch();
if (!$booking) die('Booking not found');

$stmt2 = $pdo->prepare('SELECT * FROM local_tour_bookings WHERE booking_id = :bid LIMIT 1');
$stmt2->execute(['bid' => $booking['booking_id']]);
$tb = $stmt2->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking Confirmation</title>
<link rel="stylesheet" href="css/tour.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
  }
  .header {
    background: white;
    padding: 15px 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 40px;
  }
  .header-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .logo {
    font-size: 24px;
    font-weight: bold;
    color: #FFD600;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .logo img {
    height: 32px;
  }
  .container {
    max-width: 800px;
    margin: 0 auto;
  }
  .success-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    overflow: hidden;
  }
  .success-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 20px;
    text-align: center;
  }
  .success-icon {
    font-size: 60px;
    margin-bottom: 15px;
    animation: scaleIn 0.6s ease-out;
  }
  @keyframes scaleIn {
    from {
      transform: scale(0);
      opacity: 0;
    }
    to {
      transform: scale(1);
      opacity: 1;
    }
  }
  .success-title {
    font-size: 32px;
    margin-bottom: 10px;
    font-weight: 600;
  }
  .success-subtitle {
    font-size: 16px;
    opacity: 0.9;
  }
  .content {
    padding: 40px;
  }
  .reference-box {
    background: #f0f4ff;
    border-left: 4px solid #667eea;
    padding: 20px;
    border-radius: 6px;
    margin-bottom: 30px;
    text-align: center;
  }
  .reference-label {
    font-size: 13px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
  }
  .reference-code {
    font-size: 24px;
    font-weight: bold;
    color: #667eea;
    font-family: 'Courier New', monospace;
  }
  .details-section {
    margin-bottom: 35px;
  }
  .section-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
  }
  .section-title i {
    color: #667eea;
    font-size: 20px;
  }
  .detail-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f5f5f5;
  }
  .detail-row:last-child {
    border-bottom: none;
  }
  .detail-label {
    color: #666;
    font-size: 14px;
  }
  .detail-value {
    font-weight: 600;
    color: #333;
    text-align: right;
  }
  .price-summary {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 6px;
    margin-top: 20px;
  }
  .price-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 15px;
  }
  .price-row.total {
    border-top: 2px solid #ddd;
    padding-top: 15px;
    font-size: 18px;
    font-weight: bold;
    color: #667eea;
  }
  .actions {
    display: flex;
    gap: 12px;
    margin-top: 30px;
  }
  .btn {
    flex: 1;
    padding: 14px 24px;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
  }
  .btn-secondary {
    background: #f0f0f0;
    color: #333;
  }
  .btn-secondary:hover {
    background: #e0e0e0;
  }
  .status-badge {
    display: inline-block;
    background: #ffeaa7;
    color: #d63031;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
  }
  footer {
    background: rgba(0,0,0,0.1);
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
    border-radius: 12px;
  }
  @media (max-width: 600px) {
    .success-title {
      font-size: 24px;
    }
    .content {
      padding: 20px;
    }
    .detail-row {
      flex-direction: column;
      gap: 6px;
    }
    .detail-value {
      text-align: left;
    }
    .actions {
      flex-direction: column;
    }
  }
</style>
</head>
<body>
<header class="header">
    <div class="header-content">
        <div class="logo">
            <i class="fas fa-airplane"></i>
            <span>Traveler</span>
        </div>
    </div>
</header>

<div class="container">
  <div class="success-card">
    <div class="success-header">
      <div class="success-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h1 class="success-title">Booking Confirmed!</h1>
      <p class="success-subtitle">Your tour reservation has been successfully created</p>
    </div>

    <div class="content">
      <div class="reference-box">
        <div class="reference-label">Booking Reference</div>
        <div class="reference-code"><?= htmlspecialchars($booking['booking_reference']) ?></div>
      </div>

      <!-- Traveler Information -->
      <div class="details-section">
        <h3 class="section-title">
          <i class="fas fa-user"></i> Traveler Information
        </h3>
        <div class="detail-row">
          <span class="detail-label">Name</span>
          <span class="detail-value"><?= htmlspecialchars($tb['customer_name'] ?? ($booking['firstname'].' '.$booking['lastname'])) ?></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Email</span>
          <span class="detail-value"><?= htmlspecialchars($tb['customer_email'] ?? $booking['email']) ?></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Phone</span>
          <span class="detail-value"><?= htmlspecialchars($tb['customer_phone'] ?? 'N/A') ?></span>
        </div>
      </div>

      <!-- Tour Information -->
      <div class="details-section">
        <h3 class="section-title">
          <i class="fas fa-map-pin"></i> Tour Details
        </h3>
        <div class="detail-row">
          <span class="detail-label">Tour</span>
          <span class="detail-value"><?= htmlspecialchars($tb['tour_key'] ?? 'N/A') ?></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Package</span>
          <span class="detail-value"><?= htmlspecialchars($tb['package_name'] ?? 'Standard') ?></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Travel Date</span>
          <span class="detail-value"><?= htmlspecialchars($tb['travel_date'] ?? 'N/A') ?></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Number of Travelers</span>
          <span class="detail-value"><?= htmlspecialchars($tb['quantity'] ?? '1') ?></span>
        </div>
      </div>

      <!-- Booking Status -->
      <div class="details-section">
        <h3 class="section-title">
          <i class="fas fa-info-circle"></i> Booking Status
        </h3>
        <div class="detail-row">
          <span class="detail-label">Status</span>
          <span class="detail-value"><span class="status-badge">Pending Confirmation</span></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Payment Status</span>
          <span class="detail-value"><span class="status-badge">Pending Payment</span></span>
        </div>
      </div>

      <!-- Price Summary -->
      <div class="price-summary">
        <div class="price-row">
          <span>Price per person</span>
          <span>$<?= number_format($tb['price_per'] ?? 0, 2) ?></span>
        </div>
        <div class="price-row">
          <span>Number of travelers</span>
          <span><?= htmlspecialchars($tb['quantity'] ?? '1') ?></span>
        </div>
        <div class="price-row total">
          <span>Total Amount</span>
          <span>$<?= number_format($booking['total_amount'], 2) ?></span>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="actions">
        <a href="tours.php" class="btn btn-primary">
          <i class="fas fa-arrow-left"></i> Back to Tours
        </a>
        <a href="javascript:window.print()" class="btn btn-secondary">
          <i class="fas fa-print"></i> Print Confirmation
        </a>
      </div>
    </div>
  </div>
</div>

<footer>
    <p>&copy; <?= date('Y') ?> Traveler. All rights reserved.</p>
</footer>
</body>
</html>