<?php
// Include configuration file
require_once 'config.php';

// Make sure user is logged in
requireLogin();

// Get donor information
$user_id = $_SESSION['user_id'];

$query = "SELECT u.email, u.created_at,
                 dp.donor_id, dp.full_name, dp.phone_number, dp.blood_type, 
                 dp.date_of_birth, dp.gender, dp.address, dp.city, dp.state,
                 dp.is_available, dp.is_verified
          FROM users u
          INNER JOIN donor_profiles dp ON u.user_id = dp.user_id
          WHERE u.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$donor = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = cleanInput($_POST['full_name']);
    $phone_number = cleanInput($_POST['phone_number']);
    $address = cleanInput($_POST['address']);
    $city = cleanInput($_POST['city']);
    $state = cleanInput($_POST['state']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // Update donor profile
    $update_query = "UPDATE donor_profiles 
                     SET full_name = ?, phone_number = ?, address = ?, 
                         city = ?, state = ?, is_available = ?
                     WHERE user_id = ?";
    
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "sssssii", $full_name, $phone_number, $address, 
                          $city, $state, $is_available, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        setMessage('Profile updated successfully!', 'success');
        header('Location: profile.php');
        exit();
    } else {
        setMessage('Error updating profile. Please try again.', 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .edit-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .info-badge {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 5px;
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
                        <i class="bi bi-droplet-fill"></i> Blood Donor
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="nav-link active" href="profile.php">
                            <i class="bi bi-person"></i> My Profile
                        </a>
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
                        <h2>Edit Profile</h2>
                        <p class="text-muted mb-0">Update your donor information</p>
                    </div>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

                <!-- Display messages -->
                <?php displayMessage(); ?>

                <!-- Information Alert -->
                <?php if ($donor['is_verified'] == 0): ?>
                    <div class="alert alert-warning mb-4">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Note:</strong> Your profile is pending verification. Some fields cannot be edited until verified.
                    </div>
                <?php endif; ?>

                <!-- Edit Form -->
                <div class="edit-card">
                    <form action="profile.php" method="POST">
                        <!-- Personal Information -->
                        <h5 class="mb-3 text-primary">
                            <i class="bi bi-person-fill"></i> Personal Information
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="full_name" class="form-label fw-bold">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" 
                                       value="<?php echo htmlspecialchars($donor['full_name']); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" id="email" 
                                       value="<?php echo htmlspecialchars($donor['email']); ?>" disabled>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                            <div class="col-md-6">
                                <label for="phone_number" class="form-label fw-bold">Phone Number</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" 
                                       value="<?php echo htmlspecialchars($donor['phone_number']); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="blood_type" class="form-label fw-bold">Blood Type</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo htmlspecialchars($donor['blood_type']); ?>" disabled>
                                <small class="text-muted">Blood type cannot be changed</small>
                            </div>
                            <div class="col-md-4">
                                <label for="gender" class="form-label fw-bold">Gender</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo ucfirst($donor['gender']); ?>" disabled>
                                <small class="text-muted">Gender cannot be changed</small>
                            </div>
                            <div class="col-md-4">
                                <label for="date_of_birth" class="form-label fw-bold">Date of Birth</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo date('M j, Y', strtotime($donor['date_of_birth'])); ?>" disabled>
                                <small class="text-muted">Date of birth cannot be changed</small>
                            </div>
                        </div>

                        <!-- Location Information -->
                        <h5 class="mb-3 mt-4 text-primary">
                            <i class="bi bi-geo-alt-fill"></i> Location Information
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="address" class="form-label fw-bold">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="2" required><?php echo htmlspecialchars($donor['address']); ?></textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="city" class="form-label fw-bold">City</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?php echo htmlspecialchars($donor['city']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label fw-bold">State</label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="">Select state</option>
                                    <?php
                                    $states = ['Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 
                                              'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 
                                              'Enugu', 'FCT', 'Gombe', 'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 
                                              'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 
                                              'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara'];
                                    
                                    foreach ($states as $state) {
                                        $selected = ($donor['state'] == $state) ? 'selected' : '';
                                        echo "<option value='$state' $selected>$state</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Availability Status -->
                        <h5 class="mb-3 mt-4 text-primary">
                            <i class="bi bi-toggle-on"></i> Availability Status
                        </h5>

                        <div class="info-badge mb-3">
                            <i class="bi bi-info-circle-fill text-primary"></i>
                            <strong>Availability Status:</strong> This determines if hospitals can find and contact you when searching for donors.
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" 
                                   <?php echo ($donor['is_available'] == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-bold" for="is_available">
                                I am available to donate blood
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Information -->
                <div class="edit-card mt-4">
                    <h5 class="mb-3 text-secondary">
                        <i class="bi bi-shield-lock-fill"></i> Account Information
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Account Created</label>
                            <p class="mb-0 fw-bold"><?php echo date('F j, Y', strtotime($donor['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Verification Status</label>
                            <p class="mb-0">
                                <?php if ($donor['is_verified'] == 1): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Verified
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock"></i> Pending Verification
                                    </span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>