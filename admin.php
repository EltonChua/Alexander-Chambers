<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin - Firma Guaman Alexander Chambers</title>
</head>
<body>
    <header>
        <nav>
            <h1 class="logo">
                <a href="main.php" class="logo">Firma Guaman Alexander Chambers</a>
            </h1>
            <a href="index.php" id="logout" class="logout-btn">Log Keluar</a>
        </nav>
    </header>
    <main>
        <h2>Selamat Datang, Admin!</h2>
        <p>Ini adalah halaman pentadbir untuk Firma Guaman Alexander Chambers.</p>
        <a href="appointment.php" class="btn">Urus Janji Temu</a>
        <a href="status.php" class="btn">Semak Status Janji Temu</a>
    </main>
    <footer>
        <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
    </footer>
</body>
</html>