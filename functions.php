<?php
require_once 'config.php';
require_once 'auth.php';

// Add a new class
function addClass($class_name, $description, $duration, $capacity) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO classes (class_name, description, duration, capacity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $class_name, $description, $duration, $capacity);
    return $stmt->execute();
}

// Get all classes
function getClasses() {
    global $conn;
    $result = $conn->query("SELECT * FROM classes");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Add schedule
function addSchedule($class_id, $trainer_id, $schedule_date, $start_time, $end_time) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO schedule (class_id, trainer_id, schedule_date, start_time, end_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $class_id, $trainer_id, $schedule_date, $start_time, $end_time);
    return $stmt->execute();
}

// Get all schedules
function getSchedules() {
    global $conn;
    $result = $conn->query("SELECT s.*, c.class_name, u.full_name as trainer_name 
                           FROM schedule s 
                           JOIN classes c ON s.class_id = c.class_id 
                           JOIN users u ON s.trainer_id = u.user_id
                           ORDER BY s.schedule_date, s.start_time");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get schedules for a specific trainer
function getTrainerSchedules($trainer_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT s.*, c.class_name 
                           FROM schedule s 
                           JOIN classes c ON s.class_id = c.class_id 
                           WHERE s.trainer_id = ?
                           ORDER BY s.schedule_date, s.start_time");
    $stmt->bind_param("i", $trainer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get schedules for a specific member
function getMemberSchedules($member_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT s.*, c.class_name, u.full_name as trainer_name, ms.status as booking_status
                           FROM member_schedule ms
                           JOIN schedule s ON ms.schedule_id = s.schedule_id
                           JOIN classes c ON s.class_id = c.class_id
                           JOIN users u ON s.trainer_id = u.user_id
                           WHERE ms.member_id = ?
                           ORDER BY s.schedule_date, s.start_time");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Book a class for member
function bookClass($member_id, $schedule_id) {
    global $conn;
    
    // Check if already booked
    $stmt = $conn->prepare("SELECT * FROM member_schedule WHERE member_id = ? AND schedule_id = ?");
    $stmt->bind_param("ii", $member_id, $schedule_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return false; // Already booked
    }
    
    // Book the class
    $stmt = $conn->prepare("INSERT INTO member_schedule (member_id, schedule_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $member_id, $schedule_id);
    return $stmt->execute();
}

// Add a query
function addQuery($member_id, $subject, $message) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO queries (member_id, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $member_id, $subject, $message);
    return $stmt->execute();
}

// Get queries (for trainers and admin)
function getQueries() {
    global $conn;
    $result = $conn->query("SELECT q.*, u.full_name as member_name 
                           FROM queries q 
                           JOIN users u ON q.member_id = u.user_id
                           ORDER BY q.created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get queries for a specific member
function getMemberQueries($member_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT q.*, 
                           (SELECT COUNT(*) FROM replies r WHERE r.query_id = q.query_id) as reply_count
                           FROM queries q 
                           WHERE q.member_id = ?
                           ORDER BY q.created_at DESC");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Add a reply to a query
function addReply($query_id, $trainer_id, $reply_text) {
    global $conn;
    
    // Add the reply
    $stmt = $conn->prepare("INSERT INTO replies (query_id, trainer_id, reply_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $query_id, $trainer_id, $reply_text);
    
    if ($stmt->execute()) {
        // Update query status to answered
        $conn->query("UPDATE queries SET status = 'answered' WHERE query_id = $query_id");
        return true;
    }
    
    return false;
}

// Get replies for a query
function getReplies($query_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT r.*, u.full_name as trainer_name 
                           FROM replies r 
                           JOIN users u ON r.trainer_id = u.user_id
                           WHERE r.query_id = ?
                           ORDER BY r.replied_at");
    $stmt->bind_param("i", $query_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get all trainers
function getTrainers() {
    global $conn;
    $result = $conn->query("SELECT u.user_id, u.full_name, u.email, u.phone, t.specialization, t.bio 
                           FROM users u 
                           JOIN trainers t ON u.user_id = t.trainer_id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get membership plans
function getMembershipPlans() {
    global $conn;
    $result = $conn->query("SELECT * FROM membership_plans");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Update trainer profile
function updateTrainerProfile($trainer_id, $specialization, $bio) {
    global $conn;
    
    $stmt = $conn->prepare("UPDATE trainers SET specialization = ?, bio = ? WHERE trainer_id = ?");
    $stmt->bind_param("ssi", $specialization, $bio, $trainer_id);
    return $stmt->execute();
}

// Update user profile
function updateUserProfile($user_id, $full_name, $email, $phone) {
    global $conn;
    
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ?");
    $stmt->bind_param("sssi", $full_name, $email, $phone, $user_id);
    return $stmt->execute();
}
?>