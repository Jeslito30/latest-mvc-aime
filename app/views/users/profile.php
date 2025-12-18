<?php require_once '../app/views/inc/header.php'; ?>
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
<main class="profile-page">

    <a href="<?php echo URLROOT; ?>" class="back-btn">&#8592; Back</a>

    <h1>My Profile</h1>

    <div class="profile-container">

        <div class="profile-avatar">
            <img src="/uploads/avatars/<?php echo htmlspecialchars($data['user']->avatar); ?>" alt="User Avatar">

            <form action="/users/upload" method="POST" enctype="multipart/form-data">
                <input type="file" name="avatar" accept="image/*" required>
                <button type="submit" name="upload_photo" class="upload-btn">Upload Photo</button>
            </form>
        </div>

        <div class="profile-details">
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($data['user']->firstname); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($data['user']->lastname); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($data['user']->email); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($data['user']->mobile ?? '-'); ?></p>

            <a href="/users/edit_profile" class="edit-btn">Edit Profile</a>
        </div>

    </div>

</main>
<?php require_once '../app/views/inc/footer.php'; ?>
