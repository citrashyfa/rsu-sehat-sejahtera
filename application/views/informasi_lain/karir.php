<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --navy-dark: #0f172a;
        --navy-light: #1e293b;
        --blue-primary: #3b82f6;
        --blue-gradient: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        --wa-green: #25d366;
        --wa-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --slate: #64748b;
        --light-bg: #f8fafc;
        --border-color: rgba(226, 232, 240, 0.8);
    }

    .career-wrapper {
        background-color: var(--light-bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding-bottom: 120px;
        color: var(--navy-dark);
    }

    /* Hero Header Section */
    .header-career {
        background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.15), transparent 45%), 
                    linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-light) 100%);
        padding: 140px 20px 160px;
        text-align: center;
        color: white;
        position: relative;
    }

    .header-career h1 { 
        font-size: 3.8rem; 
        font-weight: 800; 
        margin-bottom: 15px; 
        letter-spacing: -2px; 
        line-height: 1.1;
    }
    
    .header-career p { 
        font-size: 1.2rem; 
        opacity: 0.85; 
        max-width: 700px; 
        margin: 0 auto; 
        line-height: 1.7;
    }

    /* Container Utama */
    .career-container { 
        max-width: 1140px; 
        margin: -90px auto 0; 
        padding: 0 20px; 
        position: relative; 
        z-index: 10; 
    }

    /* Grid Benefit/Keunggulan Bekerja */
    .benefit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 60px;
    }

    .benefit-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.02);
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .benefit-icon {
        font-size: 2rem;
        background: #eff6ff;
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: var(--blue-primary);
    }

    .benefit-info h4 { margin: 0 0 4px 0; font-size: 1rem; font-weight: 700; color: var(--navy-dark); }
    .benefit-info p { margin: 0; font-size: 0.85rem; color: var(--slate); }

    /* Pembatas Kategori Loker */
    .section-title-loker {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--navy-dark);
        margin: 50px 0 25px 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title-loker::before {
        content: '';
        display: inline-block;
        width: 6px;
        height: 28px;
        background: var(--blue-primary);
        border-radius: 3px;
    }

    /* Kartu Lowongan Kerja (Job Card) */
    .job-card {
        background: white;
        border-radius: 28px;
        padding: 40px;
        margin-bottom: 25px;
        display: grid;
        grid-template-columns: 85px 1fr auto;
        align-items: start;
        gap: 35px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.02);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .job-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 35px 70px -15px rgba(59, 130, 246, 0.12);
        border-color: rgba(59, 130, 246, 0.4);
    }

    .icon-wrapper {
        width: 85px; 
        height: 85px;
        background: #f8fafc;
        border-radius: 24px;
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 2.6rem;
        transition: all 0.4s ease;
        border: 1px solid #f1f5f9;
        box-shadow: inset 0 -4px 0 rgba(15, 23, 42, 0.03);
    }

    .job-card:hover .icon-wrapper { 
        background: var(--blue-primary); 
        color: white; 
        transform: rotate(-6deg) scale(1.05); 
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
    }

    .details h3 { 
        font-size: 1.6rem; 
        font-weight: 800; 
        margin: 0 0 10px 0; 
        color: var(--navy-dark);
        letter-spacing: -0.5px;
    }
    
    /* Layout Kualifikasi */
    .kualifikasi-box {
        margin-top: 20px;
        background: #fdfdfd;
        border: 1px solid #f1f5f9;
        padding: 20px 25px;
        border-radius: 16px;
    }
    
    .kualifikasi-box text {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--navy-dark);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .kualifikasi-list {
        margin: 0;
        padding-left: 20px;
        color: var(--slate);
        font-size: 0.95rem;
        line-height: 1.7;
    }

    .kualifikasi-list li {
        margin-bottom: 6px;
        position: relative;
    }
    
    .badge-row { 
        display: flex; 
        gap: 10px; 
        margin-bottom: 14px;
    }
    
    .badge {
        padding: 6px 16px; 
        border-radius: 12px; 
        font-size: 0.75rem; 
        font-weight: 700;
        text-transform: uppercase; 
        letter-spacing: 0.8px;
    }
    
    .bg-medis { background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe; }
    .bg-umum { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }

    /* Tombol Pendaftaran (Actions) */
    .actions { 
        display: flex; 
        flex-direction: column; 
        gap: 12px; 
        align-self: center;
        min-width: 220px;
    }

    .btn-wa {
        background: var(--wa-gradient);
        color: white;
        padding: 16px 24px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex; 
        align-items: center; 
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
    }

    .btn-email {
        background: var(--blue-gradient);
        color: white;
        padding: 16px 24px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex; 
        align-items: center; 
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .btn-wa:hover, .btn-email:hover { 
        transform: translateY(-3px); 
    }
    
    .btn-wa:hover { box-shadow: 0 12px 24px rgba(34, 197, 94, 0.35); }
    .btn-email:hover { box-shadow: 0 12px 24px rgba(37, 99, 235, 0.35); }

    /* Alur Pendaftaran Footer Box */
    .alur-box {
        background: white;
        border-radius: 28px;
        padding: 40px;
        margin-top: 60px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.02);
    }

    .alur-box h3 { font-size: 1.4rem; font-weight: 800; margin: 0 0 25px 0; text-align: center; color: var(--navy-dark); }
    
    .alur-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        position: relative;
    }

    .step { text-align: center; }
    .step-num { width: 45px; height: 45px; background: #eff6ff; color: var(--blue-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: 800; font-size: 1.1rem; border: 2px solid #dbeafe; }
    .step h5 { margin: 0 0 5px 0; font-size: 1rem; font-weight: 700; }
    .step p { margin: 0; font-size: 0.85rem; color: var(--slate); line-height: 1.5; }

    @media (max-width: 992px) {
        .job-card { grid-template-columns: 1fr; gap: 20px; }
        .actions { width: 100%; min-width: auto; }
        .icon-wrapper { margin-bottom: 5px; }
    }

    @media (max-width: 768px) {
        .header-career { padding: 100px 20px 120px; }
        .header-career h1 { font-size: 2.6rem; }
        .career-container { margin-top: -60px; }
    }
</style>

<div class="career-wrapper">
    <header class="header-career">
        <h1>Bergabung & Mengabdi</h1>
        <p>Bangun karir profesional Anda bersama RS Sehat Sejahtera. Kami mencari talenta kompeten yang berintegritas tinggi untuk mewujudkan pelayanan kesehatan prima yang tulus dan berorientasi pada pasien.</p>
    </header>

    <div class="career-container">
        
        <div class="benefit-grid">
            <div class="benefit-card">
                <div class="benefit-icon">📈</div>
                <div class="benefit-info">
                    <h4>Jenjang Karir Jelas</h4>
                    <p>Apresiasi performa kerja via promosi berkala.</p>
                </div>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">✨</div>
                <div class="benefit-info">
                    <h4>Lingkungan Islami</h4>
                    <p>Suasana kerja suportif, nyaman, & religius.</p>
                </div>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">🏥</div>
                <div class="benefit-info">
                    <h4>Fasilitas Modern</h4>
                    <p>Didukung infrastruktur medis & IT mutakhir.</p>
                </div>
            </div>
        </div>

        <div class="section-title-loker">Formasi Tenaga Medis & Dokter Spesialis</div>

        <div class="job-card">
            <div class="icon-wrapper">👶</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Spesialis (Sp.A)</span><span class="badge bg-medis">Full Time</span></div>
                <h3>Dokter Spesialis Anak</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan Profesi Dokter Spesialis Anak (Sp.A) dari fakultas kedokteran terakreditasi minimal B.</li>
                        <li>Wajib memiliki Surat Tanda Registrasi (STR) Spesialis yang masih berlaku panjang.</li>
                        <li>Memiliki sertifikat kompetensi penanganan kegawatdaruratan anak (PALS/APLS) menjadi nilai tambah.</li>
                        <li>Penyabar, komunikatif, solutif, serta memiliki pendekatan interpersonal yang baik terhadap anak dan orang tua.</li>
                        <li>Bersedia berkomitmen untuk pengurusan Surat Izin Praktik (SIP) di RS Sehat Sejahtera.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="mailto:hrd@rsusehatsejahtera.com?subject=Lamaran: Dokter Spesialis Anak" class="btn-email">📧 Lamar via Email HRD</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🤰</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Spesialis (Sp.OG)</span><span class="badge bg-medis">Full / Part Time</span></div>
                <h3>Dokter Spesialis Kebidanan & Kandungan</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Lulusan Spesialis Obstetri dan Ginekologi (Sp.OG) dengan latar belakang institusi resmi pemerintah/swasta setara.</li>
                        <li>Memiliki STR aktif yang terdaftar resmi di KKI dan bersedia menempatkan salah satu SIP di RS kami.</li>
                        <li>Mahir serta berpengalaman dalam penanganan persalinan berisiko tinggi dan tindakan operatif kandungan.</li>
                        <li>Memiliki integritas kerja tinggi serta mendukung penuh program pro-ASI eksklusif rumah sakit.</li>
                        <li>Mampu bekerja dalam jadwal sitematis, kolaboratif bersama bidan, serta sigap on-call darurat.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="mailto:hrd@rsusehatsejahtera.com?subject=Lamaran: Dokter Spesialis Obgyn" class="btn-email">📧 Lamar via Email HRD</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🫀</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Spesialis (Sp.JP)</span><span class="badge bg-medis">Full Time</span></div>
                <h3>Dokter Spesialis Jantung & Pembuluh Darah</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan profesi Spesialis Jantung dan Pembuluh Darah (Sp.JP) dari universitas terakreditasi nasional.</li>
                        <li>Memiliki STR dokter spesialis aktif dan dokumen sertifikasi keahlian kardiovaskular penunjang.</li>
                        <li>Menguasai manajemen klinis poliklinik dan interpretasi diagnosis (Echocardiography, Treadmill, EKG).</li>
                        <li>Berpengalaman minimal 1 tahun di rumah sakit tipe C atau B (Fresh graduate dengan performa residensi baik dipersilakan).</li>
                        <li>Disiplin, cepat mengambil keputusan medis taktis, serta ramah dalam melayani keluhan pasien.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="mailto:hrd@rsusehatsejahtera.com?subject=Lamaran: Dokter Spesialis Jantung" class="btn-email">📧 Lamar via Email HRD</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🩺</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Spesialis (Sp.PD)</span><span class="badge bg-medis">Full Time</span></div>
                <h3>Dokter Spesialis Penyakit Dalam</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Lulusan profesi Dokter Spesialis Penyakit Dalam (Sp.PD) berijazah sah dari program studi terakreditasi resmi.</li>
                        <li>Wajib memegang STR aktif dan memiliki komitmen jam praktik poliklinik rawat jalan yang konsisten.</li>
                        <li>Memiliki keahlian kuat dalam penanganan kasus penyakit metabolik-endokrin, gastrointestinal, dan geriatri.</li>
                        <li>Diutamakan bagi kandidat yang memiliki sertifikat ACLS (Advanced Cardiovascular Life Support) aktif.</li>
                        <li>Komunikatif dalam menjelaskan prosedur medis kompleks kepada pasien dewasa maupun lansia.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="mailto:hrd@rsusehatsejahtera.com?subject=Lamaran: Dokter Spesialis Penyakit Dalam" class="btn-email">📧 Lamar via Email HRD</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">👩‍⚕️</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Keperawatan</span><span class="badge bg-medis">Shift Work</span></div>
                <h3>Perawat Divisi Critical Care (IGD & ICU)</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan minimal D3 Keperawatan atau S1 Keperawatan + Profesi Ners.</li>
                        <li>Memiliki STR perawat yang masih aktif (bukan resi pengurusan).</li>
                        <li>Wajib melampirkan sertifikat pelatihan penanganan kritis yang valid (BTCLS / ACLS / ICU Dasar).</li>
                        <li>Mampu melakukan pemasangan alat medis penunjang vital dan mahir membaca monitor pasien.</li>
                        <li>Memiliki ketahanan fisik yang optimal, tanggap darurat tinggi, dan bersedia bekerja dalam sistem 3 shift.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="https://wa.me/628123456789?text=Halo%20HRD%20RS%20Sehat%20Sejahtera,%20saya%20tertarik%20melamar%20lowongan%20Perawat%20IGD/ICU.%20Bagaimana%20prosedur%20pengiriman%20berkasnya?" target="_blank" class="btn-wa">💬 Lamar Cepat via WA</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">💊</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-medis">Farmasi</span><span class="badge bg-medis">Full Time</span></div>
                <h3>Apoteker Farmasi Klinik</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan S1 Farmasi ditambah Surat Kelulusan Profesi Apoteker (Syaf/Apoteker).</li>
                        <li>Memiliki STRA (Surat Tanda Registrasi Apoteker) aktif yang diterbitkan oleh KFN.</li>
                        <li>Memahami sistem manajemen satu pintu perbekalan farmasi, skrining resep, dan konseling obat pasien rawat inap.</li>
                        <li>Jujur, teliti dalam perhitungan dosis, serta mampu mengoperasikan komputer (MS Office & Aplikasi SIMRS).</li>
                        <li>Siap berkoordinasi erat dengan komite medik demi keselamatan peresepan obat pasien.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="mailto:hrd@rsusehatsejahtera.com?subject=Lamaran: Apoteker Utama" class="btn-email">📧 Lamar via Email HRD</a>
            </div>
        </div>


        <div class="section-title-loker">Formasi Tenaga Teknis & Manajemen Umum</div>

        <div class="job-card">
            <div class="icon-wrapper">💻</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-umum">Informatika</span><span class="badge bg-umum">Full Time</span></div>
                <h3>IT Support & Administrator SIMRS</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan minimal D3 atau S1 Teknik Informatika, Sistem Informasi, atau Teknik Komputer.</li>
                        <li>Menguasai konfigurasi jaringan komputer, manajemen bandwidth (Mikrotik, Cisco, VLAN, & Firewall).</li>
                        <li>Berpengalaman mengelola basis data transaksional (MySQL / PostgreSQL Query level menengah).</li>
                        <li>Responsif dalam melakukan troubleshooting hardware printer, jaringan LAN terputus, dan pemeliharaan website.</li>
                        <li>Nilai tambah jika memahami alur modul bridging BPJS Kesehatan pada aplikasi SIMRS.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="https://wa.me/628123456789?text=Halo%20HRD%20RS%20Sehat%20Sejahtera,%20saya%20tertarik%20melamar%20lowongan%20IT%20Support.%20Mohon%20informasi%20berkas%20yang%20harus%20disiapkan." target="_blank" class="btn-wa">💬 Lamar Cepat via WA</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🛡️</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-umum">Keamanan</span><span class="badge bg-umum">Shift Work</span></div>
                <h3>Petugas Keamanan (Security)</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan minimal SMA/SMK atau sederajat dengan usia maksimal 35 tahun pada saat mendaftar.</li>
                        <li>Wajib memegang Ijazah Diksar Gada Pratama resmi dari Kepolisian RI dan Kartu Tanda Anggota (KTA) aktif.</li>
                        <li>Tinggi badan minimal 170 cm, berat badan ideal proporsional, sehat jasmani (bebas narkoba & tidak bertato).</li>
                        <li>Tegas dalam menegakkan aturan jam kunjung RS, jujur, berintegritas, serta mahir menerapkan prinsip 5S (Senyum, Sapa, Salam, Sopan, Santun).</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="https://wa.me/628123456789?text=Halo%20HRD%20RS%20Sehat%20Sejahtera,%20saya%20ingin%20melamar%20posisi%20Security.%20Apakah%20lowongan%20masih%20tersedia?" target="_blank" class="btn-wa">💬 Lamar Cepat via WA</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🚑</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-umum">Operasional</span><span class="badge bg-umum">On Call</span></div>
                <h3>Driver Ambulance Gawat Darurat</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Wajib memiliki Surat Izin Mengemudi minimal SIM A aktif yang sudah berjalan minimal 2 tahun (SIM B1 lebih disukai).</li>
                        <li>Hafal rute jalan utama dan alternatif di wilayah kota serta area rujukan rumah sakit provinsi.</li>
                        <li>Memahami dasar-dasar keselamatan berkendara darurat (*defensive & safety driving* ambulance).</li>
                        <li>Fisik sehat prima, mata normal (tidak buta warna), serta sanggup siaga menerima panggilan tugas darurat tak terduga.</li>
                        <li>Bertanggung jawab penuh atas pengecekan rutin mesin, bahan bakar, dan kebersihan kabin armada medis.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="https://wa.me/628123456789?text=Halo%20HRD%20RS%20Sehat%20Sejahtera,%20saya%20ingin%20mengajukan%20diri%20sebagai%20Driver%20Ambulance%20RS." target="_blank" class="btn-wa">💬 Lamar Cepat via WA</a>
            </div>
        </div>

        <div class="job-card">
            <div class="icon-wrapper">🧹</div>
            <div class="details">
                <div class="badge-row"><span class="badge bg-umum">Sanitasi</span><span class="badge bg-umum">Shift Work</span></div>
                <h3>Cleaning Service & Pramubakti Sanitasi</h3>
                <div class="kualifikasi-box">
                    <text>📋 Kualifikasi Resmi & Dokumen Persyaratan:</text>
                    <ul class="kualifikasi-list">
                        <li>Pendidikan minimal SMP / SMA / SMK atau sederajat, jujur, ramah, dan pekerja keras.</li>
                        <li>Mengetahui tata cara penggunaan alat pembersih mekanis serta bahan kimia disinfektan ruang medis.</li>
                        <li>Paham mengenai konsep dasar pemisahan jenis sampah domestik (kuning/infeksius) dan sampah medis tajam.</li>
                        <li>Memiliki inisiatif tinggi, cekatan, rapi, dan mampu menjaga etika sopan santun di lingkungan pasien.</li>
                        <li>Bersedia mematuhi instruksi pencegahan infeksi nosokomial (PPI) rumah sakit selama bertugas.</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a href="https://wa.me/628123456789?text=Halo%20HRD%20RS%20Sehat%20Sejahtera,%20saya%20bermaksud%20melamar%20pekerjaan%20sebagai%20Cleaning%20Service." target="_blank" class="btn-wa">💬 Lamar Cepat via WA</a>
            </div>
        </div>

        <div class="alur-box">
            <h3>Alur Tahapan Seleksi Rekrutmen</h3>
            <div class="alur-steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <h5>Kirim Berkas</h5>
                    <p>Kirim CV & Dokumen pendukung via Email/WA resmi.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <h5>Seleksi Administrasi</h5>
                    <p>Verifikasi keabsahan ijazah, STR, dan sertifikasi.</p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <h5>Wawancara & Test</h5>
                    <p>Interview kompetensi, psikotes, & kredensial medis.</p>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <h5>MCU & Onboarding</h5>
                    <p>Tes kesehatan akhir dan orientasi lingkungan RS.</p>
                </div>
            </div>
        </div>

    </div>
</div>