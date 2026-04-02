<?php

// Database settings - CHANGE THESE if your setup is different
$db_host = 'localhost';        // Usually 'localhost'
$db_user = 'root';             // Default XAMPP username
$db_pass = '';                 // Default XAMPP password is empty
$db_name = 'blood_donation_system';

// Connect to database
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check if connection worked
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session (this keeps users logged in)
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user's role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Clean user input to prevent hacking
function cleanInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Blood type compatibility - which donors can give to which recipients
function getCompatibleDonors($recipient_blood_type) {
    $compatibility = array(
        'A+' => array('A+', 'A-', 'O+', 'O-'),
        'A-' => array('A-', 'O-'),
        'B+' => array('B+', 'B-', 'O+', 'O-'),
        'B-' => array('B-', 'O-'),
        'AB+' => array('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'),
        'AB-' => array('A-', 'B-', 'AB-', 'O-'),
        'O+' => array('O+', 'O-'),
        'O-' => array('O-')
    );
    
    return $compatibility[$recipient_blood_type];
}

// Set a message to show user
function setMessage($message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

// Display message to user (call this in your pages)
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'];
        
        // Different colors for different message types
        if ($type == 'success') {
            $class = 'alert-success';
        } elseif ($type == 'error') {
            $class = 'alert-danger';
        } elseif ($type == 'warning') {
            $class = 'alert-warning';
        } else {
            $class = 'alert-info';
        }
        
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($_SESSION['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
        
        // Clear the message after showing it
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}
?>