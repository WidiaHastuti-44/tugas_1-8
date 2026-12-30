<?php
class MahasiswaController
{
    public function __construct(private MahasiswaModel $model) {}

    public function index(): void
    {
        $mahasiswa = $this->model->all();
        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $data = ['nim' => '', 'nama' => '', 'email' => '', 'angkatan' => '', 'id_prodi' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nim' => trim($_POST['nim'] ?? ''),
                'nama' => trim($_POST['nama'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'angkatan' => trim($_POST['angkatan'] ?? ''),
                'id_prodi' => trim($_POST['id_prodi'] ?? ''),
            ];
            $errors = $this->validate($data);
            if (!$errors) {
                $this->model->create($data);
                header('Location: index.php?action=index&status=tambah');
                exit;
            }
        }
        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    public function edit(): void
    {
        $nim = trim($_GET['nim'] ?? '');
        $row = $this->model->find($nim);
        if (!$row) {
            http_response_code(404);
            echo 'Data tidak ditemukan.';
            return;
        }
        $errors = [];
        $data = $row;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama' => trim($_POST['nama'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'angkatan' => trim($_POST['angkatan'] ?? ''),
                'id_prodi' => trim($_POST['id_prodi'] ?? ''),
            ];
            $errors = $this->validate($data);
            if (!$errors) {
                $this->model->update($nim, $data);
                header('Location: index.php?action=index&status=edit');
                exit;
            }
        }
        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }
        $nim = trim($_POST['nim'] ?? '');
        if ($nim === '') {
            http_response_code(400);
            exit('NIM tidak valid.');
        }
        $this->model->delete($nim);
        header('Location: index.php?action=index&status=hapus');
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (($data['nim'] ?? '') === '' && isset($data['nim'])) $errors[] = 'NIM wajib diisi.';
        if (strlen($data['nama'] ?? '') < 3) $errors[] = 'Nama minimal 3 karakter.';
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
        if (!ctype_digit((string)($data['id_prodi'] ?? ''))) $errors[] = 'Program studi tidak valid.';
        return $errors;
    }
}
