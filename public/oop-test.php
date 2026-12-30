<?php
require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

echo "<h2>PENGUJIAN OOP SIKA</h2>";

$mhs1 = new Mahasiswa('24010001', 'Ayu Lestari', 'ayu@mail.com', 2024);
$mhs2 = new Mahasiswa('24010002', 'Budi Santoso', 'budi@mail.com', 2024);

echo "<h3>OOP-01: Objek Mahasiswa</h3>";
echo $mhs1->labelIdentitas() . "<br>";
echo $mhs2->labelIdentitas() . "<br>";

$dsn1 = new Dosen('001', 'Pak Jihadul', 'jihadul@mail.com');
$dsn2 = new Dosen('002', 'Bu Sari', 'sari@mail.com');

echo "<h3>OOP-02: Objek Dosen</h3>";
echo $dsn1->labelIdentitas() . "<br>";
echo $dsn2->labelIdentitas() . "<br>";

echo "<h3>OOP-03: Method Class Induk</h3>";
echo $mhs1->getNama() . "<br>";
echo $dsn1->getEmail() . "<br>";

echo "<h3>OOP-04: Method Class Turunan</h3>";
echo "Angkatan: " . $mhs1->getAngkatan() . "<br>";
echo "NIDN: " . $dsn1->getNidn() . "<br>";

echo "<h3>OOP-05: Encapsulation</h3>";
echo "NIM: " . $mhs1->getNim() . "<br>";
echo "Nama: " . $mhs1->getNama() . "<br>";

echo "<h3>OOP-06: Constructor</h3>";

if (
    $mhs1->getNim() === '24010001' &&
    $mhs1->getNama() === 'Ayu Lestari' &&
    $mhs1->getAngkatan() === 2024 &&
    $dsn1->getNidn() === '001' &&
    $dsn1->getNama() === 'Pak Jihadul'
) {
    echo "Constructor berhasil mengisi data class induk dan turunan.";
} else {
    echo "Pengujian constructor belum berhasil.";
}
