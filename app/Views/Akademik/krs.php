<?php
$role = $_SESSION['role'] ?? 'mahasiswa';

// Mengambil identitas sesuai akun yang sedang login.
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
$nim = $akun['nim'] ?? '';
$pesan = '';

// Hanya mahasiswa yang boleh mengambil mata kuliah.
if ($role === 'mahasiswa' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $pilihanMK = $_POST['kode_mk'] ?? [];
    $tahunAkademik = trim($_POST['tahun_akademik'] ?? '');
    $semesterAmbil = $_POST['semester_ambil'] ?? '';

    if (empty($pilihanMK) || $tahunAkademik === '') {
        $pesan = 'Silakan pilih mata kuliah dan isi tahun akademik.';
    } elseif (!in_array($semesterAmbil, ['Ganjil', 'Genap'], true)) {
        $pesan = 'Semester tidak valid.';
    } else {

        $berhasil = 0;

        foreach ($pilihanMK as $kodeMK) {

            $cek = $pdo->prepare(
                "SELECT id_krs FROM krs
                 WHERE nim = :nim
                 AND kode_mk = :kode_mk
                 AND tahun_akademik = :tahun
                 AND semester_ambil = :semester"
            );

            $cek->execute([
                ':nim' => $nim,
                ':kode_mk' => $kodeMK,
                ':tahun' => $tahunAkademik,
                ':semester' => $semesterAmbil
            ]);

            if (!$cek->fetch()) {

                $simpan = $pdo->prepare(
                    "INSERT INTO krs
                    (nim, kode_mk, tahun_akademik, semester_ambil)
                    VALUES
                    (:nim, :kode_mk, :tahun, :semester)"
                );

                $simpan->execute([
                    ':nim' => $nim,
                    ':kode_mk' => $kodeMK,
                    ':tahun' => $tahunAkademik,
                    ':semester' => $semesterAmbil
                ]);

                $berhasil++;
            }
        }

        $pesan = $berhasil . ' mata kuliah berhasil ditambahkan ke KRS.';
    }
}

// Mengambil data KRS sesuai peran.
$sqlKrs = "
    SELECT
        krs.id_krs,
        krs.nim,
        krs.kode_mk,
        mata_kuliah.nama_mk,
        mata_kuliah.sks,
        mata_kuliah.semester AS semester_mk,
        krs.tahun_akademik,
        krs.semester_ambil,
        dosen.nama_dosen
    FROM krs
    INNER JOIN mata_kuliah
        ON krs.kode_mk = mata_kuliah.kode_mk
    LEFT JOIN jadwal_kuliah
        ON mata_kuliah.kode_mk = jadwal_kuliah.kode_mk
    LEFT JOIN dosen
        ON jadwal_kuliah.nidn = dosen.nidn
";

if ($role === 'mahasiswa') {
    $sqlKrs .= " WHERE krs.nim = :nim";
}

$sqlKrs .= " ORDER BY krs.id_krs ASC";

$query = $pdo->prepare($sqlKrs);

if ($role === 'mahasiswa') {
    $query->execute([':nim' => $nim]);
} else {
    $query->execute();
}

$daftarKrs = $query->fetchAll();

// Mengambil daftar mata kuliah yang tersedia.
$queryMataKuliah = $pdo->prepare(
    "SELECT
        mata_kuliah.kode_mk,
        mata_kuliah.nama_mk,
        mata_kuliah.sks,
        mata_kuliah.semester,
        dosen.nama_dosen
    FROM mata_kuliah
    LEFT JOIN jadwal_kuliah
        ON mata_kuliah.kode_mk = jadwal_kuliah.kode_mk
    LEFT JOIN dosen
        ON jadwal_kuliah.nidn = dosen.nidn
    ORDER BY mata_kuliah.kode_mk ASC"
);

$queryMataKuliah->execute();
$mataKuliahTersedia = $queryMataKuliah->fetchAll();

// Menghitung total SKS.
$totalSks = 0;

foreach ($daftarKrs as $data) {
    $totalSks += (int) $data['sks'];
}

