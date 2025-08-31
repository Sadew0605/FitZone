<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || (getUserType() != 'trainer' && getUserType() != 'admin')) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_queries.php");
    exit();
}

$query_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_type = getUserType();

// Get query details
$stmt = $GLOBALS['conn']->prepare("SELECT q.*, u.full_name as member_name 
                                  FROM queries q 
                                  JOIN users u ON q.member_id = u.user_id 
                                  WHERE q.query_id = ?");
$stmt->bind_param("i", $query_id);
$stmt->execute();
$query = $stmt->get_result()->fetch_assoc();

if (!$query) {
    header("Location: view_queries.php");
    exit();
}

// Get replies
$replies = getReplies($query_id);

// Add a reply
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_text'])) {
    $reply_text = $_POST['reply_text'];
    
    if (addReply($query_id, $user_id, $reply_text)) {
        $success = "Reply added successfully!";
        // Refresh replies
        $replies = getReplies($query_id);
    } else {
        $error = "Failed to add reply.";
    }
}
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
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="query-details">
            <h3><?php echo $query['subject']; ?></h3>
            <p><strong>From:</strong> <?php echo $query['member_name']; ?></p>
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
        
        <?php if ($user_type == 'trainer'): ?>
            <h3>Add Reply</h3>
            <form action="view_query.php?id=<?php echo $query_id; ?>" method="POST">
                <div class="form-group">
                    <label for="reply_text">Your Reply</label>
                    <textarea id="reply_text" name="reply_text" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" value="Submit Reply">
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>