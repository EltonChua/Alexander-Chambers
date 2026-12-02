<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/signup.css">
    </head>
    <body>
        <header>
            <nav>
                <h1 class="logo">
                    <a href="index.php" class="logo">Firma Guaman Alexander Chambers</a>
                </h1>
            </nav>
        </header>
        <main class="main-content">
            <form class="signup-form" action="login.php" method="POST">
                <h2>Sign Up</h2>
                <div class="form-group">
                    <label for="username">Full Name:</label>
                    <input type="text" placeholder="John" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" placeholder="example@gmail.com" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" placeholder="012-3456789" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" placeholder="123456789 id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" placeholder="123456789 id="confirm-password" name="confirm-password" required>
                </div>
                <button type="submit" class="btn">Sign Up</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
