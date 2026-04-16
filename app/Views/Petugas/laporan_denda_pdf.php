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
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #4f46e5;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 11px;
        }
        .info-box {
            margin-bottom: 20px;
            padding: 10px;
            background: #f3f4f6;
            border-radius: 5px;
        }
        .info-box table {
            width: 100%;
        }
        .info-box td {
            padding: 3px;
        }
        .stats-box {
            margin-bottom: 20px;
            padding: 10px;
            background: #eef2ff;
            border-radius: 5px;
        }
        .stats-box h4 {
            margin: 0 0 10px 0;
            color: #4f46e5;
            font-size: 14px;
        }
        .stats-grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4f46e5;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-success { color: #10b981; }
        .text-warning { color: #f59e0b; }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-lunas { background: #d1fae5; color: #10b981; }
        .badge-sebagian { background: #fef3c7; color: #f59e0b; }
        .badge-belum_dibayar { background: #fee2e2; color: #ef4444; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= $title ?></h1>
        <p>Periode: <?= $start_date ?> - <?= $end_date ?></p>
        <p>Status: <?= $status ?></p>
        <p>Tanggal Cetak: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <div class="stats-box">
        <h4>Statistik Pembayaran Denda</h4>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">Rp <?= number_format($stats['total_dibayar'], 0, ',', '.') ?></div>
                <div class="stat-label">Total Dibayar</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">Rp <?= number_format($stats['total_sisa'], 0, ',', '.') ?></div>
                <div class="stat-label">Sisa Denda</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?= $stats['total_lunas'] ?></div>
                <div class="stat-label">Transaksi Lunas</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?= $stats['total_transaksi'] ?></div>
                <div class="stat-label">Total Transaksi</div>
            </div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Peminjam</th>
                <th>Kelas</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Jumlah Dibayar</th>
                <th>Sisa Denda</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach ($laporan as $item): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $item->id_pembayaran ?></td>
                        <td><?= $item->nama_peminjam ?? '-' ?></td>
                        <td><?= $item->kelas ?? '-' ?></td>
                        <td><?= $item->tanggal_pinjam_formatted ?? '-' ?></td>
                        <td><?= $item->tanggal_kembali_formatted ?? '-' ?></td>
                        <td class="text-success">Rp <?= number_format($item->jumlah_dibayar, 0, ',', '.') ?></td>
                        <td class="text-warning">Rp <?= number_format($item->sisa_denda, 0, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $item->status ?>"><?= $item->status_text ?></span>
                        </td>
                        <td><?= $item->metode_pembayaran_text ?></td>
                        <td><?= $item->created_at_formatted ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Dicetak oleh: <?= $user['name'] ?> (<?= $user['role'] ?>)</p>
    </div>
</body>
</html>