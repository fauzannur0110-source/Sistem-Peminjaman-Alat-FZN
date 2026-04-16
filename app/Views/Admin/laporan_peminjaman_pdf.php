<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        /* GLOBAL & RESET – optimal untuk cetak PDF */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #1e2a3e;
            background: white;
            margin: 0;
            padding: 0.6in 0.5in;
        }

        /* Container utama untuk menjaga konsistensi margin */
        .report-container {
            max-width: 100%;
            margin: 0 auto;
        }

        /* HEADER area – lebih rapi dan proporsional */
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
            letter-spacing: 0.5px;
            color: #0b2b44;
        }
        .header h3 {
            margin: 6px 0 4px 0;
            font-size: 14pt;
            font-weight: 500;
            color: #2c5a7a;
        }
        .header p {
            font-size: 10pt;
            color: #4a627a;
            margin-top: 4px;
        }

        /* INFO PANEL – lebih terstruktur seperti kartu data */
        .info-panel {
            background: #f8fafc;
            border-left: 5px solid #2c7da0;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            row-gap: 12px;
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
            letter-spacing: 0.3px;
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
        .info-value.badge-status {
            background: #eef2f6;
        }

        /* STATISTIK BOX – lebih modern, rapi dan responsif */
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
            transition: all 0.1s ease;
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

        /* TABEL – primary area, lebih bersih dan mudah dibaca */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 12px 0;
            font-size: 10pt;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .data-table thead tr {
            background: #1e466e;
            color: white;
            break-inside: avoid;
        }
        .data-table th {
            padding: 12px 10px;
            font-weight: 600;
            font-size: 10pt;
            letter-spacing: 0.3px;
            text-align: left;
            border-right: 1px solid #2e5882;
        }
        .data-table th:last-child {
            border-right: none;
        }
        .data-table td {
            padding: 10px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            background-color: #ffffff;
        }
        .data-table tbody tr:hover {
            background-color: #f9fefb;
        }
        
        /* Badge status yang lebih elegan */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9pt;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
            letter-spacing: 0.2px;
        }
        .badge-warning { background: #fff3e0; color: #b45f06; border-left: 3px solid #f1c40f; }
        .badge-info { background: #e3f0fc; color: #0c6b9e; border-left: 3px solid #3498db; }
        .badge-primary { background: #e1ecf9; color: #1a5d9c; border-left: 3px solid #2c7da0; }
        .badge-danger { background: #fee9e6; color: #b33c1f; border-left: 3px solid #e67e22; }
        .badge-success { background: #e0f2e9; color: #1f6e43; border-left: 3px solid #2ecc71; }
        
        /* empty state */
        .empty-row td {
            text-align: center;
            padding: 28px;
            font-style: italic;
            color: #6c8eae;
            background: #fafcfd;
        }
        
        /* footer */
        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #6c86a3;
            border-top: 1px solid #cbdde9;
            padding-top: 16px;
            page-break-inside: avoid;
        }
        
        /* helper text */
        .text-center {
            text-align: center;
        }
        
        /* penanda untuk cetak: menjaga spasi antar halaman */
        @media print {
            body {
                margin: 0;
                padding: 0.4in;
            }
            .stat-card {
                box-shadow: none;
                border: 1px solid #ccc;
            }
            .data-table th {
                background: #1e466e !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .info-panel {
                background: #f4f9fe;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        /* membuat tabel lebih rapi di layar kecil */
        @media (max-width: 700px) {
            .stats-grid {
                gap: 8px;
            }
            .stat-card {
                padding: 10px 4px;
            }
            .stat-number {
                font-size: 20pt;
            }
        }
        
        /* utility untuk alignment */
        .text-nowrap {
            white-space: nowrap;
        }
        .subnote {
            font-size: 8.5pt;
            color: #4a6f8f;
            margin-top: 4px;
        }
    </style>
</head>
<body>
<div class="report-container">
    <!-- HEADER lebih clean & proporsional -->
    <div class="header">
    <h1>SISTEM PEMINJAMAN ALAT</h1>
    <h3>LAPORAN PEMINJAMAN</h3>
    <p><?= isset($bulan) && isset($tahun) && $tahun ? strtoupper($bulan . ' ' . $tahun) : strtoupper($periode_text ?? $bulan) ?></p>
</div>
    
    <!-- INFO PANEL – ringkas dan rapi -->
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
                <span class="info-value badge-status"><?= $status ?: 'Semua Status' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">📋 TOTAL DATA</span>
                <span class="info-value"><?= count($laporan) ?> peminjaman</span>
            </div>
        </div>
    </div>
    
    <!-- STATISTIK - Lebih mudah dipahami dan eye catching -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?></div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_dipinjam'], 0, ',', '.') ?></div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_selesai'], 0, ',', '.') ?></div>
            <div class="stat-label">Selesai</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_menunggu'], 0, ',', '.') ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_ditolak'], 0, ',', '.') ?></div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>
    
    <!-- TABEL UTAMA : desain lebih rapi, kolom proporsional -->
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
            <tr class="empty-row">
                <td colspan="8">✨ Tidak ada data peminjaman untuk periode <?= $bulan ?> <?= $tahun ?> ✨</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong>#<?= htmlspecialchars($row['id_peminjaman']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                    <td><?= htmlspecialchars($row['kelas'] ?? '—') ?></td>
                    <td class="text-nowrap"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                    <td class="text-nowrap">
                        <?= $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '<span style="color:#9aaebf;">—</span>' ?>
                    </td>
                    <td class="text-center"><?= (int)($row['total_alat'] ?? 0) ?> unit</td>
                    <td>
                        <?php
                            $statusKey = $row['status'];
                            $badgeClass = '';
                            if ($statusKey == 'menunggu') $badgeClass = 'badge-warning';
                            elseif ($statusKey == 'disetujui') $badgeClass = 'badge-info';
                            elseif ($statusKey == 'dipinjam') $badgeClass = 'badge-primary';
                            elseif ($statusKey == 'ditolak') $badgeClass = 'badge-danger';
                            elseif ($statusKey == 'selesai') $badgeClass = 'badge-success';
                            else $badgeClass = 'badge-info';
                            
                            $statusTeks = $row['status_text'] ?? ucfirst($row['status']);
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusTeks ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Catatan kecil (opsional) untuk menambah informasi kelengkapan -->
    <div class="subnote">
        * Laporan mencakup seluruh peminjaman alat pada periode <?= $bulan ?> <?= $tahun ?> berdasarkan status terfilter.
    </div>
    
    <!-- FOOTER profesional -->
    <div class="footer">
        <p>Dokumen resmi dicetak dari Sistem Peminjaman Alat • <?= date('d/m/Y H:i:s') ?></p>
        <p>© <?= date('Y') ?> Sistem Informasi Peminjaman - Data akurat dan terverifikasi</p>
    </div>
</div>
</body>
</html>