<?php
// Include configuration file
require_once 'config.php';

// Make sure user is logged in
requireLogin();

// Get user role to determine which dashboard to use
$user_role = getUserRole();
$back_link = ($user_role == 'admin') ? 'admin_dashboard.php' : 'dashboard.php';
$sidebar_title = ($user_role == 'admin') ? 'Admin Panel' : 'Blood Donor';
$sidebar_icon = ($user_role == 'admin') ? 'shield-check' : 'droplet-fill';
$sidebar_gradient = ($user_role == 'admin') ? 'linear-gradient(135deg, #2c3e50 0%, #34495e 100%)' : 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = array();
    
    if (empty($current_password)) {
        $errors[] = "Current password is required";
    }
    
    if (empty($new_password)) {
        $errors[] = "New password is required";
    } elseif (strlen($new_password) < 8) {
        $errors[] = "New password must be at least 8 characters long";
    }
    
    if ($new_password !== $confirm_password) {
        $errors[] = "New passwords do not match";
    }
    
    if (empty($errors)) {
        // Get current password from database
        $user_id = $_SESSION['user_id'];
        $query = "SELECT password FROM users WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        // Verify current password
        if (password_verify($current_password, $user['password'])) {
            // Update password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "si", $new_password_hash, $user_id);
            
            if (mysqli_stmt_execute($stmt)) {
                setMessage('Password changed successfully!', 'success');
                header('Location: ' . $back_link);
                exit();
            } else {
                $errors[] = "Error updating password. Please try again.";
            }
        } else {
            $errors[] = "Current password is incorrect";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: <?php echo $sidebar_gradient; ?>;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .password-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3">
                    <h4 class="mb-4">
                        <i class="bi bi-<?php echo $sidebar_icon; ?>"></i> <?php echo $sidebar_title; ?>
                    </h4>
                    <nav class="nav flex-column">
                        <?php if ($user_role == 'admin'): ?>
                            <a class="nav-link" href="admin_dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                            <a class="nav-link" href="admin_dashboard.php">
                                <i class="bi bi-people"></i> Manage Donors
                            </a>
                            <a class="nav-link active" href="change_password.php">
                                <i class="bi bi-key"></i> Change Password
                            </a>
                        <?php else: ?>
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                            <a class="nav-link" href="profile.php">
                                <i class="bi bi-person"></i> My Profile
                            </a>
                            <a class="nav-link active" href="change_password.php">
                                <i class="bi bi-key"></i> Change Password
                            </a>
                        <?php endif; ?>
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> Home
                        </a>
                        <hr class="text-white">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-4 py-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2>Change Password</h2>
                        <p class="text-muted mb-0">Update your account password</p>
                    </div>
                    <a href="<?php echo $back_link; ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

                <!-- Display errors -->
                <?php
                if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                    echo '<strong>Please fix the following errors:</strong><ul class="mb-0 mt-2">';
                    foreach ($_SESSION['errors'] as $error) {
                        echo '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '</ul>';
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    echo '</div>';
                    unset($_SESSION['errors']);
                }
                ?>

                <!-- Password Change Form -->
                <div class="password-card">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock-fill text-primary" style="font-size: 4rem;"></i>
                    </div>

                    <form action="change_password.php" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-bold">
                                Current Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control form-control-lg" 
                                   id="current_password" name="current_password" 
                                   placeholder="Enter your current password" required>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-bold">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control form-control-lg" 
                                   id="new_password" name="new_password" 
                                   placeholder="Enter new password" required>
                            <small class="text-muted">At least 8 characters</small>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label fw-bold">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control form-control-lg" 
                                   id="confirm_password" name="confirm_password" 
                                   placeholder="Re-enter new password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-key"></i> Update Password
                            </button>
                        </div>
                    </form>

                    <!-- Security Tips -->
                    <div class="alert alert-info mt-4">
                        <h6><i class="bi bi-lightbulb-fill"></i> Password Security Tips:</h6>
                        <ul class="mb-0 small">
                            <li>Use at least 8 characters</li>
                            <li>Mix uppercase and lowercase letters</li>
                            <li>Include numbers and symbols</li>
                            <li>Don't use personal information</li>
                            <li>Don't reuse passwords from other accounts</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>