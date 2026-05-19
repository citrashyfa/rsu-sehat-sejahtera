<section style="padding: 80px 0; font-family: 'Poppins', sans-serif; background: #f8fafc; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div style="text-align: center; margin-bottom: 70px;">
            <h1 style="color: #002d5b; font-weight: 900; font-size: 48px; margin: 0; letter-spacing: -1px;">Direktori Jadwal Dokter</h1>
            <p style="color: #64748b; font-size: 18px; margin-top: 10px;">Informasi lengkap 20 Poliklinik Spesialis & Umum RSU Sehat Sejahtera</p>
            <div style="width: 100px; height: 6px; background: #20d962; margin: 25px auto; border-radius: 50px;"></div>
        </div>

        <?php
        // Daftar 20 Poli Lengkap dengan Warna
        $daftar_poli = [
            'Jantung' => '#ff4d4f', 'Anak' => '#00aaff', 'Bedah Umum' => '#b8860b', 
            'Penyakit Dalam' => '#0056b3', 'Kandungan (Obgyn)' => '#e91e63', 'Mata' => '#009688', 
            'THT-KL' => '#673ab7', 'Saraf' => '#3f51b5', 'Kulit & Kelamin' => '#ff5722', 
            'Gigi' => '#795548', 'Psikologi' => '#9c27b0', 'Paru' => '#607d8b', 
            'Rehabilitasi Medik' => '#8bc34a', 'Ortopedi' => '#ff9800', 'Urologi' => '#2196f3', 
            'Gizi Klinik' => '#4caf50', 'Bedah Saraf' => '#f44336', 'Kebidanan' => '#ff4081',
            'Umum' => '#2d3436', 'Radiologi' => '#636e72'
        ];

        $i = 1;
        foreach ($daftar_poli as $nama_poli => $warna) : 
            
            // Logika Nama Dokter per Poli
            switch ($nama_poli) {
                case 'Jantung':
                    $dokters = ["dr. Ahmad Junaedi, Sp.JP", "dr. Siska Wahyuni, Sp.JP", "dr. Bambang Heru, Sp.JP", "dr. Dewi Sartika, Sp.JP", "dr. Lukman Hakim, Sp.JP"];
                    $univ = ["UI (Jakarta)", "UNAIR (Surabaya)", "UGM (Yogyakarta)", "UI (Jakarta)", "UNDIP (Semarang)"];
                    break;
                case 'Anak':
                    $dokters = ["dr. Budi Santoso, Sp.A", "dr. Siti Maria, Sp.A", "dr. Rani Wijaya, Sp.A", "dr. Andi Setiawan, Sp.A", "dr. Maya Putri, Sp.A"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNPAD (Bandung)", "UI (Jakarta)"];
                    break;
                case 'Bedah Umum':
                    $dokters = ["dr. Hendra Kusuma, Sp.B", "dr. Rian Faris, Sp.BA", "dr. Surya Utama, Sp.OT", "dr. Linda Sari, Sp.B", "dr. Kevin Pratama, Sp.B"];
                    $univ = ["UGM (Yogyakarta)", "UI (Jakarta)", "UNAIR (Surabaya)", "UNDIP (Semarang)", "UNPAD (Bandung)"];
                    break;
                case 'Penyakit Dalam':
                    $dokters = ["dr. Firman Syah, Sp.PD", "dr. Indah Permata, Sp.PD", "dr. Gunawan Adi, Sp.PD", "dr. Fitri Handayani, Sp.PD", "dr. Agus Setiawan, Sp.PD"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNDIP (Semarang)", "UNPAD (Bandung)"];
                    break;
                case 'Kandungan (Obgyn)':
                    $dokters = ["dr. Siti Aminah, Sp.OG", "dr. Rina Lestari, Sp.OG", "dr. Bambang Susilo, Sp.OG", "dr. Dewi Sartika, Sp.OG", "dr. Anita Wijaya, Sp.OG"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNHAS (Makassar)", "UNPAD (Bandung)"];
                    break;
                case 'Mata':
                    $dokters = ["dr. Yoga Pratama, Sp.M", "dr. Sari Rejeki, Sp.M", "dr. Lukman Hakim, Sp.M", "dr. Dian Kusuma, Sp.M", "dr. Irwan Syah, Sp.M"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNDIP (Semarang)", "UNAIR (Surabaya)", "Brawijaya (Malang)"];
                    break;
                case 'THT-KL':
                    $dokters = ["dr. Hendriawan, Sp.THT-KL", "dr. Nabila Putri, Sp.THT-KL", "dr. Rizal Fauzi, Sp.THT-KL", "dr. Maya Sophia, Sp.THT-KL", "dr. Taufik Hidayat, Sp.THT-KL"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNPAD (Bandung)", "UNAIR (Surabaya)", "UNDIP (Semarang)"];
                    break;
                case 'Saraf':
                    $dokters = ["dr. Anton Wijaya, Sp.N", "dr. Grace Monica, Sp.N", "dr. Surya Darma, Sp.N", "dr. Listiawati, Sp.N", "dr. Fadel Muhammad, Sp.N"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNPAD (Bandung)", "UNDIP (Semarang)"];
                    break;
                case 'Kulit & Kelamin':
                    $dokters = ["dr. Clarissa Putri, Sp.DVE", "dr. Rudy Hermawan, Sp.DVE", "dr. Siska Amelia, Sp.DVE", "dr. Denny Saputra, Sp.DVE", "dr. Nadia Hasan, Sp.DVE"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNPAD (Bandung)", "Brawijaya (Malang)"];
                    break;
                case 'Gigi':
                    $dokters = ["drg. Anita Putri, Sp.KG", "drg. Budi Hartono, Sp.BM", "drg. Citra Lestari", "drg. Dedi Kurniawan, Sp.Perio", "drg. Eka Wahyuni, Sp.KGA"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNPAD (Bandung)", "USU (Medan)"];
                    break;
                case 'Psikologi':
                    $dokters = ["Sari Rahayu, M.Psi", "Andi Wijaya, M.Psi", "Maya Safitri, M.Psi", "Hendra Kusuma, M.Psi", "Rina Permata, M.Psi"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNPAD (Bandung)", "UNAIR (Surabaya)", "UNDIP (Semarang)"];
                    break;
                case 'Paru':
                    $dokters = ["dr. Lukman Hakim, Sp.P", "dr. Indah Sari, Sp.P", "dr. Faisal Basri, Sp.P", "dr. Dewi Sartika, Sp.P", "dr. Agus Darmawan, Sp.P"];
                    $univ = ["UI (Jakarta)", "UGM (Yogyakarta)", "UNAIR (Surabaya)", "UNHAS (Makassar)", "UNPAD (Bandung)"];
                    break;
                case 'Rehabilitasi Medik':
                    $dokters = ["dr. Rizky Amalia, Sp.KFR", "dr. Bambang Heru, Sp.KFR", "dr. Siti Aminah, Sp.KFR", "dr. Hendra Setiawan, Sp.KFR", "dr. Nina Marlina, Sp.KFR"];
                    $univ = ["UI", "Univ. of Sydney (AU)", "UNAIR", "Kyoto Univ. (JP)", "UNPAD"];
                    break;
                case 'Ortopedi':
                    $dokters = ["dr. Surya Utama, Sp.OT", "dr. Aris Munandar, Sp.OT", "dr. Taufik Ismail, Sp.OT", "dr. Kevin Pratama, Sp.OT", "dr. Linda Sari, Sp.OT"];
                    $univ = ["Heidelberg (Jerman)", "UI", "UGM", "NUS (Singapore)", "UNDIP"];
                    break;
                case 'Urologi':
                    $dokters = ["dr. Joko Susilo, Sp.U", "dr. Rani Wijaya, Sp.U", "dr. Ahmad Fadhil, Sp.U", "dr. Siska Amelia, Sp.U", "dr. Gunawan Santoso, Sp.U"];
                    $univ = ["UI", "Stanford Univ. (USA)", "UGM", "Univ. of Melbourne (AU)", "UNPAD"];
                    break;
                case 'Gizi Klinik':
                    $dokters = ["dr. Farhan Zaki, Sp.GK", "dr. Bella Citra, Sp.GK", "dr. Dimas Anggara, Sp.GK", "dr. Sheila Dara, Sp.GK", "dr. Yusuf Mansur, Sp.GK"];
                    $univ = ["Tokyo Medical (JP)", "Univ. of Hong Kong", "UI", "King's College (UK)", "UGM"];
                    break;
                case 'Bedah Saraf':
                    $dokters = ["dr. Anton Wijaya, Sp.BS", "dr. Grace Monica, Sp.BS", "dr. Fadel Muhammad, Sp.BS", "dr. Listiawati, Sp.BS", "dr. Denny Saputra, Sp.BS"];
                    $univ = ["Harvard (USA)", "Oxford (UK)", "UNAIR", "UNPAD", "Univ. of Tokyo (JP)"];
                    break;
                case 'Kebidanan':
                    $dokters = ["dr. Amira Husna, Sp.OG", "dr. Doni Pratama, Sp.OG", "dr. Kartika Sari, Sp.OG", "dr. Lukman Wijaya, Sp.OG", "dr. Nadia Utami, Sp.OG"];
                    $univ = ["Harvard (USA)", "Univ. of Auckland (NZ)", "UNAIR", "National Taiwan Univ.", "Univ. of Malaya"];
                    break;
                case 'Umum':
                    $dokters = ["dr. Budi Santoso", "dr. Siti Maria", "dr. Andi Setiawan", "dr. Maya Putri", "dr. Rizky Ramadhan"];
                    $univ = ["UI", "Monash Univ. (AU)", "UNAIR", "UGM", "Leiden Univ. (NL)"];
                    break;
                case 'Radiologi':
                    $dokters = ["dr. Hendra Kusuma, Sp.Rad", "dr. Rian Faris, Sp.Rad", "dr. Nadia Hasan, Sp.Rad", "dr. Irwan Syah, Sp.Rad", "dr. Clarissa Putri, Sp.Rad"];
                    $univ = ["Johns Hopkins (USA)", "UI", "Univ. of Toronto (CA)", "UNPAD", "Seoul National Univ."];
                    break;
                default:
                    $dokters = ["Dr. Pratama", "Dr. Wijaya", "Dr. Kusuma", "Dr. Sari", "Dr. Hidayat"];
                    $univ = ["UI", "UGM", "UNAIR", "UNPAD", "UNDIP"];
            }

            $haris = ["Senin - Jumat", "Selasa - Sabtu", "Rabu - Minggu", "Senin - Kamis", "Jumat - Minggu"];
            $jams = ["08:00 - 13:00", "14:00 - 18:00", "17:00 - 21:00", "09:00 - 14:00", "15:00 - 20:00"];
        ?>
            <div style="margin-bottom: 60px; background: #fff; border-radius: 40px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
                
                <div style="background: <?= $warna ?>; padding: 30px 45px; color: #fff; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-size: 12px; font-weight: 700; opacity: 0.9; text-transform: uppercase; letter-spacing: 2px;">Unit Layanan Spesialis</span>
                        <h3 style="margin: 5px 0 0; font-weight: 800; font-size: 24px;">POLIKLINIK <?= strtoupper($nama_poli) ?></h3>
                    </div>
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-weight: 900; font-size: 20px;"><?= str_pad($i++, 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #fcfdfe; border-bottom: 2px solid #f1f5f9;">
                                <th style="padding: 25px 45px; text-align: left; color: #64748b; font-size: 13px;">NAMA DOKTER</th>
                                <th style="padding: 25px; text-align: left; color: #64748b; font-size: 13px;">HARI PRAKTIK</th>
                                <th style="padding: 25px; text-align: left; color: #64748b; font-size: 13px;">JAM OPERASIONAL</th>
                                <th style="padding: 25px 45px; text-align: center; color: #64748b; font-size: 13px;">REGISTRASI ONLINE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for($j=0; $j<5; $j++) : ?>
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.3s;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='transparent';">
                                <td style="padding: 22px 45px;">
                                    <div style="font-weight: 700; color: #0f172a; font-size: 16px;"><?= $dokters[$j] ?></div>
                                    <div style="font-size: 11px; color: #64748b; font-weight: 600; margin-top: 4px;">Lulusan: <?= $univ[$j] ?></div>
                                    <div style="font-size: 10px; color: #20d962; font-weight: 800; margin-top: 4px; text-transform: uppercase;">● Praktik Aktif</div>
                                </td>
                                <td style="padding: 22px; color: #475569; font-size: 14px;"><?= $haris[$j] ?></td>
                                <td style="padding: 22px;">
                                    <span style="background: #f1f5f9; color: <?= $warna ?>; padding: 7px 15px; border-radius: 12px; font-weight: 800; font-size: 13px; border: 1px solid rgba(0,0,0,0.05);">
                                        <?= $jams[$j] ?> WIB
                                    </span>
                                </td>
                                <td style="padding: 22px 45px; text-align: center;">
                                    <a href="https://wa.me/628123456789?text=Daftar Poli <?= $nama_poli ?> Dokter <?= $dokters[$j] ?>" target="_blank" style="background: #20d962; color: #fff; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-size: 13px; font-weight: 800; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(32,217,98,0.25); transition: 0.3s;">
                                        DAFTAR VIA WA
                                    </a>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

        <div style="background: #0f172a; border-radius: 40px; padding: 60px; position: relative; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.2);">
            <div style="position: absolute; right: -20px; bottom: -20px; opacity: 0.1;">
                <svg width="400" height="400" viewBox="0 0 24 24" fill="white"><path d="M18 18.5c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zM6 18.5c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zM19 12h-1.5c0-1.7-1.3-3-3-3s-3 1.3-3 3H5c-1.1 0-2 .9-2 2v3h2.1c.4-1.2 1.5-2 2.9-2s2.5.8 2.9 2h4.2c.4-1.2 1.5-2 2.9-2s2.5.8 2.9 2H21v-5l-2-2z"/></svg>
            </div>
            <div style="position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 40px;">
                <div style="max-width: 500px;">
                    <div style="display: inline-block; background: #ff4d4f; color: #fff; padding: 5px 15px; border-radius: 10px; font-size: 12px; font-weight: 800; margin-bottom: 15px;">EMERGENCY 24/7</div>
                    <h2 style="color: #fff; font-size: 32px; font-weight: 800; margin: 0;">Operasional Ambulans Gawat Darurat</h2>
                    <p style="color: #94a3b8; font-size: 16px; margin-top: 10px;">Layanan penjemputan medis dengan peralatan lengkap dan tenaga medis terlatih siap siaga setiap hari.</p>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 30px 50px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); text-align: center;">
                    <p style="color: #fff; font-size: 14px; font-weight: 600; margin: 0 0 10px; opacity: 0.6;">HUBUNGI HOTLINE</p>
                    <a href="tel:08123456789" style="color: #20d962; font-size: 36px; font-weight: 900; text-decoration: none; letter-spacing: 1px;">0812-3456-7890</a>
                </div>
            </div>
        </div>

    </div>
</section>