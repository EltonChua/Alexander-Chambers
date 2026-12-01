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
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <header>
            <nav>
                <h1 class="logo">
                    <a href="index.php" class="logo">Firma Guaman Alexander Chambers</a>
                </h1>
                <!-- Styled directly as a link so the whole button is clickable -->
                <a href="login.php" id="login" class="login-btn">Login</a>
            </nav>
        </header>
        <main>`
            <div class="home-container">
                <!-- Section 1: Hero & Detailed About Us -->
                <section class="hero-section">
                    <span class="hero-badge">Firma Guaman Berdaftar • Kuala Lumpur & Selangor</span>
                    <h2>Penyelesaian Undang-Undang yang Jelas, Adil, dan Berintegriti</h2>
                    
                    <div class="about-text">
                        <p>
                            <strong>Firma Guaman Alexander Chambers</strong> merupakan sebuah firma guaman yang komited dalam menyediakan khidmat nasihat perundangan yang profesional, beretika, dan berorientasikan penyelesaian kepada pelanggan individu, keluarga, serta syarikat korporat di seluruh Malaysia.
                        </p>
                        <p>
                            Kami memahami bahawa berhadapan dengan urusan atau pertikaian undang-undang boleh menjadi suatu pengalaman yang mencabar dan membebankan. Oleh itu, pasukan peguam kami mengambil pendekatan yang teliti dan mesra pelanggan—mendengar setiap perincian kes anda, menerangkan hak serta pilihan perundangan dalam bahasa yang mudah difahami, dan merangka strategi terbaik untuk melindungi kepentingan anda.
                        </p>
                        <p>
                            Sama ada anda memerlukan bantuan dalam urusan jual beli hartanah, penyelesaian pertikaian keluarga, tuntutan sivil, pembelaan jenayah, mahupun perancangan wasiat dan harta pusaka, kami bersedia mendampingi anda dari sesi konsultasi awal sehingga selesai sepenuhnya.
                        </p>
                    </div>

                    <!-- 2 Picture Section -->
                    <div class="hero-pictures">
                        <img src="images/office.jpg" alt="Pejabat Firma Guaman Alexander Chambers" class="hero-img">
                        <img src="images/meeting.jpg" alt="Mesyuarat Bersama Peguam" class="hero-img">
                    </div>

                    <!-- 3 Trust Highlights -->
                    <div class="trust-pillars">
                        <div class="pillar">
                            <strong>Kerahsiaan Terjamin</strong>
                            <span>Setiap dokumen dan perbincangan kes dilindungi di bawah prinsip kerahsiaan peguam-anak guam.</span>
                        </div>
                        <div class="pillar">
                            <strong>Nasihat & Kos Telus</strong>
                            <span>Penjelasan prosedur mahkamah serta anggaran yuran guaman secara jelas sebelum tindakan diambil.</span>
                        </div>
                        <div class="pillar">
                            <strong>Konsultasi Fleksibel</strong>
                            <span>Pilihan sesi pertemuan secara bersemuka di pejabat kami atau dalam talian (Zoom / Google Meet).</span>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Practice Areas Summary -->
                <section class="services-section">
                    <h3>Bidang Perkhidmatan Guaman Kami</h3>
                    <p class="services-subtitle">Pilih bidang berkaitan untuk membuat temujanji konsultasi bersama peguam kami.</p>

                    <div class="services-grid">
                        <div class="service-card">
                            <h4>Undang-Undang Keluarga</h4>
                            <p>Khidmat nasihat dan perwakilan bagi kes perceraian, hak penjagaan anak (hadanah), nafkah, dan pembahagian harta sepencarian.</p>
                        </div>
                        <div class="service-card">
                            <h4>Hartanah & Perjanjian</h4>
                            <p>Penyediaan perjanjian jual beli rumah atau tanah (SPA), urusan pinjaman perumahan, pindah milik, dan perjanjian sewaan.</p>
                        </div>
                        <div class="service-card">
                            <h4>Litigasi Sivil</h4>
                            <p>Pengendalian tuntutan saman sivil, pelanggaran kontrak, kutipan hutang komersial, dan penyelesaian pertikaian di mahkamah.</p>
                        </div>
                        <div class="service-card">
                            <h4>Undang-Undang Jenayah</h4>
                            <p>Pembelaan dan perwakilan tertuduh di Mahkamah Majistret, Sesyen, dan Tinggi bagi pelbagai pertuduhan jenayah.</p>
                        </div>
                        <div class="service-card">
                            <h4>Korporat & Perniagaan</h4>
                            <p>Penggubalan perjanjian perkongsian, kontrak perniagaan, pematuhan undang-undang syarikat, dan nasihat komersial.</p>
                        </div>
                        <div class="service-card">
                            <h4>Wasiat & Harta Pusaka</h4>
                            <p>Penulisan wasiat, permohonan Surat Kuasa Mentadbir (LA), Probet, dan urusan pembahagian harta pusaka keluarga.</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        <footer>
            <p>&copy; 2023 Firma Guaman Alexander Chambers. All rights reserved.</p>
        </footer>
    </body>
</html>
