<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    :root {
        --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        --accent-color: #0ea5e9;
        --success-color: #10b981;
        --bg-color: #f1f5f9;
    }

    .registration-body {
        background-color: var(--bg-color);
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 80px 0;
        color: #1e293b;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .main-header {
        text-align: center;
        margin-bottom: 80px;
    }

    .main-header h1 {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(to right, #0f172a, #0ea5e9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
    }

    /* Timeline Styling */
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 31px;
        top: 0;
        width: 4px;
        height: 100%;
        background: #e2e8f0;
        border-radius: 10px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 50px;
        padding-left: 80px;
    }

    .timeline-dot {
        position: absolute;
        left: 0;
        top: 0;
        width: 66px;
        height: 66px;
        background: white;
        border: 6px solid var(--bg-color);
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        z-index: 2;
        transition: 0.3s;
    }

    .timeline-item:hover .timeline-dot {
        background: var(--accent-color);
        transform: rotate(15deg);
    }

    .timeline-dot i {
        font-size: 1.5rem;
        color: var(--accent-color);
    }

    .timeline-item:hover .timeline-dot i {
        color: white;
    }

    .timeline-content {
        background: white;
        padding: 35px;
        border-radius: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid rgba(226, 232, 240, 0.5);
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .timeline-content:hover {
        transform: translateX(15px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border-left: 8px solid var(--accent-color);
    }

    .timeline-content h3 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 12px;
        color: #0f172a;
    }

    .timeline-content p {
        color: #64748b;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    /* Floating Info Panel */
    .floating-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin-top: 100px;
    }

    .info-card {
        background: var(--primary-gradient);
        padding: 40px;
        border-radius: 40px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .info-card::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .info-card h4 {
        font-size: 1.6rem;
        margin-bottom: 20px;
        color: var(--accent-color);
    }

    .list-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .icon-check {
        width: 24px;
        height: 24px;
        background: var(--success-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
    }

    @media (max-width: 768px) {
        .floating-info { grid-template-columns: 1fr; }
        .main-header h1 { font-size: 2.2rem; }
        .timeline::before { left: 21px; }
        .timeline-dot { width: 46px; height: 46px; left: 0; }
        .timeline-item { padding-left: 60px; }
    }
</style>

<div class="registration-body">
    <div class="container">
        <header class="main-header">
            <h1>Patient Journey</h1>
            <p>Langkah mudah mendapatkan layanan kesehatan prima di RSU Sehat Sejahtera</p>
        </header>

        <div class="timeline">
            <!-- Step 1 -->
            <div class="timeline-item">
                <div class="timeline-dot">⚡</div>
                <div class="timeline-content">
                    <h3>Check-in & Antrean Mandiri</h3>
                    <p>Gunakan mesin KiosK canggih kami di lobby utama. Cukup masukkan nomor rekam medis atau scan QR Code pendaftaran online Anda untuk mendapatkan nomor urut pelayanan secara otomatis.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="timeline-item">
                <div class="timeline-dot">📑</div>
                <div class="timeline-content">
                    <h3>Validasi Data & Admisi</h3>
                    <p>Menuju loket admisi yang nyaman. Petugas ramah kami akan membantu verifikasi dokumen identitas dan penjaminan (BPJS/Asuransi Swasta) dengan proses yang cepat tanpa birokrasi berbelit.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="timeline-item">
                <div class="timeline-dot">🩺</div>
                <div class="timeline-content">
                    <h3>Pemeriksaan Tanda Vital</h3>
                    <p>Sebelum bertemu dokter, perawat kami akan melakukan skrining awal seperti tekanan darah, suhu tubuh, dan berat badan di ruang pra-pemeriksaan yang higienis.</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="timeline-item">
                <div class="timeline-dot">👨‍⚕️</div>
                <div class="timeline-content">
                    <h3>Konsultasi Spesialis</h3>
                    <p>Diskusi mendalam dengan dokter spesialis pilihan Anda di ruang konsultasi yang privat dan modern. Kami mengutamakan kenyamanan dan ketepatan diagnosa pasien.</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="timeline-item">
                <div class="timeline-dot">💊</div>
                <div class="timeline-content">
                    <h3>Farmasi & Pembayaran</h3>
                    <p>Ambil resep obat Anda di apotek terpadu kami. Sistem pembayaran kami mendukung berbagai metode cashless (QRIS, Kartu Kredit/Debit) untuk kemudahan transaksi Anda.</p>
                </div>
            </div>
        </div>

        <div class="floating-info">
            <div class="info-card">
                <h4>Persiapan Dokumen</h4>
                <div class="list-item"><div class="icon-check">✓</div> KTP / Paspor Original</div>
                <div class="list-item"><div class="icon-check">✓</div> Kartu Asuransi / BPJS</div>
                <div class="list-item"><div class="icon-check">✓</div> Surat Rujukan Digital</div>
                <div class="list-item"><div class="icon-check">✓</div> Aplikasi Mobile RSU Sehat</div>
            </div>

            <div class="info-card" style="background: white; border: 2px solid #e2e8f0;">
                <h4 style="color: #0f172a;">Priority Service</h4>
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Pasien Lansia (>65 thn), Ibu Hamil, dan Disabilitas akan mendapatkan jalur prioritas tanpa perlu mengantre lama di setiap tahapan layanan.</p>
                <div style="margin-top: 20px; color: var(--accent-color); font-weight: 700;">#KamiPeduliSesama</div>
            </div>
        </div>
    </div>
</div>