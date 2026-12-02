<?php
session_start();
include 'dbcon.php';

// Form submission process
if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Check if email already exists
    $checkEmailQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $checkEmailQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Emel telah berdaftar. Sila guna emel lain.'); window.location.href='signup.php';</script>";
    } else {
        // 2. Insert into users table using ONLY the columns that exist in your screenshot
        $insertQuery = "INSERT INTO users (full_name, email, password) 
                        VALUES ('$full_name', '$email', '$password')";
        
        if (mysqli_query($conn, $insertQuery)) {
            echo "<script>alert('Pendaftaran Berjaya! Sila log masuk.'); window.location.href='login.php';</script>";
        } else {
            $error = mysqli_error($conn);
            echo "<script>alert('Pendaftaran Gagal: $error'); window.location.href='signup.php';</script>";
        }
    }
}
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
            <form class="signup-form" action="" method="POST">
                <h2>Sign Up</h2>
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" placeholder="John" id="full_name" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" placeholder="example@gmail.com" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" placeholder="123456789" id="password" name="password" required>
                </div>
                <button type="submit" name="submit" class="btn">Sign Up</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
