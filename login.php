<?php
session_start();
include 'dbcon.php';

//Form submission process
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $pelangganQuery = "SELECT * FROM users WHERE email = '$username' AND password = '$password'";
    $pelangganResult = mysqli_query($conn, $pelangganQuery);

    $adminQuery = "SELECT * FROM admin WHERE email = '$username' AND password = '$password'";
    $adminResult = mysqli_query($conn, $adminQuery);

    if (mysqli_num_rows($pelangganResult) > 0) {
        $pelangganData = mysqli_fetch_assoc($pelangganResult);
        $_SESSION['role'] = 'pelanggan';
        $_SESSION['idPelanggan'] = $pelangganData['user_id'];
        $_SESSION['namaPelanggan'] = $pelangganData['full_name'];
    
        echo "<script>alert('Selamat Datang " . $_SESSION['namaPelanggan'] . "!'); window.location.href='main.php';</script>";

    } elseif (mysqli_num_rows($adminResult) > 0) {
        $adminData = mysqli_fetch_assoc($adminResult);
        $_SESSION['role'] = 'admin';
        $_SESSION['Admin'] = $adminData['username'];
        $_SESSION['idAdmin'] = $adminData['admin_id'];

        echo "<script>alert('Selamat Datang " . $_SESSION['Admin'] . "!'); window.location.href='admin.php';</script>";

    } else {

        echo "<script>alert('Pengguna Tidak Sah. ID atau Katalaluan salah.'); window.location.href='login.php';</script>";

    }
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
            <form class="login-form" action="" method="POST">
                <h2>Login</h2>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="text" placeholder="example@gmail.com" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" placeholder="123456789" id="password" name="password" required>
                </div>
                <div class="signup-link">
                    <a href="signup.php">Don't have an account? Sign Up</a>
                </div>
                <button type="submit" name="submit" class="btn">Login</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
