<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || (getUserType() != 'trainer' && getUserType() != 'admin')) {
    header("Location: login.php");
    exit();
}

$queries = getQueries();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Queries - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Member Queries</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($queries as $query): ?>
                    <tr>
                        <td><?php echo $query['query_id']; ?></td>
                        <td><?php echo $query['member_name']; ?></td>
                        <td><?php echo $query['subject']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($query['created_at'])); ?></td>
                        <td><?php echo ucfirst($query['status']); ?></td>
                        <td>
                            <a href="view_query.php?id=<?php echo $query['query_id']; ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>