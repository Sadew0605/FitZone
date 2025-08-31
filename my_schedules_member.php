<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'member') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$schedules = getMemberSchedules($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedules - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>My Booked Classes</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class</th>
                    <th>Trainer</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $schedule): ?>
                    <tr>
                        <td><?php echo $schedule['schedule_id']; ?></td>
                        <td><?php echo $schedule['class_name']; ?></td>
                        <td><?php echo $schedule['trainer_name']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($schedule['schedule_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($schedule['start_time'])) . ' - ' . date('g:i A', strtotime($schedule['end_time'])); ?></td>
                        <td><?php echo ucfirst($schedule['booking_status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>