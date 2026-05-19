<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> <style>
    :root {
        --royal-navy: #002347;
        --royal-gold: #c5a059;
        --emerald: #065f46;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--royal-navy); }

    /* Header Premium */
    .hero-section {
        background: linear-gradient(135deg, var(--royal-navy) 0%, #004080 100%);
        padding: 80px 0 140px;
        text-align: center;
        color: white;
        border-radius: 0 0 60px 60px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .hero-section h1 { font-weight: 800; font-size: 3.2rem; margin-bottom: 10px; }
    .hero-section .arabic { font-family: 'Amiri', serif; font-size: 2.2rem; color: var(--royal-gold); }

    .container-custom { width: 90%; max-width: 1300px; margin: 0 auto; }

    /* Category Label */
    .class-tag {
        background: white;
        border-left: 6px solid var(--royal-gold);
        padding: 15px 30px;
        border-radius: 15px;
        display: inline-block;
        margin: 40px 0 25px;
        font-weight: 800;
        font-size: 1.2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* Grid 4 Kolom */
    .grid-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-bottom: 50px;
    }

    .card-kamar {
        background: var(--glass-bg);
        border-radius: 30px;
        padding: 35px 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .card-kamar:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(0,35,71,0.1);
        border-color: var(--royal-gold);
    }

    /* UPDATE STYLING .ICON-BOX AGAR MUNCUL IKONEMAS */
    .icon-box {
        width: 80px; height: 80px; line-height: 80px; /* Sedikit lebih besar agar pas */
        background: rgba(197, 160, 89, 0.1); /* Latar belakang emas tipis */
        color: var(--royal-gold); /* Warna Ikon Emas */
        border-radius: 20px;
        margin: 0 auto 20px;
        font-size: 2.5rem; /* Ukuran Ikon Besar */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .room-title { font-weight: 800; font-size: 1.3rem; margin-bottom: 5px; }
    .room-meaning { color: #64748b; font-style: italic; font-size: 0.85rem; display: block; margin-bottom: 20px; }

    .status-badge {
        padding: 8px 15px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 20px;
        display: inline-block;
    }

    .btn-book {
        background: var(--royal-navy);
        color: white !important;
        padding: 12px;
        border-radius: 15px;
        text-decoration: none;
        display: block;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-book:hover { background: var(--emerald); }

    /* --- RUTE SUPER KEREN (TETAP SAMA) --- */
    .route-container {
        background: white;
        border-radius: 50px;
        padding: 60px 40px;
        margin-top: 80px;
        box-shadow: 0 30px 70px rgba(0,0,0,0.05);
        position: relative;
    }

    .route-header { text-align: center; margin-bottom: 60px; }
    .route-header h2 { font-weight: 800; font-size: 2.2rem; }

    .route-line-wrapper {
        display: flex;
        justify-content: space-between;
        position: relative;
    }

    /* Garis Penghubung */
    .route-line-wrapper::before {
        content: "";
        position: absolute;
        top: 40px;
        left: 50px;
        right: 50px;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
    }

    .route-point {
        width: 22%;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .point-circle {
        width: 80px; height: 80px;
        background: white;
        border: 4px solid var(--royal-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
        color: var(--royal-navy);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .route-point:hover .point-circle {
        background: var(--royal-gold);
        color: white;
        transform: scale(1.1);
    }

    .point-desc h5 { font-weight: 800; margin-bottom: 10px; color: var(--royal-navy); }
    .point-desc ul { list-style: none; padding: 0; font-size: 0.85rem; color: #64748b; }
    .point-desc ul li { margin-bottom: 5px; }

</style>

<div class="main-content">
    <header class="hero-section">
        <div class="container-custom">
            <div class="arabic">يَا شَافِي الْأَمْرَاضِ</div>
            <h1>Informasi Kamar & Layanan</h1>
            <p style="opacity: 0.8; letter-spacing: 2px;">REAL-TIME HOSPITAL DASHBOARD</p>
        </div>
    </header>

    <div class="container-custom" style="margin-top: -60px;">

        <?php
        // DATA MASTER (Tambahkan data ikon 'i' di sini)
        $kategori_lengkap = [
            'Level 2: VVIP Suites' => [
                ['n' => 'Ar-Raudhah 1', 'm' => 'Taman Surga', 's' => 2, 'i' => 'fa-crown'], // Ikon Mahkota
                ['n' => 'Ar-Raudhah 2', 'm' => 'Taman Surga', 's' => 0, 'i' => 'fa-crown'],
                ['n' => 'Ar-Raudhah 3', 'm' => 'Taman Surga', 's' => 1, 'i' => 'fa-crown'],
                ['n' => 'Ar-Raudhah 4', 'm' => 'Taman Surga', 's' => 1, 'i' => 'fa-crown'],
            ],
            'Level 2: VIP Premium' => [
                ['n' => 'Al-Firdaus 1', 'm' => 'Surga Tertinggi', 's' => 4, 'i' => 'fa-gem'], // Ikon Permata
                ['n' => 'Al-Firdaus 2', 'm' => 'Surga Tertinggi', 's' => 1, 'i' => 'fa-gem'],
                ['n' => 'Al-Firdaus 3', 'm' => 'Surga Tertinggi', 's' => 3, 'i' => 'fa-gem'],
                ['n' => 'Al-Firdaus 4', 'm' => 'Surga Tertinggi', 's' => 0, 'i' => 'fa-gem'],
            ],
            'Level 3: Kelas I (Executive)' => [
                ['n' => 'Al-Mabrur 1', 'm' => 'Diberkati', 's' => 5, 'i' => 'fa-star'], // Ikon Bintang
                ['n' => 'Al-Mabrur 2', 'm' => 'Diberkati', 's' => 0, 'i' => 'fa-star'],
                ['n' => 'Al-Mabrur 3', 'm' => 'Diberkati', 's' => 2, 'i' => 'fa-star'],
                ['n' => 'Al-Mabrur 4', 'm' => 'Diberkati', 's' => 4, 'i' => 'fa-star'],
            ],
            'Level 3: Kelas II (Deluxe)' => [
                ['n' => 'As-Salam 1', 'm' => 'Kedamaian', 's' => 6, 'i' => 'fa-heart'], // Ikon Hati
                ['n' => 'As-Salam 2', 'm' => 'Kedamaian', 's' => 0, 'i' => 'fa-heart'],
                ['n' => 'As-Salam 3', 'm' => 'Kedamaian', 's' => 2, 'i' => 'fa-heart'],
                ['n' => 'As-Salam 4', 'm' => 'Kedamaian', 's' => 1, 'i' => 'fa-heart'],
            ],
            'Level 1: Kelas III (Standard)' => [
                ['n' => 'Al-Barokah 1', 'm' => 'Keberkahan', 's' => 12, 'i' => 'fa-users'], // Ikon Pengguna
                ['n' => 'Al-Barokah 2', 'm' => 'Keberkahan', 's' => 8, 'i' => 'fa-users'],
                ['n' => 'Al-Barokah 3', 'm' => 'Keberkahan', 's' => 0, 'i' => 'fa-users'],
                ['n' => 'Al-Barokah 4', 'm' => 'Keberkahan', 's' => 5, 'i' => 'fa-users'],
            ],
            'Level 3: Ruang Intensif (ICU)' => [
                ['n' => 'Asy-Syifa 1', 'm' => 'Penyembuh', 's' => 0, 'i' => 'fa-heart-pulse'], // Ikon Detak Jantung
                ['n' => 'Asy-Syifa 2', 'm' => 'Penyembuh', 's' => 1, 'i' => 'fa-heart-pulse'],
                ['n' => 'Asy-Syifa 3', 'm' => 'Penyembuh', 's' => 0, 'i' => 'fa-heart-pulse'],
                ['n' => 'Asy-Syifa 4', 'm' => 'Penyembuh', 's' => 0, 'i' => 'fa-heart-pulse'],
            ]
        ];

        foreach($kategori_lengkap as $tag => $rooms): ?>
            <div class="class-tag"><?php echo $tag; ?></div>
            <div class="grid-row">
                <?php foreach($rooms as $r): 
                    $ready = ($r['s'] > 0);
                ?>
                    <div class="card-kamar">
                        
                        <div class="icon-box">
                            <i class="fas <?php echo $r['i']; ?>"></i> </div>

                        <h3 class="room-title"><?php echo $r['n']; ?></h3>
                        <span class="room-meaning">(<?php echo $r['m']; ?>)</span>
                        
                        <div class="status-badge" style="background: <?php echo $ready ? 'rgba(6,95,70,0.1)' : 'rgba(225,29,72,0.1)'; ?>; color: <?php echo $ready ? 'var(--emerald)' : '#e11d48'; ?>;">
                            <i class="fas <?php echo $ready ? 'fa-check' : 'fa-times'; ?> me-2"></i>
                            <?php echo $ready ? $r['s'] . ' Bed Kosong' : 'Penuh'; ?>
                        </div>

                        <?php if($ready): ?>
                            <a href="<?php echo base_url("rumahsakit/form_booking/" . str_replace(' ', '-', $r['n'])); ?>" class="btn-book">PILIH KAMAR</a>
                        <?php else: ?>
                            <button onclick="alert('Kamar Sedang Penuh')" class="btn-book" style="background: #cbd5e1; cursor: not-allowed;">PENUH</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="route-container">
            <div class="route-header">
                <h2>Peta Jalur Pasien</h2>
                <p class="text-muted">Gunakan lift utama di Sayap Timur untuk akses lantai atas</p>
            </div>

            <div class="route-line-wrapper">
                <div class="route-point">
                    <div class="point-circle"><i class="fas fa-hospital-user"></i></div>
                    <div class="point-desc">
                        <h5>LANTAI 1</h5>
                        <ul>
                            <li>Gedung Sayap Barat</li>
                            <li>IGD & Farmasi Utama</li>
                            <li>Kamar Al-Barokah</li>
                        </ul>
                    </div>
                </div>

                <div class="route-point">
                    <div class="point-circle"><i class="fas fa-hotel"></i></div>
                    <div class="point-desc">
                        <h5>LANTAI 2</h5>
                        <ul>
                            <li>Gedung Sayap Timur</li>
                            <li>VVIP Ar-Raudhah</li>
                            <li>VIP Al-Firdaus</li>
                        </ul>
                    </div>
                </div>

                <div class="route-point">
                    <div class="point-circle"><i class="fas fa-microscope"></i></div>
                    <div class="point-desc">
                        <h5>LAB & RADIOLOGI</h5>
                        <ul>
                            <li>Terhubung Lantai 2</li>
                            <li>Gedung Sayap Utara</li>
                            <li>Pemeriksaan Lanjutan</li>
                        </ul>
                    </div>
                </div>

                <div class="route-point">
                    <div class="point-circle"><i class="fas fa-procedures"></i></div>
                    <div class="point-desc">
                        <h5>LANTAI 3</h5>
                        <ul>
                            <li>Zona Steril Utara</li>
                            <li>ICU Asy-Syifa</li>
                            <li>Kamar Kelas I & II</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>