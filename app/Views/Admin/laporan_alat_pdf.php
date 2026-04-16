<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 5px;
        }
        .stats {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .stat-box {
            flex: 1;
            min-width: 150px;
            padding: 10px;
            background: #f0f0f0;
            text-align: center;
            border-radius: 5px;
        }
        .stat-box h3 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        .stat-box p {
            margin: 5px 0 0;
            font-size: 11px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #4CAF50;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success { background: #28a745; color: #fff; }
        .badge-warning { background: #ffc107; color: #000; }
        .badge-danger { background: #dc3545; color: #fff; }
        .badge-dark { background: #343a40; color: #fff; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .currency {
            text-align: right;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .summary table {
            width: auto;
            margin-left: auto;
        }
        .summary td {
            padding: 5px 10px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM PEMINJAMAN ALAT</h1>
        <h3>Laporan Inventaris Alat</h3>
        <p>Status: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <div class="info">
        <table>
            <tr>
                <td width="150"><strong>Tanggal Cetak</strong></td>
                <td>: <?= date('d/m/Y H:i:s') ?></td>
            </tr>
            <tr>
                <td><strong>User</strong></td>
                <td>: <?= $user['name'] ?> (<?= $user['role'] ?>)</td>
            </tr>
            <tr>
                <td><strong>Filter Kategori</strong></td>
                <td>: <?= $nama_kategori ?></td>
            </tr>
            <tr>
                <td><strong>Filter Kondisi</strong></td>
                <td>: <?= $kondisi_text ?></td>
            </tr>
        </table>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['total_alat'] ?></h3>
            <p>Total Jenis Alat</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_stok'] ?></h3>
            <p>Total Stok</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($stats['total_nilai'], 0, ',', '.') ?></h3>
            <p>Total Nilai Inventaris (Rp)</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_baik'] ?></h3>
            <p>Kondisi Baik</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_rusak_ringan'] ?></h3>
            <p>Rusak Ringan</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_rusak_berat'] ?></h3>
            <p>Rusak Berat</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_hilang'] ?></h3>
            <p>Hilang</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Rusak Ringan</th>
                <th>Rusak Berat</th>
                <th>Hilang</th>
                <th>Total</th>
                <th>Kondisi</th>
                <th>Harga (Rp)</th>
                <th>Total Nilai (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="12" class="text-center">Tidak ada data alat</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>A<?= str_pad($row['id_alat'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td><?= $row['nama_alat'] ?></td>
                    <td><?= $row['nama_kategori'] ?? '-' ?></td>
                    <td class="text-center"><?= $row['stok'] ?></td>
                    <td class="text-center"><?= $row['stok_rusak_ringan'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['stok_rusak_berat'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['stok_hilang'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['stok_total'] ?></td>
                    <td>
                        <?php
                        $badgeClass = '';
                        switch($row['kondisi']) {
                            case 'Baik':
                                $badgeClass = 'badge-success';
                                break;
                            case 'Rusak Ringan':
                                $badgeClass = 'badge-warning';
                                break;
                            case 'Rusak Berat':
                                $badgeClass = 'badge-danger';
                                break;
                            case 'Hilang':
                                $badgeClass = 'badge-dark';
                                break;
                        }
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row['kondisi'] ?></span>
                    </td>
                    <td class="currency"><?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                    <td class="currency"><?= number_format($row['total_nilai'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Keseluruhan Nilai Inventaris:</strong></td>
                <td class="currency"><strong>Rp <?= number_format($stats['total_nilai'], 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td><strong>Total Stok Keseluruhan:</strong></td>
                <td class="text-right"><strong><?= $stats['total_stok'] ?> unit</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari sistem pada <?= date('d/m/Y H:i:s') ?></p>
        <p>&copy; <?= date('Y') ?> Sistem Peminjaman Alat - Semua Hak Dilindungi</p>
    </div>
</body>
</html>