<?php
session_start();
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Status Janji Temu - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/status.css">
    </head>
    <body>
        <header>
            <nav>
                <h1 class="logo">
                    <a href="main.php" class="logo">Firma Guaman Alexander Chambers</a>
                </h1>
                <a href="main.php" id="logout" class="logout-btn">Log Keluar</a>
            </nav>
        </header>

        <main class="main-content">
            <div class="status-card">
                <div class="status-header">
                    <a href="main.php" class="back-link">← Kembali</a>
                    <h2>Semakan Status Janji Temu</h2>
                </div>

                <div class="table-wrapper">
                    <table id="appointment-status" class="status-table">
                        <thead>
                            <tr>
                                <th>Kod Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>Tel. Pelanggan</th>
                                <th>Kad Pengenalan</th>
                                <th>Kod Peguam</th>
                                <th>Nama Peguam</th>
                                <th>Tel. Peguam</th>
                                <th>Masa</th>
                                <th>Tarikh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>C001</td>
                                <td>Alfred</td>
                                <td>012-345 6789</td>
                                <td>000912-07-0342</td>
                                <td>P001</td>
                                <td>Kai</td>
                                <td>013-333 3334</td>
                                <td>08:00</td>
                                <td>16/09/2026</td>
                            </tr>
                            <tr>
                                <td>C002</td>
                                <td>Ray</td>
                                <td>019-999 9999</td>
                                <td>951007-08-0543</td>
                                <td>P002</td>
                                <td>Ming</td>
                                <td>012-222 2222</td>
                                <td>21:20</td>
                                <td>20/09/2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="print-btn-container">
                    <button id="print" class="print-btn" onclick="window.print()">Cetak</button>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
