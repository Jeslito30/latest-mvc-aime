<?php require_once '../app/views/inc/header.php'; ?>
<body class="login-body">
  <div class="containers">
    <div class="avatar large">
      <span>&#128100;</span>
    </div>

    <h2 class="signin-title">Log In</h2>
    
    <?php
    if (!empty($data['email_err']) || !empty($data['password_err'])) {
        echo '<div style="color: red; padding: 10px; border: 1px solid red; margin-bottom: 15px;">';
        if(!empty($data['email_err'])){
            echo '<p>' . htmlspecialchars($data['email_err']) . '</p>';
        }
        if(!empty($data['password_err'])){
            echo '<p>' . htmlspecialchars($data['password_err']) . '</p>';
        }
        echo '</div>';
    }
    ?>

    <form id="loginForm" action="/users/login" method="POST" autocomplete="off">
      <input style="width: 450px;" type="email" name="email" placeholder="Email" class="login-input" required value="<?php echo $data['email']; ?>">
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
      <a href="/users/register">Sign Up</a>
    </div>
  </div>
</body>
<?php require_once '../app/views/inc/footer.php'; ?>
