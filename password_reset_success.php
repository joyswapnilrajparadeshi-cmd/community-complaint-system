<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Reset Successful - CivicGuardians</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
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
    font-size: 2.5rem;
    margin: 0;
    letter-spacing: 2px;
    text-shadow: 0 0 20px #00bfa5, 0 0 30px #1de9b6, 0 0 40px #ffffff;
}

/* ===== Navigation ===== */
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
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    transition: all 0.3s ease;
}
nav a:hover {
    background: #00bfa5;
    color: #004d40;
}

/* ===== Container ===== */
.container {
    max-width: 600px;
    margin: 4rem auto;
    padding: 2.5rem;
    background: linear-gradient(145deg, #ffffff, #e0f7fa);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-align: center;
}
.container h1 {
    color: #004d40;
    margin-bottom: 1.5rem;
    text-shadow: 0 0 10px #00bfa5;
}
.container p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}
.container a {
    display: inline-block;
    padding: 12px 30px;
    background: #00bfa5;
    color: #fff;
    text-decoration: none;
    font-size: 1.1rem;
    border-radius: 50px;
    font-weight: bold;
    box-shadow: 0 0 15px #00bfa5, 0 0 30px #1de9b6;
    transition: all 0.3s ease-in-out;
}
.container a:hover {
    background: #1de9b6;
    transform: scale(1.05);
}

/* ===== Features ===== */
.features {
    margin-top: 2rem;
    text-align: left;
}
.features h2 {
    font-size: 1.8rem;
    color: #004d40;
    margin-bottom: 1rem;
}
.features ul {
    list-style-type: none;
    padding: 0;
}
.features li {
    margin: 10px 0;
    font-size: 1rem;
    background: linear-gradient(90deg, #00bfa5, #1de9b6);
    color: #fff;
    padding: 10px 15px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

/* ===== Footer ===== */
footer {
    background: #004d40;
    color: white;
    text-align: center;
    padding: 2rem 1rem;
    margin-top: 4rem;
}
footer a {
    color: #1de9b6;
    text-decoration: none;
}
footer a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<header>
    <h1>Password Reset Successful</h1>
</header>

<nav>
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
</nav>

<div class="container">
    <h1><i class="fas fa-check-circle"></i> Success!</h1>
    <p>Your password has been updated successfully. You can now log in to your account using your new password.</p>
    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Go to Login</a>

    <div class="features">
        <h2>Additional Benefits:</h2>
        <ul>
            <li>Enhanced security for your account</li>
            <li>Seamless login experience</li>
            <li>Access to updated features</li>
            <li>24/7 support for any issues</li>
        </ul>
    </div>
</div>

<footer>
    <p>&copy; 2025 CivicGuardians. All rights reserved.</p>
</footer>

</body>
</html>
