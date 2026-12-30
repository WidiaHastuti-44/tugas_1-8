# Matriks Keamanan - Bab 7: Refactoring Menuju Arsitektur MVC

## 1. Latar Belakang
Pada Bab 6, logika aplikasi masih tercampur antara query SQL, validasi, dan tampilan HTML dalam satu berkas. Kondisi tersebut menyulitkan pemeliharaan dan meningkatkan risiko keamanan. Pada Bab 7, aplikasi direfaktor ke dalam arsitektur Model-View-Controller (MVC) dengan pemisahan tanggung jawab yang tegas, serta penerapan prinsip keamanan berlapis.

## 2. Matriks Mitigasi Risiko

### 2.1 SQL Injection
**Risiko:** Penyerang menyisipkan perintah SQL melalui input formulir, sehingga dapat membaca, mengubah, atau menghapus data tanpa izin.
**Mitigasi:** Seluruh query di dalam `MahasiswaModel` menggunakan prepared statement dengan parameter binding. PDO dikonfigurasi dengan `ATTR_EMULATE_PREPARES => false` agar preparasi dilakukan oleh server database, bukan emulasi client.
**Bukti:** `app/Models/MahasiswaModel.php`, `app/Core/Database.php`

### 2.2 Cross-Site Scripting (XSS)
**Risiko:** Penyerang menyisipkan skrip JavaScript melalui kolom nama atau email, yang kemudian dieksekusi di browser pengguna lain.
**Mitigasi:** Seluruh output pada View melewati fungsi `e()` yang merupakan pembungkus `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`. Dengan demikian karakter `<`, `>`, `"`, dan `'` diubah menjadi entitas HTML dan tidak dieksekusi sebagai kode.
**Bukti:** `app/Views/mahasiswa/index.php`, `create.php`, `edit.php`

### 2.3 Penghapusan Data Melalui Metode GET
**Risiko:** Jika penghapusan dapat dilakukan melalui tautan GET, data dapat terhapus hanya karena pengguna mengklik tautan atau karena perayap mesin pencari mengakses URL tersebut.
**Mitigasi:** Metode `delete()` pada Controller hanya menerima permintaan POST. Permintaan GET akan ditolak dengan kode status HTTP 405 Method Not Allowed. Penghapusan juga dilengkapi konfirmasi JavaScript pada View.
**Bukti:** `app/Controllers/MahasiswaController.php` metode `delete()`

### 2.4 Kebocoran Kredensial Basis Data
**Risiko:** Kredensial basis data yang tertulis pada kode sumber dapat tersebar apabila repositori diunggah ke GitHub.
**Mitigasi:** Kredensial hanya disimpan pada `config/config.php` yang dikecualikan melalui `.gitignore`. Repositori hanya memuat `config/config.example.php` sebagai templat tanpa kredensial asli.
**Bukti:** `config/config.example.php`, `.gitignore`

### 2.5 Akses Langsung ke Berkas Internal
**Risiko:** Berkas Model dan konfigurasi dapat diakses langsung apabila berada di dalam web root.
**Mitigasi:** Hanya direktori `public/` yang diekspos sebagai web root. Seluruh permintaan masuk melalui satu pintu `public/index.php` sebagai router. Direktori `app/` dan `config/` berada di luar jangkauan akses langsung.
**Bukti:** `public/index.php`

### 2.6 Validasi Data Masukan
**Risiko:** Data yang tidak valid, seperti email yang tidak sesuai format atau NIM yang kosong, dapat merusak konsistensi basis data.
**Mitigasi:** Validasi dilakukan secara terpusat pada `MahasiswaController::validate()`. Aturannya adalah NIM wajib diisi, nama minimal 3 karakter, email harus lolos `FILTER_VALIDATE_EMAIL`, dan `id_prodi` harus berupa angka.
**Bukti:** `app/Controllers/MahasiswaController.php` metode `validate()`

## 3. Kesimpulan
Penerapan MVC pada Bab 7 tidak hanya meningkatkan keterbacaan kode, tetapi juga memperkuat keamanan melalui pemisahan tanggung jawab, validasi terpusat, dan pengendalian akses yang lebih ketat dibandingkan implementasi pada Bab 6.
*2. GANTI ISI `docs/regression-test.md` JADI INI:*
# Pengujian Regresi - Bab 7

