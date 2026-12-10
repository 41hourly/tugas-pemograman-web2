<?php
require "koneksi.php";[cite: 1]

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID slip gaji tidak valid.");
}

$stmt = $conn->prepare(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$slip = $stmt->get_result()->fetch_assoc();

if (!$slip) {
    exit("Data slip gaji tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Slip Gaji - <?= e($slip['nama']) ?></title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f3ff;
    color: #4c1d95;
    margin: 0;
    padding: 24px;
}
.slip-box {
    max-width: 680px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 4px 14px rgba(139, 92, 246, 0.15);
    border-top: 6px solid #8b5cf6;
}
.slip-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #ede9fe;
    padding-bottom: 16px;
    margin-bottom: 20px;
}
.slip-header h1 {
    margin: 0;
    font-size: 22px;
    color: #6d28d9;
}
.slip-header p {
    margin: 4px 0 0;
    font-size: 13px;
    color: #7c3aed;
}
.meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 20px;
    background: #faf5ff;
    padding: 16px;
    border-radius: 8px;
    border: 1px solid #ede9fe;
    margin-bottom: 22px;
    font-size: 14px;
}
.meta-item strong {
    color: #5b21b6;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}
th, td {
    padding: 12px 14px;
    border-bottom: 1px solid #ede9fe;
    text-align: left;
}
th {
    background: #8b5cf6;
    color: #ffffff;
}
td.nominal {
    text-align: right;
    font-variant-numeric: tabular-nums;
}
tr.total-row td {
    background: #f5f3ff;
    font-weight: bold;
    font-size: 16px;
    color: #4c1d95;
    border-top: 2px solid #c4b5fd;
    border-bottom: 2px solid #c4b5fd;
}
.rumus-note {
    font-size: 12px;
    color: #6d28d9;
    margin-bottom: 22px;
}
.actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}
.btn {
    background: #7c3aed;
    color: #ffffff;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}
.btn:hover {
    background: #6d28d9;
}
.btn-secondary {
    background: #ede9fe;
    color: #5b21b6;
}
.btn-secondary:hover {
    background: #ddd6fe;
}
@media print {
    body {
        background: #ffffff;
        padding: 0;
    }
    .slip-box {
        box-shadow: none;
        border: 1px solid #ddd;
        max-width: 100%;
    }
    .actions {
        display: none;
    }
}
</style>
</head>
<body>

<div class="slip-box">
    <div class="slip-header">
        <div>
            <h1>SLIP GAJI KARYAWAN</h1>
            <p>Sistem Informasi Penggajian Karyawan[cite: 1]</p>
        </div>
        <div style="text-align: right; font-size: 13px;">
            <strong>No. Slip:</strong> #SLIP-<?= str_pad((string)$slip['id'], 4, '0', STR_PAD_LEFT) ?><br>
            <strong>Tanggal:</strong> <?= e($slip['tanggal']) ?>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-item"><strong>Nama Karyawan:</strong> <?= e($slip['nama']) ?></div>
        <div class="meta-item"><strong>Jabatan:</strong> <?= e($slip['jabatan']) ?></div>
        <div class="meta-item"><strong>ID Karyawan:</strong> #<?= (int)$slip['karyawan_id'] ?></div>
        <div class="meta-item"><strong>Tanggal Bayar:</strong> <?= e($slip['tanggal']) ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Keterangan Komponen</th>
                <th style="text-align: right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="nominal"><?= rupiah($slip['gaji_pokok']) ?></td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td class="nominal"><?= rupiah($slip['tunjangan']) ?></td>
            </tr>
            <tr>
                <td>Potongan</td>
                <td class="nominal">- <?= rupiah($slip['potongan']) ?></td>
            </tr>
            <tr class="total-row">
                <td>Gaji Bersih (Take Home Pay)</td>
                <td class="nominal"><?= rupiah($slip['gaji_bersih']) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="rumus-note">
        * Perhitungan menggunakan rumus: Gaji Bersih = Gaji Pokok + Tunjangan - Potongan[cite: 1].
    </div>

    <div class="actions">
        <a href="index.php" class="btn btn-secondary">Kembali</a>
        <button type="button" class="btn" onclick="window.print()">Cetak Slip Gaji</button>
    </div>
</div>

</body>
</html>