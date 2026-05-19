<section style="padding: 80px 0; font-family: 'Poppins', sans-serif; background: #fdfdfe; min-height: 100vh;">
    <div style="max-width: 1100px; margin: 0 auto; padding: 0 20px;">
        
        <div style="background: linear-gradient(135deg, #002d5b 0%, #004a99 100%); border-radius: 40px; padding: 50px; color: #fff; margin-bottom: 50px; position: relative; overflow: hidden; box-shadow: 0 25px 50px rgba(0,45,91,0.2);">
            <div style="position: absolute; right: -50px; top: -50px; opacity: 0.1;">
                <svg width="300" height="300" viewBox="0 0 24 24" fill="white"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <div style="position: relative; z-index: 2;">
                <span style="background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Cardiology Center</span>
                <h1 style="margin: 20px 0 10px; font-size: clamp(28px, 4vw, 40px); font-weight: 800;">Jadwal Dokter <span style="color: #ff4d4f;">Jantung</span></h1>
                <p style="margin: 0; opacity: 0.8; font-size: 16px; max-width: 600px;">Didukung oleh tim dokter spesialis jantung terbaik dengan teknologi pemantauan jantung terkini.</p>
            </div>
        </div>

        <div style="background: #ffffff; border-radius: 35px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fafbfc;">
                        <th style="padding: 30px; color: #002d5b; font-weight: 800; font-size: 14px; text-transform: uppercase;">Profil Dokter</th>
                        <th style="padding: 30px; color: #002d5b; font-weight: 800; font-size: 14px; text-transform: uppercase;">Hari Praktik</th>
                        <th style="padding: 30px; color: #002d5b; font-weight: 800; font-size: 14px; text-transform: uppercase;">Waktu</th>
                        <th style="padding: 30px; color: #002d5b; font-weight: 800; font-size: 14px; text-transform: uppercase; text-align: center;">Registrasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $jantung = [
                        ['nama' => 'dr. Ahmad Junaedi, Sp.JP', 'hari' => 'Senin - Rabu', 'jam' => '08:00 - 12:00', 'gender' => 'male'],
                        ['nama' => 'dr. Siska Wahyuni, Sp.JP', 'hari' => 'Kamis - Sabtu', 'jam' => '14:00 - 17:00', 'gender' => 'female'],
                        ['nama' => 'dr. Bambang Heru, Sp.JP', 'hari' => 'Senin - Jumat', 'jam' => '17:00 - 20:00', 'gender' => 'male'],
                        ['nama' => 'dr. Dewi Sartika, Sp.JP', 'hari' => 'Selasa & Kamis', 'jam' => '09:00 - 13:00', 'gender' => 'female'],
                        ['nama' => 'dr. Lukman Hakim, Sp.JP', 'hari' => 'Sabtu & Minggu', 'jam' => '10:00 - 14:00', 'gender' => 'male'],
                    ];
                    foreach ($jantung as $d) : ?>
                    <tr style="border-bottom: 1px solid #f8f9fa; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#f9faff'; this.style.transform='scale(1.01)';" onmouseout="this.style.backgroundColor='transparent'; this.style.transform='scale(1)';">
                        <td style="padding: 25px 30px;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 55px; height: 55px; background: #eef4ff; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="#0056b3"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4s-4 1.79-4 4s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                                <div>
                                    <h5 style="margin: 0; color: #002d5b; font-weight: 700; font-size: 16px;"><?= $d['nama'] ?></h5>
                                    <span style="font-size: 12px; color: #28a745; font-weight: 600;">● Praktik Aktif</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 25px 30px;">
                            <div style="display: flex; align-items: center; gap: 8px; color: #666; font-size: 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?= $d['hari'] ?>
                            </div>
                        </td>
                        <td style="padding: 25px 30px;">
                            <div style="display: inline-block; background: #fff1f0; color: #ff4d4f; padding: 6px 15px; border-radius: 10px; font-weight: 700; font-size: 13px;">
                                <?= $d['jam'] ?> WIB
                            </div>
                        </td>
                        <td style="padding: 25px 30px; text-align: center;">
                            <a href="https://wa.me/628123456789?text=Halo, saya ingin daftar jadwal dokter <?= $d['nama'] ?>" target="_blank" style="background: #25d366; color: #fff; padding: 12px 25px; border-radius: 15px; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 10px 20px rgba(37,211,102,0.2);">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412 0 6.556-5.338 11.892-11.893 11.892-1.997-.001-3.951-.499-5.688-1.447l-6.309 1.655zm6.357-3.872l.456.27c1.466.867 3.153 1.325 4.882 1.326 5.4 0 9.794-4.394 9.795-9.795 0-2.617-1.019-5.078-2.87-6.928s-4.311-2.87-6.928-2.87c-5.4 0-9.795 4.395-9.795 9.797 0 1.764.47 3.486 1.36 5.011l.297.511-1.108 4.047 4.145-1.087z"/></svg>
                                DAFTAR VIA WA
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>