<?php
$config = require __DIR__ . '/../config/config.php';

require __DIR__ . '/../app/Core/Database.php';

$db = new Database($config);
$pdo = $db->pdo();

$query = $pdo->query(
    "SELECT nim FROM mahasiswa
     WHERE password IS NULL OR password = ''"
);

$mahasiswa = $query->fetchAll();

$update = $pdo->prepare(
    "UPDATE mahasiswa SET password = :password
     WHERE nim = :nim"
);

foreach ($mahasiswa as $data) {
    $hash = password_hash($data['nim'], PASSWORD_DEFAULT);

    $update->execute([
        ':password' => $hash,
        ':nim' => $data['nim']
    ]);
}

echo "Password awal berhasil dibuat untuk "
    . count($mahasiswa) . " mahasiswa.";