// Menu berdasarkan peran pengguna.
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
    <title>Kartu Rencana Studi - SIKA</title>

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
                            class="<?= $item[0] === 'krs' ? 'active' : '' ?>">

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
                    <h2>
                        <?= $role === 'mahasiswa' ? 'Kartu Rencana Studi' : 'Data Kartu Rencana Studi' ?>
                    </h2>

                    <p>
                        <?= $role === 'mahasiswa'
                            ? 'Kelola rencana studi mahasiswa.'
                            : 'Informasi data Kartu Rencana Studi mahasiswa.' ?>
                    </p>
                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="user-detail">
                        <strong>
                            <?= htmlspecialchars($namaLogin, ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <small><?= htmlspecialchars($labelRole, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>

                </div>

            </header>

            <?php if ($role === 'mahasiswa'): ?>

                <section class="content-panel">

                    <div class="section-heading">
                        <div>
                            <h2>Mata Kuliah yang Tersedia</h2>
                            <p>Pilih mata kuliah yang ingin diambil.</p>
                        </div>
                    </div>

                    <?php if ($pesan !== ''): ?>
                        <p>
                            <strong>
                                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </p>
                    <?php endif; ?>

                    <form method="POST">

                        <label for="tahun_akademik">Tahun Akademik:</label>

                        <input
                            type="text"
                            id="tahun_akademik"
                            name="tahun_akademik"
                            placeholder="Contoh: 2026/2027"
                            required>

                        <br><br>

                        <label for="semester_ambil">Semester:</label>

                        <select name="semester_ambil" id="semester_ambil" required>
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>

                        <br><br>

                        <div class="table-wrapper">

                            <table>

                                <thead>
                                    <tr>
                                        <th>Pilih</th>
                                        <th>Kode MK</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Semester</th>
                                        <th>Dosen Pengampu</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (count($mataKuliahTersedia) > 0): ?>

                                        <?php foreach ($mataKuliahTersedia as $mk): ?>

                                            <tr>

                                                <td>
                                                    <input
                                                        type="checkbox"
                                                        name="kode_mk[]"
                                                        value="<?= htmlspecialchars($mk['kode_mk'], ENT_QUOTES, 'UTF-8') ?>">
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($mk['kode_mk'], ENT_QUOTES, 'UTF-8') ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($mk['nama_mk'], ENT_QUOTES, 'UTF-8') ?>
                                                </td>

                                                <td><?= (int) $mk['sks'] ?></td>

                                                <td>
                                                    <?= htmlspecialchars($mk['semester'], ENT_QUOTES, 'UTF-8') ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($mk['nama_dosen'] ?? 'Belum ditentukan', ENT_QUOTES, 'UTF-8') ?>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="6">
                                                Belum ada mata kuliah yang tersedia.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                        <br>

                        <button type="submit" class="btn-primary">
                            Ambil Mata Kuliah
                        </button>

                    </form>

                </section>

            <?php endif; ?>

            <section class="content-panel">

                <div class="section-heading">
                    <div>
                        <h2>Daftar Mata Kuliah</h2>

                        <p>
                            <?= $role === 'mahasiswa'
                                ? 'Daftar mata kuliah yang sudah diambil.'
                                : 'Daftar KRS mahasiswa yang tersimpan dalam sistem.' ?>
                        </p>
                    </div>
                </div>

                <div class="table-wrapper">

                    <table>

                        <caption>Data Kartu Rencana Studi</caption>

                        <thead>
                            <tr>
                                <th>No.</th>

                                <?php if ($role !== 'mahasiswa'): ?>
                                    <th>NIM</th>
                                <?php endif; ?>

                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Semester MK</th>
                                <th>Dosen Pengampu</th>
                                <th>Semester Diambil</th>
                                <th>Tahun Akademik</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarKrs) > 0): ?>

                                <?php foreach ($daftarKrs as $i => $data): ?>

                                    <tr>

                                        <td><?= $i + 1 ?></td>

                                        <?php if ($role !== 'mahasiswa'): ?>
                                            <td>
                                                <?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                        <?php endif; ?>

                                        <td>
                                            <?= htmlspecialchars($data['kode_mk'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nama_mk'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td><?= (int) $data['sks'] ?></td>

                                        <td>
                                            <?= htmlspecialchars($data['semester_mk'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nama_dosen'] ?? 'Belum ditentukan', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['semester_ambil'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['tahun_akademik'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="<?= $role === 'mahasiswa' ? 8 : 9 ?>">
                                        Belum ada data KRS.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="<?= $role === 'mahasiswa' ? 3 : 4 ?>">
                                    Total SKS
                                </th>

                                <th><?= $totalSks ?></th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot>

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