<?php
include 'db.php';
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? 'user';

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!in_array($role, ['user', 'admin'])) {
        $error = "Invalid role selected.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "SELECT * FROM users WHERE email = ? OR username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ss', $email, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Email or Username already exists.";
        } else {
            $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ssss', $username, $email, $hashed_password, $role);
            if ($stmt->execute()) {
                $success = "Registration successful! You can now log in.";
            } else {
                $error = "Error occurred. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - CivicGuardians</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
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

/* Floating background icons */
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

/* Card Container */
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

.container h1 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    color: #004d40;
    text-shadow: 0 0 10px #00bfa5;
}

/* Logo */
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
.form-group input, .form-group select {
    width: 100%;
    padding: 10px;
    border: 2px solid #b2dfdb;
    border-radius: 15px;
    outline: none;
    transition: all 0.3s ease;
}
.form-group input:focus, .form-group select:focus {
    border-color: #00bfa5;
    box-shadow: 0 0 15px #00bfa5;
}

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

/* Messages */
.message {
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: bold;
    color: #d9534f;
    text-align: center;
    text-shadow: 0 0 5px rgba(0,0,0,0.1);
}
.message.success {
    color: #5cb85c;
}

/* Links */
.links {
    margin-top: 20px;
}
.links a {
    display: inline-block;
    margin: 5px 10px;
    padding: 10px 20px;
    background: #00bfa5;
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 0 20px #00bfa5, 0 0 40px #1de9b6;
    transition: all 0.3s ease;
}
.links a:hover {
    background: #1de9b6;
    transform: scale(1.05);
}

/* Animations */
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 20px #00bfa5, 0 0 40px #1de9b6; }
    50% { box-shadow: 0 0 40px #00bfa5, 0 0 70px #1de9b6; }
}
</style>
</head>
<body>

<!-- Floating Icons -->
<i class="fas fa-user floating-icon" style="left:5%; animation-delay:0s;"></i>
<i class="fas fa-envelope floating-icon" style="left:25%; animation-delay:4s;"></i>
<i class="fas fa-lock floating-icon" style="left:50%; animation-delay:8s;"></i>
<i class="fas fa-users-cog floating-icon" style="left:75%; animation-delay:12s;"></i>

<div class="container">
    <!-- Logo -->
    <div class="logo">
        <img src="assets/logo.png" alt="CivicGuardians Logo">
    </div>

    <h1>Register</h1>
    <?php if ($error): ?>
        <div class="message"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="role">Register as</label>
            <select id="role" name="role" required>
                <option value="user" selected>User</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="form-group">
            <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
        </div>
    </form>

    <div class="links">
        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Go to Login</a>
        <a href="index.php"><i class="fas fa-home"></i> Go to Home</a>
    </div>
</div>

</body>
</html>
