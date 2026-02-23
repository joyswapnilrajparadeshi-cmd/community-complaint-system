<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch user's complaints along with department name
$query = "
    SELECT c.*, d.name AS department_name
    FROM complaints c
    LEFT JOIN departments d ON c.department_id = d.id
    WHERE c.user_id = ?
    ORDER BY c.reported_at DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - Smart Community Complaint System</title>

<!-- Google Fonts & Font Awesome -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
/* === BODY AND HEADER === */
body {
    font-family: 'Roboto', sans-serif;
    margin:0; padding:0;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
}
header {
    background: linear-gradient(90deg, #00bfa5, #1de9b6);
    color:#fff;
    text-align:center;
    padding:2rem 1rem;
    position: relative;
}
header img.logo {
    width: 120px;
    margin-bottom: 1rem;
    animation: rotateLogo 15s linear infinite;
}
header h1 {
    font-size: 2.5rem;
    margin:0;
    text-shadow: 0 0 20px #00bfa5;
}

/* === NAVBAR === */
nav {
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    background:#00695c;
    padding:0.75rem 0;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}
nav a {
    color:white;
    text-decoration:none;
    margin:0.5rem 1rem;
    font-size:1.1rem;
    padding:0.5rem 1.5rem;
    border-radius:50px;
    transition: all 0.3s ease;
}
nav a:hover {
    background:#00bfa5;
    color:#004d40;
    box-shadow:0 0 15px #00bfa5,0 0 30px #1de9b6;
}

/* === CONTAINER === */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

/* === WELCOME SECTION === */
.welcome {
    text-align:center;
    margin-bottom:30px;
}
.welcome h1 {
    color:#004d40;
    font-size:2rem;
    text-shadow:0 0 10px #00bfa5;
}
.submit-btn {
    display:inline-block;
    background: linear-gradient(90deg,#00bfa5,#1de9b6);
    color:white;
    padding:12px 30px;
    border-radius:50px;
    font-weight:bold;
    text-decoration:none;
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
    transition:0.3s;
    margin-bottom:20px;
}
.submit-btn:hover { transform:scale(1.05); }

/* === COMPLAINT CARDS === */
.complaints {
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(280px,1fr));
    gap:20px;
    margin-bottom:50px;
}
.card {
    background:white;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    padding:20px;
    position:relative;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.3);
}
.card h3 {
    margin-top:0;
    color:#004d40;
    text-shadow:0 0 5px #00bfa5;
}
.card .badge {
    position:absolute;
    top:20px;
    right:20px;
    padding:5px 10px;
    border-radius:50px;
    color:white;
    font-weight:bold;
    font-size:0.85rem;
}
.badge.Low { background:green; }
.badge.Medium { background:orange; }
.badge.High { background:red; }
.card p { margin:8px 0; font-size:0.9rem; }
.card a.view-btn {
    display:inline-block;
    background: linear-gradient(90deg,#00bfa5,#1de9b6);
    color:white;
    padding:6px 12px;
    border-radius:30px;
    font-size:14px;
    text-decoration:none;
    margin-top:10px;
    transition:0.3s;
}
.card a.view-btn:hover { background:#1de9b6; }

/* === MAP === */
#map { height:400px; margin-bottom:30px; border-radius:20px; border:1px solid #ccc; }

/* === FEEDBACK SECTION === */
.feedback-section {
    text-align:center;
    padding:30px;
    background: linear-gradient(135deg,#b2dfdb,#80cbc4);
    border-radius:30px;
    margin-bottom:50px;
}
.feedback-btn {
    display:inline-block;
    background: linear-gradient(90deg,#00bfa5,#1de9b6);
    color:white;
    padding:12px 30px;
    border-radius:50px;
    font-weight:bold;
    font-size:18px;
    text-decoration:none;
    transition:0.3s;
}
.feedback-btn:hover { transform:scale(1.05); }

/* === FOOTER === */
footer {
    text-align:center;
    padding:2em;
    color:#fff;
    background: linear-gradient(90deg,#00bfa5,#1de9b6);
    text-shadow:0 0 10px #004d40;
}

/* === ANIMATION === */
@keyframes rotateLogo { 0%{transform:rotate(0deg);} 100%{transform:rotate(360deg);} }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

<header>
    <a href="index.php"><img src="assets/logo.png" alt="CivicGuardians Logo" class="logo"></a>
    <h1>Smart Community Complaint System</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <div class="welcome">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
        <a href="new_complaint.php" class="submit-btn"><i class="fas fa-plus-circle"></i> Submit New Complaint</a>
    </div>

    <!-- Map -->
    <div id="map"></div>

    <!-- Complaint Cards -->
    <div class="complaints">
    <?php if(empty($complaints)): ?>
        <p class="no-complaints">You have not submitted any complaints yet.</p>
    <?php else: ?>
        <?php foreach($complaints as $c): ?>
        <div class="card">
            <span class="badge <?= $c['priority'] ?>"><?= $c['priority'] ?></span>
            <h3><?= htmlspecialchars($c['title']) ?></h3>
            <p><strong>Status:</strong> <?= htmlspecialchars($c['status']) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($c['category']) ?></p>
            <p><strong>Department:</strong> <?= htmlspecialchars($c['department_name'] ?? '-') ?></p>
            <p><strong>Reported At:</strong> <?= htmlspecialchars($c['reported_at']) ?></p>
            <a class="view-btn" href="view_complaint.php?id=<?= (int)$c['id'] ?>"><i class="fas fa-eye"></i> View</a>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>

    <!-- Feedback Section -->
    <div class="feedback-section">
        <h2>We Value Your Feedback!</h2>
        <a href="submit_feedback.php" class="feedback-btn"><i class="fas fa-comment-dots"></i> Submit Feedback</a>
    </div>
</div>

<footer>
    &copy; 2025 Smart Community Complaint System. All rights reserved.
</footer>

<script>
const map = L.map('map').setView([12.971598, 77.594566], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

const complaints = <?= json_encode($complaints) ?>;
complaints.forEach(c=>{
    if(c.latitude && c.longitude){
        let color='green';
        if(c.priority==='Medium') color='orange';
        if(c.priority==='High') color='red';

        const marker=L.circleMarker([parseFloat(c.latitude),parseFloat(c.longitude)],{
            color:color, radius:10, fillOpacity:0.7
        }).addTo(map);

        const popup=`<b>${c.title}</b><br>Status:${c.status}<br>Priority:${c.priority}<br>Category:${c.category}<br>Department:${c.department_name ?? '-'}`;
        marker.bindPopup(popup);
    }
});
</script>
</body>
</html>
