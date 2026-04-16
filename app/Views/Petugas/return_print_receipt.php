<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian Alat - #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #c0c0c0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 16px;
        }
        
        .receipt-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .receipt {
            width: 80mm;
            max-width: 80mm;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            padding: 10px 8px;
            font-size: 10px;
            line-height: 1.3;
            color: #000000;
            border-radius: 2px;
        }
        
        /* Garis pemisah */
        .dashed-line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        
        .dotted-line {
            border-top: 1px dotted #444;
            margin: 4px 0;
        }
        
        .solid-line {
            border-top: 1px solid #000;
            margin: 6px 0;
        }
        
        /* Header */
        .receipt-header {
            text-align: center;
            margin-bottom: 6px;
        }
        
        .receipt-header h2 {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .receipt-header h3 {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .receipt-header p {
            font-size: 9px;
            margin: 0;
        }
        
        /* Title */
        .receipt-title {
            text-align: center;
            margin: 8px 0;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Info baris */
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1px;
        }
        
        .label {
            font-weight: normal;
        }
        
        .value {
            font-weight: normal;
            text-align: right;
        }
        
        .value-bold {
            font-weight: bold;
        }
        
        /* Status */
        .status-badge {
            font-weight: bold;
        }
        
        /* Tabel */
        table {
            width: 100%;
            margin: 5px 0;
            border-collapse: collapse;
            font-size: 10px;
        }
        
        th {
            text-align: left;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding: 3px 0 1px;
            text-transform: uppercase;
            font-size: 9px;
        }
        
        td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        td:last-child, th:last-child {
            text-align: right;
        }
        
        td:nth-child(2), th:nth-child(2) {
            text-align: center;
        }
        
        /* Denda section */
        .penalty-section {
            margin: 6px 0;
        }
        
        .penalty-title {
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        
        .indent {
            padding-left: 8px;
        }
        
        /* Total */
        .total-row {
            font-weight: bold;
            font-size: 11px;
            margin-top: 4px;
        }
        
        /* Progress bar - hitam putih */
        .progress-bar {
            height: 3px;
            background: #ddd;
            margin: 4px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #000;
        }
        
        /* Footer */
        .receipt-footer {
            text-align: center;
            margin-top: 10px;
            font-size: 9px;
        }
        
        /* Tanda tangan */
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 14px;
            font-size: 9px;
        }
        
        .signature-left, .signature-right {
            text-align: center;
            width: 45%;
        }
        
        .signature-space {
            margin-top: 18px;
        }
        
        .signature-name {
            margin-top: 2px;
            font-weight: bold;
        }
        
        /* Barcode */
        .barcode {
            text-align: center;
            margin: 8px 0 4px;
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 2px;
            font-size: 10px;
        }
        
        /* Payment history */
        .payment-history {
            margin-top: 4px;
            font-size: 8px;
            border-top: 1px dotted #888;
            padding-top: 3px;
        }
        
        .history-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1px;
        }
        
        /* Print button */
        .print-btn-container {
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 1000;
        }
        
        .print-btn {
            background: #333;
            border: 1px solid #000;
            color: white;
            padding: 8px 16px;
            border-radius: 2px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: Arial, sans-serif;
        }
        
        .print-btn:hover {
            background: #444;
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .receipt {
                box-shadow: none;
                padding: 8px;
                margin: 0 auto;
            }
            
            .no-print {
                display: none !important;
            }
            
            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .receipt {
                width: 100%;
                max-width: 100%;
            }
            
            .print-btn-container {
                bottom: 10px;
                right: 10px;
            }
        }
        
        /* Utilitas */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .bold {
            font-weight: bold;
        }
        
        .uppercase {
            text-transform: uppercase;
        }
        
        .mb-1 { margin-bottom: 3px; }
        .mt-1 { margin-top: 3px; }
        .mt-2 { margin-top: 6px; }
    </style>
</head>
<body>
    <?php
    // ========== HITUNG DATA PEMBAYARAN ==========
    $db = \Config\Database::connect();
    
    $totalDenda = $return->total_denda ?? 0;
    $totalDibayar = 0;
    $sisaDenda = $totalDenda;
    $paymentHistory = [];
    
    if ($totalDenda > 0 && isset($return->id_pengembalian)) {
        $paymentResult = $db->table('pembayaran_denda')
            ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
            ->where('id_pengembalian', $return->id_pengembalian)
            ->get()
            ->getRow();
        $totalDibayar = (float)($paymentResult->total ?? 0);
        $sisaDenda = max(0, $totalDenda - $totalDibayar);
        
        // Ambil riwayat pembayaran
        $paymentHistory = $db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $return->id_pengembalian)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
    }
    
    // Tentukan status pembayaran
    if ($sisaDenda <= 0) {
        $paymentStatus = 'lunas';
        $paymentStatusText = 'LUNAS';
    } elseif ($totalDibayar > 0) {
        $paymentStatus = 'sebagian';
        $paymentStatusText = 'SEBAGIAN';
    } else {
        $paymentStatus = 'belum';
        $paymentStatusText = 'BELUM LUNAS';
    }
    
    $percentPaid = $totalDenda > 0 ? round(($totalDibayar / $totalDenda) * 100) : 100;
    
    // Hitung keterlambatan
    $isLate = false;
    $lateDays = 0;
    $dueDate = new DateTime($return->jadwal_kembali);
    $returnDate = new DateTime($return->tanggal_dikembalikan);
    if ($returnDate > $dueDate) {
        $isLate = true;
        $interval = $returnDate->diff($dueDate);
        $lateDays = $interval->days;
    }
    
    // Hitung denda kerusakan
    $totalDamageFine = 0;
    if (!empty($return->detail_pengembalian)) {
        foreach ($return->detail_pengembalian as $detail) {
            $totalDamageFine += $detail->denda_kerusakan ?? 0;
        }
    }
    
    $dendaTelat = max(0, ($totalDenda - $totalDamageFine));
    
    // Hitung total item dan kondisi
    $totalItems = 0;
    $totalBaik = 0;
    $totalRusakRingan = 0;
    $totalRusakBerat = 0;
    $totalHilang = 0;
    
    if (!empty($return->detail_pengembalian)) {
        foreach ($return->detail_pengembalian as $detail) {
            $totalItems += $detail->jumlah;
            $totalBaik += $detail->kondisi_baik ?? 0;
            $totalRusakRingan += $detail->kondisi_rusak_ringan ?? 0;
            $totalRusakBerat += $detail->kondisi_rusak_berat ?? 0;
            $totalHilang += $detail->kondisi_hilang ?? 0;
        }
    }
    ?>
    
    <div class="receipt-container">
        <div class="receipt" id="receipt">
            <!-- Header -->
            <div class="receipt-header">
                <h2><?= $institution_name ?? 'SISTEM PEMINJAMAN ALAT' ?></h2>
                <p><?= $institution_address ?? 'Jl. Pendidikan No. 123' ?></p>
                <p>Telp. <?= $institution_phone ?? '(021) 12345678' ?></p>
            </div>
            
            <div class="dashed-line"></div>
            
            <div class="receipt-title">
                === BUKTI PENGEMBALIAN ===
            </div>
            
            <div class="dashed-line"></div>
            
            <!-- Nomor Transaksi -->
            <div class="row">
                <span class="label">No. Pengembalian</span>
                <span class="value">: <?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="row">
                <span class="label">No. Peminjaman</span>
                <span class="value">: <?= str_pad($return->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="row">
                <span class="label">Tgl. Kembali</span>
                <span class="value">: <?= date('d/m/Y H:i', strtotime($return->tanggal_dikembalikan)) ?></span>
            </div>
            
            <div class="dotted-line"></div>
            
            <!-- Data Peminjam -->
            <div class="row">
                <span class="label">Nama</span>
                <span class="value">: <?= $return->nama_peminjam ?></span>
            </div>
            <?php if (!empty($return->nisn)): ?>
            <div class="row">
                <span class="label">NISN/NIM</span>
                <span class="value">: <?= $return->nisn ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($return->kelas)): ?>
            <div class="row">
                <span class="label">Kelas/Prodi</span>
                <span class="value">: <?= $return->kelas ?></span>
            </div>
            <?php endif; ?>
            
            <div class="dotted-line"></div>
            
            <!-- Periode Pinjam -->
            <div class="row">
                <span class="label">Tgl. Pinjam</span>
                <span class="value">: <?= date('d/m/Y', strtotime($return->tanggal_pinjam)) ?></span>
            </div>
            <div class="row">
                <span class="label">Jatuh Tempo</span>
                <span class="value">: <?= date('d/m/Y', strtotime($return->jadwal_kembali)) ?></span>
            </div>
            
            <!-- Status Keterlambatan -->
            <div class="row">
                <span class="label">Status</span>
                <span class="value">: 
                    <?php if ($isLate): ?>
                    <span class="status-badge">TERLAMBAT <?= $lateDays ?> HARI</span>
                    <?php else: ?>
                    <span class="status-badge">TEPAT WAKTU</span>
                    <?php endif; ?>
                </span>
            </div>
            
            <div class="dashed-line"></div>
            
            <!-- Daftar Alat -->
            <div class="bold mb-1">DAFTAR ALAT :</div>
            
            <table>
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Jml</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($return->detail_pengembalian)): ?>
                        <?php foreach ($return->detail_pengembalian as $detail): ?>
                            <?php 
                            // Format kondisi
                            $kondisiList = [];
                            if (($detail->kondisi_baik ?? 0) > 0) $kondisiList[] = "Baik(" . $detail->kondisi_baik . ")";
                            if (($detail->kondisi_rusak_ringan ?? 0) > 0) $kondisiList[] = "RR(" . $detail->kondisi_rusak_ringan . ")";
                            if (($detail->kondisi_rusak_berat ?? 0) > 0) $kondisiList[] = "RB(" . $detail->kondisi_rusak_berat . ")";
                            if (($detail->kondisi_hilang ?? 0) > 0) $kondisiList[] = "Hilang(" . $detail->kondisi_hilang . ")";
                            $kondisiStr = !empty($kondisiList) ? implode(' ', $kondisiList) : '-';
                            ?>
                            <tr>
                                <td><?= $detail->nama_alat ?></td>
                                <td><?= $detail->jumlah ?></td>
                                <td class="text-right"><?= $kondisiStr ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">- Tidak ada data -</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Ringkasan Item -->
            <div class="row">
                <span>Total Item</span>
                <span>: <?= $totalItems ?> unit</span>
            </div>
            
            <?php if ($totalRusakRingan > 0 || $totalRusakBerat > 0 || $totalHilang > 0): ?>
            <div class="row">
                <span>Rincian</span>
                <span>: 
                    <?php 
                    $rincian = [];
                    if ($totalBaik > 0) $rincian[] = "Baik:{$totalBaik}";
                    if ($totalRusakRingan > 0) $rincian[] = "RR:{$totalRusakRingan}";
                    if ($totalRusakBerat > 0) $rincian[] = "RB:{$totalRusakBerat}";
                    if ($totalHilang > 0) $rincian[] = "Hilang:{$totalHilang}";
                    echo implode(' ', $rincian);
                    ?>
                </span>
            </div>
            <?php endif; ?>
            
            <div class="dashed-line"></div>
            
            <!-- Denda -->
            <?php if ($totalDenda > 0): ?>
            <div class="penalty-section">
                <div class="penalty-title">RINCIAN DENDA :</div>
                
                <?php if ($isLate && $dendaTelat > 0): ?>
                <div class="row">
                    <span>Denda Keterlambatan</span>
                    <span>: Rp <?= number_format($dendaTelat, 0, ',', '.') ?></span>
                </div>
                <div class="row indent">
                    <span>(<?= $lateDays ?> hari)</span>
                    <span></span>
                </div>
                <?php endif; ?>
                
                <?php if ($totalDamageFine > 0): ?>
                <div class="row">
                    <span>Denda Kerusakan/Hilang</span>
                    <span>: Rp <?= number_format($totalDamageFine, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                
                <div class="dotted-line"></div>
                
                <div class="row total-row">
                    <span>TOTAL DENDA</span>
                    <span>: Rp <?= number_format($totalDenda, 0, ',', '.') ?></span>
                </div>
                
                <?php if ($totalDibayar > 0): ?>
                <div class="row mt-1">
                    <span>Sudah Dibayar</span>
                    <span>: Rp <?= number_format($totalDibayar, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($sisaDenda > 0): ?>
                <div class="row">
                    <span class="bold">Sisa Denda</span>
                    <span class="bold">: Rp <?= number_format($sisaDenda, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                
                <!-- Progress Bar -->
                <?php if ($totalDenda > 0 && $totalDibayar > 0 && $sisaDenda > 0): ?>
                <div class="progress-bar mt-1">
                    <div class="progress-fill" style="width: <?= $percentPaid ?>%;"></div>
                </div>
                <div class="row">
                    <span></span>
                    <span style="font-size: 8px;"><?= $percentPaid ?>% lunas</span>
                </div>
                <?php endif; ?>
                
                <!-- Status Pembayaran -->
                <div class="row mt-1" style="border-top: 1px dotted #888; padding-top: 4px;">
                    <span class="bold">Status Bayar</span>
                    <span class="bold">: <?= $paymentStatusText ?></span>
                </div>
                
                <!-- Riwayat Pembayaran -->
                <?php if (!empty($paymentHistory)): ?>
                <div class="payment-history">
                    <div class="bold mb-1">Riwayat Bayar :</div>
                    <?php 
                    $count = 0;
                    foreach ($paymentHistory as $history): 
                        if ($count++ >= 3) break;
                    ?>
                    <div class="history-row">
                        <span><?= date('d/m H:i', strtotime($history->created_at)) ?></span>
                        <span>Rp <?= number_format($history->jumlah_dibayar, 0, ',', '.') ?></span>
                        <span><?= ucfirst($history->metode_pembayaran ?? '-') ?></span>
                    </div>
                    <?php endforeach; ?>
                    <?php if (count($paymentHistory) > 3): ?>
                    <div class="history-row">
                        <span></span>
                        <span></span>
                        <span>+ <?= count($paymentHistory) - 3 ?> lainnya</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="text-center mt-1 mb-1 bold">
                *** TIDAK ADA DENDA ***
            </div>
            <?php endif; ?>
            
            <div class="dashed-line"></div>
            
            <!-- Petugas -->
            <div class="row">
                <span>Petugas</span>
                <span>: <?= $petugas_name ?? $user['name'] ?? 'Administrator' ?></span>
            </div>
            <div class="row">
                <span>Tanggal Cetak</span>
                <span>: <?= date('d/m/Y H:i') ?></span>
            </div>
            
            <!-- Barcode -->
            <div class="barcode">
                |||||||||||||||||||||||||||<br>
                *<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?>*
            </div>
            
            <!-- Footer -->
            <div class="receipt-footer">
                <p>Terima kasih telah mengembalikan alat</p>
                <p>*** Simpan struk ini sebagai bukti ***</p>
                <?php if ($paymentStatus != 'lunas' && $totalDenda > 0): ?>
                <p style="margin-top: 2px;">* Sisa denda harap segera dilunasi *</p>
                <?php endif; ?>
            </div>
            
            <!-- Tanda Tangan -->
            <div class="signature">
                <div class="signature-left">
                    <div>Peminjam,</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">( <?= $return->nama_peminjam ?> )</div>
                </div>
                <div class="signature-right">
                    <div>Petugas,</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">( <?= $petugas_name ?? $user['name'] ?? 'Petugas' ?> )</div>
                </div>
            </div>
            
            <div class="dashed-line"></div>
            
            <div class="text-center" style="font-size: 8px; margin-top: 3px;">
                Dicetak oleh Sistem Peminjaman Alat
            </div>
        </div>
    </div>
    
    <div class="print-btn-container no-print">
        <button class="print-btn" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <path d="M6 9V3h12v6"/>
                <rect x="6" y="18" width="12" height="4" rx="1"/>
            </svg>
            CETAK STRUK
        </button>
    </div>
    
    <script>
        window.onbeforeprint = function() {
            const btn = document.querySelector('.print-btn-container');
            if (btn) btn.style.display = 'none';
        };
        
        window.onafterprint = function() {
            const btn = document.querySelector('.print-btn-container');
            if (btn) btn.style.display = 'block';
        };
    </script>
</body>
</html>