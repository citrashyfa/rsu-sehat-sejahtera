<section style="padding: 80px 0; font-family: 'Poppins', sans-serif; background: #fdfdfe; min-height: 100vh;">
    <div style="max-width: 1100px; margin: 0 auto; padding: 0 20px;">
        
        <div style="background: linear-gradient(135deg, #b8860b 0%, #8b6508 100%); border-radius: 40px; padding: 50px; color: #fff; margin-bottom: 50px; position: relative; overflow: hidden; box-shadow: 0 25px 50px rgba(184,134,11,0.2);">
            <div style="position: absolute; right: -50px; top: -50px; opacity: 0.2;">
                <svg width="300" height="300" viewBox="0 0 24 24" fill="white"><path d="M10.59 13.41L13.17 16l-3.58 3.59L8.17 18.17l2.42-2.42-1.41-1.42-2.42 2.42-1.42-1.41L7.76 13H4v-2h3.76l-2.42-2.41 1.42-1.42 2.42 2.42 1.41-1.41-2.42-2.42 1.42-1.42L13.17 8l-2.58 2.59 2.58 2.58 2.58-2.58L18.34 13l-2.58 2.59 2.58 2.58-1.42 1.42-2.58-2.59-2.58 2.58-1.41-1.42 2.58-2.58-2.58-2.58z"/></svg>
            </div>
            <div style="position: relative; z-index: 2;">
                <span style="background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Surgical Center</span>
                <h1 style="margin: 20px 0 10px; font-size: clamp(28px, 4vw, 40px); font-weight: 800;">Jadwal Dokter <span style="color: #fff;">Bedah</span></h1>
                <p style="margin: 0; opacity: 0.9; font-size: 16px; max-width: 600px;">Ahli bedah berpengalaman dengan standar prosedur keselamatan internasional.</p>
            </div>
        </div>

        <div style="background: #ffffff; border-radius: 35px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fafbfc;">
                        <th style="padding: 30px; color: #8b6508; font-weight: 800; font-size: 14px; text-transform: uppercase;">Profil Dokter</th>
                        <th style="padding: 30px; color: #8b6508; font-weight: 800; font-size: 14px; text-transform: uppercase;">Hari Praktik</th>
                        <th style="padding: 30px; color: #8b6508; font-weight: 800; font-size: 14px; text-transform: uppercase;">Waktu</th>
                        <th style="padding: 30px; color: #8b6508; font-weight: 800; font-size: 14px; text-transform: uppercase; text-align: center;">Registrasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bedah = [
                        ['nama' => 'dr. Hendra Kusuma, Sp.B', 'hari' => 'Senin - Sabtu', 'jam' => '10:00 - 14:00'],
                        ['nama' => 'dr. Rian Faris, Sp.BA', 'hari' => 'Senin - Kamis', 'jam' => '08:00 - 12:00'],
                        ['nama' => 'dr. Surya Utama, Sp.OT', 'hari' => 'Rabu - Jumat', 'jam' => '13:00 - 16:00'],
                        ['nama' => 'dr. Linda Sari, Sp.B', 'hari' => 'Selasa & Sabtu', 'jam' => '15:00 - 19:00'],
                        ['nama' => 'dr. Kevin Pratama, Sp.B', 'hari' => 'Senin - Rabu', 'jam' => '17:00 - 21:00'],
                    ];
                    foreach ($bedah as $d) : ?>
                    <tr style="border-bottom: 1px solid #f9f9f9; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#fffcf5'; this.style.transform='scale(1.01)';" onmouseout="this.style.backgroundColor='transparent'; this.style.transform='scale(1)';">
                        <td style="padding: 25px 30px;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 55px; height: 55px; background: #fff9e6; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="#b8860b"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4s-4 1.79-4 4s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                                <div>
                                    <h5 style="margin: 0; color: #002d5b; font-weight: 700; font-size: 16px;"><?= $d['nama'] ?></h5>
                                    <span style="font-size: 12px; color: #b8860b; font-weight: 600;">● Praktik Aktif</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 25px 30px; color: #666; font-size: 14px;"><?= $d['hari'] ?></td>
                        <td style="padding: 25px 30px;">
                            <div style="display: inline-block; background: #fff9e6; color: #b8860b; padding: 6px 15px; border-radius: 10px; font-weight: 700; font-size: 13px;">
                                <?= $d['jam'] ?> WIB
                            </div>
                        </td>
                        <td style="padding: 25px 30px; text-align: center;">
                            <a href="https://wa.me/628123456789?text=Halo, saya ingin daftar jadwal dokter <?= $d['nama'] ?>" 
                                target="_blank" 
                                style="background: #20d962; color: #fff; padding: 12px 25px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 800; display: inline-flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 8px 15px rgba(32,217,98,0.3); border: none; font-family: 'Poppins', sans-serif;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.587-5.766-5.764-5.766zm3.392 8.221c-.142.399-.715.762-1.092.822-.336.053-.77.061-1.248-.093-.304-.099-.68-.225-1.168-.426-2.073-.853-3.414-2.966-3.518-3.104-.103-.139-.838-1.114-.838-2.14 0-1.027.534-1.533.723-1.742.188-.209.412-.261.549-.261.137 0 .274.001.393.006.124.005.29-.047.453.346.165.399.565 1.378.614 1.477.05.099.083.214.017.347-.067.132-.101.214-.201.33-.1.115-.21.257-.3.346-.101.099-.206.208-.089.41.117.202.52 1.054 1.118 1.587.772.688 1.42.905 1.623 1.006.202.102.321.085.441-.05.12-.136.516-.598.653-.803.137-.204.274-.171.462-.101.19.07 1.201.566 1.408.67.208.103.346.152.396.237.05.085.05.49-.092.889z"/>
                                </svg>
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