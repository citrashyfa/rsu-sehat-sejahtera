<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Sultan | RSU Sehat Sejahtera</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root {
            --primary: #0f172a;
            --secondary: #3b82f6;
            --accent: #20d962;
            --soft-blue: #eff6ff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            margin: 0; padding: 20px; min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
        }

        .main-card {
            max-width: 900px; width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 40px;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.15);
            overflow: hidden; border: 1px solid white;
        }

        .header-sultan {
            background: var(--primary); padding: 45px; color: white;
            position: relative; border-bottom-left-radius: 60px;
        }

        .header-sultan h1 { margin: 0; font-size: 2.2rem; font-weight: 800; }
        .header-sultan p { margin: 10px 0 0; opacity: 0.7; font-size: 1rem; }

        .form-body { padding: 45px; }
        
        .grid-container {
            display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;
        }

        .input-title {
            font-weight: 800; font-size: 0.75rem; text-transform: uppercase;
            letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 10px; display: block;
        }

        select, input {
            width: 100%; padding: 18px; border-radius: 20px;
            border: 2px solid #f1f5f9; background: #f8fafc;
            font-family: inherit; font-size: 1rem; font-weight: 600;
            color: var(--primary); transition: 0.4s; box-sizing: border-box;
        }

        select:focus, input:focus {
            outline: none; border-color: var(--secondary); background: white;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1);
        }

        /* Info Jadwal Card */
        .jadwal-card {
            background: var(--soft-blue); padding: 20px; border-radius: 25px;
            border-left: 6px solid var(--secondary); margin-bottom: 30px;
            display: none; animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-submit {
            width: 100%; padding: 25px; background: var(--primary);
            color: white; border: none; border-radius: 25px;
            font-size: 1.2rem; font-weight: 800; cursor: pointer;
            transition: 0.4s; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        }

        .btn-submit:hover {
            background: var(--secondary); transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(59, 130, 246, 0.3);
        }

        .badge-live {
            color: var(--accent); font-size: 0.7rem; font-weight: 800;
            display: flex; align-items: center; gap: 5px; margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="main-card">
    <div class="header-sultan">
        <h1>Halo, <?= $user_nama; ?>! ✨</h1>
        <p>NIK: <?= $user_nik; ?> | Pilih jadwal dokter terbaik Anda hari ini.</p>
    </div>

    <form action="<?= base_url('bookingg/simpan_pendaftaran'); ?>" method="POST" class="form-body">
        
        <div class="grid-container">
            <div>
                <span class="input-title">📍 Poliklinik</span>
                <select name="poli" id="poli" onchange="filterDokter()" required>
                    <option value="">-- Pilih Poliklinik --</option>
                    <option value="Jantung">Poliklinik Jantung</option>
                    <option value="Anak">Poliklinik Anak</option>
                    <option value="Bedah Umum">Poliklinik Bedah Umum</option>
                    <option value="Penyakit Dalam">Poliklinik Penyakit Dalam</option>
                    <option value="Kandungan (Obgyn)">Poliklinik Kandungan (Obgyn)</option>
                    <option value="Mata">Poliklinik Mata</option>
                    <option value="Saraf">Poliklinik Saraf</option>
                    <option value="Gigi">Poliklinik Gigi</option>
                    <option value="Psikologi">Poliklinik Psikologi</option>
                    <option value="Umum">Poliklinik Umum</option>
                </select>
            </div>
            <div>
                <span class="input-title">🛋️ Tipe Layanan</span>
                <select name="kamar" required>
                    <option value="Eksekutif">💎 VIP Eksekutif</option>
                    <option value="Reguler">🏥 Reguler</option>
                    <option value="BPJS Kesehatan">💳 BPJS Kesehatan</option>
                </select>
            </div>
        </div>

        <div class="grid-container">
            <div>
                <span class="input-title">👨‍⚕️ Pilih Dokter</span>
                <select name="dokter" id="dokter" onchange="showJadwal()" required disabled>
                    <option value="">-- Pilih Poli Dahulu --</option>
                </select>
            </div>
            <div>
                <span class="input-title">📅 Tanggal Kontrol</span>
                <input type="date" name="tgl_kunjungan" required min="<?= date('Y-m-d'); ?>">
            </div>
        </div>

        <div id="jadwal-area" class="jadwal-card">
            <div style="color: var(--secondary); font-size: 0.8rem; font-weight: 800; text-transform: uppercase;">Informasi Praktik:</div>
            <div id="hari-praktik" style="font-size: 1.1rem; font-weight: 800; color: var(--primary); margin-top: 5px;"></div>
            <div class="badge-live">● PRAKTIK AKTIF MINGGU INI</div>
        </div>

        <div class="grid-container">
            <div>
                <span class="input-title">⏰ Sesi Waktu</span>
                <select name="sesi" required>
                    <option value="Pagi">Pagi (08:00 - 12:00)</option>
                    <option value="Siang">Siang (13:00 - 17:00)</option>
                    <option value="Sore">Malam (18:00 - 21:00)</option>
                </select>
            </div>
            <div>
                <span class="input-title">💳 Metode Bayar</span>
                <select name="pembayaran" required>
                    <option value="BPJS Kesehatan">BPJS Kesehatan</option>
                    <option value="Umum/Mandiri">Umum / Mandiri</option>
                    <option value="Asuransi Swasta">Asuransi Swasta</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-submit">Konfirmasi & Ambil Antrean ➜</button>
    </form>
</div>

<script>
    // DATA MASTER SESUAI DIREKTORI MU
    const dataRS = {
        "Jantung": [
            {n: "dr. Ahmad Junaedi, Sp.JP", h: "Senin - Jumat | 08:00 - 13:00"},
            {n: "dr. Siska Wahyuni, Sp.JP", h: "Selasa - Sabtu | 14:00 - 18:00"}
        ],
        "Anak": [
            {n: "dr. Budi Santoso, Sp.A", h: "Senin - Jumat | 09:00 - 14:00"},
            {n: "dr. Siti Maria, Sp.A", h: "Rabu - Minggu | 15:00 - 20:00"}
        ],
        "Bedah Umum": [
            {n: "dr. Hendra Kusuma, Sp.B", h: "Senin - Kamis | 08:00 - 13:00"},
            {n: "dr. Rian Faris, Sp.BA", h: "Jumat - Minggu | 17:00 - 21:00"}
        ],
        "Saraf": [
            {n: "dr. Anton Wijaya, Sp.N", h: "Senin - Jumat | 08:00 - 13:00"},
            {n: "dr. Grace Monica, Sp.N", h: "Selasa - Sabtu | 14:00 - 18:00"}
        ],
        "Gigi": [
            {n: "drg. Anita Putri, Sp.KG", h: "Senin - Kamis | 09:00 - 14:00"},
            {n: "drg. Citra Lestari", h: "Jumat - Minggu | 15:00 - 20:00"}
        ],
        "Umum": [
            {n: "dr. Rizky Ramadhan", h: "Senin - Minggu (24 Jam)"},
            {n: "dr. Maya Putri", h: "Senin - Jumat | 08:00 - 16:00"}
        ]
        // Tambahkan poli lain di sini dengan format yang sama
    };

    function filterDokter() {
        const poliVal = document.getElementById('poli').value;
        const dokterSelect = document.getElementById('dokter');
        
        dokterSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';
        document.getElementById('jadwal-area').style.display = 'none';

        if (poliVal && dataRS[poliVal]) {
            dokterSelect.disabled = false;
            dataRS[poliVal].forEach(dr => {
                let opt = document.createElement('option');
                opt.value = dr.n;
                opt.innerHTML = dr.n;
                dokterSelect.appendChild(opt);
            });
        } else {
            dokterSelect.disabled = true;
        }
    }

    function showJadwal() {
        const poliVal = document.getElementById('poli').value;
        const dokterVal = document.getElementById('dokter').value;
        const area = document.getElementById('jadwal-area');
        const text = document.getElementById('hari-praktik');

        const drFound = dataRS[poliVal].find(x => x.n === dokterVal);
        if (drFound) {
            area.style.display = 'block';
            text.innerHTML = drFound.h;
        }
    }
</script>

</body>
</html>