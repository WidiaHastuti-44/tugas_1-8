<?php

$role = $_SESSION['role'] ?? null;

if ($role === 'dosen') {
    $pengguna = $_SESSION['dosen'] ?? [];
    $namaLogin = trim($pengguna['nama'] ?? 'Dosen');
    $labelRole = 'Dosen';
} elseif ($role === 'admin') {
    $pengguna = $_SESSION['admin'] ?? [];
    $namaLogin = trim($pengguna['nama'] ?? 'Administrator');
    $labelRole = 'Admin';
} else {
    $pengguna = $_SESSION['mahasiswa'] ?? [];
    $namaLogin = trim($pengguna['nama'] ?? 'Mahasiswa');
    $labelRole = 'Mahasiswa';
}

$inisial = strtoupper(substr($namaLogin, 0, 1));

$query = $pdo->prepare(
    "SELECT dosen.nidn, dosen.nama_dosen, dosen.email,
            prodi.nama_prodi
     FROM dosen
     INNER JOIN prodi ON dosen.id_prodi = prodi.id_prodi
     ORDER BY dosen.nama_dosen ASC"
);

$query->execute();
$daftarDosen = $query->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - SIKA</title>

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
                        <span class="menu-icon">⌂</span>
                        Dashboard
                    </a>
                </li>

                <?php if ($role === 'dosen'): ?>

                    <li>
                        <a href="/sika/public/index.php?action=dosen" class="active">
                            <span class="menu-icon">♧</span>
                            Data Dosen
                        </a>
                    </li>

                    <li>
                        <a href="/sika/public/index.php?action=matakuliah">
                            <span class="menu-icon">▧</span>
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
                            <span class="menu-icon">▣</span>
                            Data KRS
                        </a>
                    </li>

                <?php elseif ($role === 'admin'): ?>

                    <li>
                        <a href="/sika/public/index.php?action=index">
                            <span class="menu-icon">▤</span>
                            Data Mahasiswa
                        </a>
                    </li>

                    <li>
                        <a href="/sika/public/index.php?action=dosen" class="active">
                            <span class="menu-icon">♧</span>
                            Data Dosen
                        </a>
                    </li>

                    <li>
                        <a href="/sika/public/index.php?action=matakuliah">
                            <span class="menu-icon">▧</span>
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
                            <span class="menu-icon">▣</span>
                            Data KRS
                        </a>
                    </li>

                <?php else: ?>

                    <li>
                        <a href="/sika/public/index.php?action=profil">
                            <span class="menu-icon">♙</span>
                            Profil Mahasiswa
                        </a>
                    </li>

                    <li>
                        <a href="/sika/public/index.php?action=index">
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
                            <span class="menu-icon">▧</span>
                            Mata Kuliah
                        </a>
                    </li>

                    <li>
                        <a href="/sika/public/index.php?action=dosen" class="active">
                            <span class="menu-icon">♧</span>
                            Data Dosen
                        </a>
                    </li>

                <?php endif; ?>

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
                    <h1>Data Dosen</h1>
                    <p>Informasi dosen dalam sistem akademik.</p>
                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="user-detail">
                        <strong>
                            <?= htmlspecialchars($namaLogin, ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <small>
                            <?= htmlspecialchars($labelRole, ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    </div>

                </div>

            </header>

            <section class="content-panel">

                <div class="section-heading">
                    <div>
                        <h2>Informasi Data Dosen</h2>
                        <p>Daftar dosen berdasarkan program studi.</p>
                    </div>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIDN / Kode Dosen</th>
                                <th>Nama Dosen</th>
                                <th>Email</th>
                                <th>Program Studi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarDosen) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarDosen as $dosen): ?>

                                    <tr>
                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($dosen['nidn'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($dosen['nama_dosen'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($dosen['email'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($dosen['nama_prodi'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5">
                                        Belum ada data dosen.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <footer class="dashboard-footer">
                <p>&copy; 2026 SIKA - Sistem Informasi Akademik</p>
            </footer>

        </main>

    </div>

</body>

</html>