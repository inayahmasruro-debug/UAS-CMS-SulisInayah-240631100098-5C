# ALUMNI — Sistem Informasi Data Alumni

Aplikasi web untuk mencatat data alumni Program Studi Pendidikan Informatika (nama, tahun masuk, tahun lulus, pekerjaan), lengkap dengan operasi CRUD, validasi form, dan pesan notifikasi.

Proyek UAS **Pemrograman CMS** — Program Studi Pendidikan Informatika, Universitas Trunojoyo Madura, Gasal 2026/2027.

| | |
|---|---|
| Nama | Sulis Inayah Masruro |
| NIM | 240631100098 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M.Pd. |

**Repositori:** `[https://github.com/inayahmasruro-debug/UAS-CMS-SulisInayah-240631100098-5C/]`

> Bootstrap dimuat dari CDN, jadi komputer perlu terhubung ke internet.

**Halaman Aplikasi:** ``
<img width="851" height="352" alt="halaman utama" src="https://github.com/user-attachments/assets/1dd77c90-499b-4c2a-908a-83eb895e4e64" />

## Teknologi

- **CodeIgniter 3** (3.1.13) — pola MVC
- **PHP** 7.4 – 8.2
- **MySQL / MariaDB** (lewat XAMPP / phpMyAdmin)
- **Bootstrap 5.3** (CDN)

## Fitur

**Pengelolaan Data Alumni (CRUD)**

- Halaman utama: Menampilkan daftar alumni dari database.
- **Create** — form tambah data alumni.
- **Read** — daftar alumni dari database MySQL.
- **Update** — form ubah dengan data lama terisi otomatis.
- **Delete** — konfirmasi sebelum data dihapus.
- Validasi server: kolom Nama, Tahun Masuk, Tahun Lulus, dan Pekerjaan wajib diisi.
- Pesan sukses setelah setiap aksi (flashdata).
- Tampilan responsif (laptop & ponsel).

## Struktur Tabel

Database: `db_alumni` — Tabel: `alumni`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Nama lengkap alumni |
| tahun_masuk | YEAR | Tahun masuk kuliah |
| tahun_lulus | YEAR | Tahun lulus kuliah |
| pekerjaan | VARCHAR(100) | Pekerjaan saat ini |
| created_at | TIMESTAMP | Waktu data dibuat (otomatis) |

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php          # memuat database, session, form_validation, helper
│   ├── config.php            # base_url
│   ├── database.php          # koneksi ke db_alumni
│   └── routes.php            # default_controller = alumni
├── controllers/
│   └── Alumni.php            # index, tambah, simpan, edit, update, hapus
├── models/
│   └── Alumni_model.php      # get_all, get_by_id, insert, update, delete
└── views/
    ├── templates/header.php, footer.php
    └── alumni/index.php, form.php
database/
└── db_alumni.sql             # struktur tabel + data contoh (XAMPP)
docs/
└── screenshot/
system/                       # inti CodeIgniter 3 (tidak diubah)
index.php
```

## Instalasi

1. **Unduh repositori ini** (tombol *Code → Download ZIP*, atau `git clone`), lalu ekstrak.
2. **Ganti nama foldernya menjadi `alumni`** dan pindahkan ke folder `htdocs` XAMPP:
   - Windows: `C:\xampp\htdocs\alumni`
3. **Jalankan Apache dan MySQL** dari XAMPP.
4. **Import database**: buka <http://localhost/phpmyadmin> → tab **Impor** → pilih
   `database/db_alumni.sql` → **Kirim**.
5. **Cek koneksi** di `application/config/database.php` (default XAMPP: `root`, password kosong).
6. **Buka** <http://localhost/alumni/index.php/alumni> lalu lihat daftar alumni.

### URL penting

| Halaman | URL |
|---|---|
| Beranda / Daftar | `http://localhost/alumni/index.php/alumni` |
| Tambah alumni | `http://localhost/alumni/index.php/alumni/tambah` |
| Ubah alumni | `http://localhost/alumni/index.php/alumni/edit/{id}` |
| Hapus alumni | `http://localhost/alumni/index.php/alumni/hapus/{id}` |

## Alur MVC (contoh: tambah data)

1. Pengguna membuka `/alumni/tambah`, **Controller** `tambah()` menampilkan **View** `form.php`.
2. Form dikirim (POST), lalu `form_validation` memeriksa aturan di `_rules()`.
3. Jika tidak valid, form tampil kembali dengan pesan kesalahan dan isian tetap terjaga (`set_value`).
4. Jika valid, Controller memanggil `Alumni_model->insert()` yang menyimpan data ke MySQL.
5. Controller menyimpan pesan lewat `set_flashdata`, lalu `redirect('alumni')`.
6. View `index.php` menampilkan data terbaru beserta pesan sukses.

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka daftar alumni | Data tampil dari database |
| 2 | Tambah data dengan semua kolom kosong | Pesan "wajib diisi" pada kolom yang kosong |
| 3 | Tambah data dengan tahun huruf | Ditolak dengan pesan harus angka |
| 4 | Tambah data dengan isian lengkap | Tersimpan, muncul pesan sukses |
| 5 | Ubah data | Data lama terisi, perubahan tersimpan |
| 6 | Hapus data (Batal / OK) | Batal: data tetap. OK: data terhapus |
| 7 | Buka di ukuran layar ponsel | Tabel bisa digeser, tampilan tetap rapi |

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 (lisensi MIT)
- **Bantuan AI**: kerangka kode dan dokumentasi disusun dengan bantuan AI, kemudian dipelajari, diuji, dan disesuaikan oleh penulis. 
- Seluruh data di `db_alumni.sql` adalah data contoh (dummy).
```
