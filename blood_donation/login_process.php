<?php
// Include configuration file
require_once 'config.php';

// This file only accepts POST requests
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: login.php');
    exit();
}

// Get form data
$email = cleanInput($_POST['email']);
$password = $_POST['password'];

// Validate input
if (empty($email) || empty($password)) {
    setMessage('Please enter both email and password', 'error');
    header('Location: login.php');
    exit();
}

// ==========================================
// CHECK USER IN DATABASE
// ==========================================

// Query to get user by email
$query = "SELECT u.user_id, u.email, u.password, u.role, u.is_active, 
                 dp.full_name, dp.is_verified
          FROM users u
          LEFT JOIN donor_profiles dp ON u.user_id = dp.user_id
          WHERE u.email = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if user exists
if (mysqli_num_rows($result) == 0) {
    setMessage('Invalid email or password', 'error');
    header('Location: login.php');
    exit();
}

// Get user data
$user = mysqli_fetch_assoc($result);

// ==========================================
// VERIFY PASSWORD
// ==========================================

if (!password_verify($password, $user['password'])) {
    setMessage('Invalid email or password', 'error');
    header('Location: login.php');
    exit();
}

// ==========================================
// CHECK IF ACCOUNT IS ACTIVE
// ==========================================

if ($user['is_active'] == 0) {
    setMessage('Your account has been deactivated. Please contact support.', 'error');
    header('Location: login.php');
    exit();
}

// ==========================================
// LOGIN SUCCESS - CREATE SESSION
// ==========================================

// Store user information in session
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['is_verified'] = $user['is_verified'];


// ==========================================
// REDIRECT BASED ON ROLE
// ==========================================

setMessage('Welcome back, ' . $user['full_name'] . '!', 'success');

if ($user['role'] == 'admin') {
    header('Location: admin_dashboard.php');
} elseif ($user['role'] == 'hospital_staff') {
    header('Location: hospital_dashboard.php');
} else {
    // Regular donor
    header('Location: dashboard.php');
}

exit();
?>