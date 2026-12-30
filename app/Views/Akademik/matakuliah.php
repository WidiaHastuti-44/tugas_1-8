<?php
$role = $_SESSION['role'] ?? 'mahasiswa';

if ($role === 'admin') {
    $akun = $_SESSION['admin'] ?? [];
    $namaLogin = trim($akun['nama'] ?? $akun['username'] ?? 'Admin');
    $labelRole = 'Admin';
} elseif ($role === 'dosen') {
    $akun = $_SESSION['dosen'] ?? [];
    $namaLogin = trim($akun['nama'] ?? 'Dosen');
    $labelRole = 'Dosen';
} else {
    $akun = $_SESSION['mahasiswa'] ?? [];
    $namaLogin = trim($akun['nama'] ?? 'Mahasiswa');
    $labelRole = 'Mahasiswa';
}

$inisial = strtoupper(substr($namaLogin, 0, 1));

$query = $pdo->prepare(
    "SELECT kode_mk, nama_mk, sks, semester
     FROM mata_kuliah
     ORDER BY kode_mk ASC"
);

$query->execute();
$daftarMataKuliah = $query->fetchAll();

$menu = [
    'admin' => [
        ['dashboard', '⌂', 'Dashboard'],
        ['index', '▤', 'Data Mahasiswa'],
        ['dosen', '♧', 'Data Dosen'],
        ['matakuliah', '▧', 'Mata Kuliah'],
        ['jadwal', '▦', 'Jadwal Kuliah'],
        ['krs', '▣', 'Data KRS']
    ],

    'dosen' => [
        ['dashboard', '⌂', 'Dashboard'],
        ['dosen', '♧', 'Data Dosen'],
        ['matakuliah', '▧', 'Mata Kuliah'],
        ['jadwal', '▦', 'Jadwal Kuliah'],
        ['krs', '▣', 'Data KRS']
    ],

    'mahasiswa' => [
        ['dashboard', '⌂', 'Dashboard'],
        ['profil', '♙', 'Profil Mahasiswa'],
        ['krs', '▣', 'KRS'],
        ['jadwal', '▦', 'Jadwal Kuliah'],
        ['matakuliah', '▧', 'Mata Kuliah']
    ]
];

$daftarMenu = $menu[$role] ?? $menu['mahasiswa'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah - SIKA</title>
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
                <?php foreach ($daftarMenu as $item): ?>
                    <li>
                        <a href="/sika/public/index.php?action=<?= htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') ?>"
                            class="<?= $item[0] === 'matakuliah' ? 'active' : '' ?>">
                            <span class="menu-icon"><?= $item[1] ?></span>
                            <?= htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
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
                    <h2>Mata Kuliah</h2>
                    <p>Informasi mata kuliah dalam sistem akademik.</p>
                </div>

                <div class="user-info">
                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="user-detail">
                        <strong><?= htmlspecialchars($namaLogin, ENT_QUOTES, 'UTF-8') ?></strong>
                        <small><?= htmlspecialchars($labelRole, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                </div>
            </header>

            <section class="content-panel">

                <div class="section-heading">
                    <div>
                        <h2>Data Mata Kuliah</h2>
                        <p>Daftar mata kuliah beserta jumlah SKS dan semester.</p>
                    </div>
                </div>

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Semester</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarMataKuliah) > 0): ?>

                                <?php foreach ($daftarMataKuliah as $i => $mk): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($mk['kode_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($mk['nama_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= (int) $mk['sks'] ?></td>
                                        <td><?= htmlspecialchars($mk['semester'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5">Belum ada data mata kuliah.</td>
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