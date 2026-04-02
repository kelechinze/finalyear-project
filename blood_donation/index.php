<?php
session_start();

// Simple check if logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodConnect - Blood Donation Matching System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar {
            padding: 20px 0;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
        }
        
        .navbar.scrolled {
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 10px;
            color: #2b2d42 !important;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: #e63946 !important;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.3);
            color: white;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 140px 0 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.5;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-hero-primary {
            background: white;
            color: #667eea;
            border: 2px solid white;
        }
        
        .btn-hero-primary:hover {
            background: transparent;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-hero-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
        }
        
        .stat-card {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #2b2d42;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .stat-desc {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        /* Features */
        .features-section {
            padding: 80px 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 60px;
            color: #2b2d42;
        }
        
        .feature-box {
            padding: 40px 30px;
            text-align: center;
            border-radius: 20px;
            transition: all 0.3s;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
        }
        
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .feature-box h4 {
            font-weight: 700;
            color: #2b2d42;
            margin-bottom: 15px;
        }
        
        .feature-box p {
            color: #6c757d;
            font-weight: 400;
            line-height: 1.6;
        }
        
        /* How It Works */
        .how-it-works {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e63946 0%, #d62828 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(230, 57, 70, 0.3);
        }
        
        .step-box {
            text-align: center;
            padding: 20px;
        }
        
        .step-box h5 {
            font-weight: 700;
            color: #2b2d42;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }
        
        .step-box p {
            color: #6c757d;
            font-size: 1rem;
        }
        
        /* About Section */
        .about-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        
        .about-content h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 30px;
        }
        
        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 20px;
            opacity: 0.95;
        }
        
        .about-list {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }
        
        .about-list li {
            padding: 15px 0;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .about-list li:last-child {
            border-bottom: none;
        }
        
        .about-list li i {
            margin-right: 15px;
            font-size: 1.3rem;
        }
        
        .need-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px 30px;
            text-align: center;
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.3s;
        }
        
        .need-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.15);
        }
        
        .need-card i {
            font-size: 5rem;
            margin-bottom: 20px;
        }
        
        .need-card h3 {
            font-weight: 700;
            margin: 20px 0;
        }
        
        .need-card .display-3 {
            font-weight: 800;
            font-size: 4rem;
        }
        
        /* Footer */
        footer {
            background: #2b2d42;
            color: #e9ecef;
            padding: 40px 0;
        }
        
        footer p {
            margin: 5px 0;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-droplet-fill"></i> BloodConnect
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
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
                            <a class="btn btn-register ms-3" href="register.php">Get Started</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 hero-content text-center">
                    <h1 class="hero-title">Save Lives Through Blood Donation</h1>
                    <p class="hero-subtitle">Connect verified donors with patients in need. Fast, secure, and reliable blood matching system designed for Nigeria.</p>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-hero btn-hero-primary text-decoration-none">
                            <i class="bi bi-person-plus"></i> Become a Donor
                        </a>
                        <a href="search.php" class="btn btn-hero btn-hero-outline text-decoration-none">
                            <i class="bi bi-search"></i> Find Donors
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-people-fill stat-icon"></i>
                        <div class="stat-number">1.8M</div>
                        <div class="stat-label">Units Needed</div>
                        <div class="stat-desc">Blood required annually in Nigeria</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-clock-fill stat-icon"></i>
                        <div class="stat-number">&lt;3s</div>
                        <div class="stat-label">Response Time</div>
                        <div class="stat-desc">Fast donor matching during emergencies</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-shield-check stat-icon"></i>
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Verified Donors</div>
                        <div class="stat-desc">All donors undergo medical screening</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose BloodConnect?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-shield-check-fill feature-icon"></i>
                        <h4>Verified Donors</h4>
                        <p>All donors undergo physical screening by medical professionals before their information becomes available to hospitals and patients.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-lightning-charge-fill feature-icon"></i>
                        <h4>Fast Response</h4>
                        <p>Find compatible donors in seconds during emergency situations. Our intelligent matching system saves precious time when every second counts.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-lock-fill feature-icon"></i>
                        <h4>Secure & Private</h4>
                        <p>Your medical and personal information is protected with advanced security measures and encrypted storage systems.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">1</div>
                        <h5>Register Online</h5>
                        <p>Create your donor profile with basic information and blood type</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">2</div>
                        <h5>Get Verified</h5>
                        <p>Visit an approved medical facility for physical screening and verification</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">3</div>
                        <h5>Stay Ready</h5>
                        <p>Keep your profile updated and mark your availability status</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">4</div>
                        <h5>Save Lives</h5>
                        <p>Be contacted when your blood type is needed in emergencies</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2>About BloodConnect</h2>
                    <p>The Blood Donation Matching System is designed to address the critical blood shortage in Nigeria by connecting verified donors with patients in need.</p>
                    <p>Our platform ensures that all donors undergo proper medical screening before their information becomes available to hospitals, making the donation process safer and more reliable for everyone involved.</p>
                    <p>By leveraging modern technology, we make blood donation seamless, secure, and efficient for both donors and healthcare facilities across Nigeria.</p>
                    <ul class="about-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Centralized donor database accessible nationwide
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Fast emergency response and donor matching
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Secure data management and privacy protection
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Automatic blood type compatibility matching
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="need-card">
                        <i class="bi bi-heart-pulse-fill"></i>
                        <h3>Nigeria Needs</h3>
                        <div class="display-3">1.8M</div>
                        <p class="lead mb-0">Units of Blood Annually</p>
                        <p class="mt-3 mb-0">Join us in bridging the gap between demand and supply</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p class="mb-2">&copy; 2025 BloodConnect - Blood Donation Matching System</p>
            <p class="small mb-0">Bingham University Final Year Project by Nze, Emmanuella Kelechi</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add scrolled class to navbar on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>