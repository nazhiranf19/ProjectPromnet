@extends('layouts.app')

@section('title', 'Skripsi Online | Kelola Tugas Akhir Lebih Mudah')

@section('content')

<header class="navbar">
    <div class="container nav-content">

        <a href="/" class="brand">
            <div class="brand-icon">S</div>
            <span>Skripsi<span class="brand-light">Online</span></span>
        </a>

        <nav class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="#alur">Alur Skripsi</a>
        </nav>

       <a href="{{ route('login') }}" class="btn-login"> Masuk Akun ↗ </a>

    </div>
</header>

<main>

    <!-- HERO SECTION -->
    <section class="hero" id="beranda">
        <div class="container hero-content">

            <div class="hero-text">

                <div class="hero-label">
                    <span class="status-dot"></span>
                    PLATFORM PENGELOLAAN TUGAS AKHIR
                </div>

                <h1>
                    Perjalanan Skripsimu,
                    <span>Lebih Terarah.</span>
                </h1>

                <p>
                    Kelola tugas akhir dengan lebih mudah melalui
                    satu platform terintegrasi. Mulai dari pengajuan
                    judul, bimbingan, revisi, hingga pemantauan
                    perkembangan skripsi.
                </p>

                <div class="hero-buttons">
                    <a href="#fitur" class="btn-primary">
                        Jelajahi Fitur <span>→</span>
                    </a>

                    <a href="#tentang" class="btn-secondary">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="hero-info">
                    <div class="info-item">
                        <strong>Terintegrasi</strong>
                        <span>Semua dalam satu tempat</span>
                    </div>

                    <div class="info-item">
                        <strong>Terorganisir</strong>
                        <span>Progres lebih terpantau</span>
                    </div>
                </div>

            </div>

            <!-- PREVIEW DASHBOARD -->
            <div class="hero-visual">

                <div class="floating-card card-top">
                    <span class="floating-icon">✓</span>
                    <div>
                        <strong>Bimbingan Terjadwal</strong>
                        <small>Jadwal konsultasi lebih teratur</small>
                    </div>
                </div>

                <div class="dashboard-preview">

                    <div class="preview-header">
                        <div>
                            <span class="preview-small">OVERVIEW</span>
                            <h3>Dashboard Skripsi</h3>
                        </div>
                        <div class="preview-avatar">M</div>
                    </div>

                    <div class="preview-greeting">
                        <span>Selamat datang kembali!</span>
                        <h3>Perjalanan Skripsimu</h3>
                    </div>

                    <div class="progress-box">
                        <div class="progress-heading">
                            <span>Progres Tugas Akhir</span>
                            <strong>65%</strong>
                        </div>

                        <div class="progress-track">
                            <div class="progress-fill"></div>
                        </div>

                        <small>Terus lanjutkan progresmu!</small>
                    </div>

                    <div class="preview-stats">
                        <div class="stat-box">
                            <span>Dokumen</span>
                            <strong>08</strong>
                            <small>File tersimpan</small>
                        </div>

                        <div class="stat-box">
                            <span>Bimbingan</span>
                            <strong>12</strong>
                            <small>Total konsultasi</small>
                        </div>
                    </div>

                    <div class="preview-activity">
                        <div class="activity-title">
                            <strong>Aktivitas Terbaru</strong>
                            <span>•••</span>
                        </div>

                        <div class="activity-item">
                            <span class="activity-check">✓</span>
                            <div>
                                <strong>Pengumpulan Proposal</strong>
                                <small>Dokumen berhasil dikirim</small>
                            </div>
                        </div>

                        <div class="activity-item">
                            <span class="activity-pending">◷</span>
                            <div>
                                <strong>Menunggu Bimbingan</strong>
                                <small>Konfirmasi dari dosen</small>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="floating-card card-bottom">
                    <span class="floating-icon purple">✦</span>
                    <div>
                        <strong>Progress Terpantau</strong>
                        <small>Setiap tahap lebih terorganisir</small>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- TRUST SECTION -->
    <section class="trust-section">
        <div class="container trust-content">
            <span>DIRANCANG UNTUK MEMBANTU</span>

            <div class="trust-items">
                <strong>Mahasiswa</strong>
                <span>•</span>
                <strong>Dosen Pembimbing</strong>
                <span>•</span>
                <strong>Koordinator Skripsi</strong>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about section-padding" id="tentang">
        <div class="container about-content">

            <div class="section-label">TENTANG SKRIPSI ONLINE</div>

            <h2>
                Satu Tempat untuk
                <span>Seluruh Proses Skripsi.</span>
            </h2>

            <p>
                Skripsi Online merupakan sistem informasi yang
                dirancang untuk memudahkan pengelolaan tugas akhir
                mahasiswa. Sistem ini menghubungkan mahasiswa,
                dosen, dan koordinator skripsi dalam satu platform
                sehingga proses administrasi, konsultasi, dan
                pemantauan perkembangan penelitian menjadi lebih
                teratur.
            </p>

        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features section-padding" id="fitur">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">FITUR UTAMA</div>

                <h2>
                    Semua Kebutuhan Skripsi
                    <span>dalam Satu Platform.</span>
                </h2>

                <p>
                    Berbagai fitur yang membantu setiap tahap
                    penyelesaian tugas akhir menjadi lebih mudah.
                </p>
            </div>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="feature-icon lavender">01</div>
                    <h3>Pengajuan Judul</h3>
                    <p>
                        Ajukan topik penelitian dan pantau status
                        persetujuan judul skripsi.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon blue">02</div>
                    <h3>Dosen Pembimbing</h3>
                    <p>
                        Dapatkan informasi dosen pembimbing
                        yang ditugaskan untuk mendampingi penelitian.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon pink">03</div>
                    <h3>Jadwal Bimbingan</h3>
                    <p>
                        Ajukan jadwal konsultasi dan dapatkan
                        konfirmasi pertemuan dari dosen.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon yellow">04</div>
                    <h3>Dokumen Skripsi</h3>
                    <p>
                        Unggah proposal, draft bab, dan dokumen
                        hasil perbaikan dalam satu tempat.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon green">05</div>
                    <h3>Catatan Revisi</h3>
                    <p>
                        Lihat masukan dosen dan catat bagian
                        penelitian yang perlu diperbaiki.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon purple">06</div>
                    <h3>Validasi Penelitian</h3>
                    <p>
                        Kelola proses validasi media, soal,
                        dan instrumen penelitian.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon blue">07</div>
                    <h3>Pelacakan Progres</h3>
                    <p>
                        Pantau tahapan penyelesaian tugas akhir
                        dari awal hingga sidang akhir.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon lavender">08</div>
                    <h3>Rekapitulasi Bimbingan</h3>
                    <p>
                        Lihat rangkuman konsultasi, pengumpulan
                        dokumen, dan aktivitas perbaikan.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- WORKFLOW SECTION -->
    <section class="workflow section-padding" id="alur">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">ALUR TUGAS AKHIR</div>

                <h2>
                    Satu Langkah demi
                    <span>Langkah Menuju Kelulusan.</span>
                </h2>

                <p>
                    Ikuti tahapan penyelesaian tugas akhir
                    dengan lebih terarah.
                </p>
            </div>

            <div class="workflow-grid">

                <div class="workflow-item">
                    <span>01</span>
                    <h3>Pengajuan Judul</h3>
                    <p>Mahasiswa mengirimkan topik penelitian.</p>
                </div>

                <div class="workflow-item">
                    <span>02</span>
                    <h3>Penentuan Pembimbing</h3>
                    <p>Koordinator menentukan dosen pembimbing.</p>
                </div>

                <div class="workflow-item">
                    <span>03</span>
                    <h3>Bimbingan</h3>
                    <p>Mahasiswa melakukan konsultasi dengan dosen.</p>
                </div>

                <div class="workflow-item">
                    <span>04</span>
                    <h3>Revisi dan Validasi</h3>
                    <p>Dokumen diperbaiki dan instrumen divalidasi.</p>
                </div>

                <div class="workflow-item">
                    <span>05</span>
                    <h3>Sidang Akhir</h3>
                    <p>Mahasiswa menyelesaikan tahap akhir penelitian.</p>
                </div>

            </div>

        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container cta-content">
            <div>
                <span class="section-label">MULAI PERJALANANMU</span>
                <h2>Kelola Skripsi dengan Lebih Terarah.</h2>
                <p>
                    Jadikan setiap proses penyelesaian tugas akhir
                    lebih terorganisir.
                </p>
            </div>

            <a href="{{ route('login') }}" class="btn-white"> Mulai Sekarang → </a>
        </div>
    </section>

</main>

<footer class="footer">
    <div class="container footer-content">
        <a href="/" class="brand">
            <div class="brand-icon">S</div>
            <span>Skripsi<span class="brand-light">Online</span></span>
        </a>

        <p>
            © {{ date('Y') }} Skripsi Online.
            Platform Pengelolaan Tugas Akhir Mahasiswa.
        </p>
    </div>
</footer>

@endsection
