<?php
$admin = $_SESSION['admin'] ?? [];

$namaAsli = trim($admin['nama'] ?? 'Administrator');
$nama = htmlspecialchars($namaAsli, ENT_QUOTES, 'UTF-8');
$inisial = strtoupper(substr($namaAsli, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIKA</title>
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

            <p class="sidebar-heading">MENU ADMINISTRATOR</p>

            <ul class="sidebar-menu">

                <li>
                    <a href="/sika/public/index.php?action=dashboard" class="active">
                        <span class="menu-icon">▦</span>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=index">
                        <span class="menu-icon">♙</span>
                        Data Mahasiswa
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=dosen">
                        <span class="menu-icon">♧</span>
                        Data Dosen
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=matakuliah">
                        <span class="menu-icon">▣</span>
                        Mata Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=jadwal">
                        <span class="menu-icon">▦</span>
                        Jadwal Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=krs">
                        <span class="menu-icon">▤</span>
                        Data KRS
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
                    <h1>Dashboard Administrator</h1>
                    <p>Selamat datang di Sistem Informasi Akademik.</p>
                </div>

                <div class="user-info">
                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="user-detail">
                        <strong><?= $nama ?></strong>
                        <small>Administrator</small>
                    </div>
                </div>
            </header>

            <section class="welcome-panel">
                <h2>Selamat Datang, <?= $nama ?>!</h2>

                <p>
                    Anda masuk sebagai Administrator.
                    Silakan kelola data akademik melalui menu yang tersedia.
                </p>
            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Menu Pengelolaan Akademik</h2>
                    <p>Pilih menu untuk mengelola informasi akademik.</p>
                </div>

                <div class="dashboard-grid">

                    <article class="card">
                        <div class="card-icon">♙</div>
                        <h3>Data Mahasiswa</h3>
                        <p>Melihat dan mengelola data mahasiswa.</p>
                        <a href="/sika/public/index.php?action=index">
                            Kelola Data →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">♧</div>
                        <h3>Data Dosen</h3>
                        <p>Melihat informasi dosen yang terdaftar.</p>
                        <a href="/sika/public/index.php?action=dosen">
                            Lihat Data →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▣</div>
                        <h3>Mata Kuliah</h3>
                        <p>Mengelola daftar mata kuliah dan SKS.</p>
                        <a href="/sika/public/index.php?action=matakuliah">
                            Kelola Mata Kuliah →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▦</div>
                        <h3>Jadwal Kuliah</h3>
                        <p>Melihat informasi jadwal perkuliahan.</p>
                        <a href="/sika/public/index.php?action=jadwal">
                            Lihat Jadwal →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▤</div>
                        <h3>Data KRS</h3>
                        <p>Melihat informasi Kartu Rencana Studi.</p>
                        <a href="/sika/public/index.php?action=krs">
                            Lihat KRS →
                        </a>
                    </article>

                </div>

            </section>

            <footer class="dashboard-footer">
                &copy; 2026 SIKA - Sistem Informasi Akademik
            </footer>

        </main>

    </div>

</body>

</html>