<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien Baru | RSU Sehat Sejahtera</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #0f172a;
            --secondary: #3b82f6;
            --accent: #0ea5e9;
            --danger: #ef4444;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at bottom right, #1e293b 0%, #0f172a 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
        }

        .bg-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(59, 130, 246, 0.1);
            filter: blur(100px);
            border-radius: 50%;
            z-index: 1;
        }

        .reg-container {
            width: 100%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 50px;
            border-radius: 40px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
            z-index: 10;
            animation: fadeInScale 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reg-header { text-align: center; margin-bottom: 30px; }
        .reg-header h2 { font-size: 2.2rem; font-weight: 800; color: var(--primary); letter-spacing: -1.5px; margin:0; }
        .reg-header p { color: #64748b; margin-top: 5px; }

        /* Alert Error */
        .alert-error {
            background: #fef2f2;
            color: var(--danger);
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
            border: 1px solid #fecaca;
            line-height: 1.5;
        }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 5px; }
        .form-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-style {
            width: 100%;
            padding: 14px 20px;
            border-radius: 15px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-family: inherit;
            font-size: 0.95rem;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .input-style:focus {
            outline: none;
            border-color: var(--secondary);
            background: #fff;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.1);
        }

        .full-width { grid-column: span 2; }

        .btn-reg {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary), #1e293b);
            color: white;
            border: none;
            border-radius: 18px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.4s;
            margin-top: 15px;
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.3);
        }

        .btn-reg:hover {
            transform: translateY(-3px);
            background: var(--secondary);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.4);
        }

        .footer-text { text-align: center; margin-top: 25px; color: #64748b; }
        .footer-text a { color: var(--secondary); text-decoration: none; font-weight: 700; }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .reg-container { padding: 30px; }
        }
    </style>
</head>
<body>

<div class="auth-page">
    <div class="bg-glow" style="top: -100px; left: -100px;"></div>
    
    <div class="reg-container">
        <div class="reg-header">
            <h2>Pendaftaran Pasien</h2>
            <p>Lengkapi data diri untuk Rekam Medis Digital</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <strong>Gagal Mendaftar:</strong><br>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/register_process'); ?>" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="input-style" placeholder="Nama sesuai KTP" value="<?= set_value('nama'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nomor NIK (16 Digit)</label>
                    <input type="number" name="nik" class="input-style" placeholder="NIK sebagai username" value="<?= set_value('nik'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Aktif</label>
                    <input type="email" name="email" class="input-style" placeholder="contoh@mail.com" value="<?= set_value('email'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <input type="tel" name="phone" class="input-style" placeholder="0812..." value="<?= set_value('phone'); ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="input-style" value="<?= set_value('tgl_lahir'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jk" class="input-style" required>
                        <option value="">Pilih...</option>
                        <option value="L" <?= set_select('jk', 'L'); ?>>Laki-laki</option>
                        <option value="P" <?= set_select('jk', 'P'); ?>>Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Buat Password</label>
                    <div style="position: relative;">
                        <input type="password" id="regPass" name="password" class="input-style" placeholder="Min. 5 Karakter" required>
                        <span id="toggleRegPass" style="position: absolute; right: 20px; top: 13px; cursor: pointer; opacity: 0.5;">👁️</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div style="position: relative;">
                        <input type="password" id="confirmRegPass" name="confirm_password" class="input-style" placeholder="Ulangi password" required>
                        <span id="toggleConfirmRegPass" style="position: absolute; right: 20px; top: 13px; cursor: pointer; opacity: 0.5;">👁️</span>
                    </div>
                </div>

                <div class="full-width">
                    <button type="submit" class="btn-reg">Daftar Akun Sekarang ➝</button>
                </div>
            </div>
        </form>

        <div class="footer-text">
            Sudah pernah terdaftar? <a href="<?= base_url('auth/login'); ?>">Masuk di sini</a>
        </div>
    </div>
</div>

<script>
    const toggleRegPass = document.querySelector('#toggleRegPass');
    const regPass = document.querySelector('#regPass');

    toggleRegPass.addEventListener('click', function() {
        const type = regPass.getAttribute('type') === 'password' ? 'text' : 'password';
        regPass.setAttribute('type', type);
        this.textContent = type === 'password' ? '👁️' : '🕶️';
        this.style.opacity = type === 'password' ? '0.5' : '1';
    });
</script>

</body>
</html>