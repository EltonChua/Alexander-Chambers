<?php
session_start();
include 'dbcon.php';

$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$namaPelanggan = $isAdmin 
    ? (isset($_SESSION['Admin']) ? htmlspecialchars($_SESSION['Admin']) : 'Pentadbir')
    : (isset($_SESSION['namaPelanggan']) ? htmlspecialchars($_SESSION['namaPelanggan']) : 'Pelanggan');
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Laman Utama - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/main.css?v=8">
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
                    <?php if ($isAdmin): ?>
                        <a href="admin.php" class="nav-admin-btn">Panel Pentadbir</a>
                    <?php endif; ?>
                    <a href="logout.php" id="logout" class="logout-btn">Log Keluar</a>
                </div>
            </nav>
        </header>
        <main>
            <div class="main-card">
                <h2>Selamat Datang, <?php echo $namaPelanggan; ?></h2>
                <p>Sila pilih urusan janji temu anda di bawah.</p>
                
                <div class="main-actions">
                    <a href="appointment.php" id="bookappointment" class="btn">Tempah Janji Temu</a>
                    <a href="status.php" id="checkappointmentstatus" class="btn">Semak Status Janji Temu</a>
                </div>

                <hr class="divider">

                <div class="info-section">
                    <h3>Maklumat Pejabat & Peringatan</h3>
                    <ul>
                        <li><strong>Waktu Operasi:</strong> Isnin – Jumaat (8:00 Pagi – 6:00 Petang)</li>
                        <li><strong>Peguam Bertugas:</strong> Kai, Ivan, Zoe, Robert, Daniel & Lee</li>
                        <li><strong>Dokumen:</strong> Sila bawa Kad Pengenalan (MyKad) serta dokumen berkaitan kes semasa hadir.</li>
                    </ul>
                </div>
            </div>
        </main>
        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>

        <script src="js/fontsize.js"></script>
    </body>
</html>
