<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch user details
$query = "SELECT username, email, full_name, phone_number, address, profile_picture FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $phone = trim($_POST['phone_number']);
    $address = trim($_POST['address']);

    // File upload handling
    $profilePicture = $user['profile_picture'];
    if (!empty($_FILES['profile_picture']['name'])) {
        $targetDir = "uploads/";
        $fileExtension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $uniqueFilename = $targetDir . uniqid("img_", true) . "." . $fileExtension;
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uniqueFilename)) {
            $profilePicture = $uniqueFilename;
        } else {
            $_SESSION['error'] = "Failed to upload the profile picture.";
            header("Location: profile.php");
            exit();
        }
    }

    $updateQuery = "UPDATE users SET full_name = ?, phone_number = ?, address = ?, profile_picture = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ssssi", $fullName, $phone, $address, $profilePicture, $userId);

    if ($updateStmt->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['error'] = "Error updating profile. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Profile - CivicGuardians</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== Body & Global Styles ===== */
body {
    font-family: 'Roboto', sans-serif;
    margin:0; padding:0;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    color:#222;
    overflow-x:hidden;
}

/* ===== Floating Icons ===== */
.floating-icon {
    position:absolute;
    font-size:2rem;
    color: rgba(0,191,165,0.2);
    animation: floatUp 15s linear infinite;
}
@keyframes floatUp {
    0% { transform: translateY(100vh) rotate(0deg); opacity:0; }
    50% { opacity:0.5; }
    100% { transform: translateY(-10vh) rotate(360deg); opacity:0; }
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
    margin:0; font-size:2.5rem;
    text-shadow:0 0 20px #00bfa5,0 0 30px #1de9b6;
}

/* ===== Container ===== */
.container{
    max-width:700px;
    margin:3rem auto 5rem;
    background: linear-gradient(145deg,#ffffff,#e0f7fa);
    padding:35px 40px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
    position:relative;
    overflow:hidden;
    animation: fadeIn 1.5s ease;
}
@keyframes fadeIn { 0%{opacity:0; transform:translateY(-30px);} 100%{opacity:1; transform:translateY(0);} }

h2 {
    text-align: center;
    font-size: 2rem;
    color: #00bfa5;
    margin-bottom: 25px;
    /* Reduced blur */
    text-shadow: 0 0 2px #00695c; 
}


/* ===== Form Elements ===== */
label { font-weight:700; margin-bottom:6px; display:block; color:#004d40; }
input, textarea, button { width:100%; padding:12px 15px; margin:10px 0 20px 0; border-radius:12px; border:2px solid #00bfa5; font-size:1rem; transition:0.3s; }
input:focus, textarea:focus{ border-color:#1de9b6; box-shadow:0 0 10px rgba(0,191,165,0.5); outline:none; }
textarea{ min-height:120px; resize: vertical; }
button{
    background:linear-gradient(90deg,#00bfa5,#1de9b6);
    color:white; padding:14px; border:none; border-radius:50px;
    font-size:1.1rem; cursor:pointer;
    font-weight:bold;
    box-shadow:0 6px 15px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    animation: pulse 2s infinite;
}
button:hover{
    transform: translateY(-3px) scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    background:#1de9b6;
}
@keyframes pulse{
    0%,100%{ box-shadow:0 0 20px #00bfa5,0 0 40px #1de9b6; }
    50%{ box-shadow:0 0 40px #00bfa5,0 0 70px #1de9b6; }
}

/* ===== Profile Picture ===== */
.profile-picture{ text-align:center; margin-bottom:20px; }
.profile-picture img{ width:120px; height:120px; border-radius:50%; border:4px solid #00bfa5; box-shadow:0 4px 15px rgba(0,0,0,0.3); animation: rotateLogo 15s linear infinite; }

/* ===== Messages ===== */
.success-msg{color:green; font-weight:bold; margin-bottom:15px; text-align:center;}
.error-msg{color:red; font-weight:bold; margin-bottom:15px; text-align:center;}

/* ===== Footer ===== */
footer{
    background:#004d40; color:white; text-align:center; padding:2rem 1rem;
}
footer a{color:#1de9b6; text-decoration:none;}
footer a:hover{text-decoration:underline;}
</style>
</head>
<body>

<!-- Floating Icons -->
<i class="fas fa-user floating-icon" style="left:10%; animation-delay:0s;"></i>
<i class="fas fa-cog floating-icon" style="left:50%; animation-delay:5s;"></i>
<i class="fas fa-id-card floating-icon" style="left:80%; animation-delay:10s;"></i>

<header>
    <a href="index.php"><img src="assets/logo.png" alt="CivicGuardians Logo" class="logo"></a>
    <h1>Manage Your Profile</h1>
</header>

<div class="container">
    <h2>Update Your Details</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-msg"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-msg"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="profile-picture">
        <img src="<?= htmlspecialchars($user['profile_picture'] ?: 'uploads/default-avatar.png') ?>" alt="Profile Picture">
    </div>

    <form action="profile.php" method="POST" enctype="multipart/form-data">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>

        <label for="phone_number">Phone Number</label>
        <input type="text" id="phone_number" name="phone_number" value="<?= htmlspecialchars($user['phone_number']) ?>" required>

        <label for="address">Address</label>
        <textarea id="address" name="address"><?= htmlspecialchars($user['address']) ?></textarea>

        <label for="profile_picture">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

        <button type="submit"><i class="fas fa-save"></i> Update Profile</button>
    </form>
</div>

<footer>
    &copy; 2025 CivicGuardians. All rights reserved.
</footer>
</body>
</html>
