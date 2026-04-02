<?php
// Include configuration file
require_once 'config.php';

// For now, we'll allow anyone to search
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search for Blood Donors - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .search-header {
            background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
            color: white;
            padding: 60px 0 40px 0;
            margin-bottom: 40px;
        }
        .search-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .donor-card {
            border-left: 4px solid #dc3545;
            transition: transform 0.2s;
        }
        .donor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .blood-badge {
            font-size: 1.2rem;
            padding: 8px 15px;
        }
        .verified-badge {
            background: #28a745;
        }
        .not-verified-badge {
            background: #ffc107;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="index.php">
                <i class="bi bi-droplet-fill"></i> Blood Donation System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-danger text-white ms-2" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="search-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">
                <i class="bi bi-search"></i> Find Blood Donors
            </h1>
            <p class="lead">Search for compatible donors in your area during emergencies</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container pb-5">
        <!-- Search Form -->
        <div class="search-card">
            <h4 class="mb-4">
                <i class="bi bi-funnel-fill text-danger"></i> Search Criteria
            </h4>
            
            <form action="search.php" method="GET" id="searchForm">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="blood_type" class="form-label fw-bold">
                            Blood Type Needed <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-lg" id="blood_type" name="blood_type" required>
                            <option value="">Select Blood Type</option>
                            <option value="A+" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                            <option value="O+" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo (isset($_GET['blood_type']) && $_GET['blood_type'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="city" class="form-label fw-bold">
                            City (Optional)
                        </label>
                        <input type="text" class="form-select form-select-lg" id="city" name="city" 
                               placeholder="e.g., Karu" value="<?php echo isset($_GET['city']) ? htmlspecialchars($_GET['city']) : ''; ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="state" class="form-label fw-bold">
                            State (Optional)
                        </label>
                        <select class="form-select form-select-lg" id="state" name="state">
                            <option value="">All States</option>
                            <option value="Abia" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Abia') ? 'selected' : ''; ?>>Abia</option>
                            <option value="Adamawa" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Adamawa') ? 'selected' : ''; ?>>Adamawa</option>
                            <option value="Akwa Ibom" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Akwa Ibom') ? 'selected' : ''; ?>>Akwa Ibom</option>
                            <option value="Anambra" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Anambra') ? 'selected' : ''; ?>>Anambra</option>
                            <option value="FCT" <?php echo (isset($_GET['state']) && $_GET['state'] == 'FCT') ? 'selected' : ''; ?>>Federal Capital Territory</option>
                            <option value="Nasarawa" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Nasarawa') ? 'selected' : ''; ?>>Nasarawa</option>
                            <option value="Lagos" <?php echo (isset($_GET['state']) && $_GET['state'] == 'Lagos') ? 'selected' : ''; ?>>Lagos</option>
                            <!-- Add more states as needed -->
                        </select>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-search"></i> Search for Donors
                    </button>
                </div>
            </form>
        </div>

        <?php
        // ==========================================
        // SEARCH RESULTS
        // ==========================================
        
        if (isset($_GET['blood_type']) && !empty($_GET['blood_type'])) {
            $blood_type = cleanInput($_GET['blood_type']);
            $city = isset($_GET['city']) ? cleanInput($_GET['city']) : '';
            $state = isset($_GET['state']) ? cleanInput($_GET['state']) : '';
            
            // Get compatible blood types
            $compatible_types = getCompatibleDonors($blood_type);
            
            // Build the query
            $placeholders = str_repeat('?,', count($compatible_types) - 1) . '?';
            
            $query = "SELECT dp.donor_id, dp.full_name, dp.phone_number, dp.blood_type, 
                             dp.city, dp.state, dp.is_verified, dp.is_available
                      FROM donor_profiles dp
                      INNER JOIN users u ON dp.user_id = u.user_id
                      WHERE dp.blood_type IN ($placeholders)
                        AND dp.is_available = 1
                        AND u.is_active = 1";
            
            $params = $compatible_types;
            $types = str_repeat('s', count($compatible_types));
            
            // Add city filter if provided
            if (!empty($city)) {
                $query .= " AND dp.city LIKE ?";
                $params[] = "%$city%";
                $types .= 's';
            }
            
            // Add state filter if provided
            if (!empty($state)) {
                $query .= " AND dp.state = ?";
                $params[] = $state;
                $types .= 's';
            }
            
            $query .= " ORDER BY dp.is_verified DESC, dp.city ASC";
            
            // Execute query
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            $donor_count = mysqli_num_rows($result);
            
            // Log the search (if user is logged in)
            if (isLoggedIn()) {
                $user_id = $_SESSION['user_id'];
                $log_query = "INSERT INTO search_logs (searched_by, blood_type_requested, location_filter, results_count) 
                             VALUES (?, ?, ?, ?)";
                $location = !empty($city) ? $city : (!empty($state) ? $state : 'All Nigeria');
                $stmt_log = mysqli_prepare($conn, $log_query);
                mysqli_stmt_bind_param($stmt_log, "issi", $user_id, $blood_type, $location, $donor_count);
                mysqli_stmt_execute($stmt_log);
            }
            ?>
            
            <!-- Search Results -->
            <div class="search-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">
                        <i class="bi bi-person-lines-fill text-danger"></i> Search Results
                    </h4>
                    <span class="badge bg-danger fs-6">
                        <?php echo $donor_count; ?> Donor(s) Found
                    </span>
                </div>

                <?php if ($donor_count > 0): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill"></i>
                        Showing compatible donors for blood type <strong><?php echo htmlspecialchars($blood_type); ?></strong>
                        <?php if (!empty($city)): ?>
                            in <strong><?php echo htmlspecialchars($city); ?></strong>
                        <?php endif; ?>
                        <?php if (!empty($state)): ?>
                            , <strong><?php echo htmlspecialchars($state); ?></strong>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <?php while ($donor = mysqli_fetch_assoc($result)): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card donor-card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title mb-0">
                                                <i class="bi bi-person-fill text-danger"></i>
                                                <?php echo htmlspecialchars($donor['full_name']); ?>
                                            </h5>
                                            <span class="badge blood-badge bg-danger">
                                                <?php echo htmlspecialchars($donor['blood_type']); ?>
                                            </span>
                                        </div>

                                        <div class="mb-2">
                                            <i class="bi bi-geo-alt-fill text-muted"></i>
                                            <strong>Location:</strong> 
                                            <?php echo htmlspecialchars($donor['city']) . ', ' . htmlspecialchars($donor['state']); ?>
                                        </div>

                                        <div class="mb-2">
                                            <i class="bi bi-telephone-fill text-muted"></i>
                                            <strong>Phone:</strong> 
                                            <a href="tel:<?php echo htmlspecialchars($donor['phone_number']); ?>">
                                                <?php echo htmlspecialchars($donor['phone_number']); ?>
                                            </a>
                                        </div>

                                        <div class="mt-3">
                                            <?php if ($donor['is_verified'] == 1): ?>
                                                <span class="badge verified-badge">
                                                    <i class="bi bi-check-circle-fill"></i> Verified
                                                </span>
                                            <?php else: ?>
                                                <span class="badge not-verified-badge text-dark">
                                                    <i class="bi bi-clock-fill"></i> Pending Verification
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>No donors found</strong> matching your criteria. Try:
                        <ul class="mb-0 mt-2">
                            <li>Searching in a different city or state</li>
                            <li>Removing location filters to search nationwide</li>
                            <li>Checking back later as new donors register daily</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php } ?>

        <!-- Blood Compatibility Info -->
        <div class="search-card">
            <h5 class="mb-3">
                <i class="bi bi-info-circle-fill text-info"></i> Blood Type Compatibility Guide
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-danger">
                        <tr>
                            <th>Blood Type Needed</th>
                            <th>Can Receive From</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>A+</strong></td>
                            <td>A+, A-, O+, O-</td>
                        </tr>
                        <tr>
                            <td><strong>A-</strong></td>
                            <td>A-, O-</td>
                        </tr>
                        <tr>
                            <td><strong>B+</strong></td>
                            <td>B+, B-, O+, O-</td>
                        </tr>
                        <tr>
                            <td><strong>B-</strong></td>
                            <td>B-, O-</td>
                        </tr>
                        <tr>
                            <td><strong>AB+</strong></td>
                            <td>A+, A-, B+, B-, AB+, AB-, O+, O- (Universal Recipient)</td>
                        </tr>
                        <tr>
                            <td><strong>AB-</strong></td>
                            <td>A-, B-, AB-, O-</td>
                        </tr>
                        <tr>
                            <td><strong>O+</strong></td>
                            <td>O+, O-</td>
                        </tr>
                        <tr>
                            <td><strong>O-</strong></td>
                            <td>O- (Universal Donor)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Blood Donation Matching System</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>