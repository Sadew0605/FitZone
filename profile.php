<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = getUserType();
$user = getUserData($user_id);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    if (updateUserProfile($user_id, $full_name, $email, $phone)) {
        $success = "Profile updated successfully!";
        // Refresh user data
        $user = getUserData($user_id);
    } else {
        $error = "Failed to update profile.";
    }
}

// For trainers, handle specialization and bio update
if ($user_type == 'trainer' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_trainer_profile'])) {
    $specialization = $_POST['specialization'];
    $bio = $_POST['bio'];
    
    if (updateTrainerProfile($user_id, $specialization, $bio)) {
        $success = "Trainer profile updated successfully!";
    } else {
        $error = "Failed to update trainer profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>My Profile</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="profile.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" value="<?php echo $user['username']; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo $user['full_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo $user['phone']; ?>">
            </div>
            <div class="form-group">
                <label for="user_type">User Type</label>
                <input type="text" id="user_type" value="<?php echo ucfirst($user['user_type']); ?>" disabled>
            </div>
            <div class="form-group">
                <input type="submit" name="update_profile" value="Update Profile">
            </div>
        </form>
        
        <?php if ($user_type == 'trainer'): ?>
            <?php
            $trainer = $GLOBALS['conn']->query("SELECT * FROM trainers WHERE trainer_id = $user_id")->fetch_assoc();
            ?>
            <h3>Trainer Profile</h3>
            <form action="profile.php" method="POST">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <input type="text" id="specialization" name="specialization" value="<?php echo $trainer['specialization']; ?>">
                </div>
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4"><?php echo $trainer['bio']; ?></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" name="update_trainer_profile" value="Update Trainer Profile">
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>