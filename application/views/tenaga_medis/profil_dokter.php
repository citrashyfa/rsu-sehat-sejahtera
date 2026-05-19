<style>
    :root {
        --primary-navy: #003366;
        --accent-gold: #fbc02d;
        --soft-bg: #f8fafc;
        --text-slate: #475569;
    }

    .medical-universe {
        background-color: var(--soft-bg);
        padding: 100px 0;
        font-family: 'Poppins', sans-serif;
    }

    /* Judul di Tengah & Keren */
    .hero-header {
        text-align: center;
        margin-bottom: 100px;
    }

    .hero-header h1 {
        color: var(--primary-navy);
        font-weight: 800;
        font-size: 3.5rem;
        text-transform: uppercase;
        letter-spacing: -2px;
        margin-bottom: 20px;
    }

    .hero-header .underline {
        width: 100px;
        height: 5px;
        background: var(--accent-gold);
        margin: 0 auto 30px;
        border-radius: 10px;
    }

    /* Section Poli */
    .poli-container {
        margin-bottom: 80px;
    }

    .poli-title {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-navy);
        margin-bottom: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .poli-title::before, .poli-title::after {
        content: "";
        flex: 1;
        height: 2px;
        background: #e2e8f0;
        margin: 0 20px;
    }

    /* Grid 5 Kolom */
    .doctor-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr); /* Pastikan 5 dokter sebaris */
        gap: 20px;
    }

    /* Card Dokter Mewah */
    .ultra-card {
        background: #fff;
        border-radius: 30px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.4s ease;
        border: 1px solid rgba(0,0,0,0.05);
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .ultra-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px rgba(0,51,102,0.15);
    }

    .avatar-frame {
        width: 120px;
        height: 120px;
        margin: 0 auto 20px;
        position: relative;
    }

    .avatar-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 40px;
        border: 4px solid #fff;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .gender-badge {
        position: absolute;
        top: 0;
        right: 0;
        background: #fff;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .doc-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-navy);
        margin-bottom: 15px;
        min-height: 50px;
    }

    /* Profil Detail Box */
    .profile-details {
        text-align: left;
        background: #f1f5f9;
        padding: 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: var(--text-slate);
    }

    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .detail-item i {
        color: var(--primary-navy);
        width: 20px;
        font-size: 0.9rem;
    }

    .detail-item strong {
        color: var(--primary-navy);
        margin-right: 5px;
    }

    .btn-view {
        margin-top: 20px;
        display: block;
        background: var(--primary-navy);
        color: #fff;
        padding: 10px;
        border-radius: 15px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        transition: 0.3s;
    }

    .btn-view:hover {
        background: var(--accent-gold);
        color: var(--primary-navy);
    }
</style>

