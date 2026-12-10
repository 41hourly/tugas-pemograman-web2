<?php
require "koneksi.php";

$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$riwayat = $conn->query(
    "SELECT p.*, k.nama 
     FROM penggajian p 
     JOIN karyawan k ON p.karyawan_id = k.id 
     ORDER BY p.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Penggajian Karyawan</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f3ff;
    color: #4c1d95;
    margin: 0;
}
header {
    background: #8b5cf6;
    color: white;
    padding: 22px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(139, 92, 246, 0.2);
}
header h1, header p {
    margin: 4px 0;
}
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 16px;
}
.card {
    background: #ffffff;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(221, 214, 254, 0.5);
    border-top: 5px solid #a78bfa;
}
h2 {
    color: #6d28d9;
    margin-top: 0;
    margin-bottom: 18px;
    border-bottom: 2px solid #ede9fe;
    padding-bottom: 8px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px 14px;
    border: 1px solid #ede9fe;
    text-align: left;
}
th {
    background: #8b5cf6;
    color: white;
}
td {
    color: #5b21b6;
}
.nominal-link {
    background: #faf5ff;
    color: #6d28d9;
    border: 1px dashed #a78bfa;
    border-radius: 6px;
    padding: 6px 10px;
    font-weight: bold;
    cursor: pointer;
    font-size: 13px;
}
.nominal-link:hover {
    background: #ede9fe;
    color: #4c1d95;
}
input, select {
    padding: 10px 12px;
    margin: 6px 4px;
    border: 1px solid #c4b5fd;
    border-radius: 6px;
    background-color: #faf5ff;
    color: #4c1d95;
    outline: none;
}
input:focus, select:focus {
    border-color: #7c3aed;
    background-color: #ffffff;
}
label {
    color: #6d28d9;
    font-weight: bold;
    margin-left: 6px;
}
button, .btn {
    background: #7c3aed;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}
button:hover, .btn:hover {
    background: #6d28d9;
}
.danger { 
    background: #ef4444; 
}
.danger:hover {
    background: #dc2626;
}
.success { 
    background: #10b981; 
}
.success:hover {
    background: #059669;
}
.table-wrap { overflow-x: auto; }
</style>
</head>
<body>

<header>
    <h1>Sistem Informasi Penggajian Karyawan</h1>
    <p>Aplikasi PHP dan MySQL</p>
</header>

<div class="container">

<div class="card">
<h2>Tambah Karyawan</h2>
<form action="tambah_karyawan.php" method="POST">
    <input type="text" name="nama" placeholder="Nama Karyawan" required>
    <input type="text" name="jabatan" placeholder="Jabatan" required>
    <select name="gaji_pokok" required>
        <option value="">-- Pilih Gaji Pokok --</option>
        <option value="3500000">Rp 3.500.000</option>
        <option value="4000000">Rp 4.000.000</option>
        <option value="5000000">Rp 5.000.000</option>
        <option value="7000000">Rp 7.000.000</option>
    </select>
    <select name="tunjangan" required>
        <option value="">-- Pilih Tunjangan --</option>
        <option value="0">Rp 0</option>
        <option value="300000">Rp 300.000</option>
        <option value="500000">Rp 500.000</option>
        <option value="1000000">Rp 1.000.000</option>
        <option value="1500000">Rp 1.500.000</option>
    </select>
    <button type="submit">Simpan</button>
</form>
</div>

<div class="card">
<h2>Data Karyawan</h2>
<div class="table-wrap">
<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jabatan</th>
    <th>Gaji Pokok</th>
    <th>Tunjangan</th>
    <th>Aksi</th>
</tr>
<?php $no = 1; ?>
<?php while ($row = $data->fetch_assoc()): ?>
<?php
    $gajiPokokFmt = rupiah($row['gaji_pokok']);
    $tunjanganFmt = rupiah($row['tunjangan']);
    $totalAwalFmt = rupiah((float)$row['gaji_pokok'] + (float)$row['tunjangan']);
    $namaJs = json_encode($row['nama']);
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= e($row['nama']) ?></td>
    <td><?= e($row['jabatan']) ?></td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Karyawan: " + <?= $namaJs ?> + "\nGaji Pokok: <?= $gajiPokokFmt ?>\nTunjangan: <?= $tunjanganFmt ?>\nTotal (sebelum potongan): <?= $totalAwalFmt ?>")'>
            <?= $gajiPokokFmt ?>
        </button>
    </td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Karyawan: " + <?= $namaJs ?> + "\nGaji Pokok: <?= $gajiPokokFmt ?>\nTunjangan: <?= $tunjanganFmt ?>\nTotal (sebelum potongan): <?= $totalAwalFmt ?>")'>
            <?= $tunjanganFmt ?>
        </button>
    </td>
    <td>
        <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Hapus karyawan?')">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
            <button class="danger">Hapus</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>

<div class="card">
<h2>Proses Penggajian</h2>
<form action="proses_gaji.php" method="POST">
    <label>Pilih Karyawan</label>
    <select name="karyawan_id" required>
        <?php
        $list = $conn->query("SELECT id, nama FROM karyawan ORDER BY nama");
        while ($k = $list->fetch_assoc()):
        ?>
        <option value="<?= (int)$k['id'] ?>">
            <?= e($k['nama']) ?>
        </option>
        <?php endwhile; ?>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>

    <label>Potongan (Rp)</label>
    <input type="number" name="potongan" value="0" min="0" step="0.01" required>

    <button class="success" type="submit">Hitung dan Simpan Gaji</button>
</form>
</div>

<div class="card">
<h2>Riwayat Penggajian</h2>
<div class="table-wrap">
<table>
<tr>
    <th>Tanggal</th>
    <th>Karyawan</th>
    <th>Gaji Pokok</th>
    <th>Tunjangan</th>
    <th>Potongan</th>
    <th>Gaji Bersih</th>
    <th>Slip Gaji</th>
</tr>
<?php while ($g = $riwayat->fetch_assoc()): ?>
<?php
    $gPokok = rupiah($g['gaji_pokok']);
    $gTunj = rupiah($g['tunjangan']);
    $gPot = rupiah($g['potongan']);
    $gBersih = rupiah($g['gaji_bersih']);
    $gNamaJs = json_encode($g['nama']);
    $gTglJs = json_encode($g['tanggal']);
?>
<tr>
    <td><?= e($g['tanggal']) ?></td>
    <td><?= e($g['nama']) ?></td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gPokok ?>
        </button>
    </td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gTunj ?>
        </button>
    </td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gPot ?>
        </button>
    </td>
    <td>
        <button type="button" class="nominal-link" onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <strong><?= $gBersih ?></strong>
        </button>
    </td>
    <td>
        <a href="slip_gaji.php?id=<?= (int)$g['id'] ?>" class="btn" style="padding: 6px 12px; font-size: 13px;">
            Lihat Slip
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>

</div>
</body>
</html>