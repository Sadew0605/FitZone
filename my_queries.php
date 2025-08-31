<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'member') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$queries = getMemberQueries($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Queries - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>My Queries</h2>
        
        <a href="add_query.php" class="button">Add New Query</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Replies</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($queries as $query): ?>
                    <tr>
                        <td><?php echo $query['query_id']; ?></td>
                        <td><?php echo $query['subject']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($query['created_at'])); ?></td>
                        <td><?php echo ucfirst($query['status']); ?></td>
                        <td><?php echo $query['reply_count']; ?></td>
                        <td>
                            <a href="view_my_query.php?id=<?php echo $query['query_id']; ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>