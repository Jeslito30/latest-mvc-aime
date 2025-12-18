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

// Handle return URL (safe)
$return_url = 'my-profile.php';
if (!empty($_GET['return']) && strpos($_GET['return'], 'http') === false && strpos($_GET['return'], '//') === false) {
    $return_url = $_GET['return'];
}

// Fetch current user data
try {
    $stmt = $pdo->prepare("SELECT firstname, lastname, email, mobile AS phone, dob, gender, nationality, country, city, address FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if (!$user) {
        echo "User not found.";
        exit;
    }
} catch (PDOException $e) {
    echo "Error fetching profile: " . $e->getMessage();
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $nationality = trim($_POST['nationality'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Basic validation
    if ($firstname === '' || $lastname === '' || $email === '') {
        $error_msg = 'First name, last name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please enter a valid email address.';
    } else {
        try {
            // Optional: check if email is used by another user
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
            $stmt->execute([$email, $userId]);
            $existing = $stmt->fetch();
            if ($existing) {
                $error_msg = 'The provided email is already used by another account.';
            } else {
                $update = $pdo->prepare("UPDATE users SET firstname = ?, lastname = ?, email = ?, mobile = ?, dob = ?, gender = ?, nationality = ?, country = ?, city = ?, address = ? WHERE user_id = ?");
                $update->execute([$firstname, $lastname, $email, $phone, $dob, $gender, $nationality, $country, $city, $address, $userId]);

                // Update session firstname for display
                $_SESSION['firstname'] = $firstname;

                // Redirect back to profile with success flag
                header('Location: my-profile.php?updated=1');
                exit;
            }
        } catch (PDOException $e) {
            $error_msg = 'Database error: ' . $e->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    body { 
        font-family: 'Montserrat', sans-serif; 
        background: #f0f2f5; 
        margin:0; 
    }
    .edit-page { 
        max-width: 900px; margin: 60px auto; 
        background: #fff; padding: 28px; 
        border-radius: 12px; 
        box-shadow: 0 6px 30px rgba(0,0,0,0.08); 
    }
    h1 { 
        text-align:center; 
        margin-bottom: 18px; 
    }
    form .row { 
        display:flex; 
        gap: 40px;
        margin-bottom:12px;
        margin-left: 10px; 
        margin-right: 10px; 
    }
    form .col { 
        flex:1; 
    }
    label { 
        display:block; 
        font-weight:600; 
        margin-bottom:6px; color:#333; 
    }
    input[type=text], input[type=email], input[type=date], select, textarea { width:100%; padding:10px 12px; border:1px solid #e6e6e6; border-radius:8px; }
    .actions { 
        text-align: right; 
        margin-top:16px; 
    }
    .btn { 
        background:#FFD600; 
        border:none; 
        padding:10px 18px; 
        border-radius:8px; 
        font-weight:700; 
        cursor:pointer; }
    .btn.secondary { 
        background:#f0f0f0; 
        color:#333; 
        margin-right:10px; 
    }
    .msg { 
        color:green; 
        text-align:center; 
        font-weight:700; 
        margin-bottom:10px; 
    }
    .error { 
        color:red; 
        text-align:center; 
        font-weight:700; 
        margin-bottom:10px; 
    }
    textarea { 
        min-height:80px; 
    }
    @media (max-width:600px){ form .row { flex-direction:column; } }
</style>
</head>
<body>
<div class="edit-page">
    <h1>Edit Profile</h1>
    <?php if ($success_msg) echo '<div class="msg">' . htmlspecialchars($success_msg) . '</div>'; ?>
    <?php if ($error_msg) echo '<div class="error">' . htmlspecialchars($error_msg) . '</div>'; ?>

    <form method="POST" action="">
        <div class="row">
            <div class="col">
                <label for="firstname">First name</label>
                <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>">
            </div>
            <div class="col">
                <label for="lastname">Last name</label>
                <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>
            <div class="col">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="dob">Date of birth</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="" <?php echo ($user['gender'] == '') ? 'selected' : ''; ?>>Prefer not to say</option>
                    <option value="Male" <?php echo ($user['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($user['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($user['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="nationality">Nationality</label>
                <input type="text" id="nationality" name="nationality" value="<?php echo htmlspecialchars($user['nationality'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="city">City</label>
                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
            </div>
        </div>

        <div class="actions">
            <a href="<?php echo htmlspecialchars($return_url); ?>" class="btn secondary">Cancel</a>
            <button type="submit" name="save_profile" class="btn">Save Changes</button>
        </div>
    </form>
</div>
</body>
</html>