
## 3. Penjelasan Tiap Kelas

### 3.1 Kelas Database
Kelas ini bertanggung jawab untuk membangun koneksi ke basis data menggunakan PDO. Konstruktor menerima array konfigurasi dari `config/config.php`, kemudian membentuk Data Source Name (DSN) dan membuat objek PDO dengan mode error exception. Metode `pdo()` digunakan untuk memberikan akses PDO kepada kelas lain yang membutuhkannya, tanpa mengekspos detail koneksi.

### 3.2 Kelas MahasiswaModel
Kelas ini merupakan representasi data mahasiswa dan menjadi satu-satunya tempat yang berinteraksi langsung dengan tabel `mahasiswa`. Metode `all()` mengambil seluruh data beserta nama program studi melalui JOIN. Metode `find()` mengambil satu data berdasarkan NIM. Metode `create()`, `update()`, dan `delete()` melakukan operasi penambahan, perubahan, dan penghapusan. Seluruh metode menggunakan prepared statement untuk mencegah SQL Injection.

### 3.3 Kelas MahasiswaController
Kelas ini bertindak sebagai pengatur alur aplikasi. Ia menerima permintaan dari router, memanggil Model untuk mengolah data, melakukan validasi melalui metode `validate()`, kemudian memanggil View untuk menampilkan hasil. Metode `index()` menampilkan daftar, `create()` menangani penambahan, `edit()` menangani perubahan, dan `delete()` menangani penghapusan yang hanya diizinkan melalui metode POST.

### 3.4 View
View bukanlah kelas, melainkan berkas template PHP yang berada di `app/Views/mahasiswa/`. View hanya bertugas menampilkan data yang dikirim oleh Controller. View tidak mengandung query SQL maupun logika bisnis. Seluruh output pada View melewati fungsi `e()` untuk mencegah serangan XSS.

## 4. Alur Interaksi
1. Pengguna mengakses `public/index.php` dengan parameter `action`.
2. Router pada `public/index.php` membuat objek `Database`, `MahasiswaModel`, dan `MahasiswaController`.
3. Router meneruskan permintaan ke metode Controller yang sesuai.
4. Controller memanggil Model untuk mengambil atau mengubah data.
5. Model mengembalikan data kepada Controller.
6. Controller memanggil View untuk merender hasil kepada pengguna.

## 5. Kesimpulan
Pemisahan antara Database, Model, Controller, dan View pada Bab 7 menghasilkan struktur yang lebih rapi dibandingkan Bab 6. Apabila terjadi perubahan pada struktur basis data, perubahan hanya perlu dilakukan pada Model, tanpa mengganggu Controller maupun View.