# Lab10Web

## Praktikum 10 — Aplikasi Modular PHP OOP
Project latihan PHP OOP modular untuk mengelola artikel menggunakan MySQL.

## Identitas
- **Nama** : Muhammad Agusti Abi Rizqi
- **NIM / Kelas** : 312510042 / I253A
- **Prodi. / Semester** : Teknik Informatika / 3
- **Mata Kuliah** : Pemrograman Web
- **Dosen Pengampu** : Agung Nugroho, S.Kom., M.Kom.

## Persiapan
- Jalankan Apache dan MySQL dari XAMPP.
- Simpan project di D:\xampp\htdocs\lab10web_php_oop.
- Buka project dengan Visual Studio Code.
- Buka phpMyAdmin: ``http://localhost/phpmyadmin``.

## Struktur Folder
```text
lab10web_php_oop/
├── .htaccess
├── config.php
├── index.php
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Database

Nama database: `latihan_oop`.

Pilih database tersebut di phpMyAdmin, buka tab SQL, lalu jalankan:

```sql
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal_buat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Pastikan tabel `artikel` dan kolom `id`, `judul`, `isi`, serta `tanggal_buat` tersedia. Kode PHP harus memakai nama tabel dan kolom yang sama.

## Konfigurasi Koneksi

Periksa `config.php` atau `class/Database.php`. Konfigurasi XAMPP yang umum:
- Host: `localhost`
- Username: `root`
- Password: kosong (sesuaikan dengan pengaturan lokal)
- Database: `latihan_oop`

## Menjalankan Aplikasi

1. Aktifkan Apache dan MySQL.
2. Pastikan folder project ada di `htdocs`.
3. Buka <http://localhost/lab10web_php_oop/>.
4. Buka modul artikel melalui routing yang telah dibuat.

Jika URL rewrite belum diatur, akses file modul secara langsung:
`http://localhost/lab10web_php_oop/module/artikel/index.php`

URL seperti `/artikel/index` hanya bekerja jika routing dan `.htaccess` sudah dikonfigurasi.

## Fungsi File

| File | Kegunaan |
|---|---|
| `config.php` | Konfigurasi aplikasi/koneksi |
| `index.php` | Pintu masuk aplikasi |
| `class/Database.php` | Class koneksi dan operasi database |
| `class/Form.php` | Class pembantu form |
| `module/artikel/index.php` | Menampilkan daftar artikel |
| `module/artikel/tambah.php` | Form dan proses tambah artikel |
| `module/artikel/ubah.php` | Form dan proses ubah artikel |
| `template/header.php` | Kepala halaman |
| `template/sidebar.php` | Navigasi |
| `template/footer.php` | Penutup halaman |

## Pengujian
1. Buka halaman utama.
2. Masuk ke daftar artikel.
3. Tambahkan artikel dengan mengisi judul dan isi.
4. Pastikan artikel tampil di daftar.
5. Periksa tabel `artikel` di phpMyAdmin.
6. Ubah artikel dengan ID yang valid dan pastikan perubahan tersimpan.

## Troubleshooting

- **Data tidak tersimpan:** cek koneksi, nama database/tabel/kolom, nama input, dan query `INSERT`.
- **Daftar kosong:** cek isi tabel dan query `SELECT`.
- **404:** cek URL, lokasi file, routing, dan `.htaccess`.
- **Sidebar tidak tampil:** cek keberadaan `template/sidebar.php` dan path pemanggilannya.
- **Update gagal:** cek parameter ID dan query `UPDATE`.

## Catatan
Jangan langsung menghapus `proses_form.php`, `mahasiswa.php`, atau `mobil.php`; pastikan file tersebut tidak digunakan file lain sebelum menghapus.

## Gambar Contoh Hasil
## Koneksi

![Koneksi](gambar/gambar1.png)

## Dashboard

![Dashboard](gambar/gambar2.png)

## Menu Tambah

![Menu Tambah](gambar/gambar3.png)

## Menu Ubah

![Menu Ubah](gambar/gambar4.png)

## Menu Tambah (Sebelum di Tambahkan)

![Tampilan Menu Tambah](gambar/gambar5.png)

## Sesudah di Tambahkan Artukel

![Sudah di Tambahkan Artikel](gambar/gambar6.png)

## Not Found

![Not Found](gambar/gambar6.png)

## Kesimpulan

Praktikum 10 memberikan pemahaman tentang penerapan konsep PHP OOP dalam membangun aplikasi web modular. Melalui praktikum ini, kita belajar mengatur struktur folder dan file, menghubungkan aplikasi dengan database MySQL, serta membuat fitur CRUD (Create, Read, Update, Delete) untuk mengelola data artikel. Dengan demikian, aplikasi menjadi lebih terstruktur, mudah dikembangkan, dan dikelola.