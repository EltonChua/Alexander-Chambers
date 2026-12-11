<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css?v=2">
    <title>Pentadbir - Firma Guaman Alexander Chambers</title>
</head>
<body>
    <header>
        <nav>
            <a href="main.php" class="logo-link">
                <img src="images/logo.png" alt="Logo Firma Guaman Alexander Chambers" class="logo-img">
            </a>
            <a href="index.php" id="logout" class="logout-btn">Log Keluar</a>
        </nav>
    </header>
    <main>
        <h2>Selamat Datang, Pentadbir!</h2>
        <p>Ini adalah halaman pentadbir untuk Firma Guaman Alexander Chambers.</p>
        <a href="appointment.php" class="btn">Urus Janji Temu</a>
        <a href="status.php" class="btn">Semak Status Janji Temu</a>
    </main>
    <footer>
        <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
    </footer>
</body>
</html>
