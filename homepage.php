<?php
// homepage.php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$email = $isLoggedIn ? $_SESSION['email'] : '';

// You would typically include your config.php here
// require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodDonate - Save Lives</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, #8B0000 0%, #B22222 100%);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .logo i {
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* User Menu */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-dropdown {
            background: white;
            color: #333;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-dropdown i {
            color: #8B0000;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            border-radius: 5px;
            z-index: 1;
        }

        .user-menu:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: #333 !important;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #f5f5f5;
            transform: none !important;
        }

        .login-btn {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1615461066841-6116e61058f4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            animation: fadeInUp 1s ease 0.4s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: #8B0000;
            color: white;
        }

        .btn-primary:hover {
            background: #B22222;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(139,0,0,0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #8B0000;
            transform: translateY(-3px);
        }

        /* Stats Section */
        .stats {
            display: flex;
            justify-content: space-around;
            padding: 4rem 5%;
            background: #f9f9f9;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item i {
            font-size: 3rem;
            color: #8B0000;
            margin-bottom: 1rem;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: #333;
        }

        .stat-item p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Blood Types Section */
        .blood-types {
            padding: 4rem 5%;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            color: #8B0000;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: #8B0000;
        }

        .blood-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .blood-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .blood-card:hover {
            transform: translateY(-10px);
        }

        .blood-card h3 {
            font-size: 2rem;
            color: #8B0000;
            margin-bottom: 0.5rem;
        }

        .blood-card p {
            color: #666;
        }

        /* How It Works */
        .how-it-works {
            padding: 4rem 5%;
            background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .step {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: #8B0000;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        /* Dashboard Section */
        .dashboard-section {
            padding: 4rem 5%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .dashboard-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
            margin: 0 auto;
        }

        .dashboard-container h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .user-info {
            background: #f7f7f7;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .user-info p {
            margin: 10px 0;
            color: #555;
        }

        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Footer */
        footer {
            background: #222;
            color: white;
            padding: 3rem 5% 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: #8B0000;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #8B0000;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #8B0000;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #444;
            color: #ccc;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }

            .nav-links {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .stats {
                flex-direction: column;
                gap: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 200px;
            }

            .dashboard-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-tint"></i>
            <span>BloodDonate</span>
        </div>
        <ul class="nav-links">
            <li><a href="homepage.php" class="active">Home</a></li>
            <li><a href="donarpage.html">Donors</a></li>
            <li><a href="requestpage.html">Request</a></li>
            <li><a href="service.html">Services</a></li>
            <li><a href="aboutus.html">About</a></li>
            <?php if ($isLoggedIn): ?>
            <li class="user-menu">
                <button class="user-dropdown">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($username); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-content">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                    <a href="my-donations.php"><i class="fas fa-tint"></i> My Donations</a>
                    <a href="my-requests.php"><i class="fas fa-clipboard-list"></i> My Requests</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </li>
            <?php else: ?>
            <li><a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Donate Blood, Save Lives</h1>
            <p>Your one drop can give someone a second chance at life</p>
            <div class="cta-buttons">
                <a href="donarpage.html" class="btn btn-primary">Become a Donor</a>
                <a href="requestpage.html" class="btn btn-secondary">Request Blood</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stat-item">
            <i class="fas fa-users"></i>
            <h3>10,000+</h3>
            <p>Active Donors</p>
        </div>
        <div class="stat-item">
            <i class="fas fa-heartbeat"></i>
            <h3>5,000+</h3>
            <p>Lives Saved</p>
        </div>
        <div class="stat-item">
            <i class="fas fa-tint"></i>
            <h3>15,000+</h3>
            <p>Units Collected</p>
        </div>
        <div class="stat-item">
            <i class="fas fa-hospital"></i>
            <h3>50+</h3>
            <p>Partner Hospitals</p>
        </div>
    </section>

    <!-- Blood Types Section -->
    <section class="blood-types">
        <h2 class="section-title">Blood Types We Accept</h2>
        <div class="blood-grid">
            <div class="blood-card">
                <h3>A+</h3>
                <p>Universal Donor for A+</p>
            </div>
            <div class="blood-card">
                <h3>A-</h3>
                <p>Rare Type</p>
            </div>
            <div class="blood-card">
                <h3>B+</h3>
                <p>Common Type</p>
            </div>
            <div class="blood-card">
                <h3>B-</h3>
                <p>Rare Type</p>
            </div>
            <div class="blood-card">
                <h3>AB+</h3>
                <p>Universal Recipient</p>
            </div>
            <div class="blood-card">
                <h3>AB-</h3>
                <p>Rarest Type</p>
            </div>
            <div class="blood-card">
                <h3>O+</h3>
                <p>Most Common</p>
            </div>
            <div class="blood-card">
                <h3>O-</h3>
                <p>Universal Donor</p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <h2 class="section-title">How It Works</h2>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Register</h3>
                <p>Sign up as a donor or create a blood request</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Get Verified</h3>
                <p>Complete your profile and get verified</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Connect</h3>
                <p>Connect with donors or recipients in need</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h3>Save Lives</h3>
                <p>Donate or receive blood and save lives</p>
            </div>
        </div>
    </section>

    <?php if ($isLoggedIn): ?>
    <!-- Dashboard Section (shown only when logged in) -->
    <section class="dashboard-section">
        <div class="dashboard-container">
            <h2>Welcome to Your Dashboard</h2>
            
            <div class="user-info">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Login Status:</strong> <span style="color: green;">● Active</span></p>
                <p><strong>Member Since:</strong> <?php echo date('F j, Y'); ?></p>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="dashboard.php" class="btn btn-primary">Go to Full Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>BloodDonate</h3>
                <p>Connecting donors with those in need, saving lives one drop at a time.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="homepage.php">Home</a>
                <a href="donarpage.html">Donors</a>
                <a href="requestpage.html">Request Blood</a>
                <a href="service.html">Services</a>
                <a href="aboutus.html">About Us</a>
                <?php if (!$isLoggedIn): ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Healthcare Ave, Medical City</p>
                <p><i class="fas fa-phone"></i> +1 234 567 8900</p>
                <p><i class="fas fa-envelope"></i> info@blooddonate.com</p>
            </div>
            <div class="footer-section">
                <h3>Emergency</h3>
                <p style="font-size: 1.5rem; color: #8B0000;">24/7 Helpline</p>
                <p style="font-size: 2rem; font-weight: bold;">1-800-BLOOD</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 BloodDonate. All rights reserved. | Saving Lives Together</p>
        </div>
    </footer>
</body>
</html>