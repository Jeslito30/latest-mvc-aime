<?php require_once '../app/views/inc/header.php'; ?>
<body class="login-body">
  <div class="containers">
    <div class="avatar">👤</div>
    <h2>Sign Up</h2>
    
    <form id="registrationForm" action="/users/register" method="POST">
        <div class="form-container">
            <div style="margin-right: 50px;" class="form-group">
                <input style="width: 365px;" type="email" name="email" placeholder="Email" required value="<?php echo $data['email']; ?>">
                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                <div class="row">
                    <input type="text" name="firstname" placeholder="First Name" required value="<?php echo $data['firstname']; ?>">
                    <span class="invalid-feedback"><?php echo $data['firstname_err']; ?></span>
                    <input type="text" name="lastname" placeholder="Last Name" required value="<?php echo $data['lastname']; ?>">
                    <span class="invalid-feedback"><?php echo $data['lastname_err']; ?></span>
                </div>
            </div>

            <div style="margin-left: 50px;" class="form-group">
                <div class="row">
                    <input type="password" name="password" id="password" placeholder="Password" required value="<?php echo $data['password']; ?>">
                    <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                    <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm Password" required value="<?php echo $data['confirm_password']; ?>">
                    <span class="invalid-feedback"><?php echo $data['confirm_password_err']; ?></span>
                </div>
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
      Already have Account, <a href="/users/login">Log in</a>
    </div>
  </div>
</body>
<?php require_once '../app/views/inc/footer.php'; ?>
