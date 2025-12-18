<?php
require_once "config/db_connect.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Show success message if redirected after edit
if (!empty($_GET['updated']) && $_GET['updated'] == '1') {
    $success_msg = "Profile updated successfully.";
}

/* ---------------------------------------------------------
   HANDLE RETURN URL
--------------------------------------------------------- */
$return_url = 'banner.php'; // default fallback
if (!empty($_GET['return']) && strpos($_GET['return'], 'http') === false && strpos($_GET['return'], '//') === false) {
    $return_url = $_GET['return'];
}

/* ---------------------------------------------------------
   HANDLE AVATAR UPLOAD
--------------------------------------------------------- */
if (isset($_POST['upload_photo']) && isset($_FILES['avatar'])) {

    $file = $_FILES['avatar'];
    $fileName = time() . "_" . basename($file['name']);
    $targetDir = "uploads/avatars/";
    $targetFile = $targetDir . $fileName;

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/webp"];

    if (!in_array($file['type'], $allowedTypes)) {
        $error_msg = "Only JPG, PNG, and WEBP files are allowed.";
    } else {
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE user_id = ?");
                $stmt->execute([$fileName, $userId]);
                $success_msg = "Profile photo updated!";
            } catch (PDOException $e) {
                $error_msg = "Database error: " . $e->getMessage();
            }
        } else {
            $error_msg = "Failed to upload image.";
        }
    }
}

/* ---------------------------------------------------------
   FETCH USER DETAILS
--------------------------------------------------------- */
try {
    $stmt = $pdo->prepare("
        SELECT 
            firstname,
            lastname,
            email,
            mobile AS phone,
            dob,
            gender,
            nationality,
            country,
            city,
            address,
            avatar
        FROM users 
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "User not found.";
        exit;
    }

    $avatar = $user['avatar'] 
        ? "uploads/avatars/" . $user['avatar'] 
        : "default-avatar.png"; // fallback default image

} catch (PDOException $e) {
    echo "Error fetching profile: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Montserrat', sans-serif; background: #f0f2f5; margin:0; }

    .profile-page {
        max-width: 950px;
        margin: 80px auto;
        background: #fff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        position: relative;
    }

    .profile-page h1 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .profile-container {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }

    .profile-avatar {
        text-align: center;
        margin-top: -40px; /* move avatar slightly up */
    }

    .profile-avatar img {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #FFD600;
        margin-bottom: 40px;
    }

    .profile-details {
        flex: 2 1 400px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .profile-details p {
        font-size: 17px;
        padding: 14px;
        border-radius: 8px;
        background: #fafafa;
        border-left: 4px solid #FFD600;
        color: #444;
    }

    .profile-details p strong {
        color: #111;
    }

    .edit-btn, .upload-btn, .back-btn {
        padding: 12px 22px;
        background: #FFD600;
        color: #000;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: .3s;
        display: inline-block;
    }

    .back-btn {
        position: absolute;
        top: 20px;
        left: 30px;
    }

    .edit-btn:hover, .upload-btn:hover, .back-btn:hover {
        background: #e6c200;
    }

    input[type="file"] {
        margin-top: 12px;
    }

    .msg, .error {
        text-align:center;
        font-weight:bold;
        margin-bottom:10px;
    }

    .msg { color:green; }
    .error { color:red; }
</style>
</head>
<body>

<main class="profile-page">

    <!-- Back Button -->
    <?php if(!empty($return_url)): ?>
        <a href="<?php echo htmlspecialchars($return_url); ?>" class="back-btn">&#8592; Back</a>
    <?php endif; ?>

    <h1>My Profile</h1>

    <?php if (!empty($success_msg)) echo "<div class='msg'>$success_msg</div>"; ?>
    <?php if (!empty($error_msg)) echo "<div class='error'>$error_msg</div>"; ?>

    <div class="profile-container">

        <div class="profile-avatar">
            <img src="<?php echo htmlspecialchars($avatar); ?>" alt="User Avatar">

            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="avatar" accept="image/*" required>
                <button type="submit" name="upload_photo" class="upload-btn">Upload Photo</button>
            </form>
        </div>

        <div class="profile-details">
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? '-'); ?></p>

            <a href="edit-profile.php" class="edit-btn">Edit Profile</a>
        </div>

    </div>

</main>

</body>
</html>
