<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary: #0f172a;
        --secondary: #3b82f6;
        --success: #22c55e;
        --emergency: #ef4444;
    }

    .support-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 20px;
    }

    .support-container {
        width: 100%;
        max-width: 900px;
        text-align: center;
        z-index: 10;
        animation: fadeIn 0.8s ease-out;
    }

    .support-header { margin-bottom: 50px; color: white; }
    .support-header h1 { font-size: 3rem; font-weight: 800; letter-spacing: -2px; margin-bottom: 10px; }
    .support-header p { opacity: 0.8; font-size: 1.1rem; }

    .support-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .support-card {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px 30px;
        border-radius: 35px;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .support-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.5);
        background: #fff;
    }

    .icon-box {
        width: 80px;
        height: 80px;
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 25px;
        transition: 0.3s;
    }

    /* Styling Spesifik Card */
    .card-wa .icon-box { background: rgba(34, 197, 94, 0.1); color: var(--success); }
    .card-wa:hover .icon-box { background: var(--success); color: white; }

    .card-mail .icon-box { background: rgba(59, 130, 246, 0.1); color: var(--secondary); }
    .card-mail:hover .icon-box { background: var(--secondary); color: white; }

    .card-call .icon-box { background: rgba(239, 68, 68, 0.1); color: var(--emergency); }
    .card-call:hover .icon-box { background: var(--emergency); color: white; }

    .support-card h3 { color: var(--primary); font-weight: 800; margin-bottom: 10px; font-size: 1.3rem; }
    .support-card p { color: #64748b; font-size: 0.9rem; line-height: 1.5; }

    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        background: #f1f5f9;
        color: #64748b;
    }

    .online { background: #dcfce7; color: #166534; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 850px) {
        .support-grid { grid-template-columns: 1fr; }
        .support-header h1 { font-size: 2.2rem; }
    }
</style>

<div class="support-page">
    <div class="support-container">
        <div class="support-header">
            <h1>Butuh Bantuan?</h1>
            <p>Pilih kanal komunikasi yang paling nyaman bagi Anda.</p>
        </div>

        <div class="support-grid">
            <a href="https://wa.me/628123456789?text=Halo%20RSU%20Sehat%20Sejahtera,%20saya%20butuh%20bantuan..." target="_blank" class="support-card card-wa">
                <span class="status-badge online">Fast Response</span>
                <div class="icon-box">💬</div>
                <h3>WhatsApp</h3>
                <p>Chat langsung dengan Customer Service kami (24 Jam).</p>
            </a>

            <a href="mailto:support@rsusehatsejahtera.com" class="support-card card-mail">
                <span class="status-badge">Official</span>
                <div class="icon-box">✉️</div>
                <h3>Email Support</h3>
                <p>Kirim pertanyaan detail atau keluhan administratif.</p>
            </a>

            <a href="tel:0211500911" class="support-card card-call">
                <span class="status-badge" style="background: #fee2e2; color: #991b1b;">Emergency</span>
                <div class="icon-box">📞</div>
                <h3>Call Center</h3>
                <p>Layanan telepon darurat dan pendaftaran cepat via suara.</p>
            </a>
        </div>

        <div style="margin-top: 50px; color: rgba(255,255,255,0.6); font-size: 0.9rem;">
            <p>RSU Sehat Sejahtera - Melayani dengan Hati dan Teknologi</p>
        </div>
    </div>
</div>