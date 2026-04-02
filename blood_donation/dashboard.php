<?php
// Include configuration file
require_once 'config.php';

// Make sure user is logged in
requireLogin();

// Get donor information from database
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - Blood Donation System</title>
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
        .stat-card {
            border-left: 4px solid;
            padding: 20px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-card.verified {
            border-color: #28a745;
        }
        .stat-card.pending {
            border-color: #ffc107;
        }
        .stat-card.available {
            border-color: #17a2b8;
        }
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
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
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="profile.php">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a class="nav-link" href="change_password.php">
                            <i class="bi bi-key"></i> Change Password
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
                    <h2>Welcome, <?php echo htmlspecialchars($donor['full_name']); ?>!</h2>
                    <span class="text-muted">
                        <i class="bi bi-calendar"></i> 
                        <?php echo date('l, F j, Y'); ?>
                    </span>
                </div>

                <!-- Display messages -->
                <?php displayMessage(); ?>

                <!-- Verification Status Alert -->
                <?php if ($donor['is_verified'] == 0): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Account Not Verified</strong><br>
                        Your account is pending verification by medical staff. You will be able to donate once your profile is verified.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <strong>Account Verified</strong><br>
                        Your donor profile has been verified. Hospitals can now contact you for blood donations.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card <?php echo $donor['is_verified'] ? 'verified' : 'pending'; ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Verification Status</h6>
                                    <h3>
                                        <?php echo $donor['is_verified'] ? 'Verified' : 'Pending'; ?>
                                    </h3>
                                </div>
                                <i class="bi <?php echo $donor['is_verified'] ? 'bi-check-circle' : 'bi-clock'; ?> 
                                   text-<?php echo $donor['is_verified'] ? 'success' : 'warning'; ?>" 
                                   style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card available">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Availability</h6>
                                    <h3>
                                        <?php echo $donor['is_available'] ? 'Available' : 'Not Available'; ?>
                                    </h3>
                                </div>
                                <i class="bi bi-heart-pulse text-info" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card" style="border-color: #dc3545;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Blood Type</h6>
                                    <h3><?php echo htmlspecialchars($donor['blood_type']); ?></h3>
                                </div>
                                <i class="bi bi-droplet-fill text-danger" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Information -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-badge"></i> Your Profile Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Full Name</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['full_name']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Email</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['email']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Phone Number</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['phone_number']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Blood Type</label>
                                <p class="mb-0 fw-bold">
                                    <span class="badge bg-danger fs-6"><?php echo htmlspecialchars($donor['blood_type']); ?></span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Gender</label>
                                <p class="mb-0 fw-bold"><?php echo ucfirst($donor['gender']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Date of Birth</label>
                                <p class="mb-0 fw-bold"><?php echo date('F j, Y', strtotime($donor['date_of_birth'])); ?></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="text-muted small">Address</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['address']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">City</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['city']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">State</label>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($donor['state']); ?></p>
                            </div>
                        </div>

                        <hr>

                        <div class="text-center">
                            <a href="profile.php" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle"></i> Important Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6>Blood Donation Guidelines:</h6>
                        <ul>
                            <li>You can donate blood every 3 months (90 days)</li>
                            <li>You must be in good health and feeling well</li>
                            <li>Eat a good meal and drink plenty of water before donation</li>
                            <li>Bring a valid ID when going to donate</li>
                            <li>Rest well after donation and avoid heavy activities</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>