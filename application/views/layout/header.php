<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RS Sehat Sejahtera | Melayani Dengan Hati</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="top-bar">
        <div class="top-bar-container">
            <div class="info-jam">
                <span>🕒 Jam Pelayanan Rawat Jalan : Senin - Minggu, Jam 08.00 - 21.00 WIB</span>
            </div>
            <div class="top-links">
                <a href="<?= base_url('RumahSakit/login'); ?>">Login</a>
                <span class="separator">|</span>
                <a href="<?= base_url('RumahSakit/register'); ?>">Register</a>
                <span class="separator">|</span>
                <a href="<?= base_url('RumahSakit/support'); ?>">Support</a>
            </div>
        </div>
    </div>

    <nav>
        <div class="brand-container">
            <img src="<?= base_url('assets/img/logors.png'); ?>" alt="Logo RS Sehat Sejahtera">
            <div class="brand-text">
                <div class="top-text">Rumah Sakit Umum</div>
                <div class="bottom-text">Sehat Sejahtera</div>
            </div>
        </div>
        
        <div class="nav-links">
            <?php 
                // Mengambil segmentasi URL kedua setelah nama controller utama (RumahSakit)
                $current_page = $this->uri->segment(2); 
            ?>

            <a href="<?= base_url('RumahSakit'); ?>" class="<?= (empty($current_page)) ? 'active' : ''; ?>">Beranda</a>

            <div class="dropdown">
                <a href="#" class="<?= (in_array($current_page, ['profil', 'visi_misi', 'struktur', 'fasilitas'])) ? 'active' : ''; ?>">Tentang Kami <i class="arrow"></i></a>
                <div class="dropdown-content">
                    <a href="<?= base_url('RumahSakit/profil') ?>">Profil Rumah Sakit</a>
                    <a href="<?= base_url('RumahSakit/visi_misi') ?>">Visi & Misi</a>
                    <a href="<?= base_url('RumahSakit/struktur') ?>">Struktur Organisasi</a>
                    <a href="<?= base_url('RumahSakit/fasilitas') ?>">Fasilitas Umum</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#" class="<?= (in_array($current_page, ['rawat_jalan', 'rawat_inap', 'ketersediaan_kamar', 'igd', 'laboratorium', 'radiologi'])) ? 'active' : ''; ?>">Layanan <i class="arrow"></i></a>
                <div class="dropdown-content">
                    <a href="<?= base_url('RumahSakit/rawat_jalan') ?>">Rawat Jalan</a>
                    <a href="<?= base_url('RumahSakit/rawat_inap') ?>">Rawat Inap</a>
                    <a href="<?= base_url('RumahSakit/ketersediaan_kamar') ?>">Ketersediaan Kamar</a>
                    <a href="<?= base_url('RumahSakit/igd') ?>">IGD 24 Jam</a>
                    <a href="<?= base_url('RumahSakit/laboratorium') ?>">Laboratorium</a>
                    <a href="<?= base_url('RumahSakit/radiologi') ?>">Radiologi</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#" class="<?= (in_array($current_page, ['profil_dokter', 'jadwal_jantung', 'jadwal_anak', 'jadwal_bedah', 'semua_jadwal'])) ? 'active' : ''; ?>">Tenaga Medis <i class="arrow"></i></a>
                <div class="dropdown-content">
                    <a href="<?= base_url('RumahSakit/profil_dokter') ?>">Profil Dokter Spesialis</a>
                    <a href="<?= base_url('RumahSakit/jadwal_jantung') ?>">Dokter Spesialis Jantung</a>
                    <a href="<?= base_url('RumahSakit/jadwal_anak') ?>">Dokter Spesialis Anak</a>
                    <a href="<?= base_url('RumahSakit/jadwal_bedah') ?>">Dokter Spesialis Bedah</a>
                    <a href="<?= base_url('RumahSakit/semua_jadwal') ?>">Lihat Semua Jadwal</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#" class="<?= (in_array($current_page, ['berita_kesehatan', 'alur_pendaftaran', 'panduan_pasien', 'kerjasama_asuransi', 'karir', 'hubungi_kami'])) ? 'active' : ''; ?>">Informasi Lain <i class="arrow"></i></a>
                <div class="dropdown-content">
                    <a href="<?= base_url('RumahSakit/berita_kesehatan') ?>">Berita Kesehatan</a>
                    <a href="<?= base_url('RumahSakit/alur_pendaftaran') ?>">Alur Pendaftaran</a>
                    <a href="<?= base_url('RumahSakit/panduan_pasien') ?>">Panduan Pasien</a>
                    <a href="<?= base_url('RumahSakit/kerjasama_asuransi') ?>">Kerjasama Asuransi</a>
                    <a href="<?= base_url('RumahSakit/karir') ?>">Karir</a>
                    <a href="<?= base_url('RumahSakit/hubungi_kami') ?>">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </nav>
</body>
</html>