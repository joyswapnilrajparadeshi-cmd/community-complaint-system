<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Display success or error messages
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $message = isset($_GET['message']) ? urldecode($_GET['message']) : '';

    if ($status === 'success') {
        echo '<div class="alert alert-success">Notification sent successfully!</div>';
    } elseif ($status === 'error') {
        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($message) . '</div>';
    }
}

// Fetch dashboard data
$statusQuery = "SELECT status, COUNT(*) AS count FROM complaints GROUP BY status";
$statusResult = $conn->query($statusQuery);
$statusData = [];
while ($row = $statusResult->fetch_assoc()) $statusData[] = $row;

$priorityQuery = "SELECT priority, COUNT(*) AS count FROM complaints GROUP BY priority";
$priorityResult = $conn->query($priorityQuery);
$priorityData = [];
while ($row = $priorityResult->fetch_assoc()) $priorityData[] = $row;

$totalComplaintsQuery = "SELECT COUNT(*) AS total FROM complaints";
$totalComplaintsResult = $conn->query($totalComplaintsQuery);
$totalComplaints = $totalComplaintsResult->fetch_assoc()['total'];

// Fetch all complaints
// Fetch complaints with filters
$complaintsQuery = "SELECT c.*, u.username AS reporter_name, d.name AS department_name 
                    FROM complaints c
                    LEFT JOIN users u ON c.user_id = u.id
                    LEFT JOIN departments d ON c.department_id = d.id
                    WHERE 1=1"; // base condition

$params = [];
$types = "";

// Keyword filter
if (!empty($_GET['keyword'])) {
    $complaintsQuery .= " AND (c.title LIKE ? OR c.description LIKE ?)";
    $keyword = "%" . $_GET['keyword'] . "%";
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "ss";
}

