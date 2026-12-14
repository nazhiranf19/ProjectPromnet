@extends('layouts.login')

@section('title', 'Login | SIMFONI TA')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f5f8fb;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        color: #1e293b;
    }

    .simfoni-login-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px;
        background: #f5f8fb;
    }

    .simfoni-login-container {
        width: 100%;
        max-width: 1228px;
        min-height: 760px;
        display: grid;
        grid-template-columns: 42% 58%;
        background: #fff;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 55px rgba(15, 42, 65, 0.10);
    }

    /* PANEL KIRI */

    .simfoni-login-left {
        position: relative;
        overflow: hidden;
        padding: 48px;
        color: white;
        background: #00537a;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .simfoni-login-left::before {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        top: -55px;
        right: -48px;
    }

    .simfoni-login-left::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(255,186,66,.10);
        bottom: -210px;
        right: -50px;
    }

    .simfoni-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        color: white;
        text-decoration: none;
        position: relative;
        z-index: 1;
    }

    .simfoni-brand-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: #ffba42;
        color: #00537a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        font-weight: 800;
    }

    .simfoni-brand-name {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .simfoni-brand-subtitle {
        font-size: 12px;
        letter-spacing: 1.5px;
        margin-top: 3px;
        color: #d8eaf2;
    }

    .simfoni-left-content {
        position: relative;
        z-index: 1;
        margin-top: 45px;
        margin-bottom: 40px;
    }

    .simfoni-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 15px;
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #ffba42;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .3px;
        margin-bottom: 26px;
    }

    .simfoni-label-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #ffba42;
    }

    .simfoni-left-content h1 {
        color: white;
        font-size: clamp(32px, 3.1vw, 44px);
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -1.5px;
        margin: 0 0 22px;
    }

    .simfoni-left-content h1 span {
        color: #ffba42;
    }

    .simfoni-left-content p {
        color: #e0edf4;
        font-size: 16px;
        line-height: 1.75;
        margin: 0;
    }

    .simfoni-left-features {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .simfoni-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .simfoni-feature-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 12px;
        background: rgba(255,255,255,.13);
        color: #ffba42;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 23px;
    }

    .simfoni-feature strong {
        display: block;
        font-size: 15px;
        color: white;
        margin-bottom: 4px;
    }

    .simfoni-feature span {
        display: block;
        color: #d5e8f1;
        font-size: 13px;
    }

    /* PANEL KANAN */

    .simfoni-login-right {
        padding: 60px 12.5%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
    }

    .simfoni-login-form-container {
        width: 100%;
        max-width: 540px;
    }

    .simfoni-welcome {
        color: #00537a;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .simfoni-login-heading h2 {
        font-size: 36px;
        line-height: 1.2;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 10px;
        letter-spacing: -.8px;
    }

    .simfoni-login-heading p {
        font-size: 16px;
        color: #64748b;
        line-height: 1.7;
        margin: 0 0 38px;
    }

    .simfoni-form-group {
        margin-bottom: 24px;
    }

    .simfoni-form-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 11px;
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
    }

    .simfoni-input-wrapper {
        position: relative;
    }

    .simfoni-input {
        width: 100%;
        height: 55px;
        border: 1px solid #dce5ee;
        border-radius: 14px;
        background: #f8fafc;
        padding: 0 19px;
        font-size: 15px;
        color: #1e293b;
        outline: none;
        transition: .2s;
    }

    .simfoni-input:focus {
        border-color: #00537a;
        background: white;
        box-shadow: 0 0 0 3px rgba(0,83,122,.08);
    }

    .simfoni-input::placeholder {
        color: #94a3b8;
    }

    .simfoni-forgot {
        color: #00537a;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .simfoni-forgot:hover {
        color: #006e9e;
    }

    .simfoni-toggle-password {
        position: absolute;
        top: 50%;
        right: 17px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 19px;
        cursor: pointer;
    }

    .simfoni-remember {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #64748b;
        font-size: 15px;
        margin: 2px 0 27px;
    }

    .simfoni-remember input {
        width: 19px;
        height: 19px;
        accent-color: #00537a;
        cursor: pointer;
    }

    .simfoni-submit {
        width: 100%;
        height: 58px;
        border: none;
        border-radius: 14px;
        background: #ffba42;
        color: #003b57;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 10px rgba(0,0,0,.12);
        transition: .2s;
    }

    .simfoni-submit:hover {
        background: #f2a926;
        transform: translateY(-2px);
    }

    .simfoni-submit span {
        margin-left: 6px;
        font-size: 19px;
    }

    /* HAK AKSES */

    .simfoni-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 39px 0 30px;
    }

    .simfoni-divider span {
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .simfoni-divider p {
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
        margin: 0;
    }

    .simfoni-roles {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .simfoni-role {
        padding: 15px 8px;
        min-height: 110px;
        border: 1px solid #d9e8ef;
        border-radius: 15px;
        background: #ebf4f8;
        text-align: center;
    }

    .simfoni-role.admin {
        background: #fff8ec;
        border-color: #ffe2ad;
    }

    .simfoni-role-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        background: #00537a;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 800;
        margin: 0 auto 9px;
    }

    .simfoni-role.admin .simfoni-role-icon {
        background: #ffba42;
        color: #003b57;
    }

    .simfoni-role strong {
        display: block;
        color: #1e293b;
        font-size: 13px;
    }

    .simfoni-role small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-top: 4px;
    }

    .simfoni-back {
        text-align: center;
        margin-top: 28px;
    }

    .simfoni-back a {
        color: #00537a;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .simfoni-login-container {
            grid-template-columns: 1fr;
            max-width: 600px;
        }

        .simfoni-login-left {
            min-height: 430px;
            padding: 35px;
        }

        .simfoni-left-content {
            margin: 45px 0;
        }

        .simfoni-login-right {
            padding: 45px 35px;
        }
    }

    @media (max-width: 520px) {
        .simfoni-login-page {
            padding: 12px;
        }

        .simfoni-login-container {
            border-radius: 20px;
        }

        .simfoni-login-left {
            padding: 28px;
            min-height: 390px;
        }

        .simfoni-left-content h1 {
            font-size: 31px;
        }

        .simfoni-left-content p {
            font-size: 14px;
        }

        .simfoni-login-right {
            padding: 40px 25px;
        }

        .simfoni-login-heading h2 {
            font-size: 29px;
        }

        .simfoni-roles {
            gap: 8px;
        }

        .simfoni-role {
            padding: 12px 4px;
        }
    }
