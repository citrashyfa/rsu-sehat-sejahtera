<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary: #0f172a;
        --secondary: #3b82f6;
        --accent: #f59e0b;
        --bg: #f8fafc;
        --card-bg: #ffffff;
    }

    .guide-body {
        background-color: var(--bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 60px 0;
        color: var(--primary);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .hero-section {
        text-align: center;
        margin-bottom: 50px;
    }

    .hero-section h1 {
        font-size: 3rem;
        font-weight: 800;
        letter-spacing: -1.5px;
        margin-bottom: 15px;
    }

    .hero-section p {
        color: #64748b;
        font-size: 1.1rem;
    }

    /* Bento Grid Layout */
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: auto auto;
        gap: 20px;
    }

    .bento-item {
        background: var(--card-bg);
        border-radius: 32px;
        padding: 35px;
        border: 1px solid #e2e8f0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .bento-item:hover {
        transform: scale(1.02);
        box-shadow: 0 30px 60px -12px rgba(0,0,0,0.08);
        border-color: var(--secondary);
    }

    /* Span classes for Bento */
    .col-2 { grid-column: span 2; }
    .row-2 { grid-row: span 2; }

    .icon-box {
        width: 50px;
        height: 50px;
        background: #eff6ff;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    .bento-item h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .bento-item p {
        color: #64748b;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Custom Styles for Specific Cards */
    .highlight-card {
        background: var(--primary);
        color: white;
    }

    .highlight-card p { color: #94a3b8; }

    .visiting-hours {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .hour-badge {
        background: #f1f5f9;
        padding: 10px 15px;
        border-radius: 12px;
        text-align: center;
    }

    .hour-badge span {
        display: block;
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 700;
        color: var(--secondary);
    }

    .hour-badge b { font-size: 0.9rem; }

    .rules-list {
        list-style: none;
        padding: 0;
        margin-top: 15px;
    }

    .rules-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .bullet {
        width: 6px;
        height: 6px;
        background: var(--accent);
        border-radius: 50%;
    }

    @media (max-width: 1024px) {
        .bento-grid { grid-template-columns: repeat(2, 1fr); }
        .col-2 { grid-column: span 2; }
    }

    @media (max-width: 600px) {
        .bento-grid { grid-template-columns: 1fr; }
        .col-2 { grid-column: span 1; }
        .hero-section h1 { font-size: 2.2rem; }
    }
</style>

<div class="guide-body">
    <div class="container">
        <header class="hero-section">
            <h1>Patient Guide</h1>
            <p>Segala hal yang perlu Anda ketahui untuk pengalaman perawatan yang nyaman.</p>
        </header>

        <div class="bento-grid">
            <!-- Waktu Berkunjung (Besar) -->
            <div class="bento-item col-2 highlight-card">
                <div class="icon-box" style="background: rgba(255,255,255,0.1);">⏰</div>
                <h3>Waktu Berkunjung (Jam Besuk)</h3>
                <p>Kami memahami dukungan keluarga sangat penting untuk pemulihan, namun ketenangan pasien adalah prioritas utama kami.</p>
                <div class="visiting-hours">
                    <div class="hour-badge" style="background: rgba(255,255,255,0.05);">
                        <span>Sesi Pagi</span>
                        <b>11:00 - 13:00 WIB</b>
                    </div>
                    <div class="hour-badge" style="background: rgba(255,255,255,0.05);">
                        <span>Sesi Sore</span>
                        <b>17:00 - 19:00 WIB</b>
                    </div>
                    <div class="hour-badge" style="background: rgba(255,255,255,0.05);">
                        <span>Akhir Pekan</span>
                        <b>10:00 - 19:00 WIB</b>
                    </div>
                </div>
            </div>

            <!-- Barang Bawaan -->
            <div class="bento-item row-2">
                <div class="icon-box">🎒</div>
                <h3>Perlengkapan Pasien</h3>
                <p>Barang yang disarankan untuk dibawa saat rawat inap:</p>
                <ul class="rules-list">
                    <li><div class="bullet"></div> Pakaian ganti secukupnya</li>
                    <li><div class="bullet"></div> Perlengkapan mandi pribadi</li>
                    <li><div class="bullet"></div> Sandal yang tidak licin</li>
                    <li><div class="bullet"></div> Obat-obatan yang sedang dikonsumsi</li>
                    <li><div class="bullet"></div> Pengisi daya (charger) ponsel</li>
                </ul>
                <p style="margin-top: 15px; font-size: 0.8rem; color: #ef4444;">* Mohon tidak membawa barang berharga berlebih.</p>
            </div>

            <!-- Hak & Kewajiban -->
            <div class="bento-item">
                <div class="icon-box">🛡️</div>
                <h3>Hak Pasien</h3>
                <p>Mendapatkan informasi mengenai diagnosa, tata cara tindakan medis, dan biaya pelayanan secara transparan.</p>
            </div>

            <!-- Tata Tertib -->
            <div class="bento-item col-2">
                <div class="icon-box">🚫</div>
                <h3>Larangan & Tata Tertib</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <ul class="rules-list">
                        <li><div class="bullet"></div> Dilarang merokok di area RS</li>
                        <li><div class="bullet"></div> Maksimal 2 pendamping</li>
                        <li><div class="bullet"></div> Anak <12 thn dilarang masuk</li>
                    </ul>
                    <ul class="rules-list">
                        <li><div class="bullet"></div> Menjaga ketenangan suara</li>
                        <li><div class="bullet"></div> Dilarang mengambil foto/video</li>
                        <li><div class="bullet"></div> Menjaga kebersihan fasilitas</li>
                    </ul>
                </div>
            </div>

            <!-- Fasilitas Kamar -->
            <div class="bento-item">
                <div class="icon-box">🏨</div>
                <h3>Fasilitas Kamar</h3>
                <p>Smart TV, Nurse Call 24 Jam, WiFi Kecepatan Tinggi, dan Kamar Mandi Dalam yang higienis.</p>
            </div>
            
            <!-- Konsumsi -->
            <div class="bento-item col-4" style="background: linear-gradient(90deg, #3b82f6, #60a5fa); color: white; text-align: center; border: none;">
                <h3 style="margin-bottom: 5px;">Butuh Bantuan Mendesak?</h3>
                <p style="color: rgba(255,255,255,0.9);">Hubungi pusat bantuan pasien kami di ekstensi <b>001</b> dari telepon kamar Anda.</p>
            </div>
        </div>
    </div>
</div>