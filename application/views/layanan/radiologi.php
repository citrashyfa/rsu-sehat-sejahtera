<section style="padding: 100px 0; font-family: 'Poppins', sans-serif; background-color: #ffffff; overflow: hidden;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; align-items: center; gap: 80px; flex-wrap: wrap;">
            
            <div style="flex: 1; min-width: 380px; position: relative;">
                <div style="width: 100%; height: 550px; border-radius: 60px 20px 60px 20px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,86,179,0.15); position: relative; z-index: 2; border: 1px solid rgba(0,86,179,0.1);">
                    <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?q=80&w=1000" alt="Layanan Radiologi" style="width: 100%; height: 100%; object-fit: cover;">
                    <div style="position: absolute; inset: 0; background: linear-gradient(45deg, rgba(0,45,91,0.2), transparent);"></div>
                </div>

                <div style="position: absolute; top: 40px; left: -30px; background: #fff; padding: 25px; border-radius: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); z-index: 3; text-align: center; border: 1px solid #eef4ff; animation: float 3s ease-in-out infinite;">
                    <div style="width: 60px; height: 60px; background: #eef4ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="#0056b3"><path d="M12,2L4.5,20.29L5.21,21L12,18L18.79,21L19.5,20.29L12,2Z"/></svg>
                    </div>
                    <span style="font-size: 11px; font-weight: 800; color: #002d5b; text-transform: uppercase; letter-spacing: 1px;">High Safety</span>
                    <h6 style="margin: 5px 0 0; font-size: 14px; color: #0056b3; font-weight: 700;">Low Radiation</h6>
                </div>

                <div style="position: absolute; bottom: -20px; right: -20px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(0,86,179,0.1) 0%, transparent 70%); z-index: 1;"></div>
            </div>

            <div style="flex: 1.2; min-width: 350px;">
                <div style="display: inline-flex; align-items: center; gap: 10px; background: #f0f7ff; padding: 10px 25px; border-radius: 50px; margin-bottom: 30px; border: 1px solid #d0e7ff;">
                    <span style="color: #0056b3; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 11px;">Advanced Imaging Center</span>
                </div>

                <h2 style="color: #002d5b; font-weight: 900; font-size: clamp(35px, 5vw, 48px); margin: 0 0 25px; line-height: 1.1;">
                    Diagnostik Presisi <br>
                    <span style="color: #0056b3;">Hasil Akurat</span>
                </h2>

                <p style="color: #666; line-height: 1.8; font-size: 17px; margin-bottom: 40px;">
                    Unit Radiologi kami dilengkapi dengan teknologi <i>High-Definition Imaging</i> untuk mendeteksi kelainan tubuh secara dini dengan detail yang sangat tajam.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 45px;">
                    <?php
                    $radiologi = [
                        ['icon' => 'M21,2H3C1.9,2,1,2.9,1,4v12c0,1.1,0.9,2,2,2h7v2H8v2h8v-2h-2v-2h7c1.1,0,2-0.9,2-2V4C23,2.9,22.1,2,21,2z', 'title' => 'Digital X-Ray'],
                        ['icon' => 'M12,2C6.48,2,2,6.48,2,12s4.48,10,10,10s10-4.48,10-10S17.52,2,12,2z M12,20c-4.41,0-8-3.59-8-8s3.59-8,8-8s8,3.59,8,8S16.41,20,12,20z', 'title' => 'CT-Scan 128 Slice'],
                        ['icon' => 'M13,2.05v3.03c3.39,0.49,6,3.39,6,6.92s-2.61,6.43-6,6.92v3.03c5.05-0.5,9-4.76,9-9.95S18.05,2.55,13,2.05z', 'title' => 'USG 4D Abdomen'],
                        ['icon' => 'M7,9h10V7H7V9z M7,13h10v-2H7V13z M7,17h10v-2H7V17z', 'title' => 'MRI 1.5 Tesla']
                    ];
                    foreach ($radiologi as $r) : ?>
                    <div style="display: flex; align-items: center; gap: 15px; padding: 20px; background: #fcfdfe; border-radius: 20px; border: 1px solid #f0f4f8; transition: 0.3s;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#0056b3"><path d="<?= $r['icon'] ?>"/></svg>
                        <span style="font-size: 15px; font-weight: 700; color: #002d5b;"><?= $r['title'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="display: flex; align-items: center; gap: 25px; flex-wrap: wrap;">
                    <a href="https://wa.me/628123456789" target="_blank" style="display: inline-block; background: #002d5b; color: #fff; padding: 20px 45px; border-radius: 20px; text-decoration: none; font-weight: 700; font-size: 16px; transition: 0.4s; box-shadow: 0 15px 30px rgba(0,45,91,0.25); display: flex; align-items: center; gap: 12px;" onmouseover="this.style.background='#0056b3'; this.style.transform='translateY(-5px)';" onmouseout="this.style.background='#002d5b'; this.style.transform='translateY(0)';" >
                        <span>KONSULTASI SEKARANG</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    
                    <p style="margin: 0; color: #888; font-size: 13px; max-width: 200px; line-height: 1.4;">
                        *Tersedia layanan 24 jam untuk kasus darurat (Cito).
                    </p>
                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</section>