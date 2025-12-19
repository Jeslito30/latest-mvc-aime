<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel="stylesheet" href="/css/style.css">
</head> 
<body class="login-body">
  <div class="containers">
    <div class="avatar">👤</div>
    <h2>Sign Up</h2>
    
    <form id="registrationForm" method="POST" action="/users/register">
        <div class="form-container">
            <div style="margin-right: 50px;" class="form-group">
                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                <input style="width: 365px;" type="email" name="email" placeholder="Email" class="<?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" required>
                
                <div class="row">
                    <div>
                        <span class="invalid-feedback"><?php echo $data['firstname_err']; ?></span>
                        <input type="text" name="firstname" placeholder="First Name" class="<?php echo (!empty($data['firstname_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['firstname']; ?>" required>
                    </div>
                    <div>
                        <span class="invalid-feedback"><?php echo $data['lastname_err']; ?></span>
                        <input type="text" name="lastname" placeholder="Last Name" class="<?php echo (!empty($data['lastname_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['lastname']; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <input type="date" name="dob" placeholder="Date of Birth" value="<?php echo $data['dob']; ?>">
                    <input type="text" name="gender" placeholder="Gender" value="<?php echo $data['gender']; ?>">
                </div>
                <input style="width: 365px;" type="text" name="nationality" placeholder="Nationality" value="<?php echo $data['nationality']; ?>">
            </div>

            <div style="margin-left: 50px;" class="form-group">
                <div class="row">
                    <input type="text" name="country" placeholder="Country/Region" value="<?php echo $data['country']; ?>">
                    <input type="text" name="city" placeholder="City" value="<?php echo $data['city']; ?>">
                </div>
                <input style="width: 365px;" type="text" name="address" placeholder="Address" value="<?php echo $data['address']; ?>">
                
                <span class="invalid-feedback"><?php echo $data['mobile_err']; ?></span>
                <input style="width: 365px;" type="text" name="mobile" placeholder="Mobile #" inputmode="numeric" maxlength="11" pattern="\d{11}" class="<?php echo (!empty($data['mobile_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['mobile']; ?>" required>
                
                <div class="row">
                    <div>
                        <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                        <input type="password" name="password" id="password" placeholder="Password" class="<?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" required>
                    </div>
                    <div>
                        <span class="invalid-feedback"><?php echo $data['confirm_password_err']; ?></span>
                        <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm Password" class="<?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_password']; ?>" required>
                    </div>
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
</html>