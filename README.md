# Sistem Informasi Penggajian Karyawan

Aplikasi web penggajian karyawan berbasis *PHP Native* dan *MySQLi* untuk mengelola data karyawan, memproses perhitungan gaji dengan pencegahan penggajian ganda pada tanggal yang sama, melihat riwayat penggajian, serta mencetak slip gaji.

## Fitur Utama

- *Kelola Data Karyawan (index.php, tambah_karyawan.php, hapus_karyawan.php):*
  - Menambah karyawan baru beserta jabatan, pilihan gaji pokok, dan tunjangan.
  - Menampilkan daftar karyawan dan rincian gaji awal (gaji pokok + tunjangan) melalui pop-up informasi.
  - Menghapus data karyawan dengan validasi relasi (error 1451) jika karyawan sudah memiliki riwayat penggajian.
- *Proses Penggajian (proses_gaji.php):*
  - Menghitung gaji bersih menggunakan rumus Gaji Pokok + Tunjangan - Potongan.
  - Memvalidasi agar potongan tidak melebihi total gaji pokok ditambah tunjangan.
  - Mencegah penggajian ganda untuk karyawan yang sama pada tanggal yang sama.
- *Riwayat & Cetak Slip Gaji (index.php, slip_gaji.php):*
  - Menampilkan daftar riwayat penggajian beserta detail nominal komponen gaji.
  - Menampilkan halaman slip gaji (#SLIP-...) lengkap dengan rincian komponen dan tombol cetak (window.print()).

## Struktur File

- koneksi.php — Konfigurasi koneksi database MySQL (db_penggajian) menggunakan mysqli (utf8mb4) serta fungsi bantu rupiah() dan e().
- index.php — Halaman utama untuk tambah karyawan, daftar karyawan, form proses penggajian, dan tabel riwayat penggajian.
- tambah_karyawan.php — Memproses penyimpanan data karyawan baru ke tabel karyawan.
- hapus_karyawan.php — Memproses penghapusan data karyawan dari tabel karyawan.
- proses_gaji.php — Memvalidasi input, menghitung gaji bersih, dan menyimpan transaksi ke tabel penggajian.
- slip_gaji.php — Menampilkan slip gaji individu berdasarkan id penggajian dan mendukung cetak halaman.

## Database (db_penggajian)

Buat database db_penggajian di MySQL/MariaDB lalu jalankan query berikut:

```sql
CREATE DATABASE IF NOT EXISTS db_penggajian DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penggajian;

CREATE TABLE IF NOT EXISTS karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  gaji_pokok DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  tunjangan DECIMAL(12, 2) NOT NULL DEFAULT 0.00
);

CREATE TABLE IF NOT EXISTS penggajian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NOT NULL,
  tanggal DATE NOT NULL,
  gaji_pokok DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  tunjangan DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  potongan DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  gaji_bersih DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  CONSTRAINT fk_penggajian_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan (id) ON DELETE RESTRICT ON UPDATE CASCADE,
  UNIQUE KEY uniq_karyawan_tanggal (karyawan_id, tanggal)
);