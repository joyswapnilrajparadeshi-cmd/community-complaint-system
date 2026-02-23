<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("db.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid complaint ID");
}

$complaint_id = intval($_GET['id']);

// Fetch complaint details
$sql = "SELECT c.*, u.username, d.name AS department_name
        FROM complaints c
        JOIN users u ON c.user_id = u.id
        LEFT JOIN departments d ON c.department_id = d.id
        WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $complaint_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Complaint not found");
}
$complaint = $result->fetch_assoc();

// Fetch media files for this complaint
$mediaQuery = $conn->prepare("SELECT * FROM complaint_media WHERE complaint_id=?");
$mediaQuery->bind_param("i", $complaint_id);
$mediaQuery->execute();
$mediaResult = $mediaQuery->get_result();
$mediaFiles = [];
while ($row = $mediaResult->fetch_assoc()) {
    $mediaFiles[] = $row['file_path'];
}

// Separate voice notes and other files
$voiceFiles = [];
$otherFiles = [];
foreach ($mediaFiles as $file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ['webm','mp3','ogg'])) {
        $voiceFiles[] = $file;
    } else {
        $otherFiles[] = $file;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Complaint - CivicGuardians</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background: linear-gradient(135deg, #e0f7fa, #b2dfdb); color:#222; overflow-x:hidden; }
header { text-align:center; background: linear-gradient(90deg,#00bfa5,#1de9b6); padding:2rem 1rem; color:#fff; position:relative; overflow:hidden; }
header img.logo { width:100px; margin-bottom:10px; animation: rotateLogo 15s linear infinite; }
header h1 { margin:0; font-size:2.5rem; text-shadow:0 0 20px #00bfa5,0 0 30px #1de9b6; }
@keyframes rotateLogo { 0%{transform:rotate(0deg);} 100%{transform:rotate(360deg);} }
nav{ display:flex; justify-content:center; flex-wrap:wrap; background:#00695c; padding:0.75rem 0; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
nav a{ color:white; text-decoration:none; margin:0.5rem 1rem; font-size:1.1rem; padding:0.5rem 1.5rem; border-radius:50px; transition: all 0.3s ease; }
nav a:hover{ background:#00bfa5; color:#004d40; box-shadow:0 0 15px #00bfa5,0 0 30px #1de9b6; }
.container{ max-width:800px; margin:3rem auto 5rem; background: linear-gradient(145deg,#ffffff,#e0f7fa); padding:35px 40px; border-radius:20px; box-shadow:0 15px 30px rgba(0,0,0,0.3); position:relative; overflow:hidden; }
h2 { text-align: center; font-size: 2rem; color: #00bfa5; margin-bottom: 25px; text-shadow: 1px 1px 2px #004d40; }
.detail { margin-bottom:18px; }
.detail strong { color:#004d40; }
#map{ height:350px; border-radius:20px; border:2px solid #00bfa5; margin-bottom:20px; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
.evidence{ margin-top:10px; display:flex; flex-wrap:wrap; }
.evidence img{ max-width:150px; margin:8px; border-radius:12px; border:1px solid #ccc; }
.evidence a{ margin:8px; color:#004d40; text-decoration:none; }
.evidence a:hover{ text-decoration:underline; color:#00bfa5; }
audio{ margin-top:10px; width:100%; outline:none; border-radius:12px; }
footer{ background:#004d40; color:white; text-align:center; padding:2rem 1rem; }
footer a{color:#1de9b6; text-decoration:none;}
footer a:hover{text-decoration:underline;}
</style>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

<header>
    <a href="index.php"><img src="assets/logo.png" alt="CivicGuardians Logo" class="logo"></a>
    <h1>Smart Community Complaint System</h1>
</header>

<nav>
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="user_dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="container">
    <h2><i class="fas fa-file-alt"></i> Complaint Details</h2>

    <div class="detail"><strong>Title:</strong> <?= htmlspecialchars($complaint['title']) ?></div>
    <div class="detail"><strong>Description:</strong> <?= nl2br(htmlspecialchars($complaint['description'])) ?></div>
    <div class="detail"><strong>Category:</strong> <?= htmlspecialchars($complaint['category']) ?></div>
    <div class="detail"><strong>Department:</strong> <?= htmlspecialchars($complaint['department_name'] ?? 'Not assigned') ?></div>
    <div class="detail"><strong>Reported By:</strong> <?= htmlspecialchars($complaint['username']) ?></div>
    <div class="detail"><strong>Location:</strong> <?= htmlspecialchars($complaint['location']) ?></div>

    <h3><i class="fas fa-map-marker-alt"></i> Geo Location</h3>
    <div id="map"></div>

    <?php if (!empty($otherFiles)): ?>
    <h3><i class="fas fa-paperclip"></i> Evidence</h3>
    <div class="evidence">
        <?php
        foreach ($otherFiles as $file) {
            $basename = basename($file);
            $ext = strtolower(pathinfo($basename, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                echo "<img src='uploads/$basename' alt='Evidence'>";
            } elseif ($ext === 'pdf') {
                echo "<a href='uploads/$basename' target='_blank'><i class='fas fa-file-pdf'></i> View PDF</a>";
            } else {
                echo "<a href='uploads/$basename' target='_blank'><i class='fas fa-file'></i> View File</a>";
            }
        }
        ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($voiceFiles)): ?>
    <h3><i class="fas fa-microphone"></i> Voice Notes</h3>
    <?php foreach ($voiceFiles as $voice): 
        $basename = basename($voice);
    ?>
        <audio controls>
            <source src="uploads/<?= htmlspecialchars($basename) ?>" type="audio/webm">
            Your browser does not support the audio element.
        </audio>
    <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
// Leaflet map
const map = L.map('map').setView([<?= $complaint['latitude'] ?>, <?= $complaint['longitude'] ?>], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
L.marker([<?= $complaint['latitude'] ?>, <?= $complaint['longitude'] ?>])
    .addTo(map)
    .bindPopup("<?= htmlspecialchars($complaint['title']) ?>")
    .openPopup();
</script>

</body>
</html>
