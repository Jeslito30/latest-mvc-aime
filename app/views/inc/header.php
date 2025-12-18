<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travelers</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
<header class="header">
    <div class="top-nav">
        <div class="logo">
            <img src="https://img.icons8.com/ios-filled/50/FFD600/airplane-take-off.png" alt="Travelers Logo"> Traveler
        </div>

        <div class="nav-end">
            <nav class="main-links">
                <a href="/">Home</a>
                <a href="/tours">Tour</a>
                <a href="/about">About Us</a>
            </nav>



           <div class="user-actions">
    <?php if (!empty($_SESSION['user_id'])): ?>

        <?php
            // Avatar (default if none)
            $avatar = "/image/default-avatar.png"; // default avatar

if (!empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $firstname = $_SESSION['firstname'] ?? 'User';

    // NOTE: This is not ideal. We should have a better way to get the PDO instance.
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=Traveler_db', 'wb_user', '1234');
    $stmt = $pdo->prepare("SELECT avatar FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();

    if ($row && !empty($row['avatar'])) {
        $avatar = "/uploads/avatars/" . $row['avatar'];
    }
}
        ?>

        <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'User'); ?></span>

        <!-- Avatar Button -->
        <img id="avatarBtn" 
             src="<?php echo htmlspecialchars($avatar); ?>" 
             class="user-avatar" 
             onclick="toggleDropdown()">

        <!-- Dropdown -->
        <div id="dropdownMenu" class="user-dropdown">
            <a href="/users/profile">My Profile</a>
            <a href="/bookings">My Bookings</a>
            <a href="/users/logout" style="color:red;">Log Out</a>
        </div>

    <?php else: ?>

        
        <a href="/users/login">Sign In</a>
        <span class="separator">/</span>
        <a style="margin-left: 10px;" href="/users/register">Register</a>

    <?php endif; ?>
</div>


        </div>
    </div>
</header>