<?php
$mahasiswa = $_SESSION['mahasiswa'] ?? [];

$nim = $mahasiswa['nim'] ?? '';
$nama = $mahasiswa['nama'] ?? '-';
$email = $mahasiswa['email'] ?? '-';
$angkatan = $mahasiswa['angkatan'] ?? '-';

$query = $pdo->prepare(
    "SELECT mahasiswa.foto, prodi.nama_prodi
     FROM mahasiswa
     LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi
     WHERE mahasiswa.nim = :nim
     LIMIT 1"
);

$query->execute([':nim' => $nim]);
$dataMahasiswa = $query->fetch(PDO::FETCH_ASSOC);

$namaProdi = $dataMahasiswa['nama_prodi'] ?? '-';
$foto = $dataMahasiswa['foto'] ?? '';

$fotoUrl = $foto !== ''
    ? '/sika/public/uploads/profile/' . rawurlencode(basename($foto))
    : '';

$inisial = strtoupper(substr($nama, 0, 1));

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - SIKA</title>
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
                    <a href="/sika/public/index.php?action=dashboard">
                        <span class="menu-icon">▦</span>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=profil" class="active">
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
                    <h1>Profil Mahasiswa</h1>
                    <p>Informasi identitas mahasiswa yang sedang login.</p>
                </div>

                <div class="user-info">
                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial) ?>
                    </div>

                    <div>
                        <strong><?= htmlspecialchars($nama) ?></strong>
                        <small>Mahasiswa</small>
                    </div>
                </div>

            </header>

            <div class="profil-container">

                <section class="profil-card">

                    <div class="profil-foto-area">

                        <?php if ($fotoUrl !== ''): ?>

                            <img
                                src="<?= htmlspecialchars($fotoUrl) ?>"
                                alt="Foto profil mahasiswa"
                                class="foto-profil">

                        <?php else: ?>

                            <div class="foto-placeholder">
                                <?= htmlspecialchars($inisial) ?>
                            </div>

                        <?php endif; ?>

                        <h3><?= htmlspecialchars($nama) ?></h3>
                        <p>Mahasiswa</p>

                        <form
                            action="/sika/public/index.php?action=upload-foto"
                            method="POST"
                            enctype="multipart/form-data"
                            class="form-foto">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                            <input
                                type="file"
                                id="pilihFoto"
                                name="foto"
                                accept="image/jpeg,image/png,image/webp"
                                required
                                hidden
                                onchange="this.form.submit()">

                            <label for="pilihFoto" class="tombol-ganti-foto">
                                Ganti Foto
                            </label>

                        </form>

                        <?php if ($foto !== ''): ?>

                            <form
                                action="/sika/public/index.php?action=hapus-foto"
                                method="POST"
                                class="form-hapus-foto"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                <button type="submit" class="tombol-hapus-foto">
                                    Hapus Foto
                                </button>

                            </form>

                        <?php endif; ?>

                        <?php if ($status === 'berhasil'): ?>
                            <p class="pesan-foto pesan-berhasil">
                                Foto berhasil diperbarui.
                            </p>

                        <?php elseif ($status === 'terhapus'): ?>
                            <p class="pesan-foto pesan-berhasil">
                                Foto berhasil dihapus.
                            </p>

                        <?php elseif ($status === 'ukuran'): ?>
                            <p class="pesan-foto pesan-gagal">
                                Ukuran foto maksimal 2 MB.
                            </p>

                        <?php elseif ($status === 'invalid'): ?>
                            <p class="pesan-foto pesan-gagal">
                                Format foto tidak sesuai.
                            </p>

                        <?php elseif ($status === 'gagal'): ?>
                            <p class="pesan-foto pesan-gagal">
                                Foto gagal diproses. Silakan coba kembali.
                            </p>
                        <?php endif; ?>

                    </div>

                    <div class="profil-data">

                        <h2>Data Pribadi Mahasiswa</h2>

                        <div class="data-row">
                            <div class="data-label">NIM</div>
                            <div class="data-value">
                                <?= htmlspecialchars($nim) ?>
                            </div>
                        </div>

                        <div class="data-row">
                            <div class="data-label">Nama Lengkap</div>
                            <div class="data-value">
                                <?= htmlspecialchars($nama) ?>
                            </div>
                        </div>

                        <div class="data-row">
                            <div class="data-label">Email</div>
                            <div class="data-value">
                                <?= htmlspecialchars($email) ?>
                            </div>
                        </div>

                        <div class="data-row">
                            <div class="data-label">Program Studi</div>
                            <div class="data-value">
                                <?= htmlspecialchars($namaProdi) ?>
                            </div>
                        </div>

                        <div class="data-row">
                            <div class="data-label">Angkatan</div>
                            <div class="data-value">
                                <?= htmlspecialchars((string) $angkatan) ?>
                            </div>
                        </div>

                    </div>

                </section>

            </div>

            <footer class="dashboard-footer">
                &copy; 2026 SIKA - Sistem Informasi Akademik
            </footer>

        </main>

    </div>

</body>

</html>