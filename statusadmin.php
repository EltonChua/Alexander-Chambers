<?php
session_start();
include 'dbcon.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: main.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Status Janji Temu - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/status.css?v=3">
    </head>
    <body>
        <header>
            <nav>
                <a href="admin.php" class="logo-link">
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
                    <a href="admin.php" class="back-link">← Kembali</a>
                    <h2>Urus Janji Temu</h2>
                </div>

                <form method="GET" action="" class="search-box">
                    <input type="text" name="search" placeholder="Cari Status Janji Temu..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <?php

                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

                    if ($search !== '') {
                        $safeSearch = mysqli_real_escape_string($conn, $search);
                        $sql = "SELECT * FROM pelanggan 
                                WHERE Kod_Pelanggan LIKE '%$safeSearch%' 
                                OR Nama_Pelanggan LIKE '%$safeSearch%' 
                                OR Tel_Pelanggan LIKE '%$safeSearch%'
                                OR Kad_Pengenalan LIKE '%$safeSearch%'
                                ORDER BY Kod_Pelanggan ASC";
                    } else {
                        $sql = "SELECT * FROM pelanggan ORDER BY Kod_Pelanggan ASC";
                    }

                    $result = mysqli_query($conn, $sql);
                    ?>
                    <button type="submit">Cari</button>
                </form>

                <div class="table-wrapper">
                    <table id="appointment-status" class="status-table">
                        <thead>
                            <tr>
                                <th>Kod Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>No. Telefon</th>
                                <th>No. Kad Pengenalan</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $kodPelanggan = urlencode($row['Kod_Pelanggan'] ?? '');
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['Kod_Pelanggan'] ?? '') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Nama_Pelanggan'] ?? '') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Tel_Pelanggan'] ?? '') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Kad_Pengenalan'] ?? '') . "</td>";
                                    echo "<td>
                                            <a href='update.php?Kod_Pelanggan={$kodPelanggan}'>Kemas Kini</a> | 
                                            <a href='delete.php?Kod_Pelanggan={$kodPelanggan}' onclick=\"return confirm('Adakah anda pasti untuk memadam rekod ini?');\">Padam</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>Tiada Data Pelanggan</td></tr>";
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
