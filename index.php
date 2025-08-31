<?php
require_once 'auth.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><span class="highlight">FitZone</span> Fitness Center</h1>
            </div>
            <nav>
                <ul>
                    <li class="current"><a href="index.php">Home</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="showcase">
        <div class="container">
            <h1>Welcome to FitZone Fitness Center</h1>
            <p>Your premier fitness destination in Kurunegala offering state-of-the-art equipment, personalized training, and a variety of fitness classes.</p>
        </div>
    </section>

    <section id="boxes">
        <div class="container">
            <div class="box">
                <h3>Our Classes</h3>
                <p>Cardio, Strength Training, Yoga, Zumba and more to help you achieve your fitness goals.</p>
            </div>
            <div class="box">
                <h3>Personal Training</h3>
                <p>Work with our certified trainers for personalized workout plans and guidance.</p>
            </div>
            <div class="box">
                <h3>Membership</h3>
                <p>Flexible membership options to suit your needs and budget.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>FitZone Fitness Center &copy; 2023</p>
    </footer>
</body>
</html>