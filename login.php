<?php
session_start();
include 'dbcon.php';

if(!isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
}

$pelangganQuery = "SELECT * FROM pelanggan WHERE username='$username' AND password='$password'";
$pelangganResult = mysqli_query($conn, $pelangganQuery);

//Check Admin
$adminQuery = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$adminResult = mysqli_query($conn, $adminQuery);

if(mysqli_num_rows($adminResult) > 0){
    $_SESSION['role'] = 'admin';
    header('Location: admin.php');
    exit();
}

if(mysqli_num_rows($pelangganResult) > 0){
    $_SESSION['role'] = 'pelanggan';
    header('Location: main.php');
    exit();
}

    echo "<script>
            alert('Username atau kata laluan salah!');
            window.location.href = 'login.php';
          </script>";
    exit();

} else {
    // Prevent direct access to this PHP file without submitting the form
    header('Location: login.php');
    exit();
}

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
