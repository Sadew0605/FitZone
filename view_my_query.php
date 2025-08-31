<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'member') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_queries.php");
    exit();
}

$query_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get query details
$stmt = $GLOBALS['conn']->prepare("SELECT * FROM queries WHERE query_id = ? AND member_id = ?");
$stmt->bind_param("ii", $query_id, $user_id);
$stmt->execute();
$query = $stmt->get_result()->fetch_assoc();

if (!$query) {
    header("Location: my_queries.php");
    exit();
}

// Get replies
$replies = getReplies($query_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Query - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Query Details</h2>
        
        <div class="query-details">
            <h3><?php echo $query['subject']; ?></h3>
            <p><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($query['created_at'])); ?></p>
            <p><strong>Status:</strong> <?php echo ucfirst($query['status']); ?></p>
            <div class="message">
                <?php echo nl2br($query['message']); ?>
            </div>
        </div>
        
        <h3>Replies</h3>
        <?php if (empty($replies)): ?>
            <p>No replies yet.</p>
        <?php else: ?>
            <?php foreach ($replies as $reply): ?>
                <div class="reply">
                    <p><strong><?php echo $reply['trainer_name']; ?></strong> on <?php echo date('M j, Y g:i A', strtotime($reply['replied_at'])); ?></p>
                    <div class="reply-text">
                        <?php echo nl2br($reply['reply_text']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <a href="my_queries.php" class="button">Back to My Queries</a>
    </div>
</body>
</html>