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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['schedule_id'])) {
    $schedule_id = $_POST['schedule_id'];
    
    if (bookClass($user_id, $schedule_id)) {
        $success = "Class booked successfully!";
    } else {
        $error = "Failed to book class. You may have already booked this class.";
    }
}

// Get available schedules
$schedules = $GLOBALS['conn']->query("SELECT s.*, c.class_name, u.full_name as trainer_name 
                                    FROM schedule s 
                                    JOIN classes c ON s.class_id = c.class_id 
                                    JOIN users u ON s.trainer_id = u.user_id
                                    WHERE s.schedule_date >= CURDATE()
                                    AND NOT EXISTS (
                                        SELECT 1 FROM member_schedule ms 
                                        WHERE ms.member_id = $user_id 
                                        AND ms.schedule_id = s.schedule_id
                                    )
                                    ORDER BY s.schedule_date, s.start_time");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Class - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Book a Class</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <h3>Available Classes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class</th>
                    <th>Trainer</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($schedule = $schedules->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $schedule['schedule_id']; ?></td>
                        <td><?php echo $schedule['class_name']; ?></td>
                        <td><?php echo $schedule['trainer_name']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($schedule['schedule_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($schedule['start_time'])) . ' - ' . date('g:i A', strtotime($schedule['end_time'])); ?></td>
                        <td>
                            <form action="book_class.php" method="POST" style="display: inline;">
                                <input type="hidden" name="schedule_id" value="<?php echo $schedule['schedule_id']; ?>">
                                <input type="submit" value="Book" class="button">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>