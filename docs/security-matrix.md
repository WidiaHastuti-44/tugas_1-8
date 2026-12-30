# Security Matrix - Bab 7

| Risiko | Mitigasi di Bab 7 | Bukti File |
| --- | --- | --- |
| SQL Injection | Semua query pake prepared statement + parameter binding, `ATTR_EMULATE_PREPARES => false` | `app/Models/MahasiswaModel.php`, `app/Core/Database.php` |
| XSS (Cross-Site Scripting) | Semua output di View pake fungsi `e()` = `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` | `app/Views/mahasiswa/index.php`, `create.php`, `edit.php` |
| CSRF / Hapus lewat link | Hapus hanya boleh lewat POST, bukan GET. GET langsung ditolak 405 | `app/Controllers/MahasiswaController.php` -> `delete()` |
| Password bocor ke GitHub | Password hanya di `config/config.php`, file itu masuk `.gitignore`. Yang di-upload hanya `config.example.php` | `config/config.example.php`, `.gitignore` |
| Direct Access / File diakses langsung | Semua request lewat satu pintu `public/index.php`, folder `app/` dan `config/` tidak diekspos | `public/index.php` |
| Data tidak valid | Validasi di Controller: NIM wajib, Nama min 3 karakter, Email harus valid, id_prodi harus angka | `MahasiswaController.php` -> `validate()` |