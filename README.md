# Employee Management System

Aplikasi web untuk mengelola data karyawan, departemen, dan jabatan menggunakan **PHP Native** dan **MariaDB**.

Proyek ini dikembangkan sebagai *portfolio web development* dengan fokus pada pengelolaan data, autentikasi pengguna, keamanan dasar, dan antarmuka yang responsif.

![Dashboard](docs/screenshots/dashboard.svg)

![Daftar karyawan](docs/screenshots/employees.svg)

![Form karyawan](docs/screenshots/employee-form.svg)

## Fitur

### Dashboard

- Ringkasan jumlah karyawan.
- Statistik karyawan aktif.
- Jumlah departemen dan jabatan.
- Daftar lima karyawan terbaru.

### Manajemen Karyawan

- Menambahkan, melihat, mengubah, dan menghapus data karyawan.
- Pencarian berdasarkan informasi karyawan.
- Filter berdasarkan departemen, jabatan, dan status.
- Pagination tabel karyawan (10 baris per halaman).
- Penghapusan beberapa karyawan sekaligus.
- Ekspor data karyawan ke CSV dengan format yang sama persis
  dengan format impor, sehingga berkas ekspor bisa diedit lalu
  diimpor kembali.
- Impor data karyawan dari CSV dan unduh template impor.
  Departemen/jabatan yang belum terdaftar membatalkan impor,
  kecuali opsi "Buat departemen/jabatan yang belum ada"
  dicentang saat impor; master data baru dibuat dalam transaksi
  yang sama dan dilaporkan pada pesan hasil.

### Manajemen Organisasi

- Pengelolaan departemen.
- Pengelolaan jabatan.
- Pagination daftar jabatan.
- Validasi hubungan antara departemen, jabatan, dan karyawan,
  termasuk *foreign key* komposit agar jabatan tidak bisa menempel
  ke departemen yang salah.

### Manajemen Pengguna (khusus admin)

- Halaman administrasi pengguna: menambah, mengubah, dan menghapus
  akun dengan role **"admin"** atau **"hr"**.
- Perlindungan agar admin terakhir tidak terhapus dan admin yang
  sedang login tidak menurunkan role-nya sendiri.

### Autentikasi dan Keamanan

- Login dan logout.
- Password disimpan menggunakan `password_hash` PHP.
- Pembatasan akses halaman untuk pengguna yang belum login.
- Pengecekan role pengguna ("admin" dan "hr"). Catatan jujur:
  selain manajemen pengguna yang khusus admin, role "hr" saat ini
  dapat melakukan operasi karyawan dan master data yang sama
  seperti admin, termasuk hapus massal dan ekspor CSV.
- Perlindungan *CSRF* pada formulir.
- PDO dengan *prepared statement* untuk akses database.
- Validasi input dan *escaping* output HTML.

## Teknologi

- **PHP Native** (pola controller/model sederhana, routing manual
  di `public/index.php`)
- **MariaDB**
- **PDO**
- **HTML5**
- **CSS3**
- **JavaScript**
- **Bootstrap 5**
- **Bootstrap Icons**

## Struktur Proyek

```
.
├── app/
│   ├── config/
│   ├── controllers/
│   ├── helpers/
│   ├── models/
│   └── views/
├── database/
│   └── schema.sql
├── docs/
│   └── screenshots/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── index.php
├── routes/
│   └── web.php        (tidak dipakai; routing di public/index.php)
├── scripts/
│   ├── create-admin.php
│   ├── generate_employees.php
│   └── seed-demo.php
├── .env.example
└── README.md
```

File `.env` dibuat sendiri dari `.env.example` dan tidak masuk
repositori.

## Persyaratan

- **PHP 8.1** atau lebih baru (kode memakai `never`, `match`, dan
  *promoted properties*; teruji berjalan di PHP 8.4).
- **MariaDB** (atau MySQL yang kompatibel).
- Ekstensi **PHP PDO** dan driver **PDO MySQL**.
- Browser modern.
- Koneksi internet untuk memuat aset **Bootstrap** dari CDN.

