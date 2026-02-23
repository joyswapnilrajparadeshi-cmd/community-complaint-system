<?php 
session_start();
require 'db.php'; 
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $query = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows === 1) {
            $otp = rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $updateQuery = $conn->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
            $updateQuery->bind_param("sss", $otp, $expiry, $email);

            if ($updateQuery->execute()) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'joyswapnilrajparadeshi@gmail.com';
                    $mail->Password = 'kdbddmffsotggrjt';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->SMTPOptions = [
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true,
                        ],
                    ];

                    $mail->setFrom('joyswapnilrajparadeshi@gmail.com', 'Community Complaint System');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Password Reset OTP';
                    $mail->Body = "<p>Your OTP for password reset is: <strong>$otp</strong></p>
                                   <p>This OTP is valid for 10 minutes.</p>";

                    $mail->send();

                    header("Location: verify_otp.php?email=" . urlencode($email));
                    exit();

                } catch (Exception $e) {
                    $error = "Failed to send email. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $error = "Failed to generate OTP. Please try again.";
            }
        } else {
            $error = "Email not found in our records.";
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
<title>Forgot Password - CivicGuardians</title>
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
.container h1 {
    margin-bottom: 2rem;
    color: #004d40;
}
input[type="email"], button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
}
input[type="email"] { background: #fff; color: #000; }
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
    <h1>Forgot Password</h1>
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
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit"><i class="fas fa-envelope"></i> Send OTP</button>
    </form>
</div>

<footer>
    <p>&copy; 2025 CivicGuardians. All rights reserved.</p>
</footer>

</body>
</html>
