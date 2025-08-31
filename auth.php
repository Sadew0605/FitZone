<?php
require_once 'config.php';

// Register a new user
function registerUser($username, $email, $password, $user_type, $full_name, $phone = null) {
    global $conn;
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, user_type, full_name, phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $hashed_password, $user_type, $full_name, $phone);
    
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        
        // Add to specific user type table
        if ($user_type == 'trainer') {
            $conn->query("INSERT INTO trainers (trainer_id) VALUES ($user_id)");
        } elseif ($user_type == 'member') {
            $conn->query("INSERT INTO members (member_id) VALUES ($user_id)");
        }
        
        return $user_id;
    } else {
        return false;
    }
}

// Login user
function loginUser($username, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT user_id, username, password, user_type FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            return true;
        }
    }
    
    return false;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user type
function getUserType() {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

// Logout user
function logout() {
    session_unset();
    session_destroy();
}

// Get user data
function getUserData($user_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}
?>