## Instalasi

1. Clone repositori

```
git clone https://github.com/meigiyanto/php-native-employee-management.git
cd php-native-employee-management
```

2. Siapkan database

Impor file **"database/schema.sql"** melalui **phpMyAdmin** atau
klien **MariaDB**:

```
mysql -u root -p < database/schema.sql
```

File tersebut membuat database **"employee_management"** beserta
tabel departemen, jabatan, karyawan, dan pengguna, lalu men-seed
4 departemen dan 5 jabatan contoh. Skema tidak membuat akun
pengguna dan tidak men-seed karyawan.

3. Konfigurasi koneksi database

Salin `.env.example` menjadi `.env` di direktori utama proyek,
lalu sesuaikan nilainya:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=employee_management
DB_USERNAME=root
DB_PASSWORD="change-me"
```

Jangan mengunggah file **".env"** yang berisi kredensial asli ke
repositori publik.

4. Buat akun admin pertama

Skema database tidak membuat akun pengguna. Buat admin pertama
dengan kata sandi pilihan Anda sendiri:

```
ADMIN_NAME="Nama Admin" ADMIN_EMAIL="admin@contoh.id" \
ADMIN_PASSWORD="kata-sandi-kuat-anda" php scripts/create-admin.php
```

Kredensial juga dapat diberikan sebagai argumen:
`php scripts/create-admin.php "Nama Admin" admin@contoh.id "kata-sandi"`.
Skrip menolak berjalan tanpa kredensial dan tidak menyimpan kata
sandi contoh apa pun.

5. Jalankan aplikasi

```
php -S 127.0.0.1:8000 -t public
```

Buka `http://127.0.0.1:8000` di browser dan masuk dengan akun
admin yang baru dibuat. Akun lain dengan role **"admin"** atau
**"hr"** dapat dikelola sesudahnya lewat halaman administrasi
pengguna.

## Data Demo (lokal saja)

Untuk mencoba aplikasi dengan data contoh, jalankan seed demo
eksplisit berikut sesudah langkah 2–3 di atas:

```
php scripts/seed-demo.php
```

Skrip ini idempoten (baris yang sudah ada dilewati) dan membuat
12 karyawan contoh beserta dua akun demo. Departemen/jabatan demo
yang belum ada di database dibuat otomatis; master data yang sudah
ada tidak diubah:

| Email | Kata sandi | Role |
|---|---|---|
| `admin@demo.test` | `password` | admin |
| `hr@demo.test` | `password` | hr |

> **Peringatan:** kredensial demo ini diketahui publik. Hanya
> untuk penggunaan lokal; **jangan** jalankan seed demo di server
> produksi, dan hapus akun demo bila terlanjur dibuat di sana.

## Struktur Data

|Tabel      | Fungsi|
|-----------|----------------------------------------|
|users      | Menyimpan akun pengguna dan role       |
|employees  | Menyimpan data karyawan                |
|departments| Menyimpan departemen                   |
|positions  | Menyimpan jabatan dan relasi departemen|

Kode karyawan menggunakan format seperti **"EMP-0001"**. Status pekerjaan yang tersedia meliputi **"active"**, **"inactive"**, **"on_leave"**, dan **"resigned"**.

## Batasan Saat Ini

- Belum ada pengujian otomatis (PHPUnit/CI); verifikasi dilakukan
  manual dari instalasi nol.
- Hak akses role masih tipis: selain manajemen pengguna khusus
  admin, "hr" setara admin untuk operasi karyawan dan master data.
- Belum ada audit log, grafik/laporan statistik, dan profil
  karyawan yang lebih lengkap.

## Pengembangan Selanjutnya

- Pengaturan hak akses berdasarkan role yang lebih berjenjang.
- Pengujian otomatis dan CI.
- Audit log aktivitas pengguna.
- Profil karyawan yang lebih lengkap.
- Grafik dan laporan statistik.

## Lisensi

Tentukan lisensi proyek sebelum mendistribusikan atau mengizinkan penggunaan ulang kode secara publik.
