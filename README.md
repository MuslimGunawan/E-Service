# 🛠️ E-Service - Sistem Pelacakan Status Servis Elektronik

E-Service adalah sebuah aplikasi berbasis web (**PHP Native**) yang dirancang untuk memudahkan toko servis atau teknisi dalam mengelola data pelanggan serta memudahkan pelanggan dalam melacak status perbaikan perangkat mereka secara real-time.

Aplikasi ini dibekali dengan antarmuka modern berefek **glassmorphic**, responsif (mobile-friendly), dan terintegrasi langsung dengan WhatsApp Admin untuk memudahkan komunikasi interaktif.

---

## 🚀 Fitur Utama

### 🧑‍💻 Halaman Pelanggan (Client-Side)
* **Cek Status Servis:** Pelanggan dapat melacak perangkat mereka menggunakan **Kode Servis** dan **Nomor HP**.
* **Detail Informasi Real-time:** Menampilkan detail perangkat, keluhan, tanggal masuk, estimasi biaya, dan status pengerjaan (`Pending`, `Pengecekan`, `Proses`, `Selesai`, `Batal`).
* **Integrasi WhatsApp:** Tombol langsung untuk menghubungi admin via WhatsApp dengan format pesan otomatis sesuai kode servis perangkat.

### 🔑 Halaman Administrator (Admin-Side)
* **Login Keamanan Tinggi:** Autentikasi aman menggunakan session PHP dan password terenkripsi (`password_hash`).
* **Dashboard Manajemen:** Ringkasan dashboard interaktif dan tabel data seluruh servis masuk.
* **Tambah Data Servis:** Input perangkat baru dengan auto-generate kode servis unik.
* **Update Status & Biaya:** Edit detail perbaikan, status, dan biaya servis.
* **Cetak Resi/Laporan:** Cetak bukti tanda terima servis atau laporan dengan layout cetak cetak yang bersih dan rapi.
* **Hapus Data:** Menghapus entri tiket servis dari sistem database.

---

## 🛠️ Teknologi & Library
* **Backend:** PHP Native (PHP 7.4 / PHP 8.x)
* **Database:** MySQL / MariaDB
* **Frontend Framework:** Bootstrap 5 (Responsive UI)
* **Styling:** CSS Custom (Glassmorphism, Card Hover Effects, Modern Typography)
* **Icons:** FontAwesome v5/v6
* **Web Server Lokal:** Laragon / XAMPP / WampServer

---

