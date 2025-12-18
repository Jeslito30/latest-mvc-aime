<?php require_once '../app/views/inc/header.php'; ?>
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
<div class="edit-page">
    <h1>Edit Profile</h1>
    
    <form method="POST" action="/users/edit_profile">
        <div class="row">
            <div class="col">
                <label for="firstname">First name</label>
                <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($data['firstname']); ?>">
                <span class="invalid-feedback"><?php echo $data['firstname_err']; ?></span>
            </div>
            <div class="col">
                <label for="lastname">Last name</label>
                <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($data['lastname']); ?>">
                <span class="invalid-feedback"><?php echo $data['lastname_err']; ?></span>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>">
                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
            </div>
            <div class="col">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="mobile" value="<?php echo htmlspecialchars($data['mobile'] ?? ''); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="dob">Date of birth</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($data['dob'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="" <?php echo ($data['gender'] == '') ? 'selected' : ''; ?>>Prefer not to say</option>
                    <option value="Male" <?php echo ($data['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($data['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($data['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="nationality">Nationality</label>
                <input type="text" id="nationality" name="nationality" value="<?php echo htmlspecialchars($data['nationality'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($data['country'] ?? ''); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="city">City</label>
                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($data['city'] ?? ''); ?>">
            </div>
            <div class="col">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($data['address'] ?? ''); ?>">
            </div>
        </div>

        <div class="actions">
            <a href="/users/profile" class="btn secondary">Cancel</a>
            <button type="submit" name="save_profile" class="btn">Save Changes</button>
        </div>
    </form>
</div>
<?php require_once '../app/views/inc/footer.php'; ?>
