<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #1e2a3e;
            background: white;
            margin: 0;
            padding: 0.6in 0.5in;
        }

        .report-container {
            max-width: 100%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
            border-bottom: 3px solid #1e466e;
            padding-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 22pt;
            font-weight: 700;
            color: #0b2b44;
        }
        .header h3 {
            margin: 6px 0 4px 0;
            font-size: 14pt;
            font-weight: 500;
            color: #2c5a7a;
        }

        .info-panel {
            background: #f8fafc;
            border-left: 5px solid #2c7da0;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .info-item {
            flex: 1;
            min-width: 180px;
        }
        .info-label {
            font-weight: 600;
            font-size: 10pt;
            color: #2c5f8a;
            display: block;
            margin-bottom: 4px;
        }
        .info-value {
            font-weight: 500;
            font-size: 11.5pt;
            color: #0f2b3f;
            background: white;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat-card {
            flex: 1;
            min-width: 100px;
            background: #ffffff;
            border-radius: 16px;
            padding: 14px 8px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2edf2;
        }
        .stat-number {
            font-size: 26pt;
            font-weight: 800;
            color: #1e466e;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 9pt;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #5b7a9a;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 12px 0;
            font-size: 10pt;
            border-radius: 14px;
            overflow: hidden;
        }
        .data-table thead tr {
            background: #1e466e;
            color: white;
        }
        .data-table th {
            padding: 12px 10px;
            font-weight: 600;
            font-size: 10pt;
            text-align: left;
        }
        .data-table td {
            padding: 10px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9pt;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
        }
        .badge-warning { background: #fff3e0; color: #b45f06; }
        .badge-info { background: #e3f0fc; color: #0c6b9e; }
        .badge-primary { background: #e1ecf9; color: #1a5d9c; }
        .badge-danger { background: #fee9e6; color: #b33c1f; }
        .badge-success { background: #e0f2e9; color: #1f6e43; }
        
        .text-center { text-align: center; }
        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #6c86a3;
            border-top: 1px solid #cbdde9;
            padding-top: 16px;
        }
    </style>
</head>
<body>
<div class="report-container">
    <div class="header">
        <h1>SISTEM PEMINJAMAN ALAT</h1>
        <h3>LAPORAN PEMINJAMAN PERIODE</h3>
        <!-- PERBAIKAN: Gunakan variabel start_date dan end_date -->
        <p><?= strtoupper(date('F', strtotime($start_date))) ?> <?= date('Y', strtotime($start_date)) ?> 
           s/d <?= strtoupper(date('F', strtotime($end_date))) ?> <?= date('Y', strtotime($end_date)) ?></p>
        <p style="font-size: 10pt; margin-top: 5px;">Periode: <?= $start_date ?> - <?= $end_date ?></p>
    </div>
    
    <div class="info-panel">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">📅 TANGGAL CETAK</span>
                <span class="info-value"><?= date('d/m/Y H:i') ?> WIB</span>
            </div>
            <div class="info-item">
                <span class="info-label">👤 USER / PETUGAS</span>
                <span class="info-value"><?= htmlspecialchars($user['name']) ?> (<?= strtoupper($user['role']) ?>)</span>
            </div>
            <div class="info-item">
                <span class="info-label">🎯 FILTER STATUS</span>
                <span class="info-value"><?= $status_filter ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">📋 TOTAL DATA</span>
                <span class="info-value"><?= count($laporan) ?> peminjaman</span>
            </div>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_peminjaman']) ?></div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_dipinjam']) ?></div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_selesai']) ?></div>
            <div class="stat-label">Selesai</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_menunggu']) ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="11%">ID Peminjaman</th>
                <th width="18%">Peminjam</th>
                <th width="12%">Kelas</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="15%">Tgl Kembali</th>
                <th width="10%">Jumlah Alat</th>
                <th width="14%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="8" class="text-center">Tidak ada data peminjaman</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong>#<?= htmlspecialchars($row->id_peminjaman) ?></strong></td>
                    <td><?= htmlspecialchars($row->nama_peminjam) ?></td>
                    <td><?= htmlspecialchars($row->kelas ?? '—') ?></td>
                    <td><?= $row->tanggal_pinjam_formatted ?></td>
                    <td><?= $row->tanggal_kembali_formatted ?></td>
                    <td class="text-center"><?= (int)($row->total_alat ?? 0) ?> unit</td>
                    <td>
                        <?php
                            $badgeClass = '';
                            if ($row->status == 'menunggu') $badgeClass = 'badge-warning';
                            elseif ($row->status == 'disetujui') $badgeClass = 'badge-info';
                            elseif ($row->status == 'dipinjam') $badgeClass = 'badge-primary';
                            elseif ($row->status == 'ditolak') $badgeClass = 'badge-danger';
                            elseif ($row->status == 'selesai') $badgeClass = 'badge-success';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row->status_text ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen resmi dicetak dari Sistem Peminjaman Alat • <?= date('d/m/Y H:i:s') ?></p>
        <p>© <?= date('Y') ?> Sistem Informasi Peminjaman - Data akurat dan terverifikasi</p>
    </div>
</div>
</body>
</html>