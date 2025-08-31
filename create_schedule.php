<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'trainer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = $_POST['class_id'];
    $schedule_date = $_POST['schedule_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    if (addSchedule($class_id, $user_id, $schedule_date, $start_time, $end_time)) {
        $success = "Schedule created successfully!";
    } else {
        $error = "Failed to create schedule.";
    }
}

$classes = getClasses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Schedule - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Create New Schedule</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="create_schedule.php" method="POST">
            <div class="form-group">
                <label for="class_id">Class</label>
                <select id="class_id" name="class_id" required>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['class_id']; ?>"><?php echo $class['class_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="schedule_date">Date</label>
                <input type="date" id="schedule_date" name="schedule_date" required>
            </div>
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="time" id="start_time" name="start_time" required>
            </div>
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="time" id="end_time" name="end_time" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Create Schedule">
            </div>
        </form>
    </div>
</body>
</html>