</style>

<div class="simfoni-login-page">

    <div class="simfoni-login-container">

        <!-- PANEL KIRI -->
        <div class="simfoni-login-left">

            <div class="simfoni-brand">
                <div class="simfoni-brand-icon">⌂</div>

                <div>
                    <div class="simfoni-brand-name">SIMFONI TA</div>
                    <div class="simfoni-brand-subtitle">SISTEM TUGAS AKHIR</div>
                </div>
            </div>

            <div class="simfoni-left-content">

                <div class="simfoni-label">
                    <span class="simfoni-label-dot"></span>
                    SISTEM INFORMASI AKADEMIK
                </div>

                <h1>
                    Satu Platform,
                    <span>Satu Perjalanan</span>
                    Menuju Kelulusan.
                </h1>

                <p>
                    Kelola seluruh proses tugas akhir dalam satu
                    sistem terintegrasi. Mulai dari pengajuan topik,
                    penugasan dosen, konsultasi, validasi dokumen,
                    hingga pemantauan tahapan skripsi.
                </p>

            </div>

            <div class="simfoni-left-features">

                <div class="simfoni-feature">
                    <div class="simfoni-feature-icon">✓</div>
                    <div>
                        <strong>Pengelolaan Tugas Akhir</strong>
                        <span>Proses akademik lebih terorganisasi.</span>
                    </div>
                </div>

                <div class="simfoni-feature">
                    <div class="simfoni-feature-icon">⌁</div>
                    <div>
                        <strong>Monitoring Progres</strong>
                        <span>Pantau perkembangan tugas akhir.</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- PANEL KANAN -->
        <div class="simfoni-login-right">

            <div class="simfoni-login-form-container">

                <div class="simfoni-login-heading">

                    <span class="simfoni-welcome">WELCOME BACK!</span>

                    <h2>Selamat Datang 👋</h2>

                    <p>
                        Silakan masuk menggunakan akun yang telah
                        terdaftar untuk melanjutkan aktivitas tugas akhir Anda.
                    </p>

                </div>

                <form id="loginForm">

                    <div class="simfoni-form-group">

                        <label class="simfoni-form-label" for="email">
                            Alamat Email
                        </label>

                        <div class="simfoni-input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="simfoni-input"
                                placeholder="nama@email.com"
                                autocomplete="username"
                                required
                            >
                        </div>

                    </div>

                    <div class="simfoni-form-group">

                        <div class="simfoni-form-label">
                            <label for="password">Kata Sandi</label>

                            <a href="#" class="simfoni-forgot">
                                Lupa password?
                            </a>
                        </div>

                        <div class="simfoni-input-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="simfoni-input"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="simfoni-toggle-password"
                                onclick="togglePassword()"
                                aria-label="Tampilkan password"
                            >
                                ◉
                            </button>

                        </div>

                    </div>

                    <label class="simfoni-remember">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="simfoni-submit">
                        Masuk ke SIMFONI TA <span>→</span>
                    </button>

                </form>

                <div class="simfoni-divider">
                    <span></span>
                    <p>HAK AKSES PENGGUNA</p>
                    <span></span>
                </div>

                <div class="simfoni-roles">

                    <div class="simfoni-role">
                        <div class="simfoni-role-icon">M</div>
                        <strong>Mahasiswa</strong>
                        <small>Pengelolaan tugas akhir</small>
                    </div>

                    <div class="simfoni-role">
                        <div class="simfoni-role-icon">D</div>
                        <strong>Dosen</strong>
                        <small>Bimbingan dan validasi</small>
                    </div>

                    <div class="simfoni-role admin">
                        <div class="simfoni-role-icon">A</div>
                        <strong>Admin</strong>
                        <small>Pengelolaan sistem</small>
                    </div>

                </div>

                <div class="simfoni-back">
                    <a href="/">← Kembali ke halaman utama</a>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');

        password.type = password.type === 'password'
            ? 'text'
            : 'password';
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const email = document.getElementById('email').value
            .trim()
            .toLowerCase();

        const password = document.getElementById('password').value;

        if (!email || !password) {
            alert('Email dan kata sandi harus diisi!');
            return;
        }

        let role = 'mahasiswa';

        if (email.includes('dosen')) {
            role = 'dosen';
        } else if (email.includes('admin') || email.includes('koordinator')) {
            role = 'admin';
        }

        sessionStorage.setItem('simfoniRole', role);

        const dashboardRoutes = {
            mahasiswa: '/mahasiswa/dashboard',
            dosen: '/dosen/dashboard',
            admin: '/admin/dashboard',
            guest: '/guest/dashboard'
        };

window.location.href = dashboardRoutes[role] || '/mahasiswa/dashboard';
    });
</script>

@endsection
