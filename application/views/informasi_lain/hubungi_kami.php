<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary: #0f172a;
        --secondary: #3b82f6;
        --accent: #10b981;
        --bg-soft: #f1f5f9;
    }

    .contact-body {
        background-color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 80px 0;
        color: var(--primary);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 50px;
        align-items: start;
    }

    .contact-info-side h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        letter-spacing: -2px;
    }

    .contact-method {
        margin-top: 40px;
    }

    .method-item {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        background: var(--bg-soft);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--secondary);
    }

    .method-text h4 { font-weight: 700; margin-bottom: 5px; }
    .method-text p { color: #64748b; font-size: 0.95rem; }

    /* Form Styling */
    .contact-form-card {
        background: #ffffff;
        padding: 40px;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.03);
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.9rem; }
    
    .form-control {
        width: 100%;
        padding: 15px;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        font-family: inherit;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--secondary);
        background: #fff;
    }

    .btn-send {
        background: var(--primary);
        color: white;
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-send:hover {
        background: var(--secondary);
        transform: translateY(-3px);
    }

    /* Map Styling */
    .map-container {
        margin-top: 60px;
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        height: 400px;
    }

    @media (max-width: 900px) {
        .contact-grid { grid-template-columns: 1fr; }
        .contact-info-side { text-align: center; }
        .method-item { justify-content: center; text-align: left; }
    }
</style>

<div class="contact-body">
    <div class="container">
        <div class="contact-grid">
            
            <!-- Left Side: Info -->
            <div class="contact-info-side">
                <span style="color: var(--secondary); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Contact Us</span>
                <h1>Ada Pertanyaan? Kami Siap Membantu.</h1>
                <p style="color: #64748b; font-size: 1.1rem;">Tim layanan pelanggan kami tersedia 24/7 untuk menjawab pertanyaan medis atau administratif Anda.</p>

                <div class="contact-method">
                    <div class="method-item">
                        <div class="icon-circle">📍</div>
                        <div class="method-text">
                            <h4>Alamat Pusat</h4>
                            <p>Jl. Kesehatan No. 123, Jakarta Selatan, 12345</p>
                        </div>
                    </div>
                    <div class="method-item">
                        <div class="icon-circle">📞</div>
                        <div class="method-text">
                            <h4>Layanan Gawat Darurat</h4>
                            <p>(021) 1234-56789 (Emergency Only)</p>
                        </div>
                    </div>
                    <div class="method-item">
                        <div class="icon-circle">✉️</div>
                        <div class="method-text">
                            <h4>Email Dukungan</h4>
                            <p>halo@rsusehatsejahtera.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="contact-form-card">
                <h3 style="margin-bottom: 25px; font-weight: 700;">Kirim Pesan Langsung</h3>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda...">
                    </div>
                    <div class="form-group">
                        <label>Email Aktif</label>
                        <input type="email" class="form-control" placeholder="nama@email.com">
                    </div>
                    <div class="form-group">
                        <label>Subjek</label>
                        <select class="form-control">
                            <option>Pertanyaan Umum</option>
                            <option>Janji Temu Dokter</option>
                            <option>Kritik & Saran</option>
                            <option>Layanan Asuransi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Pesan Anda</label>
                        <textarea class="form-control" rows="5" placeholder="Tuliskan pesan Anda secara detail..."></textarea>
                    </div>
                    <button type="submit" class="btn-send">Kirim Pesan Sekarang ➝</button>
                </form>
            </div>

        </div>

        <!-- Google Maps -->
        <div class="map-container">
            <!-- Ganti link src di bawah ini dengan link embed dari Google Maps rumah sakit aslimu nanti -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.273873426577!2d106.82200387588!3d-6.227572760989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e4e46046e3%3A0x6b801458e0a29486!2sMega%20Kuningan!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>