<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Community Complaint System - CivicGuardians</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== Global Styles ===== */
body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    color: #222;
    overflow-x: hidden;
}

/* ===== Floating Background Animations ===== */
.floating-icon {
    position: absolute;
    font-size: 2rem;
    color: rgba(0, 191, 165, 0.2);
    animation: floatUp 15s linear infinite;
}
@keyframes floatUp {
    0% { transform: translateY(100vh) rotate(0deg); opacity:0; }
    50% { opacity: 0.5; }
    100% { transform: translateY(-10vh) rotate(360deg); opacity:0; }
}

/* ===== Header ===== */
header {
    background: linear-gradient(90deg, #00bfa5, #1de9b6);
    color: #fff;
    padding: 2rem 1rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}
header h1 {
    font-size: 3rem;
    margin: 0;
    letter-spacing: 2px;
    text-shadow: 0 0 20px #00bfa5, 0 0 30px #1de9b6, 0 0 40px #ffffff;
}
header p {
    font-size: 1.3rem;
    margin-top: 0.5rem;
    text-shadow: 0 0 10px #ffffff;
}

/* Animated background lights */
header::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 10%, transparent 10%);
    background-size: 50% 50%;
    animation: rotateBg 30s linear infinite;
    top: -50%;
    left: -50%;
}
@keyframes rotateBg {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ===== Navigation ===== */
nav {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    background: #00695c;
    padding: 0.75rem 0;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    position: relative;
    z-index: 10;
}
nav a {
    color: white;
    text-decoration: none;
    margin: 0.5rem 1rem;
    font-size: 1.1rem;
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    transition: all 0.3s ease;
}
nav a:hover {
    background: #00bfa5;
    color: #004d40;
    box-shadow: 0 0 15px #00bfa5, 0 0 30px #1de9b6;
}

/* ===== Hero Section ===== */
.hero {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: url('assets/hero-bg.jpg') no-repeat center center/cover;
    color: white;
    padding: 10rem 2rem;
    position: relative;
    overflow: hidden;
}
.hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 30px rgba(0,0,0,0.8);
}
.hero p {
    font-size: 1.4rem;
    margin-bottom: 2rem;
}
.hero a {
    background: #00bfa5;
    color: white;
    font-size: 1.3rem;
    padding: 1rem 3rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 0 25px #00bfa5, 0 0 50px #1de9b6;
    transition: all 0.3s ease-in-out;
    animation: pulse 2s infinite;
}
.hero a:hover {
    background: #1de9b6;
    transform: scale(1.05);
}

/* Floating icons on hero */
.hero .floating-hero-icon {
    position: absolute;
    font-size: 2rem;
    color: rgba(255,255,255,0.3);
    animation: floatUpHero 20s linear infinite;
}
@keyframes floatUpHero {
    0% { transform: translateY(120vh) rotate(0deg); opacity:0; }
    50% { opacity:0.5; }
    100% { transform: translateY(-20vh) rotate(360deg); opacity:0; }
}

