<?php

class AuthController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function login()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Satu kolom untuk NIM, NIDN, atau username Admin
            $identifier = trim($_POST['nim'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($identifier === '' || $password === '') {
                $error = 'Username dan password wajib diisi.';
            } else {

                /*
                |--------------------------------------------------------------------------
                | Login Admin
                |--------------------------------------------------------------------------
                */

                $query = $this->pdo->prepare(
                    "SELECT id_admin, username, password, nama
                     FROM admin
                     WHERE username = :identifier
                     LIMIT 1"
                );

                $query->execute([':identifier' => $identifier]);
                $admin = $query->fetch(PDO::FETCH_ASSOC);

                if (
                    $admin &&
                    password_verify($password, $admin['password'])
                ) {
                    session_regenerate_id(true);

                    $_SESSION = [
                        'role' => 'admin',
                        'admin' => [
                            'id_admin' => $admin['id_admin'],
                            'username' => $admin['username'],
                            'nama' => $admin['nama']
                        ]
                    ];

                    header('Location: /sika/public/index.php?action=dashboard');
                    exit;
                }

                /*
                |--------------------------------------------------------------------------
                | Login Dosen
                |--------------------------------------------------------------------------
                */

                $query = $this->pdo->prepare(
                    "SELECT *
                     FROM dosen
                     WHERE nidn = :identifier
                     LIMIT 1"
                );

                $query->execute([':identifier' => $identifier]);
                $dosen = $query->fetch(PDO::FETCH_ASSOC);

                if (
                    $dosen &&
                    !empty($dosen['password']) &&
                    password_verify($password, $dosen['password'])
                ) {
                    session_regenerate_id(true);

                    $_SESSION = [
                        'role' => 'dosen',
                        'dosen' => [
                            'nidn' => $dosen['nidn'],
                            'nama' => $dosen['nama_dosen']
                                ?? $dosen['nama']
                                ?? 'Dosen',
                            'email' => $dosen['email'] ?? '',
                            'id_prodi' => $dosen['id_prodi'] ?? null
                        ]
                    ];

                    header('Location: /sika/public/index.php?action=dashboard');
                    exit;
                }

                /*
                |--------------------------------------------------------------------------
                | Login Mahasiswa
                |--------------------------------------------------------------------------
                */

                $query = $this->pdo->prepare(
                    "SELECT nim, nama, email, angkatan,
                            id_prodi, password
                     FROM mahasiswa
                     WHERE nim = :identifier
                     LIMIT 1"
                );

                $query->execute([':identifier' => $identifier]);
                $mahasiswa = $query->fetch(PDO::FETCH_ASSOC);

                if (
                    $mahasiswa &&
                    password_verify($password, $mahasiswa['password'])
                ) {
                    session_regenerate_id(true);

                    $_SESSION = [
                        'role' => 'mahasiswa',
                        'mahasiswa' => [
                            'nim' => $mahasiswa['nim'],
                            'nama' => $mahasiswa['nama'],
                            'email' => $mahasiswa['email'],
                            'angkatan' => $mahasiswa['angkatan'],
                            'id_prodi' => $mahasiswa['id_prodi']
                        ]
                    ];

                    header('Location: /sika/public/index.php?action=dashboard');
                    exit;
                }

                $error = 'Username, NIM, NIDN, atau password tidak sesuai.';
            }
        }

        require __DIR__ . '/../Views/Mahasiswa/auth/login.php';
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /sika/public/index.php?action=login');
        exit;
    }
}
