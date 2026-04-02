<?php
// Include configuration file
require_once 'config.php';

// Make sure user is logged in and is admin
requireLogin();

if (getUserRole() != 'admin') {
    setMessage('Access denied. Admin privileges required.', 'error');
    header('Location: dashboard.php');
    exit();
}

// Get statistics
$stats_query = "SELECT 
                (SELECT COUNT(*) FROM users WHERE role = 'donor') as total_donors,
                (SELECT COUNT(*) FROM donor_profiles WHERE is_verified = 1) as verified_donors,
                (SELECT COUNT(*) FROM donor_profiles WHERE is_verified = 0) as pending_donors,
                (SELECT COUNT(*) FROM search_logs) as total_searches";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get all donors
$donors_query = "SELECT dp.donor_id, dp.full_name, dp.phone_number, dp.blood_type, 
                        dp.city, dp.state, dp.is_verified, dp.is_available, dp.created_at,
                        u.email, u.is_active
                 FROM donor_profiles dp
                 INNER JOIN users u ON dp.user_id = u.user_id
                 ORDER BY dp.created_at DESC";
$donors_result = mysqli_query($conn, $donors_query);

// Handle verification action
if (isset($_GET['action']) && isset($_GET['donor_id'])) {
    $donor_id = intval($_GET['donor_id']);
    $action = $_GET['action'];
    
    if ($action == 'verify') {
        $update_query = "UPDATE donor_profiles SET is_verified = 1 WHERE donor_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $donor_id);
        if (mysqli_stmt_execute($stmt)) {
            setMessage('Donor verified successfully!', 'success');
        }
    } elseif ($action == 'unverify') {
        $update_query = "UPDATE donor_profiles SET is_verified = 0 WHERE donor_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $donor_id);
        if (mysqli_stmt_execute($stmt)) {
            setMessage('Donor verification removed.', 'success');
        }
    }
    
    header('Location: admin_dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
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
            border-radius: 10px;
            padding: 25px;
            color: white;
            margin-bottom: 20px;
        }
        .stat-card.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .stat-card.orange {
            background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
        }
        .stat-card.red {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .donor-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
                        <i class="bi bi-shield-check"></i> Admin Panel
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="admin_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="admin_dashboard.php">
                            <i class="bi bi-people"></i> Manage Donors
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
                    <div>
                        <h2>Admin Dashboard</h2>
                        <p class="text-muted mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                    </div>
                    <span class="text-muted">
                        <i class="bi bi-calendar"></i> 
                        <?php echo date('l, F j, Y'); ?>
                    </span>
                </div>

                <!-- Display messages -->
                <?php displayMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card blue">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Total Donors</h6>
                                    <div class="stat-number"><?php echo $stats['total_donors']; ?></div>
                                </div>
                                <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card green">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Verified Donors</h6>
                                    <div class="stat-number"><?php echo $stats['verified_donors']; ?></div>
                                </div>
                                <i class="bi bi-check-circle-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card orange">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Pending</h6>
                                    <div class="stat-number"><?php echo $stats['pending_donors']; ?></div>
                                </div>
                                <i class="bi bi-clock-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stat-card red">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Total Searches</h6>
                                    <div class="stat-number"><?php echo $stats['total_searches']; ?></div>
                                </div>
                                <i class="bi bi-search" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Donors Table -->
                <div class="donor-table p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>
                            <i class="bi bi-list-ul text-primary"></i> All Registered Donors
                        </h4>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Blood Type</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($donors_result) > 0): ?>
                                    <?php while ($donor = mysqli_fetch_assoc($donors_result)): ?>
                                        <tr>
                                            <td><?php echo $donor['donor_id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($donor['full_name']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">
                                                    <?php echo htmlspecialchars($donor['blood_type']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($donor['phone_number']); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($donor['city']) . ', ' . htmlspecialchars($donor['state']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($donor['email']); ?></td>
                                            <td>
                                                <?php if ($donor['is_verified'] == 1): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Verified
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-clock"></i> Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($donor['created_at'])); ?></td>
                                            <td>
                                                <?php if ($donor['is_verified'] == 0): ?>
                                                    <a href="admin_dashboard.php?action=verify&donor_id=<?php echo $donor['donor_id']; ?>" 
                                                       class="btn btn-sm btn-success"
                                                       onclick="return confirm('Verify this donor?')">
                                                        <i class="bi bi-check-circle"></i> Verify
                                                    </a>
                                                <?php else: ?>
                                                    <a href="admin_dashboard.php?action=unverify&donor_id=<?php echo $donor['donor_id']; ?>" 
                                                       class="btn btn-sm btn-warning"
                                                       onclick="return confirm('Remove verification?')">
                                                        <i class="bi bi-x-circle"></i> Unverify
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                            <p class="mt-2">No donors registered yet</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Blood Type Distribution -->
                <div class="donor-table p-4 mt-4">
                    <h5 class="mb-3">
                        <i class="bi bi-bar-chart-fill text-info"></i> Blood Type Distribution
                    </h5>
                    
                    <?php
                    $blood_query = "SELECT blood_type, COUNT(*) as count 
                                   FROM donor_profiles 
                                   GROUP BY blood_type 
                                   ORDER BY count DESC";
                    $blood_result = mysqli_query($conn, $blood_query);
                    ?>
                    
                    <div class="row">
                        <?php while ($blood = mysqli_fetch_assoc($blood_result)): ?>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h2 class="text-danger mb-0"><?php echo $blood['blood_type']; ?></h2>
                                        <p class="text-muted mb-0"><?php echo $blood['count']; ?> donor(s)</p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>