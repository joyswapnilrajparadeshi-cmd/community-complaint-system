<?php
session_start();
include 'db.php'; // Database connection

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

if (isset($_SESSION['success'])) {
    echo '<div class="alert success">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert error">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}

$query = "SELECT id, title FROM complaints WHERE user_id = ? AND status = 'Resolved'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Feedback - CivicGuardians</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== Body & Global ===== */
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    margin:0; padding:0;
    color:#222;
    overflow-x:hidden;
}

/* ===== Header ===== */
header {
    text-align:center;
    background: linear-gradient(90deg,#00bfa5,#1de9b6);
    padding:2rem 1rem;
    color:#fff;
    position:relative;
    overflow:hidden;
}
header img.logo {
    width:100px;
    margin-bottom:10px;
    animation: rotateLogo 15s linear infinite;
}
header h1 {
    margin:0; 
    font-size:2.5rem;
    color: #fff; /* keep white */
    text-shadow: 0 0 10px #004d40, 0 0 20px #00bfa5, 0 0 30px #1de9b6; /* stronger glow */
}

@keyframes rotateLogo { 0%{transform:rotate(0deg);} 100%{transform:rotate(360deg);} }

/* ===== Container ===== */
.container{
    max-width:700px;
    margin:60px auto 80px;
    background: linear-gradient(145deg,#ffffff,#e0f7fa);
    padding:35px 40px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
    position:relative;
    overflow:hidden;
    animation: fadeIn 1.2s ease;
}
@keyframes fadeIn { 0%{opacity:0; transform:translateY(-20px);} 100%{opacity:1; transform:translateY(0);} }

h1 {
    text-align:center; color:#00bfa5; margin-bottom:30px;
    text-shadow:0 0 10px #004d40;
}

/* ===== Alerts ===== */
.alert {
    padding:12px 20px;
    border-radius:8px;
    font-weight:bold;
    margin-bottom:20px;
    text-align:center;
    font-size:1.1rem;
}
.alert.success { background-color:#4CAF50; color:white; }
.alert.error { background-color:#F44336; color:white; }

/* ===== Form Elements ===== */
label { font-weight:700; color:#004d40; margin-bottom:6px; display:block; }
select, textarea, input[type="submit"] {
    width:100%;
    padding:12px 15px;
    margin-bottom:20px;
    border-radius:12px;
    border:2px solid #00bfa5;
    font-size:1rem;
    transition:0.3s;
}
select:focus, textarea:focus, input[type="submit"]:focus {
    outline:none;
    border-color:#1de9b6;
    box-shadow:0 0 10px rgba(0,191,165,0.5);
}
textarea{ min-height:140px; resize: vertical; }

/* ===== Submit Button ===== */
input[type="submit"]{
    background:linear-gradient(90deg,#00bfa5,#1de9b6);
    color:white;
    font-weight:bold;
    border:none;
    cursor:pointer;
    box-shadow:0 6px 15px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    font-size:1.1rem;
    animation: pulse 2s infinite;
}
input[type="submit"]:hover{
    transform: translateY(-3px) scale(1.03);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    background:#1de9b6;
}
@keyframes pulse{
    0%,100%{ box-shadow:0 0 20px #00bfa5,0 0 40px #1de9b6; }
    50%{ box-shadow:0 0 40px #00bfa5,0 0 70px #1de9b6; }
}

/* ===== Footer ===== */
footer{
    text-align:center;
    background:#004d40;
    color:white;
    padding:2rem 1rem;
    font-weight:bold;
    margin-top:40px;
}
</style>
</head>
<body>

<header>
    <a href="index.php"><img src="assets/logo.png" alt="CivicGuardians Logo" class="logo"></a>
    <h1>Submit Your Feedback</h1>
</header>

<div class="container">
    <?php if ($result->num_rows === 0): ?>
        <p style="text-align:center; font-weight:bold; color:#004d40;">No resolved complaints available for feedback.</p>
    <?php else: ?>
    <form action="submit_feedback_handler.php" method="POST">
        <label for="complaint_id">Select Complaint</label>
        <select name="complaint_id" id="complaint_id" required>
            <option value="">-- Select Resolved Complaint --</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['title']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="rating">Rating (1-5)</label>
        <select name="rating" id="rating" required>
            <option value="">-- Select Rating --</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label for="comments">Comments</label>
        <textarea name="comments" id="comments" placeholder="Provide your feedback" required></textarea>

        <input type="submit" value="Submit Feedback">
    </form>
    <?php endif; ?>
</div>

<footer>
    &copy; 2025 CivicGuardians. All rights reserved.
</footer>

</body>
</html>
