<section style="padding: 80px 0; font-family: 'Poppins', sans-serif; background-color: #f4f7fa; overflow: hidden;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <div style="display: inline-block; background: #e6f0fa; padding: 8px 24px; border-radius: 50px; margin-bottom: 15px; border: 1px solid #b3d1ff;">
                <span style="color: #0056b3; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; font-size: 11px;">Fasilitas Rawat Inap Islami</span>
            </div>
            <h2 style="color: #002d5b; font-weight: 800; font-size: 38px; margin: 0 0 15px; line-height: 1.2;">
                Pilihan Ruang Pemulihan <span style="color: #0056b3;">Terbaik & Nyaman</span>
            </h2>
            <p style="color: #666; max-width: 600px; margin: 0 auto; font-size: 15px; line-height: 1.6;">
                Komitmen kami menyediakan lingkungan penyembuhan yang tenang dan privasi terjaga dengan standardisasi layanan medis berkualitas tinggi.
            </p>
        </div>

        <div class="kamar-tabs-container">
            <style>
                /* Style pendukung navigasi tab dinamis */
                .kamar-wrapper { display: flex; flex-direction: column; gap: 30px; }
                .tab-nav { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
                .tab-btn { background: #fff; color: #002d5b; padding: 12px 20px; border-radius: 12px; font-weight: 700; font-size: 13px; cursor: pointer; border: 1px solid #ddd; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
                .tab-content { display: none; background: #ffffff; border-radius: 30px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid #eef2f5; animation: fadeIn 0.5s ease forwards; }
                
                /* Sistem logika radio button tersembunyi untuk navigasi */
                input[type="radio"].tab-state { display: none; }
                #tab-vvip:checked ~ .tab-nav .btn-vvip,
                #tab-vip:checked ~ .tab-nav .btn-vip,
                #tab-kls1:checked ~ .tab-nav .btn-kls1,
                #tab-kls2:checked ~ .tab-nav .btn-kls2,
                #tab-kls3:checked ~ .tab-nav .btn-kls3,
                #tab-icu:checked ~ .tab-nav .btn-icu { background: #002d5b; color: #fff; border-color: #002d5b; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,45,91,0.2); }
                
                #tab-vvip:checked ~ .content-vvip,
                #tab-vip:checked ~ .content-vip,
                #tab-kls1:checked ~ .content-kls1,
                #tab-kls2:checked ~ .content-kls2,
                #tab-kls3:checked ~ .content-kls3,
                #tab-icu:checked ~ .content-icu { display: block; }

                @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
                @media (max-width: 768px) { .content-box { flex-direction: column !important; gap: 30px !important; } .img-box { height: 280px !important; } }
            </style>

            <input type="radio" name="kamar_tabs" id="tab-vvip" class="tab-state" checked>
            <input type="radio" name="kamar_tabs" id="tab-vip" class="tab-state">
            <input type="radio" name="kamar_tabs" id="tab-kls1" class="tab-state">
            <input type="radio" name="kamar_tabs" id="tab-kls2" class="tab-state">
            <input type="radio" name="kamar_tabs" id="tab-kls3" class="tab-state">
            <input type="radio" name="kamar_tabs" id="tab-icu" class="tab-state">

            <div class="tab-nav">
                <label for="tab-vvip" class="tab-btn btn-vvip">🌟 VVIP Ar-Raudhah</label>
                <label for="tab-vip" class="tab-btn btn-vip">💎 VIP Al-Firdaus</label>
                <label for="tab-kls1" class="tab-btn btn-kls1">🥇 Kelas 1 Al-Mabrur</label>
                <label for="tab-kls2" class="tab-btn btn-kls2">🥈 Kelas 2 As-Salam</label>
                <label for="tab-kls3" class="tab-btn btn-kls3">🥉 Kelas 3 Al-Barokah</label>
                <label for="tab-icu" class="tab-btn btn-icu">🚨 ICU Asy-Syifa</label>
            </div>

            <div class="tab-content content-vvip">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs vvip.jpg'); ?>" alt="VVIP Ar-Raudhah" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: rgba(0,45,91,0.9); color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: Ar-Raudhah 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #b8860b; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Premium Luxury Suite</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">Standar VVIP Ar-Raudhah</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Layanan perawatan eksklusif berskala internasional berselimut kenyamanan bernuansa Islami demi privasi mutlak pasien dan keluarga.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Smart TV 50 Inch</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Sofa Bed Keluarga</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ AC HEPA Filter</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kitchenette & Fridge</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Welcome Drink & Fruit</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Nurse Call 24 Jam</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content content-vip">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs vip.jpg'); ?>" alt="VIP Al-Firdaus" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: rgba(0,45,91,0.9); color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: Al-Firdaus 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #0056b3; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Premium Executive</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">VIP Premium Al-Firdaus</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Kombinasi efisiensi medis tingkat tinggi dan kenyamanan optimal khusus untuk pasien yang mendambakan pemulihan prima.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Smart TV 43 Inch</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Sofa Santai</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kulkas & Dispenser</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kamar Mandi Water Heater</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Free High-Speed Wi-Fi</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Paket Makan Pasien Pilihan</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content content-kls1">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs kelas1.jpg'); ?>" alt="Kelas 1 Al-Mabrur" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: rgba(0,45,91,0.9); color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: Al-Mabrur 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #28a745; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Class I Executive</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">Kelas 1 Executive Al-Mabrur</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Satu ruangan tenang diisi oleh maksimal 1 hingga 2 pasien (menyesuaikan tipe layout), lengkap dengan sirkulasi udara optimal terfilter.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ LED TV 32 Inch</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kursi Penunggu</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ AC Pendingin Ruangan</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Lemari Pakaian Pribadi</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kamar Mandi Dalam</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Nurse Call System</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content content-kls2">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs kelas2.jpg'); ?>" alt="Kelas 2 As-Salam" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: rgba(0,45,91,0.9); color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: As-Salam 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #17a2b8; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Class II Deluxe</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">Kelas 2 Deluxe As-Salam</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Ruang perawatan bersama yang tetap mengutamakan pembatas tirai privasi yang tebal dan standar kenyamanan terjaga baik.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ TV Berbagi Kamar</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ AC Sentral Nyaman</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Tirai Pembatas Katun</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kamar Mandi Bersama Dalam</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Meja Nakas Pasien</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Layanan Dokter Standar</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content content-kls3">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs kelas3.jpg'); ?>" alt="Kelas 3 Al-Barokah" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: rgba(0,45,91,0.9); color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: Al-Barokah 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #6c757d; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Class III Standard</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">Kelas 3 Standard Al-Barokah</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Akomodasi perawatan reguler yang bersih, higienis, dan terjangkau dengan mutu penanganan medis yang setara tanpa diskriminasi.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Ruangan Full AC</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Tempat Tidur Ergonomis</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Tirai Pembatas Higienis</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kamar Mandi Kamar</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Nurse Button Siaga</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Kebersihan Ruang Berkala</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content content-icu">
                <div class="content-box" style="display: flex; gap: 50px; align-items: center;">
                    <div class="img-box" style="flex: 1.2; height: 380px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative;">
                        <img src="<?= base_url('assets/img/rs icu.jpg'); ?>" alt="ICU Asy-Syifa" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 20px; left: 20px; background: #dc3545; color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 11px; font-weight: 600; letter-spacing: 1px;">Kapasitas: Asy-Syifa 1-5</span>
                    </div>
                    <div style="flex: 1;">
                        <span style="color: #dc3545; font-weight: 700; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Intensive Care Unit</span>
                        <h3 style="color: #002d5b; font-size: 28px; font-weight: 700; margin: 5px 0 15px;">Ruang Intensif ICU Asy-Syifa</h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Unit perawatan kritis komprehensif yang dikelola oleh tim dokter anestesiologi dan perawat bersertifikasi khusus kedaruratan.</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px;">
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Bedside Monitor Vital</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Alat Ventilator Modern</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Syringe & Infusion Pump</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Sterilisasi Zona Isolasi</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Akses Observasi Dokter 24j</div>
                            <div style="font-size: 13px; color: #444; font-weight: 600;">✔️ Sentral Resusitasi Cepat</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div style="background: #ffffff; border-radius: 25px; padding: 25px 35px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #eef2f5; box-shadow: 0 15px 30px rgba(0,0,0,0.02); margin-top: 40px; flex-wrap: wrap; gap: 20px;">
            <div>
                <span style="display: block; color: #002d5b; font-weight: 700; font-size: 16px;">Ingin cek ketersediaan kamar di atas secara real-time?</span>
                <span style="font-size: 13px; color: #28a745; font-weight: 600; display: flex; align-items: center; gap: 6px; margin-top: 5px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#28a745"><path d="M12.031 6.172c-2.32 0-4.519.903-6.16 2.544-1.64 1.64-2.543 3.838-2.543 6.158 0 1.232.253 2.446.751 3.565l-.801 2.923 2.991-.784c1.077.587 2.292.897 3.535.897 2.32 0 4.519-.903 6.16-2.544 1.64-1.64 2.543-3.838 2.543-6.158 0-4.805-3.908-8.714-8.714-8.714zM17.436 17.511c-.244.688-1.42 1.258-1.956 1.336-.537.078-1.077.127-3.553-.854-3.144-1.246-5.176-4.434-5.333-4.643-.156-.21-1.268-1.685-1.268-3.214 0-1.53.8-2.283 1.084-2.585.284-.302.621-.378.828-.378.207 0 .414.001.596.009.19.008.445-.072.696.53.253.608.868 2.109.943 2.259.075.15.126.326.025.526-.101.201-.151.326-.302.501-.151.176-.316.391-.452.525-.151.15-.31.314-.134.613.176.3.782 1.29 1.677 2.085.783.696 1.442.912 1.742 1.062.3.15.474.126.65-.075.176-.201.754-.877.955-1.178.201-.301.402-.251.677-.151s1.757.828 2.058.979c.301.15.502.226.577.352.075.126.075.728-.169 1.416z"/></svg>
                    Terhubung langsung via Layanan Telegram / WhatsApp Admisi Kamar
                </span>
            </div>
            <a href="https://wa.me/628123456789" target="_blank" style="background: #28a745; color: #fff; padding: 14px 28px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 13px; box-shadow: 0 5px 15px rgba(40,167,69,0.2); transition: background 0.3s;">
                HUBUNGI ADMISI (WA)
            </a>
        </div>

    </div>
</section>