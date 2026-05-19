<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket | RSU Sehat Sejahtera</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .ticket { background: white; width: 380px; border-radius: 35px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; text-align: center; }
        .ticket-header { background: #0f172a; color: white; padding: 40px 20px; }
        .number { font-size: 4.5rem; font-weight: 800; color: #3b82f6; display: block; margin: 10px 0; }
        .ticket-body { padding: 30px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.9rem; border-bottom: 1px dashed #e2e8f0; padding-bottom: 8px; }
        .value { font-weight: 700; color: #0f172a; }
        .qr-area { margin: 25px 0; background: #fff; padding: 15px; border-radius: 20px; border: 1px solid #f1f5f9; }
        .btn-print { display: block; width: 100%; padding: 18px; background: #3b82f6; color: white; text-decoration: none; border-radius: 15px; font-weight: 800; margin-top: 10px; }
    </style>
</head>
<body>
<div class="ticket">
    <div class="ticket-header">
        <span style="letter-spacing: 2px; font-size: 0.7rem; opacity: 0.8; text-transform: uppercase;">Nomor Antrean Anda</span>
        <span class="number"><?= $nomor_antrean; ?></span>
        <div style="font-weight: 700; font-size: 1.1rem;"><?= $poli; ?> (<?= $kamar; ?>)</div>
    </div>
    <div class="ticket-body">
        <div class="info-row"><span>Dokter</span><span class="value"><?= $dokter; ?></span></div>
        <div class="info-row"><span>Tanggal</span><span class="value"><?= date('d F Y', strtotime($tgl_kunjungan)); ?></span></div>
        <div class="info-row"><span>Sesi</span><span class="value"><?= $sesi; ?></span></div>
        <div class="info-row"><span>Metode</span><span class="value"><?= $pembayaran; ?></span></div>

        <div class="qr-area">
            <?php 
                $qrContent = "ANTREAN:".$nomor_antrean."|POLI:".$poli."|TGL:".$tgl_kunjungan;
                $googleChartAPI = "https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=" . urlencode($qrContent);
            ?>
            <img src="<?= $googleChartAPI; ?>" alt="QR Antrean">
            <p style="font-size: 0.7rem; color: #94a3b8; margin-top: 10px;">Tunjukkan QR Code ini ke petugas pendaftaran</p>
        </div>

        <a href="javascript:window.print()" class="btn-print">Cetak / Simpan PDF</a>
        <a href="<?= base_url('RumahSakit'); ?>" style="display:block; margin-top:15px; color:#64748b; text-decoration:none; font-size:0.8rem; font-weight:700;">Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>