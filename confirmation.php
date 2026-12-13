<?php
session_start();
include 'dbcon.php';

$fromAdmin = (isset($_GET['from']) && $_GET['from'] === 'admin');
$backPage = $fromAdmin ? 'admin.php' : 'main.php';
$backText = $fromAdmin ? 'Panel Pentadbir' : 'Laman Utama';
$statusPage = $fromAdmin ? 'statusadmin.php?from=admin' : 'status.php';
?>
<!DOCTYPE html>
<html lang="ms">
    <head>
        <title>Pengesahan Tempahan - Firma Guaman Alexander Chambers</title>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/confirmation.css?v=2">
    </head>
    <body>
        <header>
            <nav>
                <a href="<?php echo $backPage; ?>" class="logo-link">
                    <img src="images/logo.png" alt="Logo Firma Guaman Alexander Chambers" class="logo-img">
                </a>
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
                <a href="<?php echo $backPage; ?>" class="nav-btn"><?php echo $backText; ?></a>
            </nav>
        </header>

        <main>
            <div class="receipt-card" id="receipt">
                <div class="status-header">
                    <div class="check-icon">✓</div>
                    <h2>Tempahan Janji Temu Berjaya Dihantar</h2>
                    <p>Sila simpan maklumat rujukan di bawah untuk menyemak status janji temu anda.</p>
                </div>

                <!-- Kod Pelanggan / No. Rujukan Dijana Automatik -->
                <div class="ref-box">
                    <span>No. Rujukan / Kod Pelanggan:</span>
                    <strong id="ref-id">C006</strong>
                </div>

                <!-- Ringkasan Temujanji -->
                <div class="details-list">
                    <div class="detail-row">
                        <span class="label">Nama Pelanggan:</span>
                        <span class="value" id="disp-name">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">No. Kad Pengenalan:</span>
                        <span class="value" id="disp-ic">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">No. Telefon:</span>
                        <span class="value" id="disp-phone">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Peguam Bertugas:</span>
                        <span class="value" id="disp-lawyer">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Tarikh Temujanji:</span>
                        <span class="value" id="disp-date">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Masa Temujanji:</span>
                        <span class="value" id="disp-time">-</span>
                    </div>
                </div>

                <!-- Butang Tindakan (Disembunyikan semasa mencetak) -->
                <div class="receipt-actions no-print">
                    <button onclick="window.print()" class="btn btn-outline">Cetak / Simpan Resit (PDF)</button>
                    <a href="<?php echo $statusPage; ?>" class="btn">Semak Status Janji Temu</a>
                    <a href="<?php echo $backPage; ?>" class="btn btn-secondary">Kembali ke <?php echo $backText; ?></a>
                </div>
            </div>
        </main>

        <footer class="no-print">
            <p>&copy; 2026 Firma Guaman Alexander Chambers. Hak cipta terpelihara.</p>
        </footer>

        <script>
            const params = new URLSearchParams(window.location.search);

            const peguamList = {
                P001: "P001 - Kai (0123333334)",
                P002: "P002 - Ivan (0134812162)",
                P003: "P003 - Zoe (0136912151)",
                P004: "P004 - Robert (0124681012)",
                P005: "P005 - Daniel (0148121620)",
                P006: "P006 - Lee (0151015202)"
            };

            const existingBookings = JSON.parse(localStorage.getItem('ac_bookings') || '[]');
            const nextClientNum = String(6 + existingBookings.length).padStart(3, '0');
            const kodPelanggan = `C${nextClientNum}`;
            document.getElementById('ref-id').textContent = kodPelanggan;

            const namaPelanggan = params.get('Nama_Pelanggan') || 'Tetamu';
            const kadPengenalan = params.get('Kad_Pengenalan') || '-';
            const telPelanggan = params.get('Tel_Pelanggan') || '-';
            const kodPeguam = params.get('Kod_Peguam') || '-';
            const tarikh = params.get('Tarikh') || '-';
            const masa = params.get('Masa') || '-';

            document.getElementById('disp-name').textContent = namaPelanggan;
            document.getElementById('disp-ic').textContent = kadPengenalan;
            document.getElementById('disp-phone').textContent = telPelanggan;
            document.getElementById('disp-lawyer').textContent = peguamList[kodPeguam] || kodPeguam;
            document.getElementById('disp-date').textContent = tarikh;
            document.getElementById('disp-time').textContent = masa !== '-' ? `Jam ${masa}` : '-';

            if (params.has('Nama_Pelanggan')) {
                existingBookings.push({
                    Kod_Pelanggan: kodPelanggan,
                    Nama_Pelanggan: namaPelanggan,
                    Kad_Pengenalan: kadPengenalan,
                    Tel_Pelanggan: telPelanggan,
                    Kod_Peguam: kodPeguam,
                    Nama_Peguam: peguamList[kodPeguam] || kodPeguam,
                    Tarikh: tarikh,
                    Masa: masa,
                    Status: 'Menunggu Pengesahan'
                });
                localStorage.setItem('ac_bookings', JSON.stringify(existingBookings));
            }
        </script>
        <script src="js/fontsize.js"></script>
    </body>
</html>
