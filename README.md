# Sistem Kasir Minimarket (Minimarket Slavia POS)

Aplikasi web Point of Sale (POS) sederhana berbasis **PHP Native** dan **MySQL (PDO)** untuk melihat daftar stok barang, menambah barang baru, memproses transaksi penjualan dengan keranjang belanja dinamis, menghitung kembalian, serta mencetak struk pembelian[cite: 1, 2, 3, 4].

## Fitur Utama

- **Daftar Barang (`index.php`):** Menampilkan seluruh data barang (`kode_barang`, `nama_barang`, `harga`, dan `stok`) diurutkan dari barang terbaru.
- **Tambah Barang (`tambah_barang.php`):** Form input barang baru dengan validasi input (`harga` dan `stok` tidak boleh negatif) serta penanganan error jika kode barang duplikat[cite: 3].
- **Transaksi Kasir (`transaksi.php`):**
  - Memilih barang dengan stok tersedia (`stok > 0`) dan mengatur jumlah (`+` / `-`) secara interaktif menggunakan JavaScript dengan batas maksimal sesuai stok[cite: 4].
  - Menghitung total belanja dan uang kembalian secara otomatis[cite: 4].
  - Menyimpan transaksi ke tabel `penjualan` dan `detail_penjualan` serta mengurangi stok pada tabel `barang` menggunakan transaksi PDO (`beginTransaction`, `commit`, `rollBack`) dan `SELECT ... FOR UPDATE`[cite: 4].
  - Menampilkan struk pembelian setelah transaksi berhasil lengkap dengan fitur cetak struk (`window.print()`)[cite: 4].

## Struktur File

- `koneksi.php` — Konfigurasi koneksi database MySQL menggunakan PDO (`db_minimarket`, charset `utf8mb4`).
- `index.php` — Halaman utama daftar barang serta navigasi ke tambah barang dan transaksi kasir[cite: 1].
- `tambah_barang.php` — Halaman form dan proses penyimpanan data barang baru[cite: 3].
- `transaksi.php` — Halaman transaksi kasir, pemrosesan database, dan struk pembelian[cite: 4].

## Database (`db_minimarket`)

Buat database `db_minimarket` di MySQL/MariaDB lalu jalankan query berikut:

```sql
CREATE DATABASE IF NOT EXISTS `db_minimarket` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_minimarket`;

CREATE TABLE IF NOT EXISTS `barang` (
  `id_barang` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_barang` VARCHAR(50) NOT NULL UNIQUE,
  `nama_barang` VARCHAR(150) NOT NULL,
  `harga` INT NOT NULL DEFAULT 0,
  `stok` INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS `penjualan` (
  `id_penjualan` INT AUTO_INCREMENT PRIMARY KEY,
  `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` INT NOT NULL DEFAULT 0,
  `bayar` INT NOT NULL DEFAULT 0,
  `kembalian` INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS `detail_penjualan` (
  `id_detail` INT AUTO_INCREMENT PRIMARY KEY,
  `id_penjualan` INT NOT NULL,
  `id_barang` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `harga` INT NOT NULL,
  `subtotal` INT NOT NULL,
  FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE CASCADE,
  FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
);