/* ===== Features Section ===== */
.features {
    padding: 6rem 2rem;
    background: linear-gradient(135deg, #b2dfdb, #80cbc4);
    text-align: center;
}
.features h2 {
    font-size: 3rem;
    margin-bottom: 3rem;
    color: #004d40;
    text-shadow: 0 0 10px #00bfa5;
}
.features .feature-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 2rem;
}
.features .feature {
    background: linear-gradient(145deg, #ffffff, #e0f7fa);
    width: 260px;
    padding: 2rem 1rem;
    border-radius: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    transition: transform 0.5s, box-shadow 0.5s;
    text-align: center;
}
.features .feature:hover {
    transform: translateY(-20px) rotate(-2deg);
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}
.features .feature i {
    font-size: 4rem;
    color: #00bfa5;
    margin-bottom: 1rem;
    animation: floatIcon 3s ease-in-out infinite;
}
.features .feature h3 {
    color: #004d40;
    margin-bottom: 1rem;
}
.features .feature p {
    font-size: 1rem;
}

/* ===== Logo Section ===== */
.logo-section {
    background: linear-gradient(135deg, #80cbc4, #26a69a);
    padding: 4rem 2rem;
    text-align: center;
    position: relative;
}
.logo-section h2 {
    font-size: 2.5rem;
    color: #fff;
    margin-bottom: 2rem;
    text-shadow: 0 0 20px #004d40;
}
.logo-section img {
    width: 160px;
    animation: rotateLogo 15s linear infinite;
}

/* ===== Testimonials ===== */
.testimonials {
    background: linear-gradient(120deg, #1de9b6, #00bfa5);
    padding: 5rem 2rem;
    color: white;
    text-align: center;
}
.testimonials h2 {
    margin-bottom: 2rem;
    font-size: 2.5rem;
    text-shadow: 0 0 15px #004d40;
}
.testimonials p {
    font-size: 1.2rem;
    font-style: italic;
    margin: 1rem auto;
    max-width: 700px;
}

/* ===== About Section ===== */
.about {
    padding: 5rem 2rem;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    text-align: center;
}
.about h2 {
    font-size: 2.5rem;
    color: #004d40;
    margin-bottom: 1rem;
}
.about p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: auto;
}

/* ===== Footer ===== */
footer {
    background: #004d40;
    color: white;
    text-align: center;
    padding: 2rem 1rem;
}
footer a {
    color: #1de9b6;
    text-decoration: none;
}
footer a:hover {
    text-decoration: underline;
}

/* ===== Animations ===== */
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 20px #00bfa5, 0 0 40px #1de9b6; }
    50% { box-shadow: 0 0 40px #00bfa5, 0 0 70px #1de9b6; }
}
@keyframes floatIcon {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
@keyframes rotateLogo {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
</head>
<body>

<?php
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<!-- Floating Background Icons -->
<i class="fas fa-lightbulb floating-icon" style="left:5%; animation-delay:0s;"></i>
<i class="fas fa-bug floating-icon" style="left:20%; animation-delay:3s;"></i>
<i class="fas fa-map-marker-alt floating-icon" style="left:35%; animation-delay:6s;"></i>
<i class="fas fa-bell floating-icon" style="left:50%; animation-delay:9s;"></i>
<i class="fas fa-users floating-icon" style="left:65%; animation-delay:12s;"></i>
<i class="fas fa-shield-alt floating-icon" style="left:80%; animation-delay:15s;"></i>

<header>
    <h1>Smart Community Complaint System</h1> <!-- Project Name -->
    <p>Created by <strong>CivicGuardians</strong> – Citizens & Municipal Staff Platform</p>
</header>

<nav>
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <?php if ($isLoggedIn): ?>
        <?php if ($isAdmin): ?>
            <a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Dashboard</a>
        <?php else: ?>
            <a href="user_dashboard.php"><i class="fas fa-user"></i> User Dashboard</a>
        <?php endif; ?>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
        <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
    <?php endif; ?>
    <a href="#about"><i class="fas fa-info-circle"></i> About Us</a>
</nav>

<section class="hero">
    <h1>Welcome to Smart Community Complaint System</h1>
    <p>Track, report, and resolve community issues quickly and transparently.</p>
    <?php if ($isLoggedIn): ?>
        <a href="new_complaint.php"><i class="fas fa-plus-circle"></i> Submit a Complaint</a>
    <?php else: ?>
        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Log in to Submit</a>
    <?php endif; ?>
    <!-- Floating icons in hero -->
    <i class="fas fa-map-marker-alt floating-hero-icon" style="left:10%; animation-delay:0s;"></i>
    <i class="fas fa-bug floating-hero-icon" style="left:70%; animation-delay:5s;"></i>
    <i class="fas fa-lightbulb floating-hero-icon" style="left:40%; animation-delay:10s;"></i>
</section>

<section class="features">
    <h2>Our Key Features</h2>
    <div class="feature-container">
        <div class="feature">
            <i class="fas fa-clipboard-check"></i>
            <h3>Complaint Tracking</h3>
            <p>Real-time status updates of your complaints.</p>
        </div>
        <div class="feature">
            <i class="fas fa-tachometer-alt"></i>
            <h3>Admin Dashboard</h3>
            <p>Efficient complaint management and analytics.</p>
        </div>
        <div class="feature">
            <i class="fas fa-chart-line"></i>
            <h3>Analytics</h3>
            <p>Insights to identify recurring issues in your area.</p>
        </div>
        <div class="feature">
            <i class="fas fa-mobile-alt"></i>
            <h3>Mobile-Friendly</h3>
            <p>Seamless access on any device.</p>
        </div>
        <div class="feature">
            <i class="fas fa-bullhorn"></i>
            <h3>Notifications</h3>
            <p>Receive instant updates on resolved issues.</p>
        </div>
        <div class="feature">
            <i class="fas fa-map-marker-alt"></i>
            <h3>Geo-Tagging</h3>
            <p>Pin exact locations of complaints on the map.</p>
        </div>
        <div class="feature">
            <i class="fas fa-users"></i>
            <h3>Community Feedback</h3>
            <p>Allow users to rate and comment on resolutions.</p>
        </div>
        <div class="feature">
            <i class="fas fa-shield-alt"></i>
            <h3>Secure System</h3>
            <p>User data and complaint details are fully protected.</p>
        </div>
    </div>
</section>

<section class="logo-section">
    <h2>CivicGuardians Logo</h2>
    <img src="assets/logo.png" alt="CivicGuardians Logo">
</section>

<section class="testimonials">
    <h2>User Testimonials</h2>
    <p>"This system has revolutionized how we handle community complaints!" - A Citizen</p>
    <p>"Analytics help us address recurring issues quickly." - Municipal Admin</p>
</section>

<section class="about" id="about">
    <h2>About CivicGuardians</h2>
    <p>CivicGuardians empowers citizens and municipal staff to report, track, and resolve neighborhood issues efficiently, fostering transparency and community participation.</p>
</section>

<footer>
    <p>&copy; 2025 Civic
