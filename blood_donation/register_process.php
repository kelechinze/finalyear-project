<?php
// Include configuration file
require_once 'config.php';

// This file only accepts POST requests (form submissions)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: register.php');
    exit();
}

// Get all form data and clean it
$full_name = cleanInput($_POST['full_name']);
$email = cleanInput($_POST['email']);
$phone_number = cleanInput($_POST['phone_number']);
$date_of_birth = cleanInput($_POST['date_of_birth']);
$gender = cleanInput($_POST['gender']);
$blood_type = cleanInput($_POST['blood_type']);
$address = cleanInput($_POST['address']);
$city = cleanInput($_POST['city']);
$state = cleanInput($_POST['state']);
$password = $_POST['password']; // Don't clean password, we'll hash it
$confirm_password = $_POST['confirm_password'];

// ==========================================
// VALIDATION (Check if data is correct)
// ==========================================

$errors = array();

// Check if all required fields are filled
if (empty($full_name)) {
    $errors[] = "Full name is required";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($phone_number)) {
    $errors[] = "Phone number is required";
}

if (empty($date_of_birth)) {
    $errors[] = "Date of birth is required";
}

if (empty($gender)) {
    $errors[] = "Gender is required";
}

if (empty($blood_type)) {
    $errors[] = "Blood type is required";
}

if (empty($address)) {
    $errors[] = "Address is required";
}

if (empty($city)) {
    $errors[] = "City is required";
}

if (empty($state)) {
    $errors[] = "State is required";
}

if (empty($password)) {
    $errors[] = "Password is required";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

// Calculate age from date of birth
$dob = new DateTime($date_of_birth);
$today = new DateTime();
$age = $today->diff($dob)->y;

if ($age < 18) {
    $errors[] = "You must be at least 18 years old to register as a donor";
}

// If there are errors, go back to registration form
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: register.php');
    exit();
}

// ==========================================
// CHECK IF EMAIL ALREADY EXISTS
// ==========================================

$check_email_query = "SELECT user_id FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $check_email_query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    setMessage('This email is already registered. Please login or use a different email.', 'error');
    header('Location: register.php');
    exit();
}

// ==========================================
// CREATE USER ACCOUNT
// ==========================================

// Hash the password (encrypt it for security)
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert into users table
$insert_user_query = "INSERT INTO users (email, password, role, is_active) 
                      VALUES (?, ?, 'donor', 1)";

$stmt = mysqli_prepare($conn, $insert_user_query);
mysqli_stmt_bind_param($stmt, "ss", $email, $password_hash);

if (!mysqli_stmt_execute($stmt)) {
    setMessage('Registration failed. Please try again.', 'error');
    header('Location: register.php');
    exit();
}

// Get the ID of the user we just created
$user_id = mysqli_insert_id($conn);

// ==========================================
// CREATE DONOR PROFILE
// ==========================================

$insert_donor_query = "INSERT INTO donor_profiles 
                       (user_id, full_name, phone_number, blood_type, date_of_birth, 
                        gender, address, city, state, is_available, is_verified) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 0)";

$stmt = mysqli_prepare($conn, $insert_donor_query);
mysqli_stmt_bind_param($stmt, "issssssss", 
    $user_id, 
    $full_name, 
    $phone_number, 
    $blood_type, 
    $date_of_birth, 
    $gender, 
    $address, 
    $city, 
    $state
);

if (mysqli_stmt_execute($stmt)) {
    // Success! Registration complete
    setMessage('Registration successful! Please note that your account needs to be verified by medical staff before you can be contacted for donations.', 'success');
    header('Location: login.php');
    exit();
} else {
    // If donor profile creation fails, delete the user account
    $delete_user_query = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $delete_user_query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    
    setMessage('Registration failed. Please try again.', 'error');
    header('Location: register.php');
    exit();
}

// Close database connection
mysqli_close($conn);
?>