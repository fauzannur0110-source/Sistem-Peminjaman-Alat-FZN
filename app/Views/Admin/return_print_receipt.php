<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian Alat - #<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #e8e8e8;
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            padding: 12px 10px;
            font-size: 11px;
            line-height: 1.4;
            color: #000000;
        }
        
        /* Garis putus-putus */
        .dashed-line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        .dotted-line {
            border-top: 1px dotted #888;
            margin: 6px 0;
        }
        
        /* Header */
        .receipt-header {
            text-align: center;
            margin-bottom: 8px;
        }
        
        .receipt-header h2 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        
        .receipt-header h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .receipt-header p {
            font-size: 10px;
            margin: 1px 0;
        }
        
        /* Title */
        .receipt-title {
            text-align: center;
            margin: 10px 0 8px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Info baris */
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .label {
            font-weight: normal;
        }
        
        .value {
            font-weight: normal;
            text-align: right;
        }
        
        /* Status */
        .status {
            font-weight: bold;
        }
        
        .status-tepat {
            color: #000;
        }
        
        .status-terlambat {
            color: #000;
        }
        
        /* Tabel */
        table {
            width: 100%;
            margin: 6px 0;
            border-collapse: collapse;
            font-size: 11px;
        }
        
        th {
            text-align: left;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding: 4px 0 2px;
        }
        
        td {
            padding: 3px 0;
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
            margin: 8px 0;
        }
        
        .penalty-title {
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .indent {
            padding-left: 10px;
        }
        
        /* Total */
        .total-row {
            font-weight: bold;
            font-size: 12px;
            margin-top: 6px;
        }
        
        .double-line {
            border-top: 2px solid #000;
            margin: 4px 0;
        }
        
        /* Footer */
        .receipt-footer {
            text-align: center;
            margin-top: 12px;
            font-size: 10px;
        }
        
        /* Tanda tangan */
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 16px;
            font-size: 10px;
        }
        
        .signature-left, .signature-right {
            text-align: center;
            width: 45%;
        }
        
        .signature-space {
            margin-top: 20px;
        }
        
        .signature-name {
            margin-top: 2px;
        }
        
        /* Barcode */
        .barcode {
            text-align: center;
            margin: 10px 0 6px;
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 3px;
        }
        
        /* Print button */
        .print-btn-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .print-btn {
            background: #333;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: Arial, sans-serif;
            border: 1px solid #555;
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
                padding: 10px;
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
                bottom: 12px;
                right: 12px;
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
        
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
    </style>
</head>
<body>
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
                <span class="value">: <?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="row">
                <span class="label">No. Peminjaman</span>
                <span class="value">: <?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="row">
                <span class="label">Tgl. Kembali</span>
                <span class="value">: <?= date('d/m/Y H:i', strtotime($return['tanggal_dikembalikan'])) ?></span>
            </div>
            
            <div class="dotted-line"></div>
            
            <!-- Data Peminjam -->
            <div class="row">
                <span class="label">Nama</span>
                <span class="value">: <?= $return['nama_peminjam'] ?></span>
            </div>
            <?php if (!empty($return['nisn'])): ?>
            <div class="row">
                <span class="label">NISN/NIM</span>
                <span class="value">: <?= $return['nisn'] ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($return['kelas'])): ?>
            <div class="row">
                <span class="label">Kelas/Prodi</span>
                <span class="value">: <?= $return['kelas'] ?></span>
            </div>
            <?php endif; ?>
            
            <div class="dotted-line"></div>
            
            <!-- Periode Pinjam -->
            <div class="row">
                <span class="label">Tgl. Pinjam</span>
                <span class="value">: <?= date('d/m/Y', strtotime($return['tanggal_pinjam'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Jatuh Tempo</span>
                <span class="value">: <?= date('d/m/Y', strtotime($return['tanggal_kembali'])) ?></span>
            </div>
            
            <?php 
            $isLate = false;
            $lateDays = 0;
            $dueDate = new DateTime($return['tanggal_kembali']);
            $returnDate = new DateTime($return['tanggal_dikembalikan']);
            if ($returnDate > $dueDate) {
                $isLate = true;
                $interval = $returnDate->diff($dueDate);
                $lateDays = $interval->days;
            }
            ?>
            
            <div class="row">
                <span class="label">Status</span>
                <span class="value">: 
                    <?php if ($isLate): ?>
                    <span class="status status-terlambat">TERLAMBAT <?= $lateDays ?> HARI</span>
                    <?php else: ?>
                    <span class="status status-tepat">TEPAT WAKTU</span>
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
                    <?php 
                    $totalItems = 0;
                    $totalBaik = 0;
                    $totalRusakRingan = 0;
                    $totalRusakBerat = 0;
                    $totalHilang = 0;
                    $damagePenalty = 0;
                    
                    if (!empty($return['detail_pengembalian'])):
                        foreach ($return['detail_pengembalian'] as $detail):
                            $totalItems += $detail['jumlah'];
                            $totalBaik += $detail['kondisi_baik'] ?? 0;
                            $totalRusakRingan += $detail['kondisi_rusak_ringan'] ?? 0;
                            $totalRusakBerat += $detail['kondisi_rusak_berat'] ?? 0;
                            $totalHilang += $detail['kondisi_hilang'] ?? 0;
                            $damagePenalty += $detail['denda_kerusakan'] ?? 0;
                            
                            // Format kondisi
                            $kondisiList = [];
                            if (($detail['kondisi_baik'] ?? 0) > 0) $kondisiList[] = "Baik(" . $detail['kondisi_baik'] . ")";
                            if (($detail['kondisi_rusak_ringan'] ?? 0) > 0) $kondisiList[] = "RR(" . $detail['kondisi_rusak_ringan'] . ")";
                            if (($detail['kondisi_rusak_berat'] ?? 0) > 0) $kondisiList[] = "RB(" . $detail['kondisi_rusak_berat'] . ")";
                            if (($detail['kondisi_hilang'] ?? 0) > 0) $kondisiList[] = "Hilang(" . $detail['kondisi_hilang'] . ")";
                            $kondisiStr = !empty($kondisiList) ? implode(' ', $kondisiList) : '-';
                    ?>
                    <tr>
                        <td><?= $detail['nama_alat'] ?></td>
                        <td><?= $detail['jumlah'] ?></td>
                        <td class="text-right"><?= $kondisiStr ?></td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="text-center">- Tidak ada data -</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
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
            <?php if (($return['total_denda'] ?? 0) > 0): ?>
            <div class="penalty-section">
                <div class="penalty-title">RINCIAN DENDA :</div>
                
                <?php if ($isLate && ($return['denda_telat'] ?? 0) > 0): ?>
                <div class="row">
                    <span>Denda Keterlambatan</span>
                    <span>: Rp <?= number_format($return['denda_telat'], 0, ',', '.') ?></span>
                </div>
                <div class="row indent">
                    <span>(<?= $lateDays ?> hari)</span>
                    <span></span>
                </div>
                <?php endif; ?>
                
                <?php if ($damagePenalty > 0): ?>
                <div class="row">
                    <span>Denda Kerusakan/Hilang</span>
                    <span>: Rp <?= number_format($damagePenalty, 0, ',', '.') ?></span>
                </div>
                
                <?php 
                if (!empty($return['detail_pengembalian'])):
                    foreach ($return['detail_pengembalian'] as $detail):
                        if (($detail['denda_kerusakan'] ?? 0) > 0):
                ?>
                <div class="row indent">
                    <span>- <?= $detail['nama_alat'] ?></span>
                    <span>Rp <?= number_format($detail['denda_kerusakan'], 0, ',', '.') ?></span>
                </div>
                <?php 
                        endif;
                    endforeach;
                endif;
                endif; 
                ?>
                
                <div class="dotted-line"></div>
                
                <div class="row total-row">
                    <span>TOTAL DENDA</span>
                    <span>: Rp <?= number_format($return['total_denda'], 0, ',', '.') ?></span>
                </div>
                
                <div class="row mt-1">
                    <span>Status Bayar</span>
                    <span>: 
                        <?php 
                        $status_pembayaran = $return['status_pembayaran'] ?? 'belum_dibayar';
                        if ($status_pembayaran == 'lunas'): 
                            echo 'LUNAS';
                        elseif ($status_pembayaran == 'sebagian'): 
                            echo 'SEBAGIAN';
                        else: 
                            echo 'BELUM LUNAS';
                        endif; 
                        ?>
                    </span>
                </div>
            </div>
            <?php else: ?>
            <div class="text-center mt-1 mb-1">
                *** TIDAK ADA DENDA ***
            </div>
            <?php endif; ?>
            
            <div class="dashed-line"></div>
            
            <!-- Petugas -->
            <div class="row">
                <span>Petugas</span>
                <span>: <?= $admin_name ?? $user['name'] ?? 'Administrator' ?></span>
            </div>
            <div class="row">
                <span>Tanggal Cetak</span>
                <span>: <?= date('d/m/Y H:i') ?></span>
            </div>
            
            <!-- Barcode -->
            <div class="barcode">
                |||||||||||||||||||||||||||<br>
                *<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?>*
            </div>
            
            <!-- Footer -->
            <div class="receipt-footer">
                <p>Terima kasih telah mengembalikan alat</p>
                <p>*** Simpan struk ini sebagai bukti ***</p>
            </div>
            
            <!-- Tanda Tangan -->
            <div class="signature">
                <div class="signature-left">
                    <div>Peminjam,</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">( <?= $return['nama_peminjam'] ?> )</div>
                </div>
                <div class="signature-right">
                    <div>Petugas,</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">( <?= $admin_name ?? $user['name'] ?? 'Administrator' ?> )</div>
                </div>
            </div>
            
            <div class="dashed-line"></div>
            
            <div class="text-center" style="font-size: 9px; margin-top: 4px;">
                Dicetak oleh Sistem Peminjaman Alat
            </div>
        </div>
    </div>
    
    <div class="print-btn-container no-print">
        <button class="print-btn" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <path d="M6 9V3h12v6"/>
                <rect x="6" y="18" width="12" height="4" rx="1"/>
            </svg>
            CETAK STRUK
        </button>
    </div>
    
    <script>
        window.onbeforeprint = function() {
            document.querySelector('.print-btn-container').style.display = 'none';
        };
        
        window.onafterprint = function() {
            document.querySelector('.print-btn-container').style.display = 'block';
        };
    </script>
</body>
</html>