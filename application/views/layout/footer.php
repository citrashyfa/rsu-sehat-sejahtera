<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-info">
            <div class="brand-text-footer">
                <div class="top-text-f" style="color: #CD853F !important;">Rumah Sakit Umum</div>
                <div class="bottom-text-f" style="color: #2ecc71 !important;">Sehat Sejahtera</div>
            </div>
            <p>Jl. Kesehatan No. 123, Kota Sejahtera. Melayani masyarakat dengan kasih dan profesionalisme tinggi.</p>
            <div class="social-icons">
                <a href="#" style="text-decoration: none;"><span title="Facebook">🔵</span></a>
                <a href="#" style="text-decoration: none;"><span title="Instagram">📸</span></a>
                <a href="#" style="text-decoration: none;"><span title="YouTube">📺</span></a>
            </div>
        </div>
        
        <div class="footer-links">
            <h4>Link Cepat</h4>
            <div class="footer-line"></div>
            <ul>
                <li><a href="<?= base_url('RumahSakit/register'); ?>">Pendaftaran</a></li>
                <li><a href="<?= base_url('RumahSakit/semua_jadwal'); ?>">Jadwal Dokter</a></li>
                <li><a href="<?= base_url('RumahSakit/karir'); ?>">Karir</a></li>
                <li><a href="<?= base_url('RumahSakit/hubungi_kami'); ?>">Kontak</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h4>Hubungi Kami</h4>
            <div class="footer-line"></div>
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <div>
                    <strong>Emergency:</strong><br>
                    <a href="tel:0211234567" style="color: #ff4d4d; font-weight: 800; text-decoration: none;">(021) 1234-567</a>
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📧</span>
                <div>
                    <strong>Email:</strong><br>
                    info@rssehatsejahtera.com
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📍</span>
                <div>
                    <strong>Lokasi:</strong><br>
                    <a href="<?= base_url('RumahSakit/hubungi_kami'); ?>" style="color: #2ecc71; text-decoration: underline;">Lihat di Google Maps</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 **RS Sehat Sejahtera**. All Rights Reserved.</p>
    </div>
</footer>

<style>
    /* Global Footer Style */
    .main-footer {
        background-color: #001a33; /* Background Navy Bongker */
        padding: 80px 0 0 0;
        border-top: 4px solid #2ecc71; 
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #ffffff;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.2fr;
        gap: 50px;
        padding: 0 20px 60px 20px;
    }

    .brand-text-footer {
        margin-bottom: 20px;
    }

    /* Paksa warna cokelat */
    .top-text-f { 
        font-size: 1.1rem; 
        font-weight: 700; 
        text-transform: uppercase; 
        color: #CD853F !important; /* Cokelat Peru */
    }

    /* Paksa warna hijau */
    .bottom-text-f { 
        font-size: 2.2rem; 
        font-weight: 800; 
        letter-spacing: -1px; 
        line-height: 1.2;
        color: #2ecc71 !important; /* Hijau Emerald */
    }

    .footer-info p { color: #cbd5e1; line-height: 1.6; margin-bottom: 25px; }

    .footer-links h4, .footer-contact h4 {
        font-size: 1.2rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 10px;
    }

    .footer-line {
        width: 40px;
        height: 4px;
        background: #CD853F; /* Garis Cokelat */
        border-radius: 2px;
        margin-bottom: 25px;
    }

    .footer-links ul { list-style: none; padding: 0; }
    .footer-links li { margin-bottom: 15px; }
    .footer-links a {
        text-decoration: none;
        color: #cbd5e1;
        font-weight: 500;
        transition: 0.3s;
    }

    .footer-links a:hover { 
        color: #2ecc71; 
        padding-left: 8px; 
    }

    .contact-item { display: flex; gap: 15px; margin-bottom: 20px; color: #cbd5e1; }
    .contact-icon { font-size: 1.2rem; }

    .footer-bottom {
        background: #000d1a;
        color: #94a3b8;
        padding: 25px 0;
        text-align: center;
        font-size: 0.9rem;
    }

    @media (max-width: 900px) {
        .footer-container { grid-template-columns: 1fr; gap: 40px; text-align: center; }
        .footer-line { margin: 0 auto 25px auto; }
        .contact-item { justify-content: center; text-align: left; }
    }
</style>