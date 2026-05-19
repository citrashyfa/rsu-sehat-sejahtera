<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Portal Pasien RSU Sehat Sejahtera</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #0f172a;
            --secondary: #3b82f6;
            --accent: #0ea5e9;
            --success: #10b981;
            --danger: #ef4444;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        .particle {
            position: absolute;
            background: rgba(59, 130, 246, 0.2);
            border-radius: 50%;
            filter: blur(40px);
            z-index: 1;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.7);
            z-index: 10;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-logo .icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            font-size: 2rem;
            margin: 0 auto 15px;
            box-shadow: 0 15px 30px rgba(59, 130, 246, 0.3);
        }

        .brand-logo h2 {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
            margin: 0;
        }

        /* Alert Styles */
        .alert {
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            border: 1px solid transparent;
        }
        .alert-danger { background: #fef2f2; color: var(--danger); border-color: #fecaca; }
        .alert-success { background: #ecfdf5; color: var(--success); border-color: #a7f3d0; }

        .form-group { margin-bottom: 22px; position: relative; }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i.main-icon { position: absolute; left: 18px; color: #94a3b8; transition: 0.3s; font-style: normal; z-index: 2; }

        .form-input {
            width: 100%;
            padding: 16px 50px 16px 50px;
            border-radius: 18px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--secondary);
            background: #fff;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.15);
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            cursor: pointer;
            color: #94a3b8;
            transition: 0.3s;
            z-index: 2;
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 15px 30px -10px rgba(15, 23, 42, 0.4);
            margin-top: 10px;
        }

        .btn-login:hover {
            background: var(--secondary);
            transform: translateY(-4px);
            box-shadow: 0 25px 40px -15px rgba(59, 130, 246, 0.5);
        }

        .footer-auth { text-align: center; margin-top: 30px; font-size: 0.95rem; color: #64748b; }
        .footer-auth a { color: var(--secondary); text-decoration: none; font-weight: 700; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="auth-page">
    <div class="particle" style="width: 400px; height: 400px; top: -100px; right: -100px;"></div>
    <div class="particle" style="width: 300px; height: 300px; bottom: -50px; left: -50px; background: rgba(14, 165, 233, 0.15);"></div>

    <div class="login-container">
        <div class="brand-logo">
            <div class="icon">🏥</div>
            <h2>Portal Pasien</h2>
            <p>RSU Sehat Sejahtera</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger animate__animated animate__shakeX">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/login_process'); ?>" method="POST">
            <div class="form-group">
                <label>Username / Email</label>
                <div class="input-wrapper">
                    <i class="main-icon">👤</i>
                    <input type="text" name="identity" class="form-input" placeholder="Masukkan akun Anda" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="main-icon">🔒</i>
                    <input type="password" id="passwordField" name="password" class="form-input" placeholder="••••••••" required>
                    <span class="toggle-password" id="eyeToggle">👁️</span>
                </div>
            </div>

            <div style="text-align: right; margin-bottom: 25px;">
                <a href="#" style="font-size: 0.85rem; color: var(--secondary); text-decoration: none; font-weight: 600;">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang ➝</button>
        </form>

        <div class="footer-auth">
            Belum punya akun? <a href="<?= base_url('auth/register'); ?>">Daftar Pasien Baru</a>
        </div>
    </div>
</div>

<script>
    const eyeToggle = document.querySelector('#eyeToggle');
    const passwordField = document.querySelector('#passwordField');

    eyeToggle.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.textContent = type === 'password' ? '👁️' : '🕶️';
        this.style.color = type === 'password' ? '#94a3b8' : '#3b82f6';
    });
</script>

</body>
</html>