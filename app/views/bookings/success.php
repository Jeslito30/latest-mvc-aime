<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking Confirmation</title>
<link rel="stylesheet" href="/css/tour.css">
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
        <div class="reference-code"><?= htmlspecialchars($data['booking_ref']) ?></div>
      </div>

      <div class="actions">
        <a href="/tours" class="btn btn-primary">
          <i class="fas fa-arrow-left"></i> Back to Tours
        </a>
      </div>
    </div>
  </div>
</div>
</body>
</html>