<?php
session_start();
require_once 'config/db_connect.php';

$errors = [];

// Preserve optional return parameter for redirect after login
$return_param = '';
if (!empty($_GET['return'])) {
    $return_param = $_GET['return'];
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  // if return was POSTed include it
  if (!empty($_POST['return'])) {
    $return_param = $_POST['return'];
  }

  // Validate input
  if($email === '' || $password === ''){
    $errors[] = 'Email and password are required.';
  }

  if(empty($errors)){
    try {
    
      $table_check = $pdo->query("SHOW TABLES LIKE 'admins'");
      if($table_check->rowCount() > 0) {
        $stmt = $pdo->prepare('SELECT admin_id, username, password, full_name, role, is_active FROM admins WHERE username = ? OR email = ?');
        $stmt->execute([$email, $email]);
        $admin = $stmt->fetch();
        
        if($admin && password_verify($password, $admin['password'])){
          if(!$admin['is_active']){
            $errors[] = 'Your admin account has been deactivated.';
          } else {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            
            $stmt = $pdo->prepare('UPDATE admins SET last_login = NOW() WHERE admin_id = ?');
            $stmt->execute([$admin['admin_id']]);
            
            header('Location: admin/dashboard.php');
            exit;
          }
        } else {
          $admin_found = false;
        }
      } else {
        $admin_found = false;
      }
      
      if(!isset($admin_found) || !$admin_found) {
        $stmt = $pdo->prepare('SELECT user_id, password, firstname, lastname, email FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])){
          $_SESSION['user_id'] = $user['user_id'];
          $_SESSION['email'] = $user['email'];
          $_SESSION['firstname'] = $user['firstname'];
          $_SESSION['lastname'] = $user['lastname'];
          // If a safe return URL is provided (no external host), redirect there
          if (!empty($return_param) && strpos($return_param, 'http') === false && strpos($return_param, '//') === false) {
            header('Location: ' . $return_param);
          } else {
            header('Location: tours.php');
          }
          exit;
        } else {
          $errors[] = 'Invalid credentials.';
        }
      }
    } catch (PDOException $e) {
      // If there's a database error, still try user login
      $stmt = $pdo->prepare('SELECT user_id, password, firstname, lastname, email FROM users WHERE email = ?');
      $stmt->execute([$email]);
      $user = $stmt->fetch();
      
      if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        if (!empty($return_param) && strpos($return_param, 'http') === false && strpos($return_param, '//') === false) {
          header('Location: ' . $return_param);
        } else {
          header('Location: banner.php');
        }
        exit;
      } else {
        $errors[] = 'Invalid credentials.';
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
  <title>Log In</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
  <div class="containers">
    <div class="avatar large">
      <span>&#128100;</span>
    </div>

    <h2 class="signin-title">Log In</h2>
    
    <?php
    // Display success message (usually from successful registration)
    if (isset($_SESSION['success'])) {
        echo '<div style="color: green; padding: 10px; border: 1px solid green; margin-bottom: 15px;">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    // Display errors from form validation
    if (!empty($errors)) {
        echo '<div style="color: red; padding: 10px; border: 1px solid red; margin-bottom: 15px;">';
        foreach ($errors as $error) {
            echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
    }
    ?>

    <form id="loginForm" method="POST" autocomplete="off">
      <?php if (!empty($return_param)): ?>
        <input type="hidden" name="return" value="<?php echo htmlspecialchars($return_param); ?>">
      <?php endif; ?>
      <input style="width: 450px;" type="email" name="email" placeholder="Email" class="login-input" required>
      <input style="width: 450px;" type="password" name="password" placeholder="Password" class="login-input" required>

      <div class="forgot-password">
        <a href="#">Forget Your Password?</a>
      </div>

      <button type="submit" class="btn signin-btn">Log In</button>
    </form>

    <div class="divider">
      <hr>
      <span>or</span>
      <hr>
    </div>

    <div class="social-login">
      <a href="#" title="Sign in with Google">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google">
      </a>
      <a href="#" title="Sign in with Facebook">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/facebook/facebook-original.svg" alt="Facebook">
      </a>
      <a href="#" title="Sign in with LinkedIn">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linkedin/linkedin-original.svg" alt="LinkedIn">
      </a>
    </div>

    <div class="signup-link">
      Don't have an Account? 
      <a href="register.php">Sign Up</a>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>