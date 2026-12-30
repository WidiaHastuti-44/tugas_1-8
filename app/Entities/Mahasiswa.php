<?php
require_once __DIR__ . '/CivitasAkademika.php';

class Mahasiswa extends CivitasAkademika
{
    public function __construct(
        private string $nim,
        string $nama,
        string $email,
        private int $angkatan
    ) {
        parent::__construct($nama, $email);
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getAngkatan(): int
    {
        return $this->angkatan;
    }

    public function labelIdentitas(): string
    {
        return $this->nim . ' - ' . $this->getNama();
    }
}