// Category filter
if (!empty($_GET['category'])) {
    $complaintsQuery .= " AND c.category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}

// Status filter
if (!empty($_GET['status'])) {
    $complaintsQuery .= " AND c.status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

// Date filter
if (!empty($_GET['date'])) {
    $complaintsQuery .= " AND DATE(c.reported_at) = ?";
    $params[] = $_GET['date'];
    $types .= "s";
}

$complaintsQuery .= " ORDER BY c.reported_at DESC";

$stmt = $conn->prepare($complaintsQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$complaintsResult = $stmt->get_result();

$complaintsData = [];
while ($row = $complaintsResult->fetch_assoc()) {
    $complaintsData[] = $row;
}


// Fetch filter categories
$categoriesQuery = "SELECT DISTINCT category FROM complaints";
$categoriesResult = $conn->query($categoriesQuery);

$statuses = ['Pending Review', 'In Progress', 'Resolved'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIH Admin Dashboard</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ================= Body ================= */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #0d0d0d;
    color: #e0e0e0;
}

/* ================= Header ================= */
h1 {
    text-align: center;
    font-size: 3em;
    margin: 20px 0;
    background: linear-gradient(90deg, #ff416c, #dd2476, #ffb347, #ff416c);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradientMove 8s ease infinite;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
}
@keyframes gradientMove {0% {background-position:0% 50%;}50% {background-position:100% 50%;}100% {background-position:0% 50%;}}

/* ================= Logout ================= */
.logout-container {display:flex;justify-content:flex-end;padding:15px 30px;}
.logout-button {
    background: linear-gradient(45deg, #ff416c, #ff4b2b, #ff8c00);
    background-size: 300% 300%;
    color:#fff;font-weight:700;padding:12px 25px;border-radius:50px;
    text-decoration:none;box-shadow:0 0 20px #ff416c,0 0 30px #ff4b2b,0 0 40px #ff8c00;
    transition: transform 0.3s, box-shadow 0.3s; animation: buttonGlow 6s ease infinite;
}
.logout-button:hover {transform: scale(1.15); box-shadow: 0 0 30px #ff416c,0 0 40px #ff4b2b,0 0 50px #ff8c00;}
@keyframes buttonGlow {0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}

/* ================= Cards ================= */
.cards {display:flex;flex-wrap:wrap;justify-content:center;gap:25px;margin:30px 0;}
.card {
    background: linear-gradient(135deg, #1f1c2c, #342a49);
    color:#fff;width:250px;border-radius:20px;padding:30px 20px;text-align:center;
    box-shadow:0 0 20px #ff416c,0 0 30px #6a4fbf inset;transition: transform 0.3s,box-shadow 0.3s, background 0.3s;
    position:relative;overflow:hidden;
}
.card::before {
    content: ''; position:absolute; top:-50%; left:-50%; width:200%; height:200%;
    background: linear-gradient(120deg, rgba(255,255,255,0.2), rgba(255,255,255,0));
    transform: rotate(45deg); animation: shine 3s linear infinite;
}
@keyframes shine {0% {transform: rotate(45deg) translateX(-200%);}100% {transform: rotate(45deg) translateX(200%);}}
.card:hover {transform: translateY(-15px) scale(1.08); box-shadow:0 0 40px #ff416c,0 0 50px #6a4fbf,0 0 60px #ffb347 inset; background: linear-gradient(135deg,#4b367c,#6a4fbf,#ff416c); background-size:400% 400%; animation: gradientMove 5s ease infinite;}
.card h2 {font-size:1.8em;margin-bottom:15px;text-shadow:1px 1px 8px #fff;}

/* ================= Charts ================= */
.charts {display:flex;flex-wrap:wrap;justify-content:space-around;gap:30px;}
canvas {background:#1e1e1e;border-radius:20px;padding:20px;box-shadow:0 0 20px #6a4fbf,0 0 30px #ff416c inset;}

/* ================= Filter Form ================= */
.filter-form {display:flex;flex-wrap:wrap;justify-content:center;gap:15px;margin:30px 0;}
.filter-form select, .filter-form input {padding:12px 20px;font-size:1rem;border-radius:50px;border:none;background:#1e1e1e;color:#fff;}
.filter-form button {padding:12px 20px;font-size:1rem;border-radius:50px;border:none;background: linear-gradient(45deg,#ff416c,#ff4b2b,#ff8c00);color:#fff;font-weight:700;cursor:pointer;transition:transform 0.3s; box-shadow:0 0 20px #ff416c,0 0 30px #ff4b2b,0 0 40px #ff8c00; animation: buttonGlow 6s ease infinite;}
.filter-form button:hover {transform: scale(1.05);}

/* ================= Tables ================= */
table {width:100%;border-collapse:collapse;margin:20px 0;background:#1e1e1e;border-radius:15px;overflow:hidden;box-shadow:0 0 20px #ff416c inset,0 0 25px #6a4fbf inset;}
th {background:linear-gradient(45deg,#ff416c,#6a4fbf);color:#fff;padding:15px;}
td {padding:15px;border-bottom:1px solid #333;}
tr:hover {background:#2c2c2c;}
a {color:#ff416c;font-weight:600;text-decoration:none;}
a:hover {text-decoration:underline;}

/* ================= Notification Form ================= */
.notification-form {background: linear-gradient(135deg,#1f1c2c,#342a49);color:#fff;padding:25px;border-radius:20px;margin:50px 0;box-shadow:0 0 30px #ff416c,0 0 40px #6a4fbf inset;position:relative;overflow:hidden;}
.notification-form::before {content: ''; position:absolute; top:-50%; left:-50%; width:200%; height:200%; background: linear-gradient(120deg, rgba(255,255,255,0.1), rgba(255,255,255,0)); transform: rotate(45deg); animation: shine 4s linear infinite;}
.notification-form textarea {width:100%;border-radius:15px;padding:15px;border:1px solid #555;background:#1e1e1e;color:#fff;resize:none;}
.notification-form button {width:100%;padding:15px;border-radius:50px;background: linear-gradient(45deg,#ff416c,#ff4b2b,#ff8c00);color:#fff;font-size:1.1rem;font-weight:700;border:none;cursor:pointer;transition:all 0.3s;box-shadow:0 0 20px #ff416c,0 0 30px #ff4b2b,0 0 40px #ff8c00;animation: buttonGlow 6s ease infinite;}
.notification-form button:hover {transform: scale(1.05);}

/* ================= Map ================= */
#adminMap {width:100%;height:450px;border-radius:20px;margin:30px 0;box-shadow:0 0 25px #6a4fbf,0 0 35px #ff416c inset;}

/* ================= Evidence & Audio ================= */
.evidence-list img {max-width:80px;margin:5px;border-radius:10px;border:1px solid #555;}
.evidence-list a {display:block;margin:5px 0;color:#ff416c;font-weight:600;}
audio {max-width:200px;display:block;margin:5px 0;}

/* ================= Alerts ================= */
.alert {padding:15px;margin:20px auto;width:90%;text-align:center;font-weight:700;border-radius:20px;box-shadow:0 0 20px #ff416c,0 0 25px #6a4fbf inset;}
.alert-success {background:#4caf50;color:#fff;}
.alert-danger {background:#f44336;color:#fff;}
</style>
</head>
<body>

<div class="dashboard-container">

    <!-- Logout -->
    <div class="logout-container">
        <a href="logout.php" class="logout-button">Logout</a>
    </div>

    <h1>Admin Dashboard</h1>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h2>Total Complaints</h2>
            <p><?= $totalComplaints ?></p>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts">
        <div>
            <h3>Status Overview</h3>
            <canvas id="statusChart"></canvas>
        </div>
        <div>
            <h3>Priority Overview</h3>
            <canvas id="priorityChart"></canvas>
        </div>
    </div>

    <!-- Map -->
    <h2>Complaints Map</h2>
    <div id="adminMap"></div>

    <!-- Filter Form -->
    <form method="GET" class="filter-form" action="admin_dashboard.php">
        <input type="text" name="keyword" placeholder="Search by keyword" value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php while ($row = $categoriesResult->fetch_assoc()): ?>
                <option value="<?= $row['category'] ?>" <?= isset($_GET['category']) && $_GET['category']===$row['category']?'selected':'' ?>>
                    <?= $row['category'] ?>
                </option>
            <?php endwhile; ?>
        </select>
        <select name="status">
            <option value="">All Status</option>
            <?php foreach ($statuses as $statusOption): ?>
                <option value="<?= $statusOption ?>" <?= isset($_GET['status']) && $_GET['status']===$statusOption?'selected':'' ?>>
                    <?= $statusOption ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
        <button type="submit">Filter</button>
    </form>

    <!-- Complaints Table -->
    <div class="complaints-table">
        <h2>Complaints</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Reporter</th><th>Title</th><th>Description</th><th>Category</th><th>Priority</th><th>Status</th><th>Incident Date</th><th>Location</th><th>Department</th><th>Evidence</th><th>Voice Note</th><th>Reported At</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($complaintsData as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['reporter_name']) ?></td>
                    <td><?= htmlspecialchars($c['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars($c['description'])) ?></td>
                    <td><?= htmlspecialchars($c['category']) ?></td>
                    <td><?= htmlspecialchars($c['priority']) ?></td>
                    <td><?= htmlspecialchars($c['status']) ?></td>
                    <td><?= htmlspecialchars($c['reported_at']) ?></td>
                    <td><?= htmlspecialchars($c['location']) ?></td>
                    <td><?= htmlspecialchars($c['department_name'] ?? '-') ?></td>
                    <td>
    <div class="evidence-list">
    <?php
    $cid = $c['id'];
    $mediaQuery = $conn->prepare("SELECT * FROM complaint_media WHERE complaint_id=?");
    $mediaQuery->bind_param("i", $cid);
    $mediaQuery->execute();
    $mediaResult = $mediaQuery->get_result();

    $files = [];
    while ($media = $mediaResult->fetch_assoc()) {
        $filePath = "SIH/uploads/" . basename($media['file_path']);
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg','jpeg','png','gif'])) {
            echo "<img src='/{$filePath}' alt='Evidence'>";
        } else {
            // collect non-image files to show under voice/audio
            $files[] = $filePath;
        }
    }
    ?>
    </div>
</td>
<td>
    <?php
    // Show voice note (if any)
    if (!empty($c['voice_file'])) {
        echo "<audio controls><source src='/SIH/uploads/" . basename($c['voice_file']) . "' type='audio/webm'></audio>";
    }

    // Show other non-image files
    if (!empty($files)) {
        foreach ($files as $f) {
            echo "<a href='/$f' target='_blank'>View File</a>";
        }
    }
    ?>
</td>

                    <td><?= htmlspecialchars($c['reported_at']) ?></td>
                    <td>
                        <a href="edit_complaint.php?id=<?= $c['id'] ?>">Edit</a> |
                        <a href="delete_complaint.php?id=<?= $c['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Notification Form -->
    <div class="notification-form">
        <h2>Send Notification to Users</h2>
        <form method="POST" action="send_notification.php">
            <label for="user_id">Select User:</label>
            <select name="user_id" id="user_id" required>
                <?php
                $query = "SELECT id, username FROM users";
                $result = $conn->query($query);
                while($row = $result->fetch_assoc()){
                    echo "<option value='{$row['id']}'>{$row['username']}</option>";
                }
                ?>
            </select>
            <label for="complaint_id">Link to Complaint (Optional):</label>
            <select name="complaint_id" id="complaint_id">
                <option value="">None</option>
                <?php
                $query = "SELECT id, title FROM complaints";
                $result = $conn->query($query);
                while($row = $result->fetch_assoc()){
                    echo "<option value='{$row['id']}'>{$row['title']}</option>";
                }
                ?>
            </select>
            <label for="message">Message:</label>
            <textarea name="message" id="message" required></textarea>
            <button type="submit">Send Notification</button>
        </form>
    </div>

    <!-- Feedback Table -->
    <div class="feedback-table">
        <h2>User Feedback</h2>
        <table>
            <thead>
                <tr>
                    <th>Feedback ID</th><th>User Name</th><th>Complaint Title</th><th>Rating</th><th>Comments</th><th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $feedbackQuery = "
                SELECT f.id, u.username AS user_name, c.title AS complaint_title, f.rating, f.comments, f.created_at
                FROM feedback f
                JOIN users u ON f.user_id=u.id
                JOIN complaints c ON f.complaint_id=c.id
                ORDER BY f.created_at DESC
            ";
            $feedbackResult = $conn->query($feedbackQuery);
            while($f = $feedbackResult->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $f['id'] ?></td>
                    <td><?= htmlspecialchars($f['user_name']) ?></td>
                    <td><?= htmlspecialchars($f['complaint_title']) ?></td>
                    <td><?= htmlspecialchars($f['rating']) ?>/5</td>
                    <td><?= nl2br(htmlspecialchars($f['comments'])) ?></td>
                    <td><?= htmlspecialchars($f['created_at']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// ================= Charts =================
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($statusData,'status')) ?>,
        datasets: [{
            label: 'Status Count',
            data: <?= json_encode(array_column($statusData,'count')) ?>,
            backgroundColor: ['#ff416c','#6a4fbf','#ffb347']
        }]
    }
});

const priorityCtx = document.getElementById('priorityChart').getContext('2d');
const priorityChart = new Chart(priorityCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($priorityData,'priority')) ?>,
        datasets: [{
            label: 'Priority Count',
            data: <?= json_encode(array_column($priorityData,'count')) ?>,
            backgroundColor: ['#ff416c','#6a4fbf','#ffb347']
        }]
    }
});

// ================= Map =================
var map = L.map('adminMap').setView([20.5937, 78.9629], 5); // India Center
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
}).addTo(map);

// Add markers
<?php foreach($complaintsData as $c): 
    if(!empty($c['latitude']) && !empty($c['longitude'])):
?>
    L.marker([<?= $c['latitude'] ?>, <?= $c['longitude'] ?>])
        .addTo(map)
        .bindPopup("<b><?= addslashes($c['title']) ?></b><br><?= addslashes($c['description']) ?>");
<?php endif; endforeach; ?>
</script>

</body>
</html>
