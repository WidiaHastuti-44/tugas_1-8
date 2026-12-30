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

if ($role === 'mahasiswa') {
    $nim = $akun['nim'] ?? '';

    $query = $pdo->prepare(
        "SELECT DISTINCT
            jadwal_kuliah.id_jadwal,
            mata_kuliah.kode_mk,
            mata_kuliah.nama_mk,
            mata_kuliah.sks,
            jadwal_kuliah.hari,
            jadwal_kuliah.jam_mulai,
            jadwal_kuliah.jam_selesai,
            jadwal_kuliah.ruang,
            dosen.nama_dosen
        FROM krs
        INNER JOIN mata_kuliah
            ON krs.kode_mk = mata_kuliah.kode_mk
        INNER JOIN jadwal_kuliah
            ON mata_kuliah.kode_mk = jadwal_kuliah.kode_mk
        LEFT JOIN dosen
            ON jadwal_kuliah.nidn = dosen.nidn
        WHERE krs.nim = :nim
        ORDER BY
            FIELD(
                jadwal_kuliah.hari,
                'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu'
            ),
            jadwal_kuliah.jam_mulai ASC"
    );

    $query->execute([':nim' => $nim]);
} else {
    $query = $pdo->prepare(
        "SELECT DISTINCT
            jadwal_kuliah.id_jadwal,
            mata_kuliah.kode_mk,
            mata_kuliah.nama_mk,
            mata_kuliah.sks,
            jadwal_kuliah.hari,
            jadwal_kuliah.jam_mulai,
            jadwal_kuliah.jam_selesai,
            jadwal_kuliah.ruang,
            dosen.nama_dosen
        FROM jadwal_kuliah
        INNER JOIN mata_kuliah
            ON jadwal_kuliah.kode_mk = mata_kuliah.kode_mk
        LEFT JOIN dosen
            ON jadwal_kuliah.nidn = dosen.nidn
        ORDER BY
            FIELD(
                jadwal_kuliah.hari,
                'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu'
            ),
            jadwal_kuliah.jam_mulai ASC"
    );

    $query->execute();
}

$daftarJadwal = $query->fetchAll();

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
        ['matakuliah', '▧', 'Mata Kuliah'],
        ['dosen', '♧', 'Data Dosen']
    ]
];

$daftarMenu = $menu[$role] ?? $menu['mahasiswa'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah - SIKA</title>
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
                            class="<?= $item[0] === 'jadwal' ? 'active' : '' ?>">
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
                    <h2>Jadwal Kuliah</h2>
                    <p>Informasi jadwal perkuliahan dalam sistem akademik.</p>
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
                        <h2>Daftar Jadwal Kuliah</h2>
                        <p>
                            <?= $role === 'mahasiswa'
                                ? 'Jadwal berdasarkan mata kuliah yang telah diambil.'
                                : 'Daftar jadwal perkuliahan yang tersedia.' ?>
                        </p>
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
                                <th>Dosen Pengampu</th>
                                <th>Hari</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Ruang</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarJadwal) > 0): ?>

                                <?php foreach ($daftarJadwal as $no => $jadwal): ?>
                                    <tr>
                                        <td><?= $no + 1 ?></td>
                                        <td><?= htmlspecialchars($jadwal['kode_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($jadwal['nama_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= (int) $jadwal['sks'] ?></td>
                                        <td><?= htmlspecialchars($jadwal['nama_dosen'] ?? 'Belum ditentukan', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($jadwal['hari'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($jadwal['jam_mulai'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($jadwal['jam_selesai'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($jadwal['ruang'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9">Belum ada jadwal kuliah.</td>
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