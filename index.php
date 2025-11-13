<?php
require_once 'config/session.php';

// phpinfo();

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Task is to create a simple User Registration page (user name, password) + Login Page + Dashboard page (where the logged in person name is visible). Use Core PHP + MySQL only. Validations etc have to be there.

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="home-body">
    <div class="hero-section">
        <div class="hero-background">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
            </div>
        </div>
        
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="hero-title">
                <span class="title-main">User System</span>
                <span class="title-sub">Secure • Simple</span>
            </h1>
           
            
            <div class="hero-actions">
                <a href="login.php" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
                <a href="register.php" class="btn btn-secondary">
                    <i class="fas fa-user-plus"></i>
                    <span>Get Started</span>
                </a>
            </div>
            
   
        </div>
    </div>
</body>
</html>
