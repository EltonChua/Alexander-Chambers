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
        <link rel="stylesheet" href="css/login.css">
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
            <form class="login-form" action="main.php" method="POST">
                <h2>Login</h2>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="signup-link">
                    <a href="signup.html">Don't have an account? Sign Up</a>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
