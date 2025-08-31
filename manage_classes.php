<?php
require_once 'auth.php';
require_once 'functions.php';

if (!isLoggedIn() || getUserType() != 'admin') {
    header("Location: login.php");
    exit();
}

// Add a new class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_class'])) {
    $class_name = $_POST['class_name'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $capacity = $_POST['capacity'];
    
    if (addClass($class_name, $description, $duration, $capacity)) {
        $success = "Class added successfully!";
    } else {
        $error = "Failed to add class.";
    }
}

$classes = getClasses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'dashboard.php'; ?>
    
    <div class="main-content">
        <h2>Manage Classes</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <h3>Add New Class</h3>
        <form action="manage_classes.php" method="POST">
            <div class="form-group">
                <label for="class_name">Class Name</label>
                <input type="text" id="class_name" name="class_name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="duration">Duration (minutes)</label>
                <input type="number" id="duration" name="duration" required>
            </div>
            <div class="form-group">
                <label for="capacity">Capacity</label>
                <input type="number" id="capacity" name="capacity" required>
            </div>
            <div class="form-group">
                <input type="submit" name="add_class" value="Add Class">
            </div>
        </form>
        
        <h3>All Classes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Capacity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $class): ?>
                    <tr>
                        <td><?php echo $class['class_id']; ?></td>
                        <td><?php echo $class['class_name']; ?></td>
                        <td><?php echo $class['description']; ?></td>
                        <td><?php echo $class['duration']; ?> mins</td>
                        <td><?php echo $class['capacity']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>