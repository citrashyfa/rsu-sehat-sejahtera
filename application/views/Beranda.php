<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSU Sehat Sejahtera - Melayani Dengan Hati</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #002d5b;
            --dark-blue: #002347;
            --secondary-blue: #0056b3;
            --wa-green: #20d962;
            --accent-yellow: #ffcc00;
            --gold: #c5a059;
            --light-bg: #f8fafc;
            --text-gray: #64748b;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; color: #333; line-height: 1.6; }

        /* --- HERO SECTION --- */
        .hero {
            background: linear-gradient(rgba(0, 45, 91, 0.75), rgba(0, 45, 91, 0.6)), 
                        url('<?php echo base_url("assets/img/gedungrs.png"); ?>') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            color: var(--white);
            padding: 0 10%;
        }

        .hero-content { max-width: 850px; animation: fadeInUp 1s ease-out; }
        .hero-content h1 { font-size: clamp(35px, 5vw, 65px); font-weight: 800; line-height: 1.1; margin-bottom: 20px; }
        .hero-content span { color: var(--accent-yellow); }
        .hero-content p { font-size: 18px; opacity: 0.9; margin-bottom: 40px; max-width: 700px; }

        .hero-buttons { display: flex; gap: 20px; flex-wrap: wrap; }
        
        .btn {
            padding: 16px 35px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 14px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-wa { background: var(--accent-yellow); color: var(--primary-blue); box-shadow: 0 10px 25px rgba(255, 204, 0, 0.4); border: none; }
        .btn-wa:hover { background: #e6b800; transform: translateY(-3px); }

        .btn-schedule { background: transparent; color: var(--white); border: 2px solid var(--white); }
        .btn-schedule:hover { background: var(--white); color: var(--primary-blue); transform: translateY(-3px); }

        /* --- QUICK ACCESS --- */
        .quick-access {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 0 10%;
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }

        .access-item {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .access-item:hover { transform: translateY(-15px); border-color: var(--secondary-blue); }
        .access-item.highlight { background: var(--wa-green); color: var(--white); border: none; }
        .access-item.highlight h3, .access-item.highlight p { color: var(--white); }
        .access-item .icon { font-size: 45px; margin-bottom: 15px; display: block; }
        .access-item h3 { color: var(--primary-blue); font-size: 22px; font-weight: 700; margin-bottom: 10px; }

        /* --- SECTION TITLES --- */
        .s-container { padding: 100px 10%; background: var(--white); }
        .s-title { text-align: center; margin-bottom: 60px; }
        .s-title h2 { color: var(--dark-blue); font-size: 32px; font-weight: 800; margin-bottom: 15px; text-transform: uppercase; }
        .s-line { width: 70px; height: 5px; background: var(--accent-yellow); margin: 0 auto; border-radius: 10px; }

        /* --- HOLISTIC SERVICES --- */
        .medical-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .card-mewah {
            background: var(--dark-blue);
            padding: 40px 25px;
            border-radius: 25px;
            color: var(--white);
            transition: 0.4s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 280px;
        }

        .card-mewah:hover { transform: translateY(-10px); background: #003366; box-shadow: 0 20px 40px rgba(0, 35, 71, 0.3); }
        .card-mewah i.icon-top { font-size: 2.5rem; color: var(--gold); margin-bottom: 20px; }
        .card-mewah .angka { font-size: 2.2rem; font-weight: 800; display: block; }
        .card-mewah .deskripsi { font-size: 0.95rem; opacity: 0.8; margin-bottom: 20px; }
        .btn-panah { width: 40px; height: 40px; border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .card-mewah:hover .btn-panah { background: var(--gold); border-color: var(--gold); }

        /* --- NEWS & PROMO --- */
        .n-grid, .promo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        
        .n-card, .promo-card { 
            background: var(--white); border-radius: 20px; overflow: hidden; 
            border: 1px solid #eee; transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            display: flex; flex-direction: column;
        }
        .n-card:hover, .promo-card:hover { transform: translateY(-10px); }
        
        .img-box { height: 220px; background-size: cover; background-position: center; position: relative; overflow: hidden; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .promo-card:hover .img-box img { transform: scale(1.1); }

        .n-body, .promo-caption { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .promo-badge { position: absolute; top: 15px; left: 15px; background: var(--gold); color: white; padding: 5px 15px; border-radius: 50px; font-size: 11px; font-weight: 800; z-index: 2; }

        /* WhatsApp Button in Promo Card */
        .btn-wa-promo {
            margin-top: 15px;
            background: var(--wa-green);
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-wa-promo:hover { background: #19bd53; box-shadow: 0 5px 15px rgba(32, 217, 98, 0.3); }

        /* --- TESTIMONIALS --- */
        .t-section { background: var(--light-bg); padding: 100px 10%; }
        .t-scroll { display: flex; gap: 25px; overflow-x: auto; padding: 20px 0; scrollbar-width: none; scroll-snap-type: x mandatory; }
        .t-scroll::-webkit-scrollbar { display: none; }
        
        .t-card { 
            min-width: 350px; background: var(--white); padding: 35px; border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05); border-top: 6px solid var(--accent-yellow);
            scroll-snap-align: start;
        }
        .t-user { display: flex; align-items: center; gap: 15px; margin-top: 25px; }
        .t-avatar { width: 55px; height: 55px; border-radius: 50%; border: 2px solid var(--accent-yellow); }

        /* --- STATS (PINDAH KE TENGAH) --- */
        .stats { 
            background: var(--primary-blue); 
            padding: 100px 10%; 
            color: var(--white); 
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .stats-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 40px;
            width: 100%;
            max-width: 1200px;
        }
        .stat-item h2 { font-size: 50px; font-weight: 800; color: var(--accent-yellow); line-height: 1; }
        .stat-item p { font-size: 16px; opacity: 0.9; margin-top: 10px; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .hero { text-align: center; justify-content: center; padding: 0 5%; }
            .hero-buttons { justify-content: center; }
            .quick-access { margin-top: -40px; padding: 0 5%; }
            .t-card { min-width: 300px; }
            .stats-container { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

    <header class="hero">
        <div class="hero-content">
            <h1>Melayani Dengan Hati,<br><span>Menuju Sehat Sejahtera</span></h1>
            <p>Kesehatan Anda adalah amanah bagi kami. Rasakan pelayanan medis kelas dunia dengan sentuhan kasih sayang dan teknologi medis paling mutakhir.</p>
            <div class="hero-buttons">
                <a href="https://wa.me/628123456789" class="btn btn-wa" target="_blank">
                    <i class="fab fa-whatsapp" style="font-size: 20px;"></i> Pendaftaran Online
                </a>
                <a href="<?= base_url('index.php/rumahsakit/semua_jadwal') ?>" class="btn btn-schedule">Lihat Jadwal Dokter</a>
            </div>
        </div>
    </header>

    <section class="quick-access">
        <a href="<?= base_url('index.php/rumahsakit/semua_jadwal') ?>" class="access-item">
            <span class="icon">📅</span>
            <h3>Jadwal Dokter</h3>
            <p>Cek ketersediaan spesialis</p>
        </a>
        <a href="<?= base_url('index.php/rumahsakit/igd') ?>" class="access-item">
            <span class="icon">🚑</span>
            <h3>Layanan IGD</h3>
            <p>Siaga 24 Jam setiap hari</p>
        </a>
        <a href="tel:0211234567" class="access-item highlight">
            <span class="icon">📞</span>
            <h3>Call Center</h3>
            <p>Hubungi (021) 1234-567</p>
        </a>
    </section>

    <section class="s-container">
        <div class="s-title">
            <h2>Pelayanan Medis Holistik</h2>
            <div class="s-line"></div>
        </div>
        <div class="medical-grid">
            <div class="card-mewah">
                <i class="fas fa-stethoscope icon-top"></i>
                <div>
                    <span class="angka">100+</span>
                    <p class="deskripsi">Spesialisasi & Subspesialisasi</p>
                </div>
                <div class="btn-panah"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="card-mewah">
                <i class="fas fa-microscope icon-top"></i>
                <div>
                    <span class="angka">300+</span>
                    <p class="deskripsi">Tes Laboratorium</p>
                </div>
                <div class="btn-panah"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="card-mewah">
                <i class="fas fa-x-ray icon-top"></i>
                <div>
                    <span class="angka">200+</span>
                    <p class="deskripsi">Pemeriksaan Radiologi</p>
                </div>
                <div class="btn-panah"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="card-mewah">
                <i class="fas fa-heart-pulse icon-top"></i>
                <div>
                    <span class="angka">200+</span>
                    <p class="deskripsi">Paket Medical Check Up</p>
                </div>
                <div class="btn-panah"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="card-mewah">
                <i class="fas fa-house-chimney-medical icon-top"></i>
                <div>
                    <span class="angka">100+</span>
                    <p class="deskripsi">Layanan Homecare</p>
                </div>
                <div class="btn-panah"><i class="fas fa-arrow-right"></i></div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h2>100+</h2>
                <p>Dokter Spesialis</p>
            </div>
            <div class="stat-item">
                <h2>24/7</h2>
                <p>Gawat Darurat</p>
            </div>
            <div class="stat-item">
                <h2>50+</h2>
                <p>Tahun Pengalaman</p>
            </div>
            <div class="stat-item">
                <h2>10k+</h2>
                <p>Pasien Terlayani</p>
            </div>
        </div>
    </section>

    <section class="s-container" style="background-color: var(--light-bg);">
        <div class="s-title">
            <h2>Berita & Edukasi Kesehatan</h2>
            <div class="s-line"></div>
        </div>
        <div class="n-grid">
            <div class="n-card">
                <div class="img-box" style="background-image: url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=500');"></div>
                <div class="n-body">
                    <small style="color: var(--gold); font-weight: 700;">12 MEI 2026</small>
                    <h4 style="margin: 10px 0; color: var(--dark-blue);">Tips Menjaga Jantung di Usia Produktif</h4>
                    <a href="#" style="color: var(--primary-blue); font-weight: 700; text-decoration: none; font-size: 13px;">BACA DISINI →</a>
                </div>
            </div>
            <div class="n-card">
                <div class="img-box" style="background-image: url('https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?w=500');"></div>
                <div class="n-body">
                    <small style="color: var(--gold); font-weight: 700;">10 MEI 2026</small>
                    <h4 style="margin: 10px 0; color: var(--dark-blue);">Teknologi MRI 3 Tesla Kini Hadir di RSU</h4>
                    <a href="#" style="color: var(--primary-blue); font-weight: 700; text-decoration: none; font-size: 13px;">BACA DISINI →</a>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="<?= base_url('rumahsakit/berita_kesehatan'); ?>" style="padding: 14px 30px; background: var(--dark-blue); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">LIHAT SEMUA BERITA</a>
        </div>
    </section>

    <section class="s-container">
        <div class="s-title">
            <h2>Promo!</h2>
            <div class="s-line"></div>
        </div>
        <div class="promo-grid">
            <div class="promo-card">
                <div class="img-box">
                    <div class="promo-badge">NUTRISI</div>
                    <img src="data:image/jpeg;base64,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S4nj1wSOF4UUqNOmSbqoBI5ndvS5MmBhyaR1xK2+WfEUqoB1tppPiuGva/qrL/8AYCRafU0LZYJFWqFBZjoP6Fu88rSHT4zTuQbrZc2oF7guHGl9R1ff8oT7VohhY6i4PqpBB05ggH0lXhuBsXbMbIGYg6M9TNYkm/ZUDRRpewOuutlag0+IptlYmuBErG8RZv8ADuBcgkjYg2Ouo5k/wyFiK2YAuuVbjNqDpzNx6y9ehTpjM1h9JiWPvNyZqvSbFM6lUBC2B877X917THq9bVSsJb9F1OxjJPMmXPTbKcJTKWyXXLbbLYZbeFrTRMbh03VWHeDqNxzFtLE8p0ReFricFhluNKVO25U2UDWxB5bg+8XBo6nRaqNAHHllqj0IKEeoicHLDNlViisM0j4ut99fD89ZWYxWBIBp2He6X+0ibxi+jNX6Hkwqj+Sw98qn6GVG2FD/ALr3+0CQcH2LlOPRmm4TEsjq6i9je2tj7iJZ8Q4tVbsUyyU17Ka9sgaKSR7LWHybWFhc2vNmwvQWtzNED/1AfcAN/WTU6IVE9laZbvuzG/gFUgfaR3yL44rZMjOyC35nPqmFawerm12BuWb1Ow13P+83n4Iat8RU5fs2sBsACm3vn2t0GxFUi9xv8lRude07X/0Gbf0Q6HJgyXvmqFcpN72va+th3clHkZZTXPi4pGSU5TeWbTERNQEREAREQBERAEREAREQD4VHdPPVL3D3T3E5gHjql+aPcJ6VQNgBPsToPhEAT7EASh4n0cz1TWo1TSdrZwRnpuQLAlbghrAC4I8pfRANcHD8QuhRWHfTbX6r5QPeZKZmAA/bLoB/hZ7fVJEuYncg1/47rYnE2Hdhao+3IRPhxyjdcW3/AMar/LTE2GJwFCnEE5UsSfPD1V+8TzUr4hv8OkVHeVufc5UCbBEhKHEsP+AapV4RiKmpBv31HVfcED+7Se6XREMwOIqlwPkIMiG22YkljbwI8ptESmvR01vijFZ7838WcwjxSpBQFUBVACgAWAA0AAGwnuImk6IiIB8tPsRAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAEREA//Z" alt="Promo Susu">
                </div>
                <div class="promo-caption">
                    <h4>Promo Susu Nutrisi Sehat: Diskon 15% Untuk Pasien Rawat Jalan</h4>
                    <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20saya%20ingin%20tanya%20promo%20Susu%20Nutrisi" class="btn-wa-promo" target="_blank">
                        <i class="fab fa-whatsapp"></i> Chat Admin Promo
                    </a>
                </div>
            </div>

            <div class="promo-card">
                <div class="img-box">
                    <div class="promo-badge">TERAPI</div>
                    <img src="data:image/jpeg;base64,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" alt="Promo Terapi">
                </div>
                <div class="promo-caption">
                    <h4>Paket Fisioterapi Intensif: Beli 5 Gratis 1 Sesi Terapi</h4>
                    <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20saya%20ingin%20ambil%20promo%20Paket%20Fisioterapi" class="btn-wa-promo" target="_blank">
                        <i class="fab fa-whatsapp"></i> Ambil Promo Terapi
                    </a>
                </div>
            </div>

            <div class="promo-card">
                <div class="img-box">
                    <div class="promo-badge">HOT DEAL</div>
                    <img src="data:image/jpeg;base64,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" alt="Promo">
                </div>
                <div class="promo-caption">
                    <h4>Batuk Terus-terusan? Yuk, cek kondisi paru Anda!</h4>
                    <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20Promo%20Cek%20Paru" class="btn-wa-promo" target="_blank">
                        <i class="fab fa-whatsapp"></i> Hubungi WA
                    </a>
                </div>
            </div>
            
            <div class="promo-card">
                <div class="img-box">
                    <div class="promo-badge">EKSKLUSIF</div>
                    <img src="data:image/jpeg;base64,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" alt="Promo">
                </div>
                <div class="promo-caption">
                    <h4>Cari dokter jantung terbaik? Mulai dari sini.</h4>
                    <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20saya%20ingin%20konsultasi%20dengan%20Dokter%20Jantung" class="btn-wa-promo" target="_blank">
                        <i class="fab fa-whatsapp"></i> Tanya Dokter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="t-section">
        <div class="s-title">
            <h2>Apa Kata Mereka?</h2>
            <div class="s-line"></div>
        </div>
        <div class="t-scroll">
            <div class="t-card">
                <div style="color: var(--accent-yellow); margin-bottom: 10px;">★★★★★</div>
                <p>"Pelayanan di RSU sangat profesional. Dokter menjelaskan penyakit saya dengan sangat sabar."</p>
                <div class="t-user">
                    <img src="https://i.pravatar.cc/150?u=1" class="t-avatar">
                    <div class="t-info"><h5>Ibu Sarah</h5><small>Pasien Rawat Inap</small></div>
                </div>
            </div>
            <div class="t-card">
                <div style="color: var(--accent-yellow); margin-bottom: 10px;">★★★★★</div>
                <p>"Pendaftaran online lewat WhatsApp sangat membantu saya yang sibuk. Praktis sekali!"</p>
                <div class="t-user">
                    <img src="https://i.pravatar.cc/150?u=2" class="t-avatar">
                    <div class="t-info"><h5>Bapak Budi</h5><small>Pasien Poliklinik</small></div>
                </div>
            </div>
            <div class="t-card">
                <div style="color: var(--accent-yellow); margin-bottom: 10px;">★★★★★</div>
                <p>"IGD sangat responsif! Tim medis langsung menangani dengan sigap saat keadaan darurat."</p>
                <div class="t-user">
                    <img src="https://i.pravatar.cc/150?u=3" class="t-avatar">
                    <div class="t-info"><h5>Ibu Ani</h5><small>Pasien IGD</small></div>
                </div>
            </div>
        </div>
    </section>

</body>
</html>