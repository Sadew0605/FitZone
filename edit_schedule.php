<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_schedules.php");
    exit();
}

$schedule_id = $_GET['id'];
$error = '';
$success = '';

// Get schedule details
$stmt = $GLOBALS['conn']->prepare("SELECT * FROM schedule WHERE schedule_id = ?");
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();

if (!$schedule) {
    header("Location: view_schedules.php");
    exit();
}

// Update schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = $_POST['class_id'];
    $trainer_id = $_POST['trainer_id'];
    $schedule_date = $_POST['schedule_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    $stmt = $GLOBALS['conn']->prepare("UPDATE schedule SET class_id = ?, trainer_id = ?, schedule_date = ?, start_time = ?, end_time = ? WHERE schedule_id = ?");
    $stmt->bind_param("iisssi", $class_id, $trainer_id, $schedule_date, $start_time, $end_time, $schedule_id);
    
    if ($stmt->execute()) {
        $success = "Schedule updated successfully!";
        // Refresh schedule data
        $stmt = $GLOBALS['conn']->prepare("SELECT * FROM schedule WHERE schedule_id = ?");
        $stmt->bind_param("i", $schedule_id);
        $stmt->execute();
        $schedule = $stmt->get_result()->fetch_assoc();
    } else {
        $error = "Failed to update schedule.";
    }
}

// Get classes and trainers for dropdowns
$classes = getClasses();
$trainers = getTrainers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Edit Schedule</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="edit_schedule.php?id=<?php echo $schedule_id; ?>" method="POST">
            <div class="form-group">
                <label for="class_id">Class</label>
                <select id="class_id" name="class_id" required>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['class_id']; ?>" <?php echo $class['class_id'] == $schedule['class_id'] ? 'selected' : ''; ?>>
                            <?php echo $class['class_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="trainer_id">Trainer</label>
                <select id="trainer_id" name="trainer_id" required>
                    <?php foreach ($trainers as $trainer): ?>
                        <option value="<?php echo $trainer['user_id']; ?>" <?php echo $trainer['user_id'] == $schedule['trainer_id'] ? 'selected' : ''; ?>>
                            <?php echo $trainer['full_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="schedule_date">Date</label>
                <input type="date" id="schedule_date" name="schedule_date" value="<?php echo $schedule['schedule_date']; ?>" required>
            </div>
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="time" id="start_time" name="start_time" value="<?php echo $schedule['start_time']; ?>" required>
            </div>
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="time" id="end_time" name="end_time" value="<?php echo $schedule['end_time']; ?>" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Update Schedule">
                <a href="view_schedules.php" class="button">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>