<div class="medical-universe">
    <div class="container-fluid px-5">
        
        <div class="hero-header">
            <h1>Expert Medical Team</h1>
            <div class="underline"></div>
            <p class="text-muted">Layanan kesehatan kelas dunia dengan tenaga medis profesional di RSU Sehat Sejahtera.</p>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK JANTUNG</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_jantung = [
                    ['nama' => 'dr. Ahmad Junaedi, Sp.JP', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '15 thn', 'lulusan' => 'Univ. Indonesia'],
                    ['nama' => 'dr. Siska Wahyuni, Sp.JP', 'gender' => '♀️', 'usia' => '38 thn', 'pengalaman' => '10 thn', 'lulusan' => 'Univ. Gadjah Mada'],
                    ['nama' => 'dr. Bambang Heru, Sp.JP', 'gender' => '♂️', 'usia' => '42 thn', 'pengalaman' => '12 thn', 'lulusan' => 'Univ. Airlangga'],
                    ['nama' => 'dr. Dewi Sartika, Sp.JP', 'gender' => '♀️', 'usia' => '35 thn', 'pengalaman' => '8 thn', 'lulusan' => 'Univ. Indonesia'],
                    ['nama' => 'dr. Lukman Hakim, Sp.JP', 'gender' => '♂️', 'usia' => '50 thn', 'pengalaman' => '20 thn', 'lulusan' => 'Univ. Padjadjaran']
                ];

                foreach($dr_jantung as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/jadwal_jantung'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK ANAK</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_anak = [
                    ['nama' => 'dr. Budi Santoso, Sp.A', 'gender' => '♂️', 'usia' => '48 thn', 'pengalaman' => '18 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Siti Maria, Sp.A', 'gender' => '♀️', 'usia' => '40 thn', 'pengalaman' => '11 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Rani Wijaya, Sp.A', 'gender' => '♀️', 'usia' => '35 thn', 'pengalaman' => '6 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Andi Setiawan, Sp.A', 'gender' => '♂️', 'usia' => '43 thn', 'pengalaman' => '14 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Maya Putri, Sp.A', 'gender' => '♀️', 'usia' => '37 thn', 'pengalaman' => '8 thn', 'lulusan' => 'UI (Universitas Indonesia)']
                ];

                foreach($dr_anak as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/jadwal_anak'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK BEDAH UMUM</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_bedah = [
                    ['nama' => 'dr. Hendra Kusuma, Sp.B', 'gender' => '♂️', 'usia' => '50 thn', 'pengalaman' => '20 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Rian Faris, Sp.BA', 'gender' => '♂️', 'usia' => '39 thn', 'pengalaman' => '10 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Surya Utama, Sp.OT', 'gender' => '♂️', 'usia' => '46 thn', 'pengalaman' => '16 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Linda Sari, Sp.B', 'gender' => '♀️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)'],
                    ['nama' => 'dr. Kevin Pratama, Sp.B', 'gender' => '♂️', 'usia' => '34 thn', 'pengalaman' => '5 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)']
                ];

                foreach($dr_bedah as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/jadwal_bedah'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK PENYAKIT DALAM</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_penyakit_dalam = [
                    ['nama' => 'dr. Firman Syah, Sp.PD', 'gender' => '♂️', 'usia' => '47 thn', 'pengalaman' => '16 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Indah Permata, Sp.PD', 'gender' => '♀️', 'usia' => '39 thn', 'pengalaman' => '10 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Gunawan Adi, Sp.PD', 'gender' => '♂️', 'usia' => '55 thn', 'pengalaman' => '25 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Fitri Handayani, Sp.PD', 'gender' => '♀️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)'],
                    ['nama' => 'dr. Agus Setiawan, Sp.PD', 'gender' => '♂️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)']
                ];

                foreach($dr_penyakit_dalam as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK KANDUNGAN (OBGYN)</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_kandungan = [
                    ['nama' => 'dr. Siti Aminah, Sp.OG', 'gender' => '♀️', 'usia' => '44 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Rina Lestari, Sp.OG', 'gender' => '♀️', 'usia' => '41 thn', 'pengalaman' => '12 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Bambang Susilo, Sp.OG', 'gender' => '♂️', 'usia' => '50 thn', 'pengalaman' => '20 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Dewi Sartika, Sp.OG', 'gender' => '♀️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UNHAS (Universitas Hasanuddin)'],
                    ['nama' => 'dr. Anita Wijaya, Sp.OG', 'gender' => '♀️', 'usia' => '46 thn', 'pengalaman' => '17 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)']
                ];

                foreach($dr_kandungan as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK MATA</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_mata = [
                    ['nama' => 'dr. Yoga Pratama, Sp.M', 'gender' => '♂️', 'usia' => '40 thn', 'pengalaman' => '11 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Sari Rejeki, Sp.M', 'gender' => '♀️', 'usia' => '37 thn', 'pengalaman' => '8 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Lukman Hakim, Sp.M', 'gender' => '♂️', 'usia' => '49 thn', 'pengalaman' => '19 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)'],
                    ['nama' => 'dr. Dian Kusuma, Sp.M', 'gender' => '♀️', 'usia' => '43 thn', 'pengalaman' => '14 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Irwan Syah, Sp.M', 'gender' => '♂️', 'usia' => '35 thn', 'pengalaman' => '6 thn', 'lulusan' => 'BRAWIJAYA (Universitas Brawijaya)']
                ];

                foreach($dr_mata as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK THT-KL</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_tht_kl = [
                    ['nama' => 'dr. Hendriawan, Sp.THT-KL', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Nabila Putri, Sp.THT-KL', 'gender' => '♀️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Rizal Fauzi, Sp.THT-KL', 'gender' => '♂️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'UNDAP (Universitas Diponegoro)'],
                    ['nama' => 'dr. Maya Sophia, Sp.THT-KL', 'gender' => '♀️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Taufik Hidayat, Sp.THT-KL', 'gender' => '♂️', 'usia' => '52 thn', 'pengalaman' => '22 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)']
                ];

                foreach($dr_tht_kl as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK SARAF</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_saraf = [
                    ['nama' => 'dr. Anton Wijaya, Sp.N', 'gender' => '♂️', 'usia' => '48 thn', 'pengalaman' => '18 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Grace Monica, Sp.N', 'gender' => '♀️', 'usia' => '40 thn', 'pengalaman' => '11 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Surya Darma, Sp.N', 'gender' => '♂️', 'usia' => '53 thn', 'pengalaman' => '23 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Listiawati, Sp.N', 'gender' => '♀️', 'usia' => '44 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Fadel Muhammad, Sp.N', 'gender' => '♂️', 'usia' => '37 thn', 'pengalaman' => '8 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)']
                ];

                foreach($dr_saraf as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>
                
            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK KULIT KELAMIN</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_kulit = [
                    ['nama' => 'dr. Clarissa Putri, Sp.DVE', 'gender' => '♀️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Rudy Hermawan, Sp.DVE', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Siska Amelia, Sp.DVE', 'gender' => '♀️', 'usia' => '39 thn', 'pengalaman' => '10 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Denny Saputra, Sp.DVE', 'gender' => '♂️', 'usia' => '41 thn', 'pengalaman' => '12 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Nadia Hasan, Sp.DVE', 'gender' => '♀️', 'usia' => '47 thn', 'pengalaman' => '16 thn', 'lulusan' => 'BRAWIJAYA (Universitas Brawijaya)']
                ];

                foreach($dr_kulit as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK GIGI</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_gigi = [
                    ['nama' => 'drg. Anita Putri, Sp.KG', 'gender' => '♀️', 'usia' => '34 thn', 'pengalaman' => '6 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'drg. Budi Hartono, Sp.BM', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '16 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'drg. Citra Lestari, Sp. KG', 'gender' => '♀️', 'usia' => '30 thn', 'pengalaman' => '3 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'drg. Dedi Kurniawan, Sp.Perio', 'gender' => '♂️', 'usia' => '38 thn', 'pengalaman' => '10 thn', 'lulusan' => 'UNDAP (Universitas Diponegoro)'],
                    ['nama' => 'drg. Eka Wahyuni, Sp.KGA', 'gender' => '♀️', 'usia' => '42 thn', 'pengalaman' => '14 thn', 'lulusan' => 'USU (Universitas Sumatera Utara)']
                ];

                foreach($dr_gigi as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK PSIKOLOGI</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_psycho = [
                    ['nama' => 'Sari Rahayu, M.Psi., Psikolog', 'gender' => '♀️', 'usia' => '36 thn', 'pengalaman' => '8 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'Andi Wijaya, M.Psi., Psikolog', 'gender' => '♂️', 'usia' => '40 thn', 'pengalaman' => '12 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'Maya Safitri, M.Psi., Psikolog', 'gender' => '♀️', 'usia' => '33 thn', 'pengalaman' => '5 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'Hendra Kusuma, M.Psi., Psikolog', 'gender' => '♂️', 'usia' => '47 thn', 'pengalaman' => '18 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'Rina Permata, M.Psi., Psikolog', 'gender' => '♀️', 'usia' => '39 thn', 'pengalaman' => '11 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)']
                ];

                foreach($dr_psycho as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK PARU</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_paru = [
                    ['nama' => 'dr. Lukman Hakim, Sp.P', 'gender' => '♂️', 'usia' => '49 thn', 'pengalaman' => '20 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Indah Sari, Sp.P', 'gender' => '♀️', 'usia' => '41 thn', 'pengalaman' => '13 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Faisal Basri, Sp.P', 'gender' => '♂️', 'usia' => '37 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Dewi Sartika, Sp.P', 'gender' => '♀️', 'usia' => '44 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UNHAS (Universitas Hasanuddin)'],
                    ['nama' => 'dr. Agus Darmawan, Sp.P', 'gender' => '♂️', 'usia' => '52 thn', 'pengalaman' => '23 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)']
                ];

                foreach($dr_paru as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK REHABILITASI MEDIK</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_rehab = [
                    ['nama' => 'dr. Rizky Amalia, Sp.KFR', 'gender' => '♀️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Bambang Heru, Sp.KFR', 'gender' => '♂️', 'usia' => '50 thn', 'pengalaman' => '21 thn', 'lulusan' => 'University of Sydney (Australia)'],
                    ['nama' => 'dr. Siti Aminah, Sp.KFR', 'gender' => '♀️', 'usia' => '43 thn', 'pengalaman' => '14 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Hendra Setiawan, Sp.KFR', 'gender' => '♂️', 'usia' => '35 thn', 'pengalaman' => '6 thn', 'lulusan' => 'Kyoto University (Jepang)'],
                    ['nama' => 'dr. Nina Marlina, Sp.KFR', 'gender' => '♀️', 'usia' => '46 thn', 'pengalaman' => '17 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)']
                ];

                foreach($dr_rehab as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK ORTOPEDI</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_ortopedi = [
                    ['nama' => 'dr. Surya Utama, Sp.OT', 'gender' => '♂️', 'usia' => '46 thn', 'pengalaman' => '16 thn', 'lulusan' => 'Heidelberg University (Jerman)'],
                    ['nama' => 'dr. Aris Munandar, Sp.OT', 'gender' => '♂️', 'usia' => '48 thn', 'pengalaman' => '19 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Taufik Ismail, Sp.OT', 'gender' => '♂️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Kevin Pratama, Sp.OT', 'gender' => '♂️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'National University of Singapore (NUS)'],
                    ['nama' => 'dr. Linda Sari, Sp.OT', 'gender' => '♀️', 'usia' => '51 thn', 'pengalaman' => '22 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)']
                ];

                foreach($dr_ortopedi as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK UROLOGI</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_urologi = [
                    ['nama' => 'dr. Joko Susilo, Sp.U', 'gender' => '♂️', 'usia' => '47 thn', 'pengalaman' => '18 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Rani Wijaya, Sp.U', 'gender' => '♀️', 'usia' => '39 thn', 'pengalaman' => '10 thn', 'lulusan' => 'Stanford University (USA)'],
                    ['nama' => 'dr. Ahmad Fadhil, Sp.U', 'gender' => '♂️', 'usia' => '44 thn', 'pengalaman' => '15 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Siska Amelia, Sp.U', 'gender' => '♀️', 'usia' => '37 thn', 'pengalaman' => '8 thn', 'lulusan' => 'University of Melbourne (Australia)'],
                    ['nama' => 'dr. Gunawan Santoso, Sp.U', 'gender' => '♂️', 'usia' => '53 thn', 'pengalaman' => '24 thn', 'lulusan' => 'UNDAP (Universitas Diponegoro)']
                ];

                foreach($dr_urologi as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK GIGI KLINIK</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_gigi = [
                    ['nama' => 'drg. Farhan Zaki, Sp.KG', 'gender' => '♂️', 'usia' => '37 thn', 'pengalaman' => '8 thn', 'lulusan' => 'Tokyo Medical University (Jepang)'],
                    ['nama' => 'drg. Bella Citra, Sp.Perio', 'gender' => '♀️', 'usia' => '41 thn', 'pengalaman' => '12 thn', 'lulusan' => 'University of Hong Kong (Hong Kong)'],
                    ['nama' => 'drg. Dimas Anggara, Sp.Pros', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '16 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'drg. Sheila Dara, Sp.Ort', 'gender' => '♀️', 'usia' => '35 thn', 'pengalaman' => '6 thn', 'lulusan' => 'King s College London (UK)'],
                    ['nama' => 'drg. Yusuf Mansur, Sp.KGA', 'gender' => '♂️', 'usia' => '39 thn', 'pengalaman' => '10 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)']
                ];

                foreach($dr_gigi as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK BEDAH SARAH</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_bedah = [
                    ['nama' => 'dr. Anton Wijaya, Sp.BS', 'gender' => '♂️', 'usia' => '54 thn', 'pengalaman' => '26 thn', 'lulusan' => 'Harvard University (USA)'],
                    ['nama' => 'dr. Grace Monica, Sp.BS', 'gender' => '♀️', 'usia' => '41 thn', 'pengalaman' => '12 thn', 'lulusan' => 'Oxford University (UK)'],
                    ['nama' => 'dr. Fadel Muhammad, Sp.BS', 'gender' => '♂️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Listiawati, Sp.BS', 'gender' => '♀️', 'usia' => '46 thn', 'pengalaman' => '17 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Denny Saputra, Sp.BS', 'gender' => '♂️', 'usia' => '43 thn', 'pengalaman' => '14 thn', 'lulusan' => 'University of Tokyo (Jepang)']
                ];

                foreach($dr_bedah as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK KEBIDANAN</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_kebidanan = [
                    ['nama' => 'dr. Amira Husna, Sp.OG', 'gender' => '♀️', 'usia' => '48 thn', 'pengalaman' => '19 thn', 'lulusan' => 'Harvard University (USA)'],
                    ['nama' => 'dr. Doni Pratama, Sp.OG', 'gender' => '♂️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'University of Auckland (Selandia Baru)'],
                    ['nama' => 'dr. Kartika Sari, Sp.OG', 'gender' => '♀️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Lukman Wijaya, Sp.OG', 'gender' => '♂️', 'usia' => '52 thn', 'pengalaman' => '23 thn', 'lulusan' => 'National Taiwan University (Taiwan)'],
                    ['nama' => 'dr. Nadia Utami, Sp.OG', 'gender' => '♀️', 'usia' => '40 thn', 'pengalaman' => '11 thn', 'lulusan' => 'University of Malaya (Malaysia)']
                ];

                foreach($dr_kebidanan as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK UMUM</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_umum = [
                    ['nama' => 'dr. Budi Santoso', 'gender' => '♂️', 'usia' => '54 thn', 'pengalaman' => '26 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Siti Maria', 'gender' => '♀️', 'usia' => '41 thn', 'pengalaman' => '12 thn', 'lulusan' => 'UGM (Univ. Gadjah Mada)'],
                    ['nama' => 'dr. Andi Prasetyo', 'gender' => '♂️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UNAIR (Univ. Airlangga)'],
                    ['nama' => 'dr. Rina Wulandari', 'gender' => '♀️', 'usia' => '46 thn', 'pengalaman' => '17 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Joko Susilo', 'gender' => '♂️', 'usia' => '43 thn', 'pengalaman' => '14 thn', 'lulusan' => 'UNDIP (Universitas Diponegoro)']
                ];

                foreach($dr_umum as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="poli-container">
            <div class="poli-title">POLIKLINIK RADIOLOGI</div>
            <div class="doctor-row">
                
                <?php 
                // Data simulasi 5 dokter (Bisa di-looping dari database nanti)
                $dr_radiologi = [
                    ['nama' => 'dr. Hendra Kusuma, Sp.Rad', 'gender' => '♂️', 'usia' => '45 thn', 'pengalaman' => '16 thn', 'lulusan' => 'Johns Hopkins University (USA)'],
                    ['nama' => 'dr. Rian Faris, Sp.Rad', 'gender' => '♂️', 'usia' => '38 thn', 'pengalaman' => '9 thn', 'lulusan' => 'UI (Universitas Indonesia)'],
                    ['nama' => 'dr. Nadia Hasan, Sp.Rad', 'gender' => '♀️', 'usia' => '42 thn', 'pengalaman' => '13 thn', 'lulusan' => 'University of Toronto (Kanada)'],
                    ['nama' => 'dr. Irwan Syah, Sp.Rad', 'gender' => '♀️', 'usia' => '36 thn', 'pengalaman' => '7 thn', 'lulusan' => 'UNPAD (Univ. Padjadjaran)'],
                    ['nama' => 'dr. Clarissa Putri, Sp.Rad', 'gender' => '♀️', 'usia' => '40 thn', 'pengalaman' => '11 thn', 'lulusan' => 'Seoul National University (Korea Selatan)']
                ];

                foreach($dr_radiologi as $d): ?>
                <div class="ultra-card">
                    <div class="avatar-frame">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkm4l52hYEehw3HAK5NxVrp-gAhxvRYPRZlA&s=<?= $d['nama'] ?>&background=003366&color=fff" alt="Foto">
                        <div class="gender-badge"><?= $d['gender'] ?></div>
                    </div>
                    <h3 class="doc-name"><?= $d['nama'] ?></h3>
                    
                    <div class="profile-details">
                        <div class="detail-item"><i class="fas fa-university"></i> <strong>Lulus:</strong> <?= $d['lulusan'] ?></div>
                        <div class="detail-item"><i class="fas fa-user"></i> <strong>Usia:</strong> <?= $d['usia'] ?></div>
                        <div class="detail-item"><i class="fas fa-briefcase"></i> <strong>Exp:</strong> <?= $d['pengalaman'] ?></div>
                        <div class="detail-item"><i class="fas fa-check-circle"></i> <strong>Status:</strong> Aktif Praktik</div>
                    </div>

                    <a href="<?= base_url('rumahsakit/semua_jadwal'); ?>" class="btn-view">JADWAL LENGKAP</a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

    </div>
</div>