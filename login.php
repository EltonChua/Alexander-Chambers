<?php
session_start();
include 'dbcon.php';

// Proses penghantaran borang
if (isset($_POST['submit'])) {
    $username = $_POST['email'];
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
    
        echo "<script>alert('Selamat Datang, " . $_SESSION['namaPelanggan'] . "!'); window.location.href='main.php';</script>";

    } elseif (mysqli_num_rows($adminResult) > 0) {
        $adminData = mysqli_fetch_assoc($adminResult);
        $_SESSION['role'] = 'admin';
        $_SESSION['Admin'] = $adminData['username'];
        $_SESSION['idAdmin'] = $adminData['admin_id'];

        echo "<script>alert('Selamat Datang, " . $_SESSION['Admin'] . "!'); window.location.href='main.php';</script>";

    } else {
        echo "<script>alert('Pengguna Tidak Sah. E-mel atau Kata Laluan salah.'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Log Masuk - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/login.css?v=2">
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
            <form class="login-form" action="" method="POST">
                <h2>Log Masuk</h2>
                <div class="form-group">
                    <label for="email">E-mel:</label>
                    <input type="text" placeholder="contoh@gmail.com" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Laluan:</label>
                    <input type="password" placeholder="Masukkan kata laluan" id="password" name="password" required>
                </div>
                <div class="signup-link">
                    <a href="signup.php">Belum mempunyai akaun? Daftar Akaun</a>
                </div>
                <button type="submit" name="submit" class="btn">Log Masuk</button>
            </form>
        </main>
        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>
        <script src="js/fontsize.js"></script>
    </body>
</html>
