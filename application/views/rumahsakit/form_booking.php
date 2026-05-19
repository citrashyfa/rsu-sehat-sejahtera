<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --royal-navy: #002347;
            --royal-gold: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            --gold-solid: #c5a059;
            --emerald-islamic: #065f46;
            --soft-bg: #f1f5f9;
            --text-dark: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            background: var(--soft-bg);
            color: var(--text-dark);
        }

        .page-wrapper {
            background: linear-gradient(135deg, #001529 0%, #002347 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }

        /* Ornamen Background */
        .page-wrapper::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(197, 160, 89, 0.1) 0%, transparent 70%);
            top: -100px;
            right: -100px;
        }

        .container {
            width: 100%;
            max-width: 850px;
            position: relative;
            z-index: 10;
        }

        /* Card Mewah */
        .form-card-mewah {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 40px;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header Banner */
        .form-banner-islami {
            background: var(--royal-navy);
            color: #fff;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            border-bottom: 5px solid var(--gold-solid);
        }

        .arabic-text {
            font-family: 'Amiri', serif;
            font-size: 2.2rem;
            background: var(--royal-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .form-banner-islami h2 {
            margin: 0;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 1.8rem;
        }

        /* Body Form */
        .form-body-rapi {
            padding: 50px;
            background: url('https://www.transparenttextures.com/patterns/white-diamond.png');
        }

        .row-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 25px;
        }

        .col-12 { grid-column: span 12; }
        .col-6 { grid-column: span 6; }

        /* Label */
        .label-premium {
            font-weight: 700;
            color: var(--royal-navy);
            margin-bottom: 10px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .label-premium i {
            margin-right: 10px;
            color: var(--gold-solid);
        }

        /* Input Styles */
        .input-premium {
            width: 100%;
            padding: 16px 20px;
            border-radius: 15px;
            border: 2px solid #e2e8f0;
            background: #fff;
            transition: 0.3s;
            font-size: 0.95rem;
            font-family: inherit;
            box-sizing: border-box;
        }

        .input-premium:focus {
            border-color: var(--gold-solid);
            outline: none;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.2);
        }

        /* Box Kamar Readonly */
        .readonly-box {
            background: #f8fafc;
            border: 2px solid var(--royal-navy);
            color: var(--royal-navy);
            padding: 16px 20px;
            border-radius: 15px;
            font-weight: 800;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .readonly-box span {
            background: var(--royal-gold);
            color: var(--royal-navy);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            text-transform: uppercase;
        }

        /* Button */
        .btn-konfirmasi-mewah {
            background: var(--royal-navy);
            color: #fff;
            width: 100%;
            padding: 20px;
            border-radius: 18px;
            border: none;
            font-weight: 800;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.4s;
            margin-top: 30px;
            box-shadow: 0 10px 25px rgba(0, 35, 71, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .btn-konfirmasi-mewah:hover {
            transform: translateY(-5px);
            background: var(--emerald-islamic);
            box-shadow: 0 20px 40px rgba(6, 95, 70, 0.3);
        }

        .info-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 0.8rem;
            color: #64748b;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .col-6 { grid-column: span 12; }
            .form-body-rapi { padding: 30px; }
            .form-banner-islami h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="container">
        <div class="form-card-mewah">
            
            <div class="form-banner-islami">
                <div class="arabic-text">اللَّهُمَّ رَبَّ النَّاسِ أَذْهِبِ الْبَأْسَ اشْفِهِ</div>
                <h2>Reservasi Kamar Rawat Inap</h2>
                <p style="opacity: 0.7; font-weight: 300; font-size: 0.9rem; margin-top: 5px;">Layanan Kesehatan Berbasis Nilai Islami & Profesional</p>
            </div>

            <div class="form-body-rapi">
                <form action="<?= base_url('rumahsakit/proses_booking'); ?>" method="POST">
                    
                    <div class="row-grid">
                        
                        <div class="col-12 mb-2">
                            <label class="label-premium"><i class="fas fa- concierge-bell"></i> Ruangan Yang Anda Pilih</label>
                            <div class="readonly-box">
                                <?= ucwords(str_replace('-', ' ', $this->uri->segment(3))); ?>
                                <span>Selected Room</span>
                            </div>
                            <input type="hidden" name="nama_kamar" value="<?= str_replace('-', ' ', $this->uri->segment(3)); ?>">
                        </div>

                        <div class="col-6">
                            <label class="label-premium"><i class="fas fa-user-injured"></i> Nama Lengkap Pasien</label>
                            <input type="text" name="nama_pasien" class="input-premium" placeholder="Masukkan nama pasien..." required>
                        </div>

                        <div class="col-6">
                            <label class="label-premium"><i class="fas fa-id-card"></i> Nomor NIK Pasien</label>
                            <input type="number" name="nik" class="input-premium" placeholder="16 Digit NIK KTP" required>
                        </div>

                        <div class="col-6">
                            <label class="label-premium"><i class="fab fa-whatsapp"></i> Nomor WhatsApp Aktif</label>
                            <input type="text" name="hp" class="input-premium" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <div class="col-6">
                            <label class="label-premium"><i class="fas fa-calendar-alt"></i> Tanggal Rencana Masuk</label>
                            <input type="date" name="tgl_masuk" class="input-premium" required>
                        </div>

                        <div class="col-12">
                            <label class="label-premium"><i class="fas fa-notes-medical"></i> Catatan Medis / Permintaan Khusus</label>
                            <textarea name="pesan" class="input-premium" rows="3" placeholder="Contoh: Perlu kursi roda, alergi obat tertentu, dsb (Opsional)"></textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn-konfirmasi-mewah">
                        KONFIRMASI RESERVASI <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="info-footer">
                        <i class="fas fa-shield-alt" style="color: var(--emerald-islamic);"></i>
                        Data Anda aman dan terenkripsi. Petugas admin kami akan segera menghubungi Anda dalam kurun waktu 15-30 menit untuk proses finalisasi.
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>