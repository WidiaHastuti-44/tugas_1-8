<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - SIKA</title>

    <link rel="stylesheet" href="/sika/assets/css/sika.css">
</head>

<body class="sika-dashboard">

    <div class="sika-layout">

        <!-- SIDEBAR -->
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
                    <a href="/sika/public/">
                        <span class="menu-icon">⌂</span>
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
                    <a href="/sika/public/index.php?action=index" class="active">
                        <span class="menu-icon">▤</span>
                        Data Mahasiswa
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=krs">
                        <span class="menu-icon">▣</span>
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
                        <span class="menu-icon">▤</span>
                        Mata Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=dosen">
                        <span class="menu-icon">♙</span>
                        Data Dosen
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

        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <div class="topbar">
                <div>
                    <h1>Tambah Mahasiswa</h1>
                    <p>Tambahkan data mahasiswa ke dalam sistem akademik.</p>
                </div>
            </div>

            <div class="create-form-wrapper">

                <section class="create-form-card">

                    <h2>Formulir Mahasiswa</h2>

                    <p class="create-form-description">
                        Silakan lengkapi data mahasiswa berikut.
                    </p>

                    <?php foreach ($errors as $err): ?>
                        <div class="create-error">
                            <?= e($err) ?>
                        </div>
                    <?php endforeach; ?>

                    <form method="POST">

                        <div class="create-form-group">
                            <label for="nim">NIM</label>
                            <input
                                type="text"
                                id="nim"
                                name="nim"
                                placeholder="Masukkan NIM mahasiswa"
                                value="<?= e($data['nim'] ?? '') ?>"
                                required>
                        </div>

                        <div class="create-form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                placeholder="Masukkan nama lengkap"
                                value="<?= e($data['nama'] ?? '') ?>"
                                required>
                        </div>

                        <div class="create-form-group">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Masukkan alamat email"
                                value="<?= e($data['email'] ?? '') ?>"
                                required>
                        </div>

                        <div class="create-form-group">
                            <label for="angkatan">Angkatan</label>
                            <input
                                type="text"
                                id="angkatan"
                                name="angkatan"
                                placeholder="Contoh: 2026"
                                value="<?= e($data['angkatan'] ?? '') ?>"
                                required>
                        </div>

                        <div class="create-form-group">
                            <label for="id_prodi">ID Program Studi</label>
                            <input
                                type="text"
                                id="id_prodi"
                                name="id_prodi"
                                placeholder="Masukkan ID program studi"
                                value="<?= e($data['id_prodi'] ?? '') ?>"
                                required>
                        </div>

                        <div class="create-form-actions">

                            <button type="submit" class="create-save-button">
                                Simpan Data
                            </button>

                            <a
                                href="/sika/public/index.php?action=index"
                                class="create-back-button">
                                Kembali
                            </a>

                        </div>

                    </form>

                </section>

            </div>

            <footer class="dashboard-footer">
                &copy; 2026 SIKA - Sistem Informasi Akademik
            </footer>

        </main>

    </div>

</body>

</html>