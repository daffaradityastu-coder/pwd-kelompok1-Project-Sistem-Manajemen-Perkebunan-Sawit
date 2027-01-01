# Sistem Informasi Manajemen Perkebunan Sawit

Aplikasi web berbasis PHP Native dan MySQL untuk mengelola data master komoditas/hasil panen kelapa sawit (TBS, Brondolan, CPO, Palm Kernel) serta pencatatan transaksi penjualan dan distribusi ke pabrik kelapa sawit (PKS).

## Anggota Kelompok
1. **[Nama Ketua]** - NIM: `[NIM Ketua]` *(Ketua Kelompok)*
2. **[Nama Anggota 2]** - NIM: `[NIM Anggota 2]`
3. **[Nama Anggota 3]** - NIM: `[NIM Anggota 3]`

## Pembagian Tugas
- **Mahasiswa 1 (Ketua):** Inisialisasi repository GitHub, perancangan database (`database.sql`), `koneksi.php`, modul autentikasi (`auth.php`, `login.php`, `proses_login.php`, `logout.php`), dan halaman `index.php` (Dashboard).
- **Mahasiswa 2:** Modul CRUD Data Master Komoditas Sawit (`komoditas.php`, `tambah_komoditas.php`, `edit_komoditas.php`, `hapus_komoditas.php`) serta fitur pencarian data.
- **Mahasiswa 3:** Modul Transaksi Multi-Item & Laporan (`transaksi_tambah.php`, `transaksi_proses.php`, `transaksi_riwayat.php`, `transaksi_detail.php`), styling `css/style.css`, serta interaktivitas & validasi `js/script.js`.

## Daftar Fitur
1. **Autentikasi Login & Logout** berbasis `$_SESSION` dan `password_verify()` (proteksi seluruh halaman internal).
2. **Dashboard Ringkasan** total jenis komoditas, akumulasi stok, total transaksi, dan nilai distribusi.
3. **CRUD Data Master Komoditas Sawit** (Tambah, Tampil, Ubah, Hapus dengan konfirmasi JavaScript, serta pencarian data).
4. **Input Transaksi Multi-Item** dengan perhitungan subtotal per baris dan total transaksi otomatis melalui JavaScript, validasi stok, serta pengurangan stok otomatis saat transaksi disimpan.
5. **Riwayat & Detail Transaksi** menggunakan SQL `JOIN`, dilengkapi filter rentang tanggal dan fitur cetak nota/struk.

## Cara Instalasi
1. Clone repository ini ke dalam folder `C:\laragon\www\` atau `C:\xampp\htdocs\`.
2. Jalankan layanan **Apache** dan **MySQL** melalui Laragon atau XAMPP.
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database/database.sql`.
4. Sesuaikan konfigurasi koneksi pada file `koneksi.php` bila diperlukan (`host: localhost`, `user: root`, `password: ""`, `database: db_sawit`).
5. Akses aplikasi melalui browser di `http://localhost/pwd-kelompok1-sawit/login.php`.
6. Masuk menggunakan akun demo:
   - **Username:** `admin`
   - **Password:** `password`
