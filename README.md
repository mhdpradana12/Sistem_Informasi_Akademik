# Sistem Informasi Akademik (SIAKAD)

Aplikasi web **Sistem Informasi Akademik** berbasis **PHP Native** dan **MySQL**. Aplikasi ini mengelola data akademik perguruan tinggi, mulai dari data master (mahasiswa, dosen, mata kuliah, program studi, ruangan, semester), penjadwalan, KRS, presensi, input nilai, sampai KHS dan transkrip nilai. Dibuat sebagai proyek UAS mata kuliah Praktek Pemrograman Berbasis Web 2.

## Level Pengguna

| Level | Peran |
|---|---|
| **Admin** | Mengelola seluruh data master, jadwal, dan pengaturan aplikasi |
| **Dosen** | Melihat jadwal mengajar, mengisi presensi, dan menginput nilai |
| **Mahasiswa** | Mengisi KRS, melihat jadwal, presensi, KHS, dan transkrip nilai |

## Fitur

### Data Master (Admin)

| Modul | Keterangan |
|---|---|
| Admin | Tambah, ubah, hapus, detail, dan setting akun pengguna admin |
| Dosen | Tambah, ubah, hapus, detail, dan setting akun dosen |
| Mahasiswa | Tambah, ubah, hapus, detail, dan setting akun mahasiswa |
| Mata Kuliah | Tambah, ubah, dan hapus mata kuliah |
| Program Studi | Tambah, ubah, dan hapus program studi |
| Ruangan | Tambah, ubah, dan hapus ruangan |
| Semester | Tambah, ubah, dan hapus semester |
| Jadwal | Tambah dan hapus jadwal kuliah, serta cetak jadwal |
| Aplikasi | Mengubah pengaturan aplikasi dan logo |

### Akademik

| Modul | Keterangan |
|---|---|
| Jadwal mengajar | Dosen melihat dan mencetak jadwal mengajar |
| KRS | Pengisian Kartu Rencana Studi dan cetak KRS |
| Presensi | Input presensi per pertemuan dan cetak rekap presensi |
| Presensi mahasiswa | Mahasiswa melihat dan mencetak rekap presensinya |
| Nilai | Input nilai per mata kuliah dan cetak daftar nilai |
| KHS | Kartu Hasil Studi per semester dan cetak |
| Transkrip nilai | Rekap seluruh nilai dan cetak |

### Umum

- Login dan logout dengan tiga level akses.
- Profil dan ubah password untuk dosen dan mahasiswa.
- Cetak laporan ke PDF.

> Pembagian fitur per level di atas disimpulkan dari struktur modul. Cek ulang dengan menu aplikasi sebelum dipublikasikan.

## Teknologi

- PHP Native
- MySQL
- Bootstrap, jQuery, Font Awesome, Bootstrap Datepicker, dan Chart.js (di folder `template/`)
- [FPDF](http://www.fpdf.org/) untuk cetak PDF (di folder `source/plugin/fpdf/`)
- Web server lokal seperti XAMPP atau Laragon

## Struktur Folder

```
├── apps/                  # halaman aplikasi, dikelompokkan per modul
│   ├── admin/             # data admin
│   ├── aplikasi/          # pengaturan aplikasi dan logo
│   ├── beranda/           # halaman beranda
│   ├── dosen/             # data dosen, profil, dan jadwal mengajar
│   ├── jadwal/            # jadwal kuliah
│   ├── khs/               # Kartu Hasil Studi
│   ├── krs/               # Kartu Rencana Studi
│   ├── mahasiswa/         # data mahasiswa dan profil
│   ├── matakuliah/        # data mata kuliah
│   ├── nilai/             # input dan cetak nilai
│   ├── pengguna/          # pengecekan username
│   ├── presensi/          # input presensi (dosen)
│   ├── presensi-mhs/      # rekap presensi mahasiswa
│   ├── program-studi/     # data program studi
│   ├── ruangan/           # data ruangan
│   ├── semester/          # data semester
│   └── transkrip-nilai/   # transkrip nilai
├── config/
│   └── database.php       # koneksi database
├── database/
│   └── db_akademik.sql    # struktur dan data awal database
├── source/                # aset pendukung: font, gambar, dan plugin FPDF
├── template/              # aset tampilan: CSS, JS, font, dan template login
├── index.php              # halaman utama (setelah login)
├── login.php
└── logout.php
```

## Instalasi

1. Pasang XAMPP atau Laragon, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon).
3. Buka phpMyAdmin dan buat database baru. Nama database harus sama dengan yang ada di `config/database.php`.
4. Impor file `database/db_akademik.sql` ke database tersebut.
5. Sesuaikan pengaturan koneksi (host, username, password) di file `config/database.php`.
6. Buka `http://localhost/<nama-folder-proyek>/` di browser.

## Akun Demo

| Level | Username | Password |
|---|---|---|
| Admin | `gustav` atau `pradana` | `123456` |
| Dosen | `1506001` | `1506001` |
| Mahasiswa | `2001001` | `2001001` |

> Akun di atas hanya untuk demo. Ganti password-nya jika aplikasi dipakai di luar uji coba.
