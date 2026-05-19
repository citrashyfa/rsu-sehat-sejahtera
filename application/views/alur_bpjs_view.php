<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Experience | Alur BPJS RSU Sehat Sejahtera</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #00b894;
            --accent: #0984e3;
            --bg: #0f172a;
            --glass: rgba(255, 255, 255, 0.03);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            background-color: var(--bg);
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        /* Ambient Background */
        .ambient-light {
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0, 184, 148, 0.1) 0%, transparent 70%);
            top: -200px;
            left: -200px;
            z-index: -1;
        }

        header {
            text-align: center;
            margin-bottom: 60px;
        }

        header h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(to right, #fff, var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        /* Horizontal Layout */
        .horizontal-timeline {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            max-width: 1300px;
            padding: 40px;
            position: relative;
        }

        /* Garis penghubung di belakang */
        .horizontal-timeline::before {
            content: '';
            position: absolute;
            top: 90px;
            left: 100px;
            right: 100px;
            height: 2px;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.1), transparent);
            z-index: 0;
        }

        .step-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 1;
            min-width: 250px;
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 25px;
            color: var(--primary);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .step-item:hover .icon-circle {
            transform: translateY(-10px) rotate(10deg);
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0, 184, 148, 0.3);
        }

        .step-content h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .step-content p {
            font-size: 0.95rem;
            color: #94a3b8;
            line-height: 1.6;
            padding: 0 10px;
        }

        .step-number {
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--primary);
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .actions {
            margin-top: 80px;
            display: flex;
            gap: 20px;
        }

        .btn-premium {
            padding: 15px 35px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-main { background: #fff; color: var(--bg); }
        .btn-side { background: var(--glass); color: #fff; border: 1px solid rgba(255,255,255,0.1); }

        .btn-premium:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        /* Responsif untuk HP agar jadi vertikal otomatis */
        @media (max-width: 1000px) {
            .horizontal-timeline { flex-direction: column; gap: 50px; }
            .horizontal-timeline::before { display: none; }
        }
    </style>
</head>
<body>

    <div class="ambient-light"></div>

    <header>
        <h1>Alur Layanan Pasien</h1>
        <p style="color: #64748b;">Proses Terintegrasi RSU Sehat Sejahtera</p>
    </header>

    <div class="horizontal-timeline">
        
        <div class="step-item">
            <div class="step-number">Langkah 01</div>
            <div class="icon-circle">
                <i class="fa-solid fa-hospital-user"></i>
            </div>
            <div class="step-content">
                <h3>FKTP Rujukan</h3>
                <p>Kunjungi Puskesmas atau Klinik asal untuk mendapatkan surat rujukan medis resmi.</p>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">Langkah 02</div>
            <div class="icon-circle">
                <i class="fa-solid fa-id-card-clip"></i>
            </div>
            <div class="step-content">
                <h3>Pendaftaran</h3>
                <p>Validasi Kartu BPJS, KTP, dan Rujukan Anda di loket pendaftaran rumah sakit kami.</p>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">Langkah 03</div>
            <div class="icon-circle">
                <i class="fa-solid fa-file-circle-check"></i>
            </div>
            <div class="step-content">
                <h3>Penerbitan SEP</h3>
                <p>Proses verifikasi data untuk penerbitan Surat Eligibilitas Peserta secara instan.</p>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">Langkah 04</div>
            <div class="icon-circle">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <div class="step-content">
                <h3>Poli Spesialis</h3>
                <p>Menuju ruang tunggu poliklinik untuk mendapatkan penanganan dari dokter spesialis.</p>
            </div>
        </div>

    </div>

    <div class="actions">
        <a href="<?= base_url(); ?>" class="btn-premium btn-main">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="<?= base_url('assets/dokumen/tata_kelola.pdf'); ?>" target="_blank" class="btn-premium btn-side">
            <i class="fa-solid fa-download"></i> Panduan PDF
        </a>
    </div>

</body>
</html>