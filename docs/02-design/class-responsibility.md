CLASS RESPONSIBILITY MATRIX SIKA

1. CivitasAkademika

Tanggung Jawab:

- Menyimpan data umum civitas akademika.
- Menyimpan nama dan email.
- Menyediakan method untuk mengambil nama dan email.

Properti:

- nama
- email

Method:

- __construct()
- getNama()
- getEmail()

2. Mahasiswa

Tanggung Jawab:

- Menyimpan data khusus mahasiswa.
- Mengelola NIM dan tahun angkatan.
- Menampilkan identitas mahasiswa.

Properti:

- nim
- angkatan

Method:

- __construct()
- getNim()
- getAngkatan()
- labelIdentitas()

3. Dosen

Tanggung Jawab:

- Menyimpan data khusus dosen.
- Mengelola NIDN.
- Menampilkan identitas dosen.

Properti:

- nidn

Method:

- __construct()
- getNidn()
- labelIdentitas()

4. Hubungan Antarclass

Class Mahasiswa dan Dosen merupakan turunan dari CivitasAkademika. Keduanya menggunakan properti dan method umum dari class induk, serta memiliki properti dan method khusus sesuai kebutuhan masing-masing.