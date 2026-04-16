<!-- File: app/Views/admin/returns_pdf_view.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        /* Reset dan dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', 'Arial', serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.4;
            padding: 20px;
        }
        
        /* Header yang formal */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a365d;
        }
        
        .header .institution {
            font-size: 16pt;
            font-weight: bold;
            color: #1a365d;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header .system-name {
            font-size: 12pt;
            color: #4a5568;
            margin-bottom: 15px;
            font-weight: normal;
        }
        
        .header .report-title {
            font-size: 14pt;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 8px;
            text-decoration: underline;
        }
        
        .header .report-period {
            font-size: 10pt;
            color: #4a5568;
            margin-bottom: 5px;
        }
        
        .header .meta-info {
            font-size: 9pt;
            color: #718096;
            margin-top: 10px;
        }
        
        /* Box informasi */
        .info-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            padding: 15px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .info-box .box-title {
            font-size: 10pt;
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Grid statistik yang formal */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            padding: 15px;
            text-align: center;
            transition: all 0.2s;
        }
        
        .stat-card:hover {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 5px;
            font-family: 'Arial', sans-serif;
        }
        
        .stat-card.total .stat-number { color: #2b6cb0; }
        .stat-card.penalty .stat-number { color: #c53030; }
        .stat-card.ontime .stat-number { color: #276749; }
        .stat-card.late .stat-number { color: #c05621; }
        
        .stat-label {
            font-size: 8pt;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        
        /* Tabel yang formal */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 9pt;
        }
        
        thead {
            background: #2d3748;
            color: white;
        }
        
        th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 9pt;
        }
        
        td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        
        tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }
        
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        
        tbody tr:hover {
            background: #edf2f7;
        }
        
        tfoot {
            background: #f8fafc;
            border-top: 2px solid #4a5568;
        }
        
        tfoot td {
            font-weight: bold;
            border-top: 2px solid #4a5568;
        }
        
        /* Badge yang lebih formal */
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 2px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-ontime {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        
        .status-late {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
        
        /* Format mata uang */
        .currency {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
        
        .currency-cell {
            text-align: right;
            font-family: 'Courier New', monospace;
        }
        
        /* Ringkasan laporan */
        .summary-section {
            margin-top: 25px;
            padding: 20px;
            background: #f8fafc;
            border-left: 4px solid #2b6cb0;
            border-radius: 3px;
        }
        
        .summary-title {
            font-size: 11pt;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        
        .summary-label {
            font-weight: 600;
            color: #4a5568;
            display: inline-block;
            width: 60%;
        }
        
        .summary-value {
            font-weight: bold;
            color: #2d3748;
            display: inline-block;
            width: 38%;
            text-align: right;
        }
        
        /* Footer formal */
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 8pt;
            color: #718096;
            text-align: center;
        }
        
        .footer-info {
            margin-bottom: 5px;
        }
        
        .footer-meta {
            font-style: italic;
            margin-top: 5px;
        }
        
        /* Tidak ada data */
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #a0aec0;
        }
        
        .no-data-icon {
            font-size: 40pt;
            margin-bottom: 15px;
            color: #e2e8f0;
        }
        
        .no-data-title {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 10px;
            color: #718096;
        }
        
        .no-data-desc {
            font-size: 10pt;
            color: #a0aec0;
        }
        
        /* Nomor halaman */
        .page-number {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 8pt;
            color: #a0aec0;
        }
        
        /* Alignment helpers */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .mb-10 { margin-bottom: 10px; }
        .mb-15 { margin-bottom: 15px; }
        .mb-20 { margin-bottom: 20px; }
        
        /* Garis pemisah */
        .separator {
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="institution">SMK NEGERI</div>
        <div class="system-name">Sistem Manajemen Peminjaman Alat</div>
        <div class="separator"></div>
        <div class="report-title">LAPORAN PENGEMBALIAN ALAT</div>
        <div class="report-period">Periode: <?= $month_filter ?></div>
        <div class="meta-info">
            Dicetak: <?= $tanggal_cetak ?> | Admin: <?= $admin_name ?>
        </div>
    </div>
    
    <!-- Statistik Utama -->
    <div class="info-box mb-20">
        <div class="box-title">Statistik Pengembalian</div>
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-number"><?= $total_returns ?></div>
                <div class="stat-label">Total Pengembalian</div>
            </div>
            <div class="stat-card penalty">
                <div class="stat-number">Rp <?= number_format($total_penalty, 0, ',', '.') ?></div>
                <div class="stat-label">Total Denda</div>
            </div>
            <div class="stat-card ontime">
                <div class="stat-number"><?= $ontime_returns ?></div>
                <div class="stat-label">Tepat Waktu</div>
            </div>
            <div class="stat-card late">
                <div class="stat-number"><?= $late_returns ?></div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
    </div>
    
    <!-- Tabel Data -->
    <div class="info-box">
        <div class="box-title">Rincian Transaksi Pengembalian</div>
        
        <?php if (!empty($returns)): ?>
            <table>
                <thead>
                    <tr>
                        <th width="30">No</th>
                        <th width="100">ID Pengembalian</th>
                        <th>Nama Alat</th>
                        <th>Peminjam</th>
                        <th width="90">Tgl Pinjam</th>
                        <th width="90">Jatuh Tempo</th>
                        <th width="90">Dikembalikan</th>
                        <th width="100">Status</th>
                        <th width="100" class="text-right">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($returns as $return): ?>
                        <?php 
                        $telat_hari = floor((strtotime($return['tanggal_dikembalikan']) - strtotime($return['tanggal_kembali'])) / (60 * 60 * 24));
                        $has_penalty = $return['denda'] > 0;
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>RET-<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($return['nama_alat']) ?></td>
                            <td><?= htmlspecialchars($return['nama_peminjam']) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_kembali'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></td>
                            <td>
                                <?php if ($has_penalty): ?>
                                    <span class="status-badge status-late">Terlambat <?= $telat_hari ?> hari</span>
                                <?php else: ?>
                                    <span class="status-badge status-ontime">Tepat Waktu</span>
                                <?php endif; ?>
                            </td>
                            <td class="currency-cell">
                                <?php if ($has_penalty): ?>
                                    Rp <?= number_format($return['denda'], 0, ',', '.') ?>
                                <?php else: ?>
                                    <span style="color: #a0aec0;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8" class="text-right text-bold">TOTAL DENDA:</td>
                        <td class="currency-cell text-bold">
                            Rp <?= number_format($total_penalty, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">📄</div>
                <div class="no-data-title">Tidak Ada Data</div>
                <div class="no-data-desc">Tidak ditemukan data pengembalian untuk periode yang dipilih.</div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Ringkasan -->
    <?php if (!empty($returns)): ?>
        <div class="summary-section">
            <div class="summary-title">Analisis dan Ringkasan</div>
            <div class="summary-grid">
                <div class="summary-item">
                    <span class="summary-label">Total Transaksi:</span>
                    <span class="summary-value"><?= $total_returns ?> transaksi</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Tepat Waktu:</span>
                    <span class="summary-value">
                        <?= $ontime_returns ?> (<?= $total_returns > 0 ? round(($ontime_returns/$total_returns)*100, 1) : 0 ?>%)
                    </span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Terlambat:</span>
                    <span class="summary-value">
                        <?= $late_returns ?> (<?= $total_returns > 0 ? round(($late_returns/$total_returns)*100, 1) : 0 ?>%)
                    </span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Total Denda:</span>
                    <span class="summary-value">Rp <?= number_format($total_penalty, 0, ',', '.') ?></span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Rata-rata Denda:</span>
                    <span class="summary-value">
                        Rp <?= $late_returns > 0 ? number_format($total_penalty/$late_returns, 0, ',', '.') : 0 ?>
                    </span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Tingkat Keterlambatan:</span>
                    <span class="summary-value">
                        <?= $total_returns > 0 ? round(($late_returns/$total_returns)*100, 1) : 0 ?>%
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Footer -->
    <div class="footer">
        <div class="footer-info">
            Dokumen ini dicetak secara otomatis dari Sistem Manajemen Peminjaman Alat SMK
        </div>
        <div class="separator" style="margin: 10px auto; width: 200px;"></div>
        <div class="footer-meta">
            Dokumen resmi | Rahasia | <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
    
    <!-- Nomor Halaman -->
    <div class="page-number">Halaman 1 dari 1</div>
</body>
</html>