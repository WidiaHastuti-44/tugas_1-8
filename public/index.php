<?php

session_start();

$config = require __DIR__ . '/../config/config.php';

require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/MahasiswaModel.php';
require __DIR__ . '/../app/Controllers/MahasiswaController.php';
require __DIR__ . '/../app/Controllers/AuthController.php';

$db = new Database($config);
$pdo = $db->pdo();

$model = new MahasiswaModel($pdo);
$controller = new MahasiswaController($model);
$auth = new AuthController($pdo);

$action = $_GET['action'] ?? 'login';
$role = $_SESSION['role'] ?? null;

/*
|--------------------------------------------------------------------------
| Pemeriksaan Login
|--------------------------------------------------------------------------
*/

if (
    !in_array($role, ['admin', 'dosen', 'mahasiswa'], true) &&
    !in_array($action, ['login', 'logout'], true)
) {
    header('Location: /sika/public/index.php?action=login');
    exit;
}

/*
|--------------------------------------------------------------------------
| Hak Akses Berdasarkan Role
|--------------------------------------------------------------------------
*/

$aksesAdmin = [
    'dashboard',
    'index',
    'create',
    'edit',
    'delete',
    'dosen',
    'matakuliah',
    'jadwal',
    'krs',
    'form'
];

$aksesDosen = [
    'dashboard',
    'dosen',
    'matakuliah',
    'jadwal',
    'krs'
];

$aksesMahasiswa = [
    'dashboard',
    'profil',
    'upload-foto',
    'hapus-foto',
    'krs',
    'jadwal',
    'matakuliah'
];

if (
    $role === 'admin' &&
    !in_array($action, $aksesAdmin, true) &&
    !in_array($action, ['login', 'logout'], true)
) {
    http_response_code(403);
    exit('Akses ditolak. Halaman ini khusus Admin.');
}

if (
    $role === 'dosen' &&
    !in_array($action, $aksesDosen, true) &&
    !in_array($action, ['login', 'logout'], true)
) {
    http_response_code(403);
    exit('Akses ditolak. Halaman ini khusus Dosen.');
}

if (
    $role === 'mahasiswa' &&
    !in_array($action, $aksesMahasiswa, true) &&
    !in_array($action, ['login', 'logout'], true)
) {
    http_response_code(403);
    exit('Akses ditolak. Halaman ini khusus Mahasiswa.');
}

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

