<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="login-body">
  <div class="containers">
    <div class="avatar large">
      <span>&#128100;</span>
    </div>

    <h2 class="signin-title">Log In</h2>
    
    <form id="loginForm" method="POST" action="/users/login" autocomplete="off">
      <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
      <input style="width: 450px;" type="email" name="email" placeholder="Email" class="login-input <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" required>
      
      <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
      <input style="width: 450px;" type="password" name="password" placeholder="Password" class="login-input <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" required>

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
</html>