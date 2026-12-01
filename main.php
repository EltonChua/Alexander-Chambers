<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/main.css">
    </head>
    <body>
        <header>
            <nav>
                <h1 class="logo">
                    <a href="main.php" class="logo">Firma Guaman Alexander Chambers</a>
                </h1>
                <!-- Styled directly as a link so the whole button is clickable -->
                <a href="index.php" id="logout" class="logout-btn">Log Keluar</a>
            </nav>
        </header>
        <main>
            <a href="appointment.php" id="bookappointment" class="btn">Tempah Janji Temu</a>
            <a href="status.php" id="checkappointmentstatus" class="btn">Memeriksa Status Janji Temu</a>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
