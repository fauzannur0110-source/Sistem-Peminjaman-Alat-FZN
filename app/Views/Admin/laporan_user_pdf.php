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
        .badge-danger { background: #dc3545; color: #fff; }
        .badge-info { background: #17a2b8; color: #fff; }
        .badge-warning { background: #ffc107; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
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
        <h3>Laporan Data User</h3>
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
                <td><strong>Filter Role</strong></td>
                <td>: <?= $nama_role ?></td>
            </tr>
            <tr>
                <td><strong>Filter Status</strong></td>
                <td>: <?= $status_text ?></td>
            </tr>
        </table>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['total_user'] ?></h3>
            <p>Total User</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['user_aktif'] ?></h3>
            <p>User Aktif</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['user_nonaktif'] ?></h3>
            <p>User Nonaktif</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?></h3>
            <p>Total Peminjaman</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_peminjaman_aktif'] ?></h3>
            <p>Peminjaman Aktif</p>
        </div>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['admin_count'] ?></h3>
            <p>Admin</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['petugas_count'] ?></h3>
            <p>Petugas</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['peminjam_count'] ?></h3>
            <p>Peminjam</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Kelas</th>
                <th>No. Telepon</th>
                <th>Total Pinjam</th>
                <th>Pinjam Aktif</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="10" class="text-center">Tidak ada data user</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['username'] ?? '-' ?></td>
                    <td><?= $row['email'] ?? '-' ?></td>
                    <td><?= $row['nama_role'] ?? '-' ?></td>
                    <td><?= $row['kelas'] ?? '-' ?></td>
                    <td><?= $row['no_telepon'] ?? '-' ?></td>
                    <td class="text-center"><?= $row['total_peminjaman'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['peminjaman_aktif'] ?? 0 ?></td>
                    <td>
                        <?php
                        $badgeClass = $row['status'] == 'aktif' ? 'badge-success' : 'badge-danger';
                        $statusText = $row['status'] == 'aktif' ? 'Aktif' : 'Nonaktif';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Keseluruhan User:</strong></td>
                <td class="text-right"><strong><?= $stats['total_user'] ?> orang</strong></td>
            </tr>
            <tr>
                <td><strong>Total Keseluruhan Peminjaman:</strong></td>
                <td class="text-right"><strong><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?> kali</strong></td>
            </tr>
            <tr>
                <td><strong>Peminjaman Aktif:</strong></td>
                <td class="text-right"><strong><?= $stats['total_peminjaman_aktif'] ?> peminjaman</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari sistem pada <?= date('d/m/Y H:i:s') ?></p>
        <p>&copy; <?= date('Y') ?> Sistem Peminjaman Alat - Semua Hak Dilindungi</p>
    </div>
</body>
</html>