## 📋 Prasyarat Sistem
Sebelum menjalankan aplikasi ini, pastikan komputer Anda telah terinstal:
1. **Web Server Lokal:** [Laragon](https://laragon.org/) (Sangat direkomendasikan) atau [XAMPP](https://www.apachefriends.org/).
2. **PHP:** Versi 7.4 atau PHP 8.x (Direkomendasikan PHP 8.1 ke atas).
3. **Database Server:** MySQL/MariaDB (Bawaan Laragon/XAMPP).
4. **Web Browser:** Google Chrome, Firefox, Microsoft Edge, dll.

---

## 🔧 Langkah-Langkah Menjalankan di Komputer Lokal

### Langkah 1: Tempatkan Project ke Web Server
* **Jika Menggunakan Laragon:**
  Pindahkan folder project `E-Service` ke direktori root Laragon:
  ```bash
  C:\laragon\www\E-Service
  ```
* **Jika Menggunakan XAMPP:**
  Pindahkan folder project `E-Service` ke direktori root htdocs XAMPP:
  ```bash
  C:\xampp\htdocs\E-Service
  ```

---

### Langkah 2: Impor Database ke MySQL
1. Buka web server Anda (Laragon/XAMPP) dan pastikan **Apache** & **MySQL** dalam keadaan **Running** (Aktif).
2. Buka browser Anda dan akses **phpMyAdmin** melalui URL:
   ```url
   http://localhost/phpmyadmin
   ```
3. Buat database baru bernama `db_eservice`.
4. Klik tab **Import** (Impor).
5. Klik **Choose File** dan pilih file database **`db_eservice.sql`** yang ada di folder root project ini.
6. Klik tombol **Go** / **Import** di bagian bawah halaman untuk menjalankan impor data.
7. Database beserta tabel `users` dan `services` telah siap digunakan lengkap dengan data demo bawaan.

---

### Langkah 3: Konfigurasi Koneksi Database
Buka file `config/database.php` menggunakan editor teks pilihan Anda (VS Code, Notepad, dll.) lalu sesuaikan parameter konfigurasi database Anda jika berbeda dengan setelan bawaan:

```php
<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Kosongkan jika menggunakan setelan default Laragon/XAMPP
$db   = 'db_eservice';

$base_url = "http://localhost/E-Service"; // Sesuaikan dengan folder server Anda

// Nomor WhatsApp Admin (Format 628xxx untuk tautan WA langsung)
define('ADMIN_WA', '6281361484242'); 
// Nomor WhatsApp Admin untuk Tampilan (Format 08xxx)
define('ADMIN_WA_DISPLAY', '081361484242'); 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>
```

---

### Langkah 4: Jalankan Aplikasi
1. Buka browser web kesayangan Anda.
2. Akses halaman utama (Pelanggan) dengan mengetikkan tautan:
   ```url
   http://localhost/E-Service
   ```
3. Akses halaman login admin dengan tautan:
   ```url
   http://localhost/E-Service/login.php
   ```

---

## 🔑 Informasi Akun Default Admin
Gunakan kredensial default berikut untuk masuk ke panel Administrator:

> [!IMPORTANT]
> * **Username:** `admin`
> * **Password:** `admin123`

*(Catatan: Anda dapat memperbarui password atau menambahkan admin baru langsung di tabel `users` database melalui phpMyAdmin).*

---

## 📂 Struktur Direktori Project
```bash
E-Service/
│
├── admin/                  # Modul & Halaman Administrator
│   ├── cetak.php           # Fitur cetak tanda terima / nota servis
│   ├── dashboard.php       # Dashboard utama (kelola semua tiket servis)
│   ├── edit.php            # Form ubah detail dan status servis
│   ├── hapus.php           # Proses hapus tiket servis
│   ├── proses_edit.php     # Logic pemrosesan update data servis
│   ├── proses_tambah.php   # Logic pembuatan tiket servis baru
│   └── tambah.php          # Form pembuatan tiket servis baru
│
├── assets/                 # File aset statis (CSS custom, JS, Gambar)
│
├── config/                 # Konfigurasi Aplikasi
│   └── database.php        # Setelan koneksi DB & Konstanta WhatsApp
│
├── includes/               # Komponen Layout Reuseable
│   ├── header.php          # Kerangka header HTML, Navigasi & Load Bootstrap
│   └── footer.php          # Kerangka footer HTML & Load JS Script
│
├── db_eservice.sql         # SQL dump database untuk diimpor
├── index.php               # Halaman utama pelacakan status (Pelanggan)
├── login.php               # Halaman login administrator
├── logout.php              # Menghapus sesi login administrator
├── proses_login.php        # Logic validasi kredensial login
└── tentang.php             # Halaman "Tentang Kami" informasi toko servis
```

---

## 📸 Tangkapan Layar (Screenshots)
Beberapa cuplikan antarmuka aplikasi yang dapat Anda temukan di folder utama project:
1. **Halaman Pencarian Utama:** `Screenshot_8-1-2026_62635_localhost.jpeg`
2. **Form Login Admin:** `Screenshot_8-1-2026_62828_localhost.jpeg`
3. **Panel Dashboard Admin:** `Screenshot_8-1-2026_6290_localhost.jpeg`
4. **Layout Cetak Nota Servis:** `Screenshot_8-1-2026_63010_localhost.jpeg`
