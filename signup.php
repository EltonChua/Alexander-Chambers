<?php
session_start();
include 'dbcon.php';

// Proses pendaftaran akaun
if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Semak jika e-mel telah wujud
    $checkEmailQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $checkEmailQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('E-mel telah berdaftar. Sila guna e-mel lain.'); window.location.href='signup.php';</script>";
    } else {
        // 2. Masukkan maklumat ke dalam jadual users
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
<html lang="ms">
    <head>
        <title>Daftar Akaun - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/signup.css?v=2">
    </head>
    <body>
        <header>
            <nav>
                <a href="index.php" class="logo-link">
                    <img src="images/logo.png" alt="Logo Firma Guaman Alexander Chambers" class="logo-img">
                </a>
                <div class="settings-dropdown">
                    <button type="button" class="settings-btn" onclick="toggleSettings()">⚙ Tetapan</button>
                    <div class="settings-menu" id="settings-menu">
                        <span class="settings-label">Saiz Tulisan</span>
                        <div class="font-controls">
                            <button type="button" onclick="changeFontSize(-1)" title="Kecilkan Tulisan">A-</button>
                            <button type="button" onclick="changeFontSize(0)" title="Saiz Asal">A</button>
                            <button type="button" onclick="changeFontSize(1)" title="Besarkan Tulisan">A+</button>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
        <main class="main-content">
            <form class="signup-form" action="" method="POST">
                <h2>Daftar Akaun</h2>
                <div class="form-group">
                    <label for="full_name">Nama Penuh:</label>
                    <input type="text" placeholder="Contoh: Ahmad bin Ali" id="full_name" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mel:</label>
                    <input type="email" placeholder="contoh@gmail.com" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Laluan:</label>
                    <input type="password" placeholder="Masukkan kata laluan" id="password" name="password" required>
                </div>
                <div class="signup-link">
                    <a href="login.php">Sudah mempunyai akaun? Log Masuk</a>
                </div>
                <button type="submit" name="submit" class="btn">Daftar Akaun</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>
        <script src="js/fontsize.js"></script>
    </body>
</html>
