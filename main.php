<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Laman Utama - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/main.css?v=2">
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
            <a href="appointment.php" id="bookappointment" class="btn">Tempah Janji Temu</a>
            <a href="status.php" id="checkappointmentstatus" class="btn">Semak Status Janji Temu</a>
        </main>
        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>
    </body>
</html>
