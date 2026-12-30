<?php
$mahasiswa = $_SESSION['mahasiswa'] ?? [];

$namaAsli = trim($mahasiswa['nama'] ?? 'Mahasiswa');
$nama = htmlspecialchars($namaAsli, ENT_QUOTES, 'UTF-8');

$nim = htmlspecialchars($mahasiswa['nim'] ?? '-', ENT_QUOTES, 'UTF-8');

$inisial = strtoupper(substr($namaAsli, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIKA</title>
    <link rel="stylesheet" href="/sika/assets/css/sika.css">
</head>

<body class="sika-dashboard">

    <div class="sika-layout">

        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-icon">S</div>
                <div>
                    <h2>SIKA</h2>
                    <p>Sistem Informasi Akademik</p>
                </div>
            </div>

            <p class="sidebar-heading">MENU UTAMA</p>

            <ul class="sidebar-menu">

                <li>
                    <a href="/sika/public/index.php?action=dashboard" class="active">
                        <span class="menu-icon">▦</span>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=profil">
                        <span class="menu-icon">♙</span>
                        Profil Mahasiswa
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=krs">
                        <span class="menu-icon">▤</span>
                        KRS
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=jadwal">
                        <span class="menu-icon">▦</span>
                        Jadwal Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=matakuliah">
                        <span class="menu-icon">▣</span>
                        Mata Kuliah
                    </a>
                </li>

            </ul>

            <div class="sidebar-bottom">
                <a href="/sika/public/index.php?action=logout">
                    <span class="menu-icon">⇥</span>
                    Logout
                </a>
            </div>

        </aside>

        <main class="main-content">

            <header class="topbar">

                <div>
                    <h1>Dashboard Akademik</h1>
                    <p>Selamat datang di Sistem Informasi Akademik.</p>
                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="user-detail">
                        <strong><?= $nama ?></strong>
                        <small>Mahasiswa</small>
                    </div>

                </div>

            </header>

            <section class="welcome-panel">

                <h2>Selamat Datang, <?= $nama ?>!</h2>

                <p>
                    Selamat menggunakan Sistem Informasi Akademik (SIKA).
                    Kelola informasi akademik melalui menu yang tersedia.
                </p>

                <p class="student-number">NIM: <?= $nim ?></p>

                <button type="button" id="btnCek">
                    Cek Status Aplikasi
                </button>

                <p id="statusAplikasi" aria-live="polite"></p>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Menu Akademik</h2>
                    <p>Pilih menu untuk melihat informasi akademik.</p>
                </div>

                <div class="dashboard-grid">

                    <article class="card">
                        <div class="card-icon">♙</div>
                        <h3>Profil Mahasiswa</h3>
                        <p>Melihat informasi dan identitas mahasiswa.</p>
                        <a href="/sika/public/index.php?action=profil">
                            Lihat Profil →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▤</div>
                        <h3>Kartu Rencana Studi</h3>
                        <p>Melihat dan memilih mata kuliah yang diambil.</p>
                        <a href="/sika/public/index.php?action=krs">
                            Lihat KRS →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▦</div>
                        <h3>Jadwal Kuliah</h3>
                        <p>Melihat jadwal perkuliahan mahasiswa.</p>
                        <a href="/sika/public/index.php?action=jadwal">
                            Lihat Jadwal →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▣</div>
                        <h3>Mata Kuliah</h3>
                        <p>Melihat daftar mata kuliah dan jumlah SKS.</p>
                        <a href="/sika/public/index.php?action=matakuliah">
                            Lihat Mata Kuliah →
                        </a>
                    </article>

                </div>

            </section>

            <footer class="dashboard-footer">
                &copy; 2026 SIKA - Sistem Informasi Akademik
            </footer>

        </main>

    </div>

    <script src="/sika/praktikum-01-05/app.js" defer></script>

</body>

</html>