if ($action === 'login') {

    if ($role !== null) {
        header('Location: /sika/public/index.php?action=dashboard');
        exit;
    }

    $auth->login();

    /*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
} elseif ($action === 'logout') {

    $auth->logout();

    /*
|--------------------------------------------------------------------------
| Dashboard Berdasarkan Role
|--------------------------------------------------------------------------
*/
} elseif ($action === 'dashboard') {

    if ($role === 'mahasiswa') {

        require __DIR__ . '/../app/Views/Mahasiswa/dashboard.php';
    } elseif ($role === 'admin') {

        require __DIR__ . '/../app/Views/Admin/dashboard.php';
    } elseif ($role === 'dosen') {

        require __DIR__ . '/../app/Views/Dosen/dashboard.php';
    }

    /*
|--------------------------------------------------------------------------
| Profil Mahasiswa
|--------------------------------------------------------------------------
*/
} elseif ($action === 'profil') {

    require __DIR__ . '/../app/Views/Mahasiswa/profil.php';

    /*
|--------------------------------------------------------------------------
| Upload Foto Mahasiswa
|--------------------------------------------------------------------------
*/
} elseif ($action === 'upload-foto') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode request tidak diizinkan.');
    }

    $tokenForm = $_POST['csrf_token'] ?? '';
    $tokenSession = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($tokenForm) ||
        !is_string($tokenSession) ||
        $tokenForm === '' ||
        $tokenSession === '' ||
        !hash_equals($tokenSession, $tokenForm)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman profil.');
    }

    $nim = $_SESSION['mahasiswa']['nim'] ?? '';

    if (empty($nim)) {
        http_response_code(403);
        exit('Akses tidak diizinkan.');
    }

    if (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] !== UPLOAD_ERR_OK
    ) {
        header('Location: /sika/public/index.php?action=profil&status=gagal');
        exit;
    }

    $file = $_FILES['foto'];

    if ($file['size'] > 2 * 1024 * 1024) {
        header('Location: /sika/public/index.php?action=profil&status=ukuran');
        exit;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        header('Location: /sika/public/index.php?action=profil&status=invalid');
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mime])) {
        header('Location: /sika/public/index.php?action=profil&status=invalid');
        exit;
    }

    $folder = __DIR__ . '/uploads/profile/';

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0755, true) && !is_dir($folder)) {
            header('Location: /sika/public/index.php?action=profil&status=gagal');
            exit;
        }
    }

    $query = $pdo->prepare(
        "SELECT foto FROM mahasiswa
         WHERE nim = :nim
         LIMIT 1"
    );

    $query->execute([':nim' => $nim]);
    $fotoLama = $query->fetchColumn();

    $extension = $allowedTypes[$mime];
    $namaFile = bin2hex(random_bytes(16)) . '.' . $extension;

    $pathBaru = $folder . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $pathBaru)) {
        header('Location: /sika/public/index.php?action=profil&status=gagal');
        exit;
    }

    try {
        $update = $pdo->prepare(
            "UPDATE mahasiswa
             SET foto = :foto
             WHERE nim = :nim"
        );

        $update->execute([
            ':foto' => $namaFile,
            ':nim' => $nim
        ]);

        if ($update->rowCount() === 0) {
            $cek = $pdo->prepare(
                "SELECT nim FROM mahasiswa
                 WHERE nim = :nim
                 LIMIT 1"
            );

            $cek->execute([':nim' => $nim]);

            if (!$cek->fetchColumn()) {
                throw new RuntimeException('Data mahasiswa tidak ditemukan.');
            }
        }
    } catch (Throwable $e) {

        if (is_file($pathBaru)) {
            unlink($pathBaru);
        }

        error_log('Kesalahan upload foto: ' . $e->getMessage());

        header('Location: /sika/public/index.php?action=profil&status=gagal');
        exit;
    }

    if ($fotoLama) {
        $pathLama = $folder . basename($fotoLama);

        if (is_file($pathLama)) {
            unlink($pathLama);
        }
    }

    header('Location: /sika/public/index.php?action=profil&status=berhasil');
    exit;

    /*
|--------------------------------------------------------------------------
| Hapus Foto Mahasiswa
|--------------------------------------------------------------------------
*/
} elseif ($action === 'hapus-foto') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode request tidak diizinkan.');
    }

    $tokenForm = $_POST['csrf_token'] ?? '';
    $tokenSession = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($tokenForm) ||
        !is_string($tokenSession) ||
        $tokenForm === '' ||
        $tokenSession === '' ||
        !hash_equals($tokenSession, $tokenForm)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman profil.');
    }

    $nim = $_SESSION['mahasiswa']['nim'] ?? '';

    if (empty($nim)) {
        http_response_code(403);
        exit('Akses tidak diizinkan.');
    }

    try {

        $query = $pdo->prepare(
            "SELECT foto FROM mahasiswa
             WHERE nim = :nim
             LIMIT 1"
        );

        $query->execute([':nim' => $nim]);
        $fotoLama = $query->fetchColumn();

        if ($fotoLama === false) {
            throw new RuntimeException('Data mahasiswa tidak ditemukan.');
        }

        $update = $pdo->prepare(
            "UPDATE mahasiswa
             SET foto = NULL
             WHERE nim = :nim"
        );

        $update->execute([':nim' => $nim]);

        if (!empty($fotoLama)) {

            $pathFoto = __DIR__ . '/uploads/profile/' . basename($fotoLama);

            if (is_file($pathFoto) && !unlink($pathFoto)) {
                error_log('Gagal menghapus file foto: ' . $pathFoto);
            }
        }

        header('Location: /sika/public/index.php?action=profil&status=terhapus');
        exit;
    } catch (Throwable $e) {

        error_log('Kesalahan hapus foto: ' . $e->getMessage());

        header('Location: /sika/public/index.php?action=profil&status=gagal');
        exit;
    }

    /*
|--------------------------------------------------------------------------
| Halaman Akademik
|--------------------------------------------------------------------------
*/
} elseif ($action === 'krs') {

    require __DIR__ . '/../app/Views/Akademik/krs.php';
} elseif ($action === 'jadwal') {

    require __DIR__ . '/../app/Views/Akademik/jadwal.php';
} elseif ($action === 'matakuliah') {

    require __DIR__ . '/../app/Views/Akademik/matakuliah.php';
} elseif ($action === 'dosen') {

    require __DIR__ . '/../app/Views/Akademik/dosen.php';

    /*
|--------------------------------------------------------------------------
| Form dan CRUD Mahasiswa
|--------------------------------------------------------------------------
*/
} elseif ($action === 'form') {

    require __DIR__ . '/../app/Views/Mahasiswa/form.php';
} elseif ($action === 'index') {

    $controller->index();
} elseif ($action === 'create') {

    $controller->create();
} elseif ($action === 'edit') {

    $controller->edit();
} elseif ($action === 'delete') {

    $controller->delete();

    /*
|--------------------------------------------------------------------------
| Halaman Tidak Ditemukan
|--------------------------------------------------------------------------
*/
} else {

    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
}
