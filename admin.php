<?php
session_start();
include 'dbcon.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: main.php");
    exit();
}

$namaAdmin = isset($_SESSION['Admin']) ? htmlspecialchars($_SESSION['Admin']) : 'Pentadbir';

if (isset($_SESSION['idAdmin'])) {
    $idAdmin = mysqli_real_escape_string($conn, $_SESSION['idAdmin']);
    $sql = "SELECT username FROM admin WHERE admin_id = '$idAdmin' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $namaAdmin = htmlspecialchars($row['username']);
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css?v=3">
    <title>Pentadbir - Firma Guaman Alexander Chambers</title>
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
                <a href="main.php" class="nav-home-btn">Kembali ke Laman Utama</a>
                <a href="logout.php" id="logout" class="logout-btn">Log Keluar</a>
            </div>
        </nav>
    </header>
    <main>
        <div class="admin-card">
            <h2>Selamat Datang, <?php echo $namaAdmin; ?>!</h2>
            <p>Ini adalah halaman pentadbir untuk Firma Guaman Alexander Chambers.</p>
            <div class="admin-actions">
                <a href="peguam_list.php?from=admin" class="btn">Semak Senarai Peguam Bertugas</a>
                <a href="statusadmin.php?from=admin" class="btn">Semak Status Janji Temu</a>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
    </footer>
    <script src="js/fontsize.js"></script>

</body>
</html>
