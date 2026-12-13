<?php
session_start();
include 'dbcon.php';

$fromAdmin = (isset($_GET['from']) && $_GET['from'] === 'admin');
$backPage = $fromAdmin ? 'admin.php' : 'main.php';
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Tempah Janji Temu - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/appointment.css?v=2">
    </head>
    <body>
        <header>
            <nav>
                <a href="<?php echo $backPage; ?>" class="logo-link">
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

        <main>
            <form action="confirmation.php" method="GET" class="appointment-form">
                <?php if ($fromAdmin): ?>
                    <input type="hidden" name="from" value="admin">
                <?php endif; ?>

                <div class="form-header">
                    <a href="<?php echo $backPage; ?>" class="back-link">← Kembali</a>
                    <h2>Tempah Janji Temu</h2>
                </div>

                <!-- Maklumat Jadual PELANGGAN -->
                <label for="Nama_Pelanggan">Nama Penuh (Seperti dalam KP)</label>
                <input type="text" id="Nama_Pelanggan" name="Nama_Pelanggan" placeholder="Contoh: Alfred" required>

                <label for="Kad_Pengenalan">No. Kad Pengenalan</label>
                <input type="text" id="Kad_Pengenalan" name="Kad_Pengenalan" placeholder="Contoh: 000912070342" maxlength="12" required>

                <label for="Tel_Pelanggan">Nombor Telefon</label>
                <input type="tel" id="Tel_Pelanggan" name="Tel_Pelanggan" placeholder="Contoh: 0123456789" required>

                <!-- Pilihan Jadual PEGUAM -->
                <label for="Kod_Peguam">Pilih Peguam</label>
                <select id="Kod_Peguam" name="Kod_Peguam" required>
                    <option value="">-- Sila Pilih Peguam --</option>
                    <option value="P001">P001 - Kai</option>
                    <option value="P002">P002 - Ivan</option>
                    <option value="P003">P003 - Zoe</option>
                    <option value="P004">P004 - Robert</option>
                    <option value="P005">P005 - Daniel</option>
                    <option value="P006">P006 - Lee</option>
                </select>

                <!-- Maklumat Jadual TEMUJANJI -->
                <label for="Tarikh">Tarikh Pilihan</label>
                <input type="date" id="Tarikh" name="Tarikh" required>

                <label for="Masa">Slot Masa</label>
                <select id="Masa" name="Masa" required>
                    <option value="">-- Sila Pilih Masa --</option>
                    <option value="0800">0800 (8:00 Pagi)</option>
                    <option value="0900">0900 (9:00 Pagi)</option>
                    <option value="1000">1000 (10:00 Pagi)</option>
                    <option value="1200">1200 (12:00 Tengah Hari)</option>
                    <option value="1320">1320 (1:20 Petang)</option>
                    <option value="1400">1400 (2:00 Petang)</option>
                    <option value="1700">1700 (5:00 Petang)</option>
                    <option value="1800">1800 (6:00 Petang)</option>
                </select>

                <label class="checkbox-label">
                    <input type="checkbox" required> Saya bersetuju maklumat ini diproses mengikut Akta Perlindungan Data Peribadi (PDPA 2010).
                </label>

                <button type="submit" class="btn">Hantar Tempahan</button>
            </form>
        </main>

        <footer>
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>
        <script src="js/fontsize.js"></script>
    </body>
</html>
