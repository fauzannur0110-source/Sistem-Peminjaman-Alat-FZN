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
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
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

        /* HEADER */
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

        /* INFO PANEL */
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

        /* STATISTIK BOX */
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat-card {
            flex: 1;
            min-width: 120px;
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

        /* TABEL */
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

        /* BADGE KONDISI */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9pt;
            font-weight: 600;
            text-align: center;
            min-width: 90px;
            letter-spacing: 0.2px;
        }
        .badge-success { background: #d1fae5; color: #065f46; border-left: 3px solid #10b981; }
        .badge-warning { background: #fef3c7; color: #92400e; border-left: 3px solid #f59e0b; }
        .badge-danger { background: #fee2e2; color: #991b1b; border-left: 3px solid #ef4444; }
        .badge-dark { background: #e5e7eb; color: #374151; border-left: 3px solid #6b7280; }

        /* UTILITY */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .currency { text-align: right; }
        .fw-bold { font-weight: bold; }

        /* SUMMARY */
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

        /* EMPTY STATE */
        .empty-row td {
            text-align: center;
            padding: 28px;
            font-style: italic;
            color: #6c8eae;
            background: #fafcfd;
        }

        /* FOOTER */
        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #6c86a3;
            border-top: 1px solid #cbdde9;
            padding-top: 16px;
            page-break-inside: avoid;
        }

        /* PRINT STYLES */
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
    </style>
</head>
<body>
<div class="report-container">
    <!-- HEADER -->
    <div class="header">
        <h1>SISTEM PEMINJAMAN ALAT</h1>
        <h3>LAPORAN INVENTARIS ALAT</h3>
        <p>Status: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <!-- INFO PANEL -->
    <div class="info-panel">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">📅 TANGGAL CETAK</span>
                <span class="info-value"><?= date('d/m/Y H:i:s') ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">👤 USER / PETUGAS</span>
                <span class="info-value"><?= htmlspecialchars($user['name']) ?> (<?= strtoupper($user['role']) ?>)</span>
            </div>
            <div class="info-item">
                <span class="info-label">📁 FILTER KATEGORI</span>
                <span class="info-value"><?= $nama_kategori ?? 'Semua Kategori' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">🔧 FILTER KONDISI</span>
                <span class="info-value"><?= $kondisi_text ?? 'Semua Kondisi' ?></span>
            </div>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_alat'] ?? 0) ?></div>
            <div class="stat-label">Total Jenis Alat</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_stok'] ?? 0) ?></div>
            <div class="stat-label">Total Stok</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">Rp <?= number_format($stats['total_nilai'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Total Nilai Inventaris</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_baik'] ?? 0) ?></div>
            <div class="stat-label">Kondisi Baik</div>
        </div>
    </div>

    <!-- TABEL ALAT -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Kode Alat</th>
                <th width="20%">Nama Alat</th>
                <th width="15%">Kategori</th>
                <th width="8%">Stok</th>
                <th width="8%">Rusak Ringan</th>
                <th width="8%">Rusak Berat</th>
                <th width="8%">Hilang</th>
                <th width="10%">Kondisi</th>
                <th width="10%">Harga (Rp)</th>
                <th width="10%">Total Nilai (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr class="empty-row">
                <td colspan="11" class="text-center">✨ Tidak ada data alat ✨</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><span class="fw-bold">A<?= str_pad($row->id_alat, 4, '0', STR_PAD_LEFT) ?></span></td>
                    <td><strong><?= htmlspecialchars($row->nama_alat) ?></strong></td>
                    <td><?= htmlspecialchars($row->nama_kategori ?? '-') ?></td>
                    <td class="text-center"><?= number_format($row->stok ?? 0) ?></td>
                    <td class="text-center"><?= number_format($row->stok_rusak_ringan ?? 0) ?></td>
                    <td class="text-center"><?= number_format($row->stok_rusak_berat ?? 0) ?></td>
                    <td class="text-center"><?= number_format($row->stok_hilang ?? 0) ?></td>
                    <td>
                        <?php
                        $badgeClass = '';
                        $kondisiText = $row->kondisi ?? 'Tidak diketahui';
                        switch($kondisiText) {
                            case 'Baik':
                                $badgeClass = 'badge-success';
                                break;
                            case 'Rusak ringan':
                            case 'Rusak Ringan':
                                $badgeClass = 'badge-warning';
                                break;
                            case 'Rusak berat':
                            case 'Rusak Berat':
                                $badgeClass = 'badge-danger';
                                break;
                            default:
                                $badgeClass = 'badge-dark';
                        }
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $kondisiText ?></span>
                    </td>
                    <td class="currency"><?= number_format($row->harga_beli ?? 0, 0, ',', '.') ?></td>
                    <td class="currency"><?= number_format(($row->harga_beli ?? 0) * ($row->stok ?? 0), 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- RINGKASAN -->
    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Keseluruhan Nilai Inventaris:</strong></td>
                <td class="currency"><strong>Rp <?= number_format($stats['total_nilai'] ?? 0, 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td><strong>Total Stok Keseluruhan:</strong></td>
                <td class="text-right"><strong><?= number_format($stats['total_stok'] ?? 0) ?> unit</strong></td>
            </tr>
            <tr>
                <td><strong>Total Jenis Alat:</strong></td>
                <td class="text-right"><strong><?= number_format($stats['total_alat'] ?? 0) ?> jenis</strong></td>
            </tr>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari sistem pada <?= date('d/m/Y H:i:s') ?></p>
        <p>&copy; <?= date('Y') ?> Sistem Peminjaman Alat - Semua Hak Dilindungi</p>
    </div>
</div>
</body>
</html>