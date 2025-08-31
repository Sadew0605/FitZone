<?php
require_once 'auth.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_type = getUserType();
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>FitZone Dashboard</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                
                <?php if ($user_type == 'admin'): ?>
                    <li><a href="manage_users.php">Manage Users</a></li>
                    <li><a href="manage_classes.php">Manage Classes</a></li>
                    <li><a href="view_schedules.php">View Schedules</a></li>
                    <li><a href="view_queries.php">View Queries</a></li>
                <?php elseif ($user_type == 'trainer'): ?>
                    <li><a href="my_schedules.php">My Schedules</a></li>
                    <li><a href="create_schedule.php">Create Schedule</a></li>
                    <li><a href="view_queries.php">View Queries</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                <?php else: ?>
                    <li><a href="my_schedules.php">My Schedules</a></li>
                    <li><a href="book_class.php">Book a Class</a></li>
                    <li><a href="my_queries.php">My Queries</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                <?php endif; ?>
                
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
            <p>User Type: <?php echo ucfirst($user_type); ?></p>
            
            <?php if ($user_type == 'admin'): ?>
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Members</h3>
                        <?php
                        $result = $GLOBALS['conn']->query("SELECT COUNT(*) as count FROM users WHERE user_type = 'member'");
                        $row = $result->fetch_assoc();
                        echo "<p>" . $row['count'] . "</p>";
                        ?>
                    </div>
                    <div class="stat-card">
                        <h3>Total Trainers</h3>
                        <?php
                        $result = $GLOBALS['conn']->query("SELECT COUNT(*) as count FROM users WHERE user_type = 'trainer'");
                        $row = $result->fetch_assoc();
                        echo "<p>" . $row['count'] . "</p>";
                        ?>
                    </div>
                    <div class="stat-card">
                        <h3>Open Queries</h3>
                        <?php
                        $result = $GLOBALS['conn']->query("SELECT COUNT(*) as count FROM queries WHERE status = 'open'");
                        $row = $result->fetch_assoc();
                        echo "<p>" . $row['count'] . "</p>";
                        ?>
                    </div>
                </div>
                
            <?php elseif ($user_type == 'trainer'): ?>
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Upcoming Classes</h3>
                        <?php
                        $schedules = getTrainerSchedules($user_id);
                        $upcoming = 0;
                        foreach ($schedules as $schedule) {
                            if (strtotime($schedule['schedule_date'] . ' ' . $schedule['start_time']) > time()) {
                                $upcoming++;
                            }
                        }
                        echo "<p>" . $upcoming . "</p>";
                        ?>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Queries</h3>
                        <?php
                        $result = $GLOBALS['conn']->query("SELECT COUNT(*) as count FROM queries WHERE status = 'open'");
                        $row = $result->fetch_assoc();
                        echo "<p>" . $row['count'] . "</p>";
                        ?>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Booked Classes</h3>
                        <?php
                        $schedules = getMemberSchedules($user_id);
                        $booked = 0;
                        foreach ($schedules as $schedule) {
                            if ($schedule['booking_status'] == 'booked') {
                                $booked++;
                            }
                        }
                        echo "<p>" . $booked . "</p>";
                        ?>
                    </div>
                    <div class="stat-card">
                        <h3>Open Queries</h3>
                        <?php
                        $result = $GLOBALS['conn']->query("SELECT COUNT(*) as count FROM queries WHERE member_id = $user_id AND status = 'open'");
                        $row = $result->fetch_assoc();
                        echo "<p>" . $row['count'] . "</p>";
                        ?>
                    </div>
                </div>
                
                <h3>Membership Plans</h3>
                <div class="membership-plans">
                    <?php
                    $plans = getMembershipPlans();
                    foreach ($plans as $plan): ?>
                        <div class="plan-card">
                            <h4><?php echo $plan['plan_name']; ?></h4>
                            <p class="price">Rs. <?php echo number_format($plan['price'], 2); ?></p>
                            <p><?php echo $plan['description']; ?></p>
                            <ul>
                                <?php
                                $benefits = explode("\n", $plan['benefits']);
                                foreach ($benefits as $benefit) {
                                    echo "<li>" . trim($benefit) . "</li>";
                                }
                                ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>