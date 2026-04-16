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
            border-left: 5px solid #dc2626;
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
            min-width: 120px;
            background: #ffffff;
            border-radius: 16px;
            padding: 14px 8px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2edf2;
            transition: all 0.1s ease;
        }
        .stat-card.denda-card {
            border-left: 4px solid #dc2626;
        }
        .stat-number {
            font-size: 26pt;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .stat-number.denda-number {
            color: #dc2626;
        }
        .stat-number.primary-number {
            color: #1e466e;
        }
        .stat-number.success-number {
            color: #10b981;
        }
        .stat-number.warning-number {
            color: #f59e0b;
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
            font-size: 9.5pt;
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
            padding: 10px 8px;
            font-weight: 600;
            font-size: 9.5pt;
            letter-spacing: 0.3px;
            text-align: left;
            border-right: 1px solid #2e5882;
        }
        .data-table th:last-child {
            border-right: none;
        }
        .data-table td {
            padding: 8px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            background-color: #ffffff;
        }
        .data-table tbody tr:hover {
            background-color: #f9fefb;
        }
        
        /* Tabel detail alat */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            font-size: 8.5pt;
            background: #f8fafc;
            border-radius: 8px;
        }
        .detail-table th {
            background: #e2e8f0;
            color: #1e2a3e;
            padding: 6px 8px;
            font-weight: 600;
            font-size: 8pt;
        }
        .detail-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #cbd5e1;
        }
        
        /* Badge status yang lebih elegan */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 8.5pt;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
            letter-spacing: 0.2px;
        }
        .badge-denda { background: #fee2e2; color: #dc2626; border-left: 3px solid #dc2626; }
        .badge-lunas { background: #d1fae5; color: #059669; border-left: 3px solid #10b981; }
        .badge-sebagian { background: #fef3c7; color: #d97706; border-left: 3px solid #f59e0b; }
        .badge-belum { background: #fef3c7; color: #d97706; border-left: 3px solid #f59e0b; }
        .badge-info { background: #e3f0fc; color: #0c6b9e; border-left: 3px solid #3498db; }
        .badge-warning { background: #fff3e0; color: #b45f06; border-left: 3px solid #f1c40f; }
        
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
        .text-right {
            text-align: right;
        }
        .text-nowrap {
            white-space: nowrap;
        }
        .font-bold {
            font-weight: bold;
        }
        .text-danger {
            color: #dc2626;
        }
        .text-success {
            color: #10b981;
        }
        
        /* Rupiah format */
        .rupiah {
            font-family: monospace;
            font-weight: 500;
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
        
        .subnote {
            font-size: 8.5pt;
            color: #4a6f8f;
            margin-top: 4px;
        }
        
        /* Expandable row */
        .expand-icon {
            cursor: pointer;
            font-size: 10pt;
        }
        .detail-row {
            display: none;
        }
        .detail-row.show {
            display: table-row;
        }
        .detail-cell {
            padding: 0 !important;
            background: #f8fafc;
        }
    </style>
</head>
<body>
<div class="report-container">
    <!-- HEADER lebih clean & proporsional -->
    <div class="header">
        <h1>SISTEM PEMINJAMAN ALAT</h1>
        <h3>LAPORAN DENDA</h3>
        <p><?= isset($periode_text) ? strtoupper($periode_text) : (isset($bulan) && isset($tahun) ? strtoupper($bulan . ' ' . $tahun) : '') ?></p>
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
                <span class="info-value"><?= htmlspecialchars($user['name'] ?? $user['nama'] ?? 'Administrator') ?> (<?= strtoupper($user['role'] ?? 'ADMIN') ?>)</span>
            </div>
            <div class="info-item">
                <span class="info-label">💰 RENTANG DENDA</span>
                <span class="info-value"><?= isset($min_denda) && $min_denda ? 'Min Rp ' . number_format($min_denda, 0, ',', '.') : 'Semua' ?> <?= isset($max_denda) && $max_denda ? '- Max Rp ' . number_format($max_denda, 0, ',', '.') : '' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">📋 TOTAL DATA</span>
                <span class="info-value"><?= count($laporan) ?> pengembalian dengan denda</span>
            </div>
        </div>
    </div>
    
    <!-- STATISTIK - Lebih mudah dipahami dan eye catching -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number primary-number"><?= number_format($stats['total_transaksi'] ?? count($laporan), 0, ',', '.') ?></div>
            <div class="stat-label">Total Transaksi Denda</div>
        </div>
        <div class="stat-card">
            <div class="stat-number warning-number"><?= number_format($stats['total_terlambat'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Terlambat</div>
        </div>
        <div class="stat-card denda-card">
            <div class="stat-number denda-number">Rp <?= number_format($stats['total_denda_telat'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Denda Keterlambatan</div>
        </div>
        <div class="stat-card denda-card">
            <div class="stat-number denda-number">Rp <?= number_format($stats['total_denda_kerusakan'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Denda Kerusakan</div>
        </div>
        <div class="stat-card denda-card">
            <div class="stat-number denda-number">Rp <?= number_format($stats['total_denda_keseluruhan'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Total Denda Keseluruhan</div>
        </div>
        <div class="stat-card">
            <div class="stat-number success-number">Rp <?= number_format($stats['total_dibayar'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Sudah Dibayar</div>
        </div>
    </div>
    
    <!-- TABEL UTAMA : desain lebih rapi, kolom proporsional -->
    <table class="data-table" id="dendaTable">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">ID Pengembalian</th>
                <th width="15%">Peminjam</th>
                <th width="10%">Kelas</th>
                <th width="10%">Tgl Kembali</th>
                <th width="8%">Hari Telat</th>
                <th width="12%">Denda Telat</th>
                <th width="12%">Denda Kerusakan</th>
                <th width="10%">Total Denda</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr class="empty-row">
                <td colspan="10">✨ Tidak ada data denda untuk periode ini ✨</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr class="main-row" data-id="<?= $row->id_pengembalian ?? '' ?>">
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong>#<?= htmlspecialchars($row->id_pengembalian ?? '-') ?></strong></td>
                    <td><?= htmlspecialchars($row->peminjam ?? '-') ?></td>
                    <td><?= htmlspecialchars($row->kelas ?? '-') ?></td>
                    <td class="text-nowrap"><?= isset($row->tanggal_dikembalikan) ? date('d/m/Y', strtotime($row->tanggal_dikembalikan)) : '-' ?></td>
                    <td class="text-center">
                        <?php 
                            $hari_telat = $row->hari_terlambat ?? 0;
                            if ($hari_telat > 0) {
                                echo '<span class="text-danger font-bold">' . $hari_telat . ' hari</span>';
                            } else {
                                echo '<span class="text-success">Tepat waktu</span>';
                            }
                        ?>
                    </td>
                    <td class="text-right rupiah">
                        <?php 
                            $denda_telat = $row->denda_telat ?? 0;
                            echo 'Rp ' . number_format($denda_telat, 0, ',', '.');
                        ?>
                    </td>
                    <td class="text-right rupiah">
                        <?php 
                            $denda_kerusakan = $row->total_denda_kerusakan ?? 0;
                            echo 'Rp ' . number_format($denda_kerusakan, 0, ',', '.');
                        ?>
                    </td>
                    <td class="text-right rupiah font-bold">
                        <?php 
                            $total_denda = $row->total_denda ?? 0;
                            echo 'Rp ' . number_format($total_denda, 0, ',', '.');
                        ?>
                    </td>
                    <td>
                        <?php
                            $statusBayar = $row->status_pembayaran ?? 'belum_dibayar';
                            $badgeClass = '';
                            $statusTeks = '';
                            
                            if ($statusBayar == 'lunas') {
                                $badgeClass = 'badge-lunas';
                                $statusTeks = 'LUNAS';
                            } elseif ($statusBayar == 'sebagian') {
                                $badgeClass = 'badge-sebagian';
                                $statusTeks = 'SEBAGIAN';
                            } else {
                                $badgeClass = 'badge-belum';
                                $statusTeks = 'BELUM DIBAYAR';
                            }
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusTeks ?></span>
                    </td>
                </tr>
                <!-- Detail row untuk alat yang dikembalikan -->
                <?php if (!empty($row->details) && is_array($row->details)): ?>
                <tr class="detail-row" data-parent="<?= $row->id_pengembalian ?? '' ?>">
                    <td colspan="10" class="detail-cell">
                        <div style="padding: 12px 20px; background: #f8fafc; margin: 0;">
                            <table class="detail-table">
                                <thead>
                                    <tr>
                                        <th width="25%">Nama Alat</th>
                                        <th width="10%">Jumlah</th>
                                        <th width="15%">Kondisi Baik</th>
                                        <th width="15%">Rusak Ringan</th>
                                        <th width="15%">Rusak Berat</th>
                                        <th width="10%">Hilang</th>
                                        <th width="15%">Denda Kerusakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($row->details as $detail): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($detail->nama_alat ?? '-') ?></td>
                                        <td class="text-center"><?= $detail->jumlah ?? 0 ?></td>
                                        <td class="text-center"><?= $detail->kondisi_baik ?? 0 ?></td>
                                        <td class="text-center"><?= $detail->kondisi_rusak_ringan ?? 0 ?></td>
                                        <td class="text-center"><?= $detail->kondisi_rusak_berat ?? 0 ?></td>
                                        <td class="text-center"><?= $detail->kondisi_hilang ?? 0 ?></td>
                                        <td class="text-right rupiah">Rp <?= number_format($detail->denda_kerusakan ?? 0, 0, ',', '.') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Ringkasan Denda per Kategori Kerusakan -->
    <?php if (!empty($stats['kerusakan_summary'])): ?>
    <div style="margin-top: 20px;">
        <div style="background: #f1f5f9; border-radius: 10px; padding: 12px 16px;">
            <h4 style="font-size: 11pt; font-weight: 600; color: #1e466e; margin-bottom: 10px;">📊 Ringkasan Denda Kerusakan</h4>
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                <div>
                    <span style="font-size: 9pt; color: #5b7a9a;">Rusak Ringan</span><br>
                    <span style="font-size: 14pt; font-weight: 700; color: #f59e0b;"><?= number_format($stats['kerusakan_summary']['rusak_ringan'] ?? 0, 0, ',', '.') ?></span>
                    <span style="font-size: 9pt;"> unit</span>
                </div>
                <div>
                    <span style="font-size: 9pt; color: #5b7a9a;">Rusak Berat</span><br>
                    <span style="font-size: 14pt; font-weight: 700; color: #dc2626;"><?= number_format($stats['kerusakan_summary']['rusak_berat'] ?? 0, 0, ',', '.') ?></span>
                    <span style="font-size: 9pt;"> unit</span>
                </div>
                <div>
                    <span style="font-size: 9pt; color: #5b7a9a;">Hilang</span><br>
                    <span style="font-size: 14pt; font-weight: 700; color: #6b7280;"><?= number_format($stats['kerusakan_summary']['hilang'] ?? 0, 0, ',', '.') ?></span>
                    <span style="font-size: 9pt;"> unit</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Catatan kecil -->
    <div class="subnote">
        * Laporan denda mencakup semua pengembalian yang memiliki denda (keterlambatan dan/atau kerusakan) pada periode yang dipilih.<br>
        * Denda keterlambatan: 3% dari harga alat per hari.<br>
        * Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga).
    </div>
    
    <!-- FOOTER profesional -->
    <div class="footer">
        <p>Dokumen resmi dicetak dari Sistem Peminjaman Alat • <?= date('d/m/Y H:i:s') ?></p>
        <p>© <?= date('Y') ?> Sistem Informasi Peminjaman - Data akurat dan terverifikasi</p>
    </div>
</div>

<script>
    // Optional: Untuk toggle detail row (berguna jika dibuka di browser)
    (function() {
        var mainRows = document.querySelectorAll('.main-row');
        mainRows.forEach(function(row) {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function(e) {
                var parentId = this.getAttribute('data-id');
                var detailRow = document.querySelector('.detail-row[data-parent="' + parentId + '"]');
                if (detailRow) {
                    detailRow.classList.toggle('show');
                }
            });
        });
    })();
</script>
</body>
</html>