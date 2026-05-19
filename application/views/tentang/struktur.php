<style>
    /* Container Utama */
    .org-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    /* Kartu Jabatan */
    .org-card {
        background: #ffffff;
        border-radius: 30px;
        padding: 40px 20px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,45,91,0.1);
        border: 1px solid #f0f4f8;
        position: relative;
        z-index: 2;
    }

    /* Frame Foto */
    .org-photo {
        width: 120px; 
        height: 120px; 
        margin: -100px auto 25px; 
        border-radius: 50%; 
        border: 6px solid #fff; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        overflow: hidden; 
        background: #f0f4f8;
    }

    /* Garis Vertikal Utama (Dari Direktur ke Tengah) */
    .line-vertical-top {
        width: 2px;
        height: 60px;
        background: #dee2e6;
        position: relative;
    }

    /* Container Wakil Direktur */
    .wadir-container {
        display: flex;
        justify-content: center;
        gap: 80px; /* Jarak antar wadir */
        width: 100%;
        position: relative;
    }

    /* Garis Horizontal yang Menghubungkan Dua Wadir */
    .wadir-container::before {
        content: "";
        position: absolute;
        top: 0;
        left: calc(25% + 40px); 
        right: calc(25% + 40px);
        height: 2px;
        background: #dee2e6;
    }

    /* Item Wadir Individual */
    .wadir-item {
        flex: 0 1 350px;
        position: relative;
        padding-top: 60px; 
    }

    /* Garis Vertikal Kecil di atas setiap Wadir */
    .wadir-item::after {
        content: "";
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 60px;
        background: #dee2e6;
    }

    /* Efek Hover untuk Tombol Download */
    .btn-download-wrapper:hover {
        background: #f1f3f5 !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    /* Responsif untuk HP */
    @media (max-width: 768px) {
        .wadir-container {
            flex-direction: column;
            align-items: center;
            gap: 120px;
        }
        .wadir-container::before {
            display: none; 
        }
        .wadir-item {
            padding-top: 0;
        }
        .wadir-item::after {
            height: 120px;
            top: -120px;
        }
    }
</style>

<section style="padding: 120px 0 80px; font-family: 'Poppins', sans-serif; background: #ffffff;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div style="text-align: center; margin-bottom: 100px;">
            <span style="color: #ffcc00; font-weight: 700; text-transform: uppercase; letter-spacing: 5px; font-size: 13px; display: block; margin-bottom: 15px;">Leadership Team</span>
            <h2 style="color: #002d5b; font-weight: 800; font-size: clamp(30px, 5vw, 42px); margin: 0;">Struktur Organisasi</h2>
            <div style="width: 80px; height: 5px; background: #002d5b; margin: 25px auto; border-radius: 10px;"></div>
        </div>

        <div class="org-wrapper">
            
            <div style="width: 100%; max-width: 450px;">
                <div class="org-card">
                    <div class="org-photo">
                        <img src="<?= base_url('assets/img/download.jpg'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 5px; right: 5px; background: #ffcc00; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #fff;">
                            <i class="fas fa-crown" style="color: #002d5b; font-size: 12px;"></i>
                        </div>
                    </div>
                    <h5 style="color: #002d5b; font-weight: 800; margin: 0 0 5px 0; font-size: 20px;">dr. Citra Athaya Shyfa, Sp.OG,MARS.</h5>
                    <span style="background: #002d5b; color: #ffcc00; padding: 6px 20px; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Direktur Utama</span>
                </div>
            </div>

            <div class="line-vertical-top"></div>

            <div class="wadir-container">
                
                <div class="wadir-item">
                    <div class="org-card">
                        <div class="org-photo" style="width: 100px; height: 100px; margin-top: -90px;">
                            <img src="<?= base_url('assets/img/download.jpg'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h6 style="color: #002d5b; font-weight: 700; margin: 0 0 5px 0; font-size: 17px;">dr. Fara Amilia Putri, Sp.PD</h6>
                        <p style="color: #888; font-size: 12px; margin: 0; font-weight: 500; text-transform: uppercase;">Wadir Pelayanan Medis</p>
                    </div>
                </div>

                <div class="wadir-item">
                    <div class="org-card">
                        <div class="org-photo" style="width: 100px; height: 100px; margin-top: -90px;">
                            <img src="<?= base_url('assets/img/download.jpg'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h6 style="color: #002d5b; font-weight: 700; margin: 0 0 5px 0; font-size: 17px;">Fitri Lestri, SE, MM</h6>
                        <p style="color: #888; font-size: 12px; margin: 0; font-weight: 500; text-transform: uppercase;">Wadir Umum & Keuangan</p>
                    </div>
                </div>

            </div>

            <div style="margin-top: 100px;">
                <div class="btn-download-wrapper" style="background: #f8f9fa; padding: 15px 35px; border-radius: 100px; display: inline-flex; align-items: center; gap: 15px; border: 1px solid #eee; cursor: pointer;">
                    <i class="fas fa-file-pdf" style="color: #002d5b;"></i>
                    <span style="color: #555; font-size: 13px;">Dokumen Tata Kelola Resmi</span>
                    <a href="<?= base_url('assets/dokumen/tata_kelola.pdf'); ?>" target="_blank" style="color: #002d5b; font-weight: 700; text-decoration: none; border-bottom: 2px solid #ffcc00; font-size: 13px;">Download PDF</a>
                </div>
            </div>

        </div>
    </div>
</section>