## 1. Tujuan Pengujian
Pengujian regresi dilakukan untuk memastikan bahwa seluruh fungsionalitas yang telah berjalan pada Bab 6 tetap berjalan dengan benar setelah dilakukan refactoring ke arsitektur MVC pada Bab 7, tanpa terjadi penurunan fungsi maupun keamanan.

## 2. Lingkungan Pengujian
- Server lokal: XAMPP (Apache + MySQL)
- Bahasa pemrograman: PHP 8.x dengan PDO
- Basis data: `sika_db`
- Browser: Google Chrome
- URL pengujian: `http://localhost/sika/public/index.php`

## 3. Hasil Pengujian

### 3.1 Menampilkan Data Mahasiswa
**Langkah:** Membuka `public/index.php`.
**Hasil yang diharapkan:** Tabel menampilkan seluruh data mahasiswa beserta program studinya.
**Hasil yang diperoleh:** Berhasil. Data Andi Saputra, Siti Rahma, Dewi Lestari, dan data lainnya tampil secara lengkap dan terurut berdasarkan NIM.

### 3.2 Menambah Data Mahasiswa
**Langkah:** Menekan tombol Tambah Mahasiswa, mengisi NIM 99999999, Nama Tes MVC, Email tes@sika.test, Angkatan 2024, ID Prodi 1, kemudian menekan Simpan.
**Hasil yang diharapkan:** Data baru tersimpan dan pengguna dikembalikan ke halaman daftar dengan parameter `status=tambah`.
**Hasil yang diperoleh:** Berhasil. Data Tes MVC muncul pada baris terakhir tabel.

### 3.3 Mengubah Data Mahasiswa
**Langkah:** Menekan tombol Edit pada data Tes MVC, mengubah nama menjadi Tes MVC Edit, kemudian menekan Update.
**Hasil yang diharapkan:** Perubahan tersimpan dan nama pada tabel berubah.
**Hasil yang diperoleh:** Berhasil. Nama berubah sesuai dengan masukan baru.

### 3.4 Menghapus Data Mahasiswa
**Langkah:** Menekan tombol Hapus pada data Tes MVC dan mengonfirmasi dialog.
**Hasil yang diharapkan:** Data terhapus dan tidak lagi tampil pada tabel.
**Hasil yang diperoleh:** Berhasil. Data Tes MVC tidak lagi ditemukan pada daftar.

### 3.5 Validasi Email Tidak Valid
**Langkah:** Mengisi kolom email dengan nilai `tesaja` tanpa format email yang benar.
**Hasil yang diharapkan:** Sistem menolak penyimpanan dan menampilkan pesan kesalahan.
**Hasil yang diperoleh:** Berhasil. Sistem menampilkan pesan "Email tidak valid."

### 3.6 Penolakan Penghapusan Melalui GET
**Langkah:** Mengakses URL `index.php?action=delete` secara langsung melalui address bar.
**Hasil yang diharapkan:** Sistem menolak permintaan dengan kode 405.
**Hasil yang diperoleh:** Berhasil. Sistem menampilkan pesan "Method tidak diizinkan."

### 3.7 Pengujian SQL Injection
**Langkah:** Mengisi kolom nama dengan nilai `' OR '1'='1`.
**Hasil yang diharapkan:** Nilai disimpan sebagai teks biasa, tidak dieksekusi sebagai perintah SQL.
**Hasil yang diperoleh:** Berhasil. Data tersimpan sebagai teks dan tidak terjadi kebocoran data.

### 3.8 Pengujian XSS
**Langkah:** Mengisi kolom nama dengan nilai `<script>alert(1)</script>`.
**Hasil yang diharapkan:** Skrip tidak dieksekusi dan hanya tampil sebagai teks.
**Hasil yang diperoleh:** Berhasil. Skrip tidak berjalan karena telah di-escape oleh fungsi `e()`.

## 4. Kesimpulan
Seluruh skenario pengujian regresi dinyatakan berhasil. Fitur pada Bab 6 tetap berfungsi secara penuh pada arsitektur MVC Bab 7, dengan tingkat keamanan yang lebih baik.