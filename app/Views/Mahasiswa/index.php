<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil identitas Admin yang sedang login
$adminLogin = $_SESSION['admin'] ?? [];

$namaLogin = trim($adminLogin['nama'] ?? 'Admin');
$inisial = strtoupper(substr($namaLogin, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKA - Data Mahasiswa</title>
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
                        <span class="menu-icon">⌂</span>Dashboard
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=index" class="active">
                        <span class="menu-icon">▤</span>Data Mahasiswa
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=dosen">
                        <span class="menu-icon">♧</span>Data Dosen
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=matakuliah">
                        <span class="menu-icon">▧</span>Mata Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=jadwal">
                        <span class="menu-icon">▦</span>Jadwal Kuliah
                    </a>
                </li>

                <li>
                    <a href="/sika/public/index.php?action=krs">
                        <span class="menu-icon">▣</span>Data KRS
                    </a>
                </li>

            </ul>

            <div class="sidebar-bottom">
                <a href="/sika/public/index.php?action=logout">
                    <span class="menu-icon">⇥</span>Logout
                </a>
            </div>

        </aside>

        <main class="main-content">

            <header class="topbar">

                <div>
                    <h1>Data Mahasiswa</h1>
                    <p>Kelola dan lihat data mahasiswa.</p>
                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        <?= e($inisial) ?>
                    </div>

                    <div class="user-detail">
                        <strong><?= e($namaLogin) ?></strong>
                        <small>Administrator</small>
                    </div>

                </div>

            </header>

            <section class="content-panel">

                <div class="section-heading">
                    <h2>Daftar Mahasiswa</h2>
                    <p>Informasi seluruh data mahasiswa yang tersimpan.</p>
                </div>

                <div class="mahasiswa-search">
                    <input
                        type="text"
                        id="cariMahasiswa"
                        placeholder="Cari berdasarkan NIM, nama, email, atau program studi..."
                        autocomplete="off">
                </div>

                <div class="mahasiswa-toolbar">
                    <a href="/sika/public/index.php?action=create"
                        class="btn-tambah-mahasiswa">
                        <span>＋</span> Tambah Mahasiswa
                    </a>
                </div>

                <div class="table-wrapper">

                    <table class="tabel-mahasiswa">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Mahasiswa</th>
                                <th>NIM</th>
                                <th>Program Studi</th>
                                <th>Angkatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="isiTabelMahasiswa">

                            <?php $no = 1; ?>

                            <?php foreach ($mahasiswa as $m): ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <div class="identitas-mahasiswa">

                                            <div class="avatar-mahasiswa">
                                                <?= e(strtoupper(substr($m['nama'], 0, 1))) ?>
                                            </div>

                                            <div>
                                                <strong><?= e($m['nama']) ?></strong>
                                                <small><?= e($m['email']) ?></small>
                                            </div>

                                        </div>
                                    </td>

                                    <td><?= e($m['nim']) ?></td>

                                    <td><?= e($m['nama_prodi']) ?></td>

                                    <td><?= e((string) $m['angkatan']) ?></td>

                                    <td>
                                        <div class="aksi-mahasiswa">

                                            <a
                                                href="/sika/public/index.php?action=edit&nim=<?= urlencode($m['nim']) ?>"
                                                class="btn-edit-mahasiswa">
                                                ✎ Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="/sika/public/index.php?action=delete"
                                                onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                                <input
                                                    type="hidden"
                                                    name="nim"
                                                    value="<?= e($m['nim']) ?>">

                                                <button
                                                    type="submit"
                                                    class="btn-hapus-mahasiswa">
                                                    ♲ Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <tr id="dataTidakDitemukan" style="display:none;">
                                <td colspan="6" class="tidak-ditemukan">
                                    Data mahasiswa tidak ditemukan.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="jumlah-mahasiswa">
                    Jumlah mahasiswa: <?= count($mahasiswa) ?> data
                </div>

            </section>

            <footer class="dashboard-footer">
                <p>&copy; 2026 SIKA - Sistem Informasi Akademik</p>
            </footer>

        </main>

    </div>

    <script>
        const kolomCari = document.getElementById('cariMahasiswa');
        const tabel = document.getElementById('isiTabelMahasiswa');
        const baris = tabel.querySelectorAll('tr:not(#dataTidakDitemukan)');
        const pesanKosong = document.getElementById('dataTidakDitemukan');

        kolomCari.addEventListener('input', function() {

            const kataKunci = this.value.toLowerCase().trim();
            let jumlahTampil = 0;

            baris.forEach(function(row) {

                const isi = row.textContent.toLowerCase();

                if (isi.includes(kataKunci)) {
                    row.style.display = '';
                    jumlahTampil++;
                } else {
                    row.style.display = 'none';
                }

            });

            pesanKosong.style.display =
                jumlahTampil === 0 ? '' : 'none';

        });
    </script>

</body>

</html>