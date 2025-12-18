<?php
session_start();
require_once 'config/db_connect.php';

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $firstname = trim($_POST['firstname'] ?? '');
  $lastname = trim($_POST['lastname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['confirm_password'] ?? '';

  // Validate required fields
  if($firstname === '' || $lastname === '' || $email === '' || $password === ''){
    $errors[] = 'All required fields must be filled.';
  }
  
  // Validate email format
  if($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors[] = 'Invalid email address.';
  }
  
  // Validate password strength
  if($password !== '') {
    $passwordRegex = '/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';
    if (!preg_match($passwordRegex, $password)) {
      $errors[] = 'Password must contain at least 8 characters, one uppercase letter, one number, and one special character.';
    }
  }
  
  // Validate mobile number (exactly 11 digits)
  $mobile = $_POST['mobile'] ?? '';
  if($mobile !== '' && !preg_match('/^\d{11}$/', $mobile)) {
    $errors[] = 'Mobile number must be exactly 11 digits.';
  }

  // Check for existing email and insert if no errors
  if(empty($errors)){
    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    
    if($stmt->fetch()){
      $errors[] = 'Email is already registered.';
    } else {
      // Hash password and prepare insert
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
      $gender = htmlspecialchars($_POST['gender'] ?? '');
      $nationality = htmlspecialchars($_POST['nationality'] ?? '');
      $country = htmlspecialchars($_POST['country'] ?? '');
      $city = htmlspecialchars($_POST['city'] ?? '');
      $address = htmlspecialchars($_POST['address'] ?? '');
      $mobile = htmlspecialchars($_POST['mobile'] ?? '');
      
      $stmt = $pdo->prepare('INSERT INTO users (firstname, lastname, email, password, dob, gender, nationality, country, city, address, mobile) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
      
      if($stmt->execute([$firstname, $lastname, $email, $hash, $dob, $gender, $nationality, $country, $city, $address, $mobile])){
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['email'] = $email;
        $_SESSION['firstname'] = $firstname;
        $_SESSION['lastname'] = $lastname;
        $_SESSION['success'] = 'Registration successful! Welcome!';
        header('Location: banner.php');
        exit;
      } else {
        $errors[] = 'Registration failed. Please try again.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel="stylesheet" href="css/style.css">
</head> 
<body class="login-body">
  <div class="containers">
    <div class="avatar">👤</div>
    <h2>Sign Up</h2>
    
    <?php
    // Display errors from validation
    if (!empty($errors)) {
        echo '<div style="color: red; padding: 10px; border: 1px solid red; margin-bottom: 15px;">';
        foreach ($errors as $error) {
            echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
    }
    ?>

    <form id="registrationForm" method="POST">
        <div class="form-container">
            <div style="margin-right: 50px;" class="form-group">
                <input style="width: 365px;" type="email" name="email" placeholder="Email" required>
                <div class="row">
                    <input type="text" name="firstname" placeholder="First Name" required>
                    <input type="text" name="lastname" placeholder="Last Name" required>
                </div>
                <div class="row">
                    <input type="date" name="dob" placeholder="Date of Birth">
                    <input type="text" name="gender" placeholder="Gender">
                </div>
                <input style="width: 365px;" type="text" name="nationality" placeholder="Nationality">
            </div>

            <div style="margin-left: 50px;" class="form-group">
                <div class="row">
                    <input type="text" name="country" placeholder="Country/Region">
                    <input type="text" name="city" placeholder="City">
                </div>
                <input style="width: 365px;" type="text" name="address" placeholder="Address">
                <input style="width: 365px;" type="text" name="mobile" placeholder="Mobile #" inputmode="numeric" maxlength="11" pattern="\d{11}" required>
                <div class="row">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm Password" required>
                </div>
                <div id="password-strength" class="password-strength"></div>
                <ul class="password-requirements">
                    <li class="password-requirement" data-rule="length">At least 8 characters</li>
                    <li class="password-requirement" data-rule="uppercase">One uppercase letter</li>
                    <li class="password-requirement" data-rule="number">One number</li>
                    <li class="password-requirement" data-rule="special">One special character</li>
                </ul>
            </div>
        </div>

        <div class="checkbox">
            <input type="checkbox" id="terms" required>
            <label for="terms">I have read and agree to the <a href="#">Terms of Service</a>  and <a href="#">Privacy Policy.</a>
            </label>
        </div>

        <button type="submit" class="btn">Create Account</button>
    </form>
    
    <div class="login-link">
      Already have Account, <a href="login.php">Log in</a>
    </div>
  </div>

  <script src="script.js"></script>
  
  

</body>
</html>