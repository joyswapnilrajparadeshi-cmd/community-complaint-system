<?php
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email and Password are required.";
    } else {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: admin_dashboard.php');
                    exit;
                } else {
                    header('Location: user_dashboard.php');
                    exit;
                }
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - CivicGuardians</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== Body & Background ===== */
body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
    color: #222;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ===== Floating Icons ===== */
.floating-icon {
    position: absolute;
    font-size: 2rem;
    color: rgba(0, 191, 165, 0.2);
    animation: floatUp 15s linear infinite;
}
@keyframes floatUp {
    0% { transform: translateY(100vh) rotate(0deg); opacity:0; }
    50% { opacity:0.5; }
    100% { transform: translateY(-10vh) rotate(360deg); opacity:0; }
}

/* ===== Container ===== */
.container {
    background: linear-gradient(145deg, #ffffff, #e0f7fa);
    padding: 2.5rem 2rem;
    border-radius: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    width: 400px;
    max-width: 90%;
    position: relative;
    z-index: 10;
    text-align: center;
    animation: fadeIn 1.5s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== Logo ===== */
.logo {
    margin-bottom: 1.5rem;
}
.logo img {
    width: 100px;
    animation: rotateLogo 15s linear infinite;
}
@keyframes rotateLogo {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ===== Headings ===== */
.container h1 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    color: #004d40;
    text-shadow: 0 0 10px #00bfa5;
}

/* ===== Form ===== */
.form-group {
    margin-bottom: 15px;
    text-align: left;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #004d40;
}
.form-group input {
    width: 100%;
    padding: 10px;
    border: 2px solid #b2dfdb;
    border-radius: 15px;
    outline: none;
    transition: all 0.3s ease;
}
.form-group input:focus {
    border-color: #00bfa5;
    box-shadow: 0 0 15px #00bfa5;
}

/* ===== Submit Button ===== */
.form-group button {
    width: 100%;
    padding: 12px;
    background: #00bfa5;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: bold;
    color: #fff;
    cursor: pointer;
    box-shadow: 0 0 25px #00bfa5, 0 0 50px #1de9b6;
    animation: pulse 2s infinite;
    transition: transform 0.3s ease;
}
.form-group button:hover {
    background: #1de9b6;
    transform: scale(1.05);
}

/* ===== Messages ===== */
.message {
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: bold;
    color: #d9534f;
    text-align: center;
    text-shadow: 0 0 5px rgba(0,0,0,0.1);
}

/* ===== Links ===== */
.forgot-password, .register-link {
    margin-top: 10px;
}
.forgot-password a, .register-link a {
    text-decoration: none;
    color: #00bfa5;
    font-weight: bold;
    font-size: 14px;
    transition: all 0.3s ease;
}
.forgot-password a:hover, .register-link a:hover {
    color: #004d40;
    transform: scale(1.05);
}

/* ===== Animations ===== */
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 20px #00bfa5, 0 0 40px #1de9b6; }
    50% { box-shadow: 0 0 40px #00bfa5, 0 0 70px #1de9b6; }
}
</style>
</head>
<body>

<!-- Floating Icons -->
<i class="fas fa-envelope floating-icon" style="left:10%; animation-delay:0s;"></i>
<i class="fas fa-lock floating-icon" style="left:50%; animation-delay:5s;"></i>
<i class="fas fa-user floating-icon" style="left:80%; animation-delay:10s;"></i>

<div class="container">
    <!-- Logo -->
    <div class="logo">
        <img src="assets/logo.png" alt="CivicGuardians Logo">
    </div>

    <h1>Login</h1>
    <?php if ($error): ?>
        <div class="message"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
        </div>
    </form>

    <div class="forgot-password">
        <a href="forgot_password.php"><i class="fas fa-key"></i> Forgot Password?</a>
    </div>
    <div class="register-link">
        <a href="register.php"><i class="fas fa-user-plus"></i> Don't have an account? Register here</a>
    </div>
</div>

</body>
</html>
