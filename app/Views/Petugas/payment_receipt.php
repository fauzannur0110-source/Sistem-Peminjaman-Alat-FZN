<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Sistem Peminjaman Alat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background: white;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .amount-section {
            background: #f8f9fa;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }
        .total-row {
            font-weight: bold;
            font-size: 1.2em;
            border-top: 2px solid #333;
            margin-top: 10px;
            padding-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-line {
            text-align: center;
        }
        .signature-line p {
            margin: 5px 0;
        }
        hr {
            margin: 15px 0;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            background: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 20px;
            display: block;
            width: 100%;
            max-width: 400px;
            margin: 20px auto;
        }
        .btn-print:hover {
            background: #047857;
        }
    </style>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Struk
    </button>
    
    <div class="receipt">
        <div class="header">
            <h2><?= $institution_name ?? 'UPT PERPUSTAKAAN' ?></h2>
            <p><?= $institution_address ?? 'Jl. Pendidikan No. 123, Kota' ?></p>
            <p>Telp: <?= $institution_phone ?? '(021) 12345678' ?></p>
            <hr>
            <h3>STRUK PEMBAYARAN DENDA</h3>
        </div>
        
        <div class="info-row">
            <span class="info-label">ID Pengembalian:</span>
            <span class="info-value">#<?= str_pad($payment->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span class="info-value"><?= $print_date ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Peminjam:</span>
            <span class="info-value"><?= $payment->nama_peminjam ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">NISN:</span>
            <span class="info-value"><?= $payment->nisn ?? '-' ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Kelas:</span>
            <span class="info-value"><?= $payment->kelas ?? '-' ?></span>
        </div>
        
        <div class="amount-section">
            <div class="amount-row">
                <span>Total Denda:</span>
                <span>Rp <?= number_format($payment->total_denda, 0, ',', '.') ?></span>
            </div>
            <div class="amount-row">
                <span>Denda Telat:</span>
                <span>Rp <?= number_format($payment->denda_telat, 0, ',', '.') ?></span>
            </div>
            <div class="amount-row">
                <span>Denda Kerusakan:</span>
                <span>Rp <?= number_format($payment->total_denda - $payment->denda_telat, 0, ',', '.') ?></span>
            </div>
            <div class="amount-row">
                <span>Sudah Dibayar:</span>
                <span>Rp <?= number_format($payment->total_dibayar, 0, ',', '.') ?></span>
            </div>
            <div class="amount-row total-row">
                <span>Sisa Denda:</span>
                <span>Rp <?= number_format($payment->sisa_denda, 0, ',', '.') ?></span>
            </div>
        </div>
        
        <?php if (!empty($payment->payment_history)): ?>
        <div class="riwayat">
            <h4 style="margin: 10px 0;">Riwayat Pembayaran:</h4>
            <?php foreach ($payment->payment_history as $history): ?>
            <div class="info-row">
                <span><?= date('d/m/Y H:i', strtotime($history->created_at)) ?></span>
                <span>
                    Rp <?= number_format($history->jumlah_dibayar, 0, ',', '.') ?>
                    <small>(<?= ucfirst($history->metode_pembayaran) ?>)</small>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>Terima kasih telah melakukan pembayaran denda</p>
            <p>Barang yang rusak/hilang akan diganti dengan yang baru</p>
        </div>
        
        <div class="signature">
            <div class="signature-line">
                <p>Peminjam,</p>
                <br><br>
                <p><u><?= $payment->nama_peminjam ?></u></p>
            </div>
            <div class="signature-line">
                <p>Petugas,</p>
                <br><br>
                <p><u><?= $petugas_name ?></u></p>
            </div>
        </div>
    </div>
    
    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>