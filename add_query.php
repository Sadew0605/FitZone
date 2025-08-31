<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'member') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    if (addQuery($user_id, $subject, $message)) {
        $success = "Query submitted successfully!";
        // Clear form
        $subject = $message = '';
    } else {
        $error = "Failed to submit query.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Query - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Add New Query</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="add_query.php" method="POST">
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="<?php echo isset($subject) ? $subject : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required><?php echo isset($message) ? $message : ''; ?></textarea>
            </div>
            <div class="form-group">
                <input type="submit" value="Submit Query">
                <a href="my_queries.php" class="button">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>