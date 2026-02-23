<?php
session_start();
require 'db.php';

$error = "";
$success = "";

// Retrieve email from query parameter
if (!isset($_GET['email']) || !filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_GET['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);

    if (!is_numeric($otp) || strlen($otp) !== 6) {
        $error = "Invalid OTP format.";
    } else {
        $query = $conn->prepare("SELECT id, token_expiry FROM users WHERE email = ? AND reset_token = ?");
        $query->bind_param("ss", $email, $otp);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $expiry = $row['token_expiry'];

            if (strtotime($expiry) < time()) {
                $error = "OTP has expired. Please request a new one.";
            } else {
                $_SESSION['reset_email'] = $email;
                header("Location: reset_password.php");
                exit();
            }
        } else {
            $error = "Invalid OTP.";
        }
    }
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP - CivicGuardians</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    color: #222;
}
header {
    background: linear-gradient(90deg, #00bfa5, #1de9b6);
    color: #fff;
    padding: 2rem 1rem;
    text-align: center;
}
header h1 { font-size: 2.5rem; margin:0; text-shadow: 0 0 20px #00bfa5, 0 0 30px #1de9b6; }
nav {
    display: flex;
    justify-content: center;
    background: #00695c;
    padding: 0.75rem 0;
}
nav a {
    color: white;
    text-decoration: none;
    margin: 0 1rem;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    transition: all 0.3s ease;
}
nav a:hover { background: #00bfa5; color: #004d40; }
.container {
    max-width: 400px;
    margin: 4rem auto;
    padding: 2rem;
    background: linear-gradient(145deg, #ffffff, #e0f7fa);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-align: center;
}
.container h1 { margin-bottom: 2rem; color: #004d40; }
input[type="text"], button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
}
input[type="text"] { background: #fff; color: #000; }
button {
    background: #00bfa5;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 0 15px #00bfa5, 0 0 30px #1de9b6;
}
button:hover { background: #1de9b6; transform: scale(1.05); }
.message { margin: 1rem 0; font-weight: bold; }
.error { color: #ff1744; }
.success { color: #69f0ae; }
footer {
    background: #004d40;
    color: white;
    text-align: center;
    padding: 2rem 1rem;
}
footer a { color: #1de9b6; text-decoration: none; }
footer a:hover { text-decoration: underline; }
</style>
</head>
<body>

<header>
    <h1>Verify OTP</h1>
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
</nav>

<div class="container">
    <?php if ($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit"><i class="fas fa-key"></i> Verify OTP</button>
    </form>
</div>

<footer>
    <p>&copy; 2025 CivicGuardians. All rights reserved.</p>
</footer>

</body>
</html>
