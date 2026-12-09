@extends('layouts.app')

@section('title', 'Login | Skripsi Online')

@section('content')

<div class="login-page">

    <div class="login-left">

        <a href="/" class="brand login-brand">
            <div class="brand-icon">S</div>
            <span>Skripsi<span class="brand-light">Online</span></span>
        </a>

        <div class="login-illustration">

            <div class="illustration-label">
                <span class="status-dot"></span>
                YOUR ACADEMIC JOURNEY
            </div>

            <h1>
                Selesaikan Skripsimu,
                <span>Raih Masa Depanmu.</span>
            </h1>

            <p>
                Semua proses tugas akhir kini lebih mudah.
                Kelola bimbingan, dokumen, revisi, dan
                perkembangan penelitian dalam satu platform.
            </p>

            <div class="login-preview">
                <div class="preview-decoration decoration-one"></div>
                <div class="preview-decoration decoration-two"></div>

                <div class="preview-paper">
                    <div class="paper-top">
                        <span>MY ACADEMIC PROGRESS</span>
                        <span class="paper-icon">✦</span>
                    </div>

                    <div class="paper-line"></div>
                    <div class="paper-line short"></div>

                    <div class="paper-progress">
                        <div class="paper-progress-fill"></div>
                    </div>

                    <div class="paper-bottom">
                        <strong>Keep Going!</strong>
                        <span>One step closer to graduation.</span>
                    </div>
                </div>

                <div class="illustration-star star-one">✦</div>
                <div class="illustration-star star-two">✧</div>
                <div class="illustration-star star-three">✦</div>
            </div>

            <div class="login-quote">
                <span>“</span>
                Setiap proses memiliki waktunya. Tetap semangat
                menyelesaikan perjalanan akademikmu.
            </div>

        </div>

        <div class="login-left-footer">
            © {{ date('Y') }} Skripsi Online
        </div>

    </div>

    <div class="login-right">

        <div class="login-card">

            <div class="mobile-login-brand">
                <a href="/" class="brand">
                    <div class="brand-icon">S</div>
                    <span>Skripsi<span class="brand-light">Online</span></span>
                </a>
            </div>

            <div class="login-heading">
                <span class="login-welcome">WELCOME BACK!</span>

                <h2>Selamat Datang 👋</h2>

                <p>
                    Silakan masuk menggunakan akun yang telah
                    terdaftar untuk melanjutkan aktivitasmu.
                </p>
            </div>

            <form class="login-form" onsubmit="return false;">

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            placeholder="Masukkan alamat email"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <div class="password-label">
                        <label for="password">Password</label>
                        <a href="#" class="forgot-link">
                            Lupa password?
                        </a>
                    </div>

                    <div class="input-wrapper">
                        <span class="input-icon">♧</span>

                        <input
                            type="password"
                            id="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >
                            ◉
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" id="remember">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="login-submit">
                    Masuk ke Akun
                    <span>→</span>
                </button>

            </form>

            <div class="login-divider">
                <span></span>
                <p>AKSES PENGGUNA</p>
                <span></span>
            </div>

            <div class="role-information">

                <div class="role-item">
                    <div class="role-icon">A</div>
                    <div>
                        <strong>Admin</strong>
                        <span>Pengelolaan sistem</span>
                    </div>
                </div>

                <div class="role-item">
                    <div class="role-icon">M</div>
                    <div>
                        <strong>Mahasiswa</strong>
                        <span>Pengelolaan tugas akhir</span>
                    </div>
                </div>

                <div class="role-item">
                    <div class="role-icon">D</div>
                    <div>
                        <strong>Dosen</strong>
                        <span>Bimbingan dan validasi</span>
                    </div>
                </div>

            </div>

            <div class="login-back">
                <a href="/">← Kembali ke halaman utama</a>
            </div>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');

        if (password.type === 'password') {
            password.type = 'text';
        } else {
            password.type = 'password';
        }
    }
</script>

@endsection
