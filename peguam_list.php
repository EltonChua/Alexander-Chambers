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
        <link rel="stylesheet" href="css/status.css?v=2">
    </head>
    <body>
        <header>
            <nav>
                <a href="main.php" class="logo-link">
                    <img src="images/logo.png" alt="Logo Firma Guaman Alexander Chambers" class="logo-img">
                </a>
                <div class="nav-actions">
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
                    <a href="logout.php" id="logout" class="logout-btn">Log Keluar</a>
                </div>
            </nav>
        </header>

        <main class="main-content">
            <div class="status-card">
                <div class="status-header">
                    <a href="main.php" class="back-link">← Kembali</a>
                    <h2>Semakan Senarai Peguam Bertugas</h2>
                </div>

                <div class="table-wrapper">
                    <table id="appointment-status" class="status-table">
                        <thead>
                            <tr>
                                <th>Kod Peguam</th>
                                <th>Nama Peguam</th>
                                <th>No. Telefon</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM peguam ORDER BY Kod_Peguam ASC";
                            $result = mysqli_query($conn, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $kodPeguam = urlencode($row['Kod_Peguam'] ?? '');
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['Kod_Peguam'] ?? '') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Nama_Peguam'] ?? '') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Tel_Peguam'] ?? '') . "</td>";
                                    echo "<td>
                                            <a href='update.php?Kod_Peguam={$kodPeguam}'>Kemas Kini</a> |
                                            <a href='delete.php?Kod_Peguam={$kodPeguam}' onclick=\"return confirm('Adakah anda pasti mahu memadam peguam ini?');\">Padam</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>Tiada Data Peguam</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="print-btn-container">
                    <button id="print" class="print-btn" onclick="window.print()">Cetak</button>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>
        <script src="js/fontsize.js"></script>
    </body>
</html>
