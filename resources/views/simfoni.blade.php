<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMFONI TA — Sistem Informasi Penelitian & Konsultasi Tugas Akhir</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#00537A',
                            light: '#006E9E',
                            dark: '#003B57',
                            surface: '#EBF4F8',
                        },
                        accent: {
                            DEFAULT: '#FFBA42',
                            hover: '#F2A926',
                            light: '#FFF8EB',
                            text: '#7A4F00',
                        },
                        neutral: {
                            bg: '#F8FAFC',
                            subtle: '#F1F5F9',
                            card: '#FFFFFF',
                            text: '#1E293B',
                            muted: '#64748B',
                            border: '#E2E8F0'
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(0, 83, 122, 0.07)',
                        'card': '0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.02)',
                        'float': '0 12px 28px -6px rgba(0, 83, 122, 0.16)',
                    }
                }
            }
        }
    </script>

    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F8FAFC; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }

        .sidebar-transition {
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.25s ease-out forwards;
        }
    </style>
</head>
<body class="bg-neutral-bg text-neutral-text antialiased selection:bg-accent selection:text-primary-dark overflow-x-hidden">
            </div>
        </div>
    </div>

    <!-- ================= 2. SHELL APLIKASI UTAMA ================= -->
    <div id="appShell" class="flex min-h-screen">
        
        <!-- Overlay Gelap Mobile -->
        <div id="mobileOverlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"></div>

        <!-- SIDEBAR NAVIGASI RESPONSIF -->
        <aside id="sidebar" class="sidebar-transition fixed lg:sticky top-0 left-0 z-50 h-screen w-68 bg-primary text-white flex flex-col justify-between shadow-float -translate-x-full lg:translate-x-0 select-none">
            
            <!-- Bagian Atas Sidebar -->
            <div class="overflow-y-auto flex-1">
                <div class="h-18 px-5 flex items-center justify-between border-b border-white/10">
                    <a href="#" onclick="resetToDefaultMenu(); return false;" class="flex items-center gap-3 overflow-hidden">
                        <div class="w-10 h-10 rounded-xl bg-accent flex items-center justify-center shrink-0 shadow-sm text-primary-dark">
                            <i data-lucide="graduation-cap" class="w-6 h-6 stroke-[2.3]"></i>
                        </div>
                        <div class="sidebar-text">
                            <span class="font-display font-extrabold text-lg tracking-tight block leading-none text-white">SIMFONI TA</span>
                            <span class="text-[10px] text-sky-200/85 font-medium tracking-wider uppercase mt-1 block">Sistem Tugas Akhir</span>
                        </div>
                    </a>

                    <button id="collapseBtn" onclick="toggleDesktopSidebar()" title="Perkecil / Perluas Sidebar" class="hidden lg:flex w-8 h-8 rounded-lg items-center justify-center text-sky-200 hover:text-white hover:bg-white/10 transition-colors">
                        <i data-lucide="panel-left-close" class="w-4 h-4"></i>
                    </button>

                    <button onclick="toggleMobileSidebar()" class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-sky-200 hover:text-white hover:bg-white/10">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Menu Dinamis Berdasarkan Peran -->
                <div class="px-3 py-5">
                    <p id="sidebarRoleLabel" class="sidebar-text px-3 text-[11px] font-semibold uppercase tracking-wider text-accent mb-3">Menu Mahasiswa</p>
                    <nav class="space-y-1.5" id="sidebarNavContainer">
                        <!-- Dirender dinamis oleh JavaScript sesuai role aktif -->
                    </nav>
                </div>
            </div>

            <!-- Bagian Bawah Sidebar: Profil Aktif & Tombol Portal Login -->
            <div class="p-3 border-t border-white/10 space-y-2.5 bg-primary-dark/30">
                <div class="flex items-center gap-3 p-2 rounded-xl bg-white/5">
                    <div id="sidebarUserAvatar" class="w-9 h-9 rounded-xl bg-accent text-primary-dark font-display font-extrabold text-xs flex items-center justify-center shrink-0">NN</div>
                    <div class="sidebar-text min-w-0 flex-1">
                        <p id="sidebarUserName" class="text-xs font-bold text-white truncate">Nazhira Nurfatriyah</p>
                        <p id="sidebarUserSub" class="text-[11px] text-sky-200/80 truncate">NIM 2511641 • Mahasiswa</p>
                    </div>
                </div>

                <button onclick="logoutSimfoni()" class="w-full py-2 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="log-out" class="w-3.5 h-3.5 text-accent"></i>
                    <span class="sidebar-text">Logout</span>
                </button>
            </div>
        </aside>

        <!-- AREA KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- TOPBAR RESPONSIF DENGAN SWITCH PERAN CEPAT -->
            <header class="sticky top-0 z-30 min-h-[72px] bg-white/95 backdrop-blur-md border-b border-neutral-border px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
                
                <!-- Kiri: Hamburger Mobile & Judul Halaman -->
                <div class="flex items-center gap-3">
                    <button onclick="toggleMobileSidebar()" class="lg:hidden p-2.5 rounded-xl border border-neutral-border text-neutral-text hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <div class="flex items-center gap-1.5 text-[11px] text-neutral-muted">
                            <span>SIMFONI TA</span>
                            <i data-lucide="chevron-right" class="w-3 h-3"></i>
                            <span id="topbarRoleBadge" class="font-semibold text-primary">Mahasiswa</span>
                        </div>
                        <h1 id="topbarPageTitle" class="font-display font-bold text-base sm:text-lg text-neutral-text tracking-tight">Dashboard Progres Skripsi</h1>
                    </div>
                </div>

                <!-- Kanan: Role Switcher Cepat & Notifikasi -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    
                    <!-- Switcher Peran Pengguna Cepat -->
                    <div class="flex items-center gap-2 bg-primary-surface/80 border border-primary/20 px-3 py-1.5 rounded-xl">
                        <i data-lucide="user-check" class="w-4 h-4 text-primary shrink-0"></i>
                        <span class="text-[11px] font-semibold text-primary hidden md:inline">Peran Aktif:</span>
                        <select id="quickRoleSwitcher" onchange="enterRole(this.value)" aria-label="Pilih Peran Pengguna" class="bg-transparent text-xs font-bold text-primary-dark focus:outline-none cursor-pointer pr-1">
                            <option value="mahasiswa">Mahasiswa (Nazhira)</option>
                            <option value="dosen">Dosen (Bu Nusuki)</option>
                            <option value="admin">Admin / Koordinator</option>
                            <option value="guest">Guest (Pengunjung)</option>
                        </select>
                    </div>

                    <!-- Notifikasi Tenggat & Revisi -->
                    <div class="relative" id="notifWrapper">
                        <button onclick="toggleNotifMenu()" class="relative p-2.5 rounded-xl border border-neutral-border bg-white hover:bg-neutral-subtle transition-colors" title="Notifikasi Sistem">
                            <i data-lucide="bell" class="w-4 h-4 text-slate-700"></i>
                            <span id="notifIndicator" class="absolute top-2 right-2 w-2 h-2 rounded-full bg-accent ring-2 ring-white"></span>
                        </button>

                        <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-float border border-neutral-border overflow-hidden z-50 animate-fade-in">
                            <div class="px-4 py-3 bg-primary text-white flex items-center justify-between">
                                <span class="font-display font-bold text-xs">Notifikasi Jadwal, Revisi &amp; Validasi</span>
                                <button onclick="markNotificationsRead()" class="text-[11px] text-accent hover:underline">Tandai dibaca</button>
                            </div>
                            <div id="notifListBody" class="divide-y divide-neutral-border max-h-72 overflow-y-auto"></div>
                        </div>
                    </div>

                    <!-- Tombol CTA Cepat Sesuai Peran -->
                    <button id="topbarPrimaryCta" onclick="triggerPrimaryAction()" class="flex items-center gap-1.5 bg-accent hover:bg-accent-hover text-primary-dark font-display font-bold text-xs sm:text-sm px-3.5 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                        <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>
                        <span id="topbarPrimaryCtaLabel" class="hidden sm:inline">Ajukan Topik</span>
                    </button>
                </div>
            </header>

            <!-- KONTEN DINAMIS UTAMA -->
            <main id="mainContentArea" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto space-y-6">
                <!-- Seluruh tampilan halaman dirender dinamis di sini -->
            </main>

            <!-- FOOTER -->
            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-neutral-border bg-white text-xs text-neutral-muted flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; 2026 SIMFONI TA — Sistem Informasi Penelitian &amp; Konsultasi Tugas Akhir Mahasiswa (Prodi Pendidikan Ilmu Komputer)</span>
                <span class="font-medium text-primary">Nazhira Nurfatriyah (2511641)</span>
            </footer>
        </div>
    </div>

    <!-- ================= MODAL FORM DINAMIS (TAMBAH / UBAH / DETAIL) ================= -->
    <div id="crudModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-xl w-full shadow-float border border-neutral-border overflow-hidden animate-fade-in max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 bg-primary text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-accent text-primary-dark flex items-center justify-center">
                        <i data-lucide="file-edit" class="w-4 h-4 stroke-[2.4]"></i>
                    </div>
                    <h3 id="crudModalTitle" class="font-display font-bold text-base">Formulir Data</h3>
                </div>
                <button onclick="closeCrudModal()" class="text-sky-200 hover:text-white p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="crudModalBody" class="p-6 overflow-y-auto space-y-4">
                <!-- Form / Detail dirender dinamis -->
            </div>
        </div>
    </div>

    <!-- ================= MODAL KONFIRMASI HAPUS (PENGGANTI CONFIRM) ================= -->
    <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-float border border-neutral-border p-6 animate-fade-in">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-display font-bold text-base text-neutral-text">Konfirmasi Penghapusan Data</h3>
                    <p id="deleteConfirmText" class="text-xs text-neutral-muted mt-1.5 leading-relaxed">Apakah Anda yakin ingin menghapus data ini dari sistem? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold text-neutral-muted hover:bg-neutral-subtle">Batal</button>
                <button id="confirmDeleteBtn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs">Ya, Hapus Data</button>
            </div>
        </div>
    </div>

    <!-- ================= TOAST NOTIFICATION ================= -->
    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- ================= LOGIKA APLIKASI & 8 ENTITAS DATA CRUD ================= -->
    <script>
        // =========================================================================
        // A. STATE UTAMA SISTEM (8 JENIS DATA SESUAI PROPOSAL)
        // =========================================================================
        const state = {
            currentRole: 'mahasiswa', // 'guest' | 'mahasiswa' | 'dosen' | 'admin'
            activeMenu: 'mhs-dashboard',
            searchFilter: '',
            statusFilter: 'Semua',

            // 1. Data Akun Pengguna
            accounts: [
                { id: 'USR-01', username: '2511641', email: 'nazhira.2511641@upi.edu', role: 'Mahasiswa', name: 'Nazhira Nurfatriyah', status: 'Aktif' },
                { id: 'USR-02', username: '2511642', email: 'rafi.akbar@upi.edu', role: 'Mahasiswa', name: 'Rafi Akbar Pratama', status: 'Aktif' },
                { id: 'USR-03', username: '2511643', email: 'salsa.putri@upi.edu', role: 'Mahasiswa', name: 'Salsabila Putri', status: 'Aktif' },
                { id: 'USR-04', username: 'nusuki.mpd', email: 'nusuki.fatimah@upi.edu', role: 'Dosen', name: 'Nusuki Syariati Fatimah, M.Pd', status: 'Aktif' },
                { id: 'USR-05', username: 'hendra.mt', email: 'hendra.wijaya@upi.edu', role: 'Dosen', name: 'Dr. Hendra Wijaya, M.T.', status: 'Aktif' },
                { id: 'USR-06', username: 'koordinator.ta', email: 'admin.pilkom@upi.edu', role: 'Admin', name: 'Koordinator Skripsi Pilkom', status: 'Aktif' }
            ],

            // 2. Data Identitas Akademik
            academicProfiles: [
                { id: 'AKD-01', nim: '2511641', nama: 'Nazhira Nurfatriyah', prodi: 'Pendidikan Ilmu Komputer', semester: 'Semester 7 (Angkatan 2023)', bidang: 'Media Pembelajaran Interaktif', statusAktif: 'Aktif Bimbingan', lastActivityDays: 2 },
                { id: 'AKD-02', nim: '2511642', nama: 'Rafi Akbar Pratama', prodi: 'Pendidikan Ilmu Komputer', semester: 'Semester 7 (Angkatan 2023)', bidang: 'Rekayasa Perangkat Lunak', statusAktif: 'Perlu Perhatian', lastActivityDays: 21 },
                { id: 'AKD-03', nim: '2511643', nama: 'Salsabila Putri', prodi: 'Pendidikan Ilmu Komputer', semester: 'Semester 9 (Angkatan 2022)', bidang: 'Kecerdasan Buatan Pendidikan', statusAktif: 'Perlu Perhatian', lastActivityDays: 18 },
                { id: 'AKD-04', nim: '2511644', nama: 'Dimas Arya Nugraha', prodi: 'Pendidikan Ilmu Komputer', semester: 'Semester 7 (Angkatan 2023)', bidang: 'Gamifikasi & Evaluasi Pembelajaran', statusAktif: 'Aktif Bimbingan', lastActivityDays: 5 }
            ],

            // 3. Data Topik Penelitian
            topics: [
                { id: 'TOP-101', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', judul: 'Pengembangan Multimedia Interaktif Berbasis Web untuk Meningkatkan Pemahaman Algoritma Pemrograman', bidang: 'Media Pembelajaran Interaktif', deskripsi: 'Penelitian R&D dengan model ADDIE untuk siswa SMK RPL.', status: 'Disetujui' },
                { id: 'TOP-102', nim: '2511642', mahasiswa: 'Rafi Akbar Pratama', judul: 'Implementasi Sistem Deteksi Dini Plagiarisme Kode Sumber Menggunakan Abstract Syntax Tree', bidang: 'Rekayasa Perangkat Lunak', deskripsi: 'Analisis kemiripan struktur kode tugas praktikum mahasiswa.', status: 'Menunggu' },
                { id: 'TOP-103', nim: '2511643', mahasiswa: 'Salsabila Putri', judul: 'Analisis Prediktif Kelulusan Tepat Waktu Mahasiswa Menggunakan Algoritma Random Forest', bidang: 'Kecerdasan Buatan Pendidikan', deskripsi: 'Klasifikasi data akademik semester 1-6 untuk rekomendasi pembimbing.', status: 'Disetujui' },
                { id: 'TOP-104', nim: '2511644', mahasiswa: 'Dimas Arya Nugraha', judul: 'Penerapan Gamifikasi Adaptif pada Evaluasi Pembelajaran Basis Data Relasional', bidang: 'Gamifikasi & Evaluasi Pembelajaran', deskripsi: 'Pengembangan platform kuis adaptif berbasis web.', status: 'Revisi Judul' }
            ],

            // 4. Data Penugasan Pembimbing & SK
            supervisors: [
                { id: 'SK-001', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', pembimbing1: 'Nusuki Syariati Fatimah, M.Pd', pembimbing2: 'Dr. Hendra Wijaya, M.T.', nomorSK: 'SK/214/UN40.F4/TD.06/2026', tanggal: '2026-09-12' },
                { id: 'SK-002', nim: '2511642', mahasiswa: 'Rafi Akbar Pratama', pembimbing1: 'Dr. Hendra Wijaya, M.T.', pembimbing2: 'Nusuki Syariati Fatimah, M.Pd', nomorSK: 'SK/215/UN40.F4/TD.06/2026', tanggal: '2026-09-14' },
                { id: 'SK-003', nim: '2511643', mahasiswa: 'Salsabila Putri', pembimbing1: 'Nusuki Syariati Fatimah, M.Pd', pembimbing2: 'Dr. Hendra Wijaya, M.T.', nomorSK: 'SK/198/UN40.F4/TD.06/2026', tanggal: '2026-08-25' }
            ],

            // 5. Data Konsultasi / Reservasi Bimbingan
            consultations: [
                { id: 'KON-201', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', dosen: 'Nusuki Syariati Fatimah, M.Pd', tanggal: '2026-12-15', waktu: '10:00 WIB', media: 'Luring (Ruang Dosen Pilkom)', keterangan: 'Konsultasi Bab III Metodologi Penelitian & kisi-kisi instrumen validasi media.', status: 'Dikonfirmasi' },
                { id: 'KON-202', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', dosen: 'Nusuki Syariati Fatimah, M.Pd', tanggal: '2026-12-18', waktu: '13:30 WIB', media: 'Daring (Zoom Meeting)', keterangan: 'Review hasil perbaikan angket validasi ahli materi dan ahli media.', status: 'Menunggu Konfirmasi' },
                { id: 'KON-203', nim: '2511644', mahasiswa: 'Dimas Arya Nugraha', dosen: 'Nusuki Syariati Fatimah, M.Pd', tanggal: '2026-12-16', waktu: '09:00 WIB', media: 'Luring (Lab RPL)', keterangan: 'Demo prototipe aplikasi gamifikasi basis data.', status: 'Dikonfirmasi' }
            ],

            // 6. Data Riwayat Perbaikan / Revisi
            revisions: [
                { id: 'REV-301', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', dosen: 'Nusuki Syariati Fatimah, M.Pd', bagian: 'Bab II - Kajian Pustaka & Kerangka Berpikir', arahan: 'Tambahkan referensi jurnal 5 tahun terakhir terkait efektivitas multimedia interaktif pada pembelajaran pemrograman dasar dan perjelas bagan alur penelitian.', tanggal: '2026-12-10', status: 'Selesai Diperbaiki' },
                { id: 'REV-302', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', dosen: 'Nusuki Syariati Fatimah, M.Pd', bagian: 'Instrumen Soal Pretest-Posttest & Lembar Validasi Media', arahan: 'Sesuaikan indikator soal ranah kognitif C3-C4 dengan capaian pembelajaran SMK dan tambahkan rubrik penilaian aspek rekayasa perangkat lunak.', tanggal: '2026-12-12', status: 'Perlu Revisi' },
                { id: 'REV-303', nim: '2511643', mahasiswa: 'Salsabila Putri', dosen: 'Nusuki Syariati Fatimah, M.Pd', bagian: 'Bab I - Latar Belakang Masalah', arahan: 'Sertakan data kuantitatif tingkat keterlambatan studi 3 angkatan terakhir sebagai dasar urgensi penelitian.', tanggal: '2026-11-24', status: 'Perlu Revisi' }
            ],

            // 7. Data Dokumen Tugas Akhir & Validasi Instrumen (Media, Soal, Instrumen)
            documents: [
                { id: 'DOK-401', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', kategori: 'Proposal Skripsi', namaBerkas: 'Proposal_Skripsi_Nazhira_v3.pdf', validator: 'Nusuki Syariati Fatimah, M.Pd', tenggat: '2026-12-14', catatan: 'Struktur penulisan sudah sesuai pedoman karya tulis ilmiah.', statusValidasi: 'Tervalidasi', hasilValidasiFile: 'Lembar_Pengesahan_Proposal_2511641.pdf' },
                { id: 'DOK-402', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', kategori: 'Media Pembelajaran', namaBerkas: 'Prototipe_Multimedia_Algoritma_Web.zip', validator: 'Nusuki Syariati Fatimah, M.Pd', tenggat: '2026-12-17', catatan: 'Perlu penyesuaian kontras warna pada simulasi flowchart sebelum uji coba terbatas.', statusValidasi: 'Revisi Instrumen', hasilValidasiFile: 'Catatan_Validasi_Media_Nazhira.pdf' },
                { id: 'DOK-403', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', kategori: 'Soal & Instrumen Penelitian', namaBerkas: 'Kisi_Kisi_Soal_dan_Angket_Validasi.docx', validator: 'Dr. Hendra Wijaya, M.T.', tenggat: '2026-12-19', catatan: 'Menunggu pemeriksaan butir soal evaluasi algoritma.', statusValidasi: 'Dalam Pemeriksaan', hasilValidasiFile: '' },
                { id: 'DOK-404', nim: '2511644', mahasiswa: 'Dimas Arya Nugraha', kategori: 'Instrumen Penelitian', namaBerkas: 'Angket_Respon_Siswa_Gamifikasi.pdf', validator: 'Nusuki Syariati Fatimah, M.Pd', tenggat: '2026-12-16', catatan: 'Skala Likert sudah konsisten, siap digunakan.', statusValidasi: 'Tervalidasi', hasilValidasiFile: 'Sertifikat_Validasi_Instrumen_Dimas.pdf' }
            ],

            // 8. Data Tahapan Penyelesaian
            milestones: [
                { id: 'THP-01', nim: '2511641', mahasiswa: 'Nazhira Nurfatriyah', judul: 'Selesai', skPembimbing: 'Selesai', bimbinganValidasi: 'Berjalan (75%)', sempro: 'Terjadwal', semhas: 'Belum', sidangAkhir: 'Belum', progresPersen: 60 },
                { id: 'THP-02', nim: '2511642', mahasiswa: 'Rafi Akbar Pratama', judul: 'Menunggu ACC', skPembimbing: 'Selesai', bimbinganValidasi: 'Tertunda', sempro: 'Belum', semhas: 'Belum', sidangAkhir: 'Belum', progresPersen: 25 },
                { id: 'THP-03', nim: '2511643', mahasiswa: 'Salsabila Putri', judul: 'Selesai', skPembimbing: 'Selesai', bimbinganValidasi: 'Berjalan (50%)', sempro: 'Selesai', semhas: 'Belum', sidangAkhir: 'Belum', progresPersen: 68 },
                { id: 'THP-04', nim: '2511644', mahasiswa: 'Dimas Arya Nugraha', judul: 'Selesai', skPembimbing: 'Selesai', bimbinganValidasi: 'Selesai', sempro: 'Selesai', semhas: 'Terjadwal', sidangAkhir: 'Belum', progresPersen: 82 }
            ],

            notifications: [
                { id: 1, title: 'Tenggat Validasi Media', desc: 'Batas unggah revisi media pembelajaran Nazhira pada 17 Des 2026.', time: '15 menit lalu', unread: true },
                { id: 2, title: 'Peringatan Mahasiswa Pasif (>14 Hari)', desc: 'Rafi Akbar (2511642) belum melakukan bimbingan selama 21 hari.', time: '2 jam lalu', unread: true },
                { id: 3, title: 'Jadwal Konsultasi Dikonfirmasi', desc: 'Ibu Nusuki menyetujui jadwal bimbingan 15 Des pukul 10:00 WIB.', time: 'Kemarin', unread: false }
            ]
        };

        // =========================================================================
        // B. KONFIGURASI MENU PERAN & IDENTITAS PENGGUNA
        // =========================================================================
        const roleConfigs = {
            mahasiswa: {
                label: 'Mahasiswa',
                userName: 'Nazhira Nurfatriyah',
                userSub: 'NIM 2511641 • Pend. Ilmu Komputer',
                avatar: 'NN',
                ctaLabel: 'Ajukan Topik',
                defaultMenu: 'mhs-dashboard',
                menus: [
                    { id: 'mhs-dashboard', label: 'Dashboard & Tahapan', icon: 'layout-dashboard' },
                    { id: 'mhs-topik', label: 'Registrasi Topik Skripsi', icon: 'book-open-check' },
                    { id: 'mhs-konsultasi', label: 'Reservasi Konsultasi', icon: 'calendar-clock' },
                    { id: 'mhs-dokumen', label: 'Dokumen & Validasi', icon: 'file-up' },
                    { id: 'mhs-revisi', label: 'Catatan & Revisi Dosen', icon: 'message-square-warning' }
                ]
            },
            dosen: {
                label: 'Dosen Pembimbing & Validator',
                userName: 'Nusuki Syariati Fatimah, M.Pd',
                userSub: 'Dosen Pembimbing & Validator',
                avatar: 'NS',
                ctaLabel: 'Tambah Catatan Revisi',
                defaultMenu: 'dsn-dashboard',
                menus: [
                    { id: 'dsn-dashboard', label: 'Pantau Mahasiswa Bimbingan', icon: 'users' },
                    { id: 'dsn-konsultasi', label: 'Jadwal & Konfirmasi Bimbingan', icon: 'calendar-check' },
                    { id: 'dsn-validasi', label: 'Validasi Media & Instrumen', icon: 'shield-check' },
                    { id: 'dsn-revisi', label: 'Catatan & Riwayat Perbaikan', icon: 'clipboard-edit' }
                ]
            },
            admin: {
                label: 'Admin / Koordinator Skripsi',
                userName: 'Koordinator Skripsi Pilkom',
                userSub: 'Administrator Program Studi',
                avatar: 'AD',
                ctaLabel: 'Penugasan SK Baru',
                defaultMenu: 'adm-dashboard',
                menus: [
                    { id: 'adm-dashboard', label: 'Rekapitulasi & Analitik Prodi', icon: 'bar-chart-3' },
                    { id: 'adm-akun', label: 'Akun & Identitas Akademik', icon: 'user-cog' },
                    { id: 'adm-pembimbing', label: 'Penugasan Pembimbing & SK', icon: 'award' },
                    { id: 'adm-validator', label: 'Penugasan Validator Instrumen', icon: 'file-check-2' },
                    { id: 'adm-tahapan', label: 'Pelacakan Tahapan Skripsi', icon: 'milestone' }
                ]
            },
            guest: {
                label: 'Guest (Pengunjung Publik)',
                userName: 'Pengunjung Umum',
                userSub: 'Akses Informasi Publik',
                avatar: 'GU',
                ctaLabel: 'Masuk / Login',
                defaultMenu: 'gst-info',
                menus: [
                    { id: 'gst-info', label: 'Alur & Informasi Skripsi', icon: 'compass' },
                    { id: 'gst-topik', label: 'Katalog Judul Disetujui', icon: 'library' }
                ]
            }
        };

        // =========================================================================
        // C. INISIALISASI & PERPINDAHAN PERAN
        // =========================================================================
        document.addEventListener('DOMContentLoaded', () => {
            renderNotifications();

            const role = sessionStorage.getItem('simfoniRole') || 'mahasiswa';
            enterRole(role, false);
        });

        if (savedRole) {
            sessionStorage.removeItem('simfoniRole');
            enterRole(savedRole, false);
            showToast('Berhasil masuk ke SIMFONI TA!', 'success');
        } else {
            enterRole('mahasiswa', false);
        }

        function enterRole(role, notify = true) {
            state.currentRole = role;
            state.searchFilter = '';
            state.statusFilter = 'Semua';

            document.getElementById('appShell').classList.remove('hidden');

            const cfg = roleConfigs[role];
            document.getElementById('quickRoleSwitcher').value = role;
            document.getElementById('sidebarRoleLabel').textContent = `Menu ${cfg.label}`;
            document.getElementById('sidebarUserName').textContent = cfg.userName;
            document.getElementById('sidebarUserSub').textContent = cfg.userSub;
            document.getElementById('sidebarUserAvatar').textContent = cfg.avatar;
            document.getElementById('topbarRoleBadge').textContent = cfg.label;
            document.getElementById('topbarPrimaryCtaLabel').textContent = cfg.ctaLabel;

            renderSidebarMenus();
            switchMenu(cfg.defaultMenu);

            if (notify) {
                showToast(`Beralih ke tampilan peran: ${cfg.label}`, 'info');
            }
        }

        function renderSidebarMenus() {
            const cfg = roleConfigs[state.currentRole];
            const container = document.getElementById('sidebarNavContainer');
            container.innerHTML = cfg.menus.map(m => {
                const isActive = state.activeMenu === m.id;
                return `
                    <button onclick="switchMenu('${m.id}')" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-medium transition-all relative ${isActive ? 'bg-white/15 text-white shadow-xs' : 'text-sky-100/80 hover:bg-white/10 hover:text-white'}">
                        ${isActive ? '<span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-accent rounded-r-full"></span>' : ''}
                        <i data-lucide="${m.icon}" class="w-4 h-4 shrink-0 ${isActive ? 'text-accent' : ''}"></i>
                        <span class="sidebar-text truncate">${m.label}</span>
                    </button>
                `;
            }).join('');
            lucide.createIcons();
        }

        function switchMenu(menuId) {
            state.activeMenu = menuId;
            state.searchFilter = '';
            state.statusFilter = 'Semua';
            renderSidebarMenus();

            const cfg = roleConfigs[state.currentRole];
            const foundMenu = cfg.menus.find(m => m.id === menuId);
            if (foundMenu) {
                document.getElementById('topbarPageTitle').textContent = foundMenu.label;
            }

            renderActiveView();

            // Tutup mobile sidebar jika terbuka
            const sidebar = document.getElementById('sidebar');
            if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                toggleMobileSidebar();
            }
        }

        function resetToDefaultMenu() {
            switchMenu(roleConfigs[state.currentRole].defaultMenu);
        }

        function triggerPrimaryAction() {
            if (state.currentRole === 'mahasiswa') openTopicModal();
            else if (state.currentRole === 'dosen') openRevisionModal();
            else if (state.currentRole === 'admin') openSupervisorModal();
            else openLoginPortal();
        }

        // =========================================================================
        // D. ROUTER RENDER HALAMAN BERDASARKAN PERAN & MENU AKTIF
        // =========================================================================
        function renderActiveView() {
            const main = document.getElementById('mainContentArea');
            main.classList.remove('animate-fade-in');
            void main.offsetWidth; // trigger reflow animasi
            main.classList.add('animate-fade-in');

            switch (state.activeMenu) {
                // --- MAHASISWA ---
                case 'mhs-dashboard': main.innerHTML = renderMahasiswaDashboard(); break;
                case 'mhs-topik': main.innerHTML = renderMahasiswaTopik(); break;
                case 'mhs-konsultasi': main.innerHTML = renderMahasiswaKonsultasi(); break;
                case 'mhs-dokumen': main.innerHTML = renderMahasiswaDokumen(); break;
                case 'mhs-revisi': main.innerHTML = renderMahasiswaRevisi(); break;

                // --- DOSEN ---
                case 'dsn-dashboard': main.innerHTML = renderDosenDashboard(); break;
                case 'dsn-konsultasi': main.innerHTML = renderDosenKonsultasi(); break;
                case 'dsn-validasi': main.innerHTML = renderDosenValidasi(); break;
                case 'dsn-revisi': main.innerHTML = renderDosenRevisi(); break;

                // --- ADMIN ---
                case 'adm-dashboard': main.innerHTML = renderAdminDashboard(); break;
                case 'adm-akun': main.innerHTML = renderAdminAkun(); break;
                case 'adm-pembimbing': main.innerHTML = renderAdminPembimbing(); break;
                case 'adm-validator': main.innerHTML = renderAdminValidator(); break;
                case 'adm-tahapan': main.innerHTML = renderAdminTahapan(); break;

                // --- GUEST ---
                case 'gst-info': main.innerHTML = renderGuestInfo(); break;
                case 'gst-topik': main.innerHTML = renderGuestTopik(); break;
            }
            lucide.createIcons();
        }

        // =========================================================================
        // E. TAMPILAN PERAN 1: MAHASISWA (NAZHIRA NURFATRIYAH - 2511641)
        // =========================================================================
        function renderMahasiswaDashboard() {
            const myMilestone = state.milestones.find(m => m.nim === '2511641') || state.milestones[0];
            const mySK = state.supervisors.find(s => s.nim === '2511641');
            const myTopic = state.topics.find(t => t.nim === '2511641');
            const myRevs = state.revisions.filter(r => r.nim === '2511641');
            const pendingRevs = myRevs.filter(r => r.status === 'Perlu Revisi').length;

            const steps = [
                { name: 'Pengajuan Judul', status: myMilestone.judul, done: myMilestone.judul === 'Selesai' },
                { name: 'SK Pembimbing', status: myMilestone.skPembimbing, done: myMilestone.skPembimbing === 'Selesai' },
                { name: 'Bimbingan & Validasi', status: myMilestone.bimbinganValidasi, active: true },
                { name: 'Seminar Proposal', status: myMilestone.sempro, done: myMilestone.sempro === 'Selesai' },
                { name: 'Seminar Hasil', status: myMilestone.semhas, done: myMilestone.semhas === 'Selesai' },
                { name: 'Sidang Akhir', status: myMilestone.sidangAkhir, done: myMilestone.sidangAkhir === 'Selesai' }
            ];

            return `
                <!-- Banner Selamat Datang Mahasiswa -->
                <div class="rounded-2xl bg-gradient-to-r from-primary to-primary-light text-white p-6 shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-xs font-medium text-accent">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Mahasiswa Aktif • Semester 7
                        </span>
                        <h2 class="font-display font-bold text-xl sm:text-2xl">Halo, Nazhira Nurfatriyah (2511641)</h2>
                        <p class="text-xs sm:text-sm text-sky-100 max-w-2xl">
                            Topik aktif Anda: <strong class="text-white">"${myTopic ? myTopic.judul : 'Belum ada topik'}"</strong>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2.5 shrink-0">
                        <button onclick="openConsultationModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs shadow-xs transition-all flex items-center gap-1.5">
                            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Reservasi Bimbingan
                        </button>
                        <button onclick="openDocumentModal()" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs border border-white/20 transition-all flex items-center gap-1.5">
                            <i data-lucide="upload" class="w-4 h-4 text-accent"></i> Unggah Dokumen / Media
                        </button>
                    </div>
                </div>

                <!-- Stepper Tahapan Tugas Akhir -->
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                        <div>
                            <h3 class="font-display font-bold text-base text-neutral-text">Pelacakan Tahapan Penyelesaian Tugas Akhir</h3>
                            <p class="text-xs text-neutral-muted">Progres keseluruhan Anda saat ini mencapai <strong class="text-primary">${myMilestone.progresPersen}%</strong></p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-primary-surface text-primary font-bold text-xs self-start">SK: ${mySK ? mySK.nomorSK : 'Menunggu SK'}</span>
                    </div>

                    <!-- Progress Bar Visual -->
                    <div class="w-full h-2.5 bg-neutral-subtle rounded-full overflow-hidden mb-6">
                        <div class="bg-gradient-to-r from-primary to-accent h-full rounded-full transition-all duration-500" style="width: ${myMilestone.progresPersen}%"></div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                        ${steps.map((st, i) => `
                            <div class="p-3.5 rounded-xl border ${st.done ? 'bg-emerald-50/60 border-emerald-200' : st.active ? 'bg-accent-light/70 border-accent' : 'bg-neutral-bg border-neutral-border'}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center ${st.done ? 'bg-emerald-600 text-white' : st.active ? 'bg-accent text-primary-dark' : 'bg-slate-200 text-slate-600'}">${i + 1}</span>
                                    ${st.done ? '<i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>' : ''}
                                </div>
                                <p class="font-display font-bold text-xs text-neutral-text">${st.name}</p>
                                <p class="text-[11px] mt-1 font-medium ${st.done ? 'text-emerald-700' : st.active ? 'text-accent-text' : 'text-neutral-muted'}">${st.status}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <!-- Grid Informasi Pembimbing & Ringkasan Revisi -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Kartu Dosen Pembimbing & SK -->
                    <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-neutral-border shadow-card space-y-4">
                        <h3 class="font-display font-bold text-base text-neutral-text">Dosen Pembimbing &amp; SK Penugasan</h3>
                        ${mySK ? `
                            <div class="p-4 rounded-xl bg-primary-surface/60 border border-primary/15 space-y-3">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider font-bold text-primary">Pembimbing Utama (1)</span>
                                    <p class="font-display font-bold text-sm text-neutral-text mt-0.5">${mySK.pembimbing1}</p>
                                </div>
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider font-bold text-primary">Pembimbing Pendamping (2)</span>
                                    <p class="font-display font-bold text-sm text-neutral-text mt-0.5">${mySK.pembimbing2}</p>
                                </div>
                                <div class="pt-2 border-t border-primary/15 flex items-center justify-between text-xs text-neutral-muted">
                                    <span>No. SK: <strong class="text-neutral-text">${mySK.nomorSK}</strong></span>
                                    <span>${mySK.tanggal}</span>
                                </div>
                            </div>
                        ` : '<p class="text-xs text-neutral-muted">Belum ada data SK pembimbing.</p>'}
                        <button onclick="switchMenu('mhs-konsultasi')" class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-light text-white text-xs font-semibold transition-colors">
                            Kelola Jadwal Konsultasi &rarr;
                        </button>
                    </div>

                    <!-- Kartu Catatan Revisi Terbaru -->
                    <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-neutral-border shadow-card flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-display font-bold text-base text-neutral-text">Catatan &amp; Arahan Revisi Terkini</h3>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-accent-light text-accent-text">${pendingRevs} Perlu Tindak Lanjut</span>
                            </div>
                            <div class="space-y-3">
                                ${myRevs.map(r => `
                                    <div class="p-3.5 rounded-xl border border-neutral-border bg-neutral-bg/70">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-xs text-primary">${r.bagian}</span>
                                            ${badgeStatus(r.status)}
                                        </div>
                                        <p class="text-xs text-slate-700 mt-1.5 leading-relaxed">${r.arahan}</p>
                                        <p class="text-[11px] text-neutral-muted mt-2">Oleh: ${r.dosen} • ${r.tanggal}</p>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        <button onclick="switchMenu('mhs-revisi')" class="mt-4 text-xs font-bold text-primary hover:underline self-end">
                            Lihat Semua Riwayat Perbaikan &rarr;
                        </button>
                    </div>
                </div>
            `;
        }

        function renderMahasiswaTopik() {
            const list = state.topics.filter(t => t.nim === '2511641');
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Registrasi Topik &amp; Judul Penelitian</h2>
                            <p class="text-xs text-neutral-muted mt-0.5">Kelola pengajuan topik skripsi Anda sebagai tahap awal penyusunan tugas akhir.</p>
                        </div>
                        <button onclick="openTopicModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs shadow-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="plus" class="w-4 h-4"></i> Ajukan Topik Baru
                        </button>
                    </div>

                    <div class="space-y-4">
                        ${list.map(t => `
                            <div class="p-5 rounded-2xl border border-neutral-border bg-neutral-bg/50 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <div class="space-y-1.5 max-w-3xl">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-primary">${t.id}</span>
                                        <span class="px-2.5 py-0.5 rounded-md bg-primary-surface text-primary text-[11px] font-semibold">${t.bidang}</span>
                                        ${badgeStatus(t.status)}
                                    </div>
                                    <h3 class="font-display font-bold text-base text-neutral-text">${t.judul}</h3>
                                    <p class="text-xs text-neutral-muted leading-relaxed">${t.deskripsi}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button onclick="openTopicModal('${t.id}')" class="px-3.5 py-2 rounded-xl border border-neutral-border bg-white hover:bg-primary-surface text-primary text-xs font-semibold flex items-center gap-1.5">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Ubah
                                    </button>
                                    <button onclick="confirmDelete('topics', '${t.id}', 'topik penelitian ini')" class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold flex items-center gap-1.5">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function renderMahasiswaKonsultasi() {
            const list = state.consultations.filter(c => c.nim === '2511641');
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Reservasi Jadwal Konsultasi Bimbingan</h2>
                            <p class="text-xs text-neutral-muted mt-0.5">Ajukan waktu pertemuan bimbingan luring maupun daring kepada dosen pembimbing.</p>
                        </div>
                        <button onclick="openConsultationModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs shadow-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Buat Reservasi Baru
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">ID</th>
                                    <th class="py-3 px-4">Dosen Pembimbing</th>
                                    <th class="py-3 px-4">Tanggal &amp; Waktu</th>
                                    <th class="py-3 px-4">Media Pertemuan</th>
                                    <th class="py-3 px-4">Topik Bahasan</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${list.map(c => `
                                    <tr class="hover:bg-neutral-bg/60">
                                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-primary">${c.id}</td>
                                        <td class="py-3.5 px-4 font-semibold">${c.dosen}</td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">${c.tanggal} • <strong>${c.waktu}</strong></td>
                                        <td class="py-3.5 px-4 text-xs">${c.media}</td>
                                        <td class="py-3.5 px-4 text-xs text-neutral-muted max-w-xs">${c.keterangan}</td>
                                        <td class="py-3.5 px-4">${badgeStatus(c.status)}</td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                            <button onclick="openConsultationModal('${c.id}')" class="p-1.5 rounded-lg text-primary hover:bg-primary-surface" title="Ubah Jadwal"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                            <button onclick="confirmDelete('consultations', '${c.id}', 'jadwal konsultasi ini')" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50" title="Batalkan"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        function renderMahasiswaDokumen() {
            const docs = state.documents.filter(d => d.nim === '2511641');
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Pengumpulan Dokumen &amp; Validasi Instrumen Penelitian</h2>
                            <p class="text-xs text-neutral-muted mt-0.5">Unggah draft proposal, bab skripsi, media pembelajaran, soal, dan instrumen penelitian untuk diperiksa validator.</p>
                        </div>
                        <button onclick="openDocumentModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs shadow-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="file-up" class="w-4 h-4"></i> Unggah Berkas / Instrumen
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        ${docs.map(d => `
                            <div class="p-5 rounded-2xl border border-neutral-border bg-neutral-bg/40 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="px-2.5 py-0.5 rounded-md bg-primary-surface text-primary text-[11px] font-bold">${d.kategori}</span>
                                        ${badgeStatus(d.statusValidasi)}
                                    </div>
                                    <h3 class="font-display font-bold text-sm text-neutral-text break-all">${d.namaBerkas}</h3>
                                    <p class="text-xs text-neutral-muted">Validator: <strong class="text-neutral-text">${d.validator}</strong></p>
                                    <p class="text-xs text-neutral-muted">Tenggat Pemeriksaan: <strong class="text-accent-text">${d.tenggat}</strong></p>
                                    <div class="p-3 rounded-xl bg-white border border-neutral-border text-xs text-slate-700">
                                        <span class="font-semibold text-primary block mb-0.5">Catatan Validator:</span>
                                        ${d.catatan || 'Belum ada catatan.'}
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-neutral-border flex flex-wrap items-center justify-between gap-2">
                                    ${d.hasilValidasiFile ? `
                                        <button onclick="downloadSimulatedFile('${d.hasilValidasiFile}', '${d.namaBerkas}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex items-center gap-1.5">
                                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh Hasil Validasi
                                        </button>
                                    ` : '<span class="text-[11px] text-neutral-muted italic">Lembar hasil belum terbit</span>'}

                                    <div class="flex items-center gap-1">
                                        <button onclick="openDocumentModal('${d.id}')" class="p-1.5 rounded-lg text-primary hover:bg-primary-surface" title="Perbarui Berkas"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                        <button onclick="confirmDelete('documents', '${d.id}', 'dokumen ${d.namaBerkas}')" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function renderMahasiswaRevisi() {
            const revs = state.revisions.filter(r => r.nim === '2511641');
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card space-y-5">
                    <div>
                        <h2 class="font-display font-bold text-lg text-neutral-text">Catatan &amp; Riwayat Perbaikan (Revisi)</h2>
                        <p class="text-xs text-neutral-muted mt-0.5">Pantau masukan dosen pembimbing dan tandai bagian yang telah selesai Anda perbaiki.</p>
                    </div>

                    <div class="space-y-4">
                        ${revs.map(r => `
                            <div class="p-5 rounded-2xl border border-neutral-border bg-neutral-bg/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="font-mono text-xs font-bold text-primary">${r.id}</span>
                                        <span class="text-xs font-bold text-neutral-text">${r.bagian}</span>
                                        ${badgeStatus(r.status)}
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">${r.arahan}</p>
                                    <p class="text-[11px] text-neutral-muted">Dosen: ${r.dosen} • Tanggal Catatan: ${r.tanggal}</p>
                                </div>
                                ${r.status === 'Perlu Revisi' ? `
                                    <button onclick="markRevisionDone('${r.id}')" class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-light text-white text-xs font-bold shrink-0 flex items-center gap-1.5">
                                        <i data-lucide="check-circle" class="w-4 h-4 text-accent"></i> Tandai Selesai Diperbaiki
                                    </button>
                                ` : ''}
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        // =========================================================================
        // F. TAMPILAN PERAN 2: DOSEN (NUSUKI SYARIATI FATIMAH, M.PD)
        // =========================================================================
        function renderDosenDashboard() {
            const passiveStudents = state.academicProfiles.filter(a => a.lastActivityDays > 14);
            const pendingValidations = state.documents.filter(d => d.statusValidasi !== 'Tervalidasi').length;

            return `
                <!-- Banner Dosen -->
                <div class="rounded-2xl bg-gradient-to-r from-primary-dark via-primary to-primary-light text-white p-6 shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-xs font-medium text-accent">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i> Dosen Pembimbing &amp; Validator Instrumen
                        </span>
                        <h2 class="font-display font-bold text-xl sm:text-2xl mt-1.5">Selamat Bertugas, Ibu Nusuki Syariati Fatimah, M.Pd</h2>
                        <p class="text-xs sm:text-sm text-sky-100 mt-1">
                            Terdapat <strong class="text-accent">${passiveStudents.length} mahasiswa bimbingan</strong> yang tidak melakukan bimbingan lebih dari 14 hari dan <strong class="text-white">${pendingValidations} berkas instrumen</strong> menunggu pemeriksaan.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2.5 shrink-0">
                        <button onclick="openRevisionModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs flex items-center gap-1.5">
                            <i data-lucide="plus" class="w-4 h-4"></i> Input Catatan Revisi
                        </button>
                        <button onclick="switchMenu('dsn-validasi')" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs border border-white/20">
                            Periksa Validasi Instrumen
                        </button>
                    </div>
                </div>

                <!-- Peringatan Mahasiswa Lama Tidak Bimbingan (Sesuai Hasil Wawancara) -->
                ${passiveStudents.length > 0 ? `
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-accent text-primary-dark flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-sm text-amber-900">Pemantauan Aktivitas Bimbingan (> 14 Hari Pasif)</h4>
                                <p class="text-xs text-amber-800 mt-0.5">
                                    Mahasiswa berikut memiliki jeda bimbingan lebih dari 2 minggu: <strong>${passiveStudents.map(p => `${p.nama} (${p.lastActivityDays} hari lalu)`).join(', ')}</strong>.
                                </p>
                            </div>
                        </div>
                        <button onclick="showToast('Notifikasi pengingat bimbingan telah dikirim ke mahasiswa terkait!', 'success')" class="px-3.5 py-2 rounded-xl bg-amber-900 text-white text-xs font-semibold shrink-0 hover:bg-amber-800">
                            Kirim Pengingat Otomatis
                        </button>
                    </div>
                ` : ''}

                <!-- Tabel Pemantauan Mahasiswa Bimbingan -->
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="font-display font-bold text-base text-neutral-text">Daftar Mahasiswa Bimbingan &amp; Progres Terkini</h3>
                            <p class="text-xs text-neutral-muted">Menampilkan angkatan, status bimbingan, progres tahapan, dan jarak aktivitas terakhir.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">Mahasiswa &amp; NIM</th>
                                    <th class="py-3 px-4">Angkatan / Semester</th>
                                    <th class="py-3 px-4">Topik Penelitian</th>
                                    <th class="py-3 px-4">Aktivitas Terakhir</th>
                                    <th class="py-3 px-4">Progres</th>
                                    <th class="py-3 px-4 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${state.academicProfiles.map(mhs => {
                                    const top = state.topics.find(t => t.nim === mhs.nim);
                                    const mile = state.milestones.find(ml => ml.nim === mhs.nim);
                                    const isWarning = mhs.lastActivityDays > 14;
                                    return `
                                        <tr class="hover:bg-neutral-bg/60">
                                            <td class="py-3.5 px-4">
                                                <p class="font-bold text-neutral-text">${mhs.nama}</p>
                                                <p class="font-mono text-xs text-primary">${mhs.nim}</p>
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-neutral-muted">${mhs.semester}</td>
                                            <td class="py-3.5 px-4 text-xs max-w-xs font-medium text-slate-700">${top ? top.judul : '-'}</td>
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold ${isWarning ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700'}">
                                                    ${isWarning ? '<i data-lucide="clock-alert" class="w-3.5 h-3.5"></i>' : ''} ${mhs.lastActivityDays} hari lalu
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 w-36">
                                                <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                                    <span>${mile ? mile.progresPersen : 0}%</span>
                                                </div>
                                                <div class="w-full h-2 bg-neutral-subtle rounded-full overflow-hidden">
                                                    <div class="bg-primary h-full rounded-full" style="width: ${mile ? mile.progresPersen : 0}%"></div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                <button onclick="openRevisionModal(null, '${mhs.nim}')" class="px-3 py-1.5 rounded-lg bg-primary-surface text-primary hover:bg-primary hover:text-white text-xs font-semibold transition-colors">
                                                    + Catatan Revisi
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        function renderDosenKonsultasi() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Jadwal &amp; Konfirmasi Reservasi Bimbingan</h2>
                            <p class="text-xs text-neutral-muted">Konfirmasi pengajuan jadwal bimbingan dari mahasiswa atau jadwalkan ulang pertemuan.</p>
                        </div>
                        <button onclick="openConsultationModal()" class="px-4 py-2.5 rounded-xl bg-primary text-white font-semibold text-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="calendar-plus" class="w-4 h-4 text-accent"></i> Tambah Slot Jadwal
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">Mahasiswa</th>
                                    <th class="py-3 px-4">Tanggal &amp; Waktu</th>
                                    <th class="py-3 px-4">Media</th>
                                    <th class="py-3 px-4">Agenda Konsultasi</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi Dosen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${state.consultations.map(c => `
                                    <tr class="hover:bg-neutral-bg/60">
                                        <td class="py-3.5 px-4 font-bold">${c.mahasiswa} <span class="block font-mono text-[11px] font-normal text-primary">${c.nim}</span></td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">${c.tanggal} • <strong>${c.waktu}</strong></td>
                                        <td class="py-3.5 px-4 text-xs">${c.media}</td>
                                        <td class="py-3.5 px-4 text-xs text-neutral-muted max-w-xs">${c.keterangan}</td>
                                        <td class="py-3.5 px-4">${badgeStatus(c.status)}</td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                            ${c.status !== 'Dikonfirmasi' ? `
                                                <button onclick="confirmConsultationSlot('${c.id}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Konfirmasi</button>
                                            ` : ''}
                                            <button onclick="openConsultationModal('${c.id}')" class="px-3 py-1.5 rounded-lg border border-neutral-border hover:bg-neutral-subtle text-xs font-semibold">Atur Ulang</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        function renderDosenValidasi() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="mb-6">
                        <h2 class="font-display font-bold text-lg text-neutral-text">Pemeriksaan &amp; Validasi Media, Soal, dan Instrumen Penelitian</h2>
                        <p class="text-xs text-neutral-muted mt-0.5">Periksa dokumen yang diunggah mahasiswa, berikan catatan revisi validasi, dan terbitkan lembar hasil validasi.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        ${state.documents.map(d => `
                            <div class="p-5 rounded-2xl border border-neutral-border bg-neutral-bg/50 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2.5 py-0.5 rounded-md bg-primary text-white text-[11px] font-semibold">${d.kategori}</span>
                                        ${badgeStatus(d.statusValidasi)}
                                    </div>
                                    <h3 class="font-display font-bold text-sm text-neutral-text">${d.namaBerkas}</h3>
                                    <p class="text-xs text-neutral-muted">Mahasiswa: <strong class="text-neutral-text">${d.mahasiswa} (${d.nim})</strong> • Tenggat: <strong class="text-rose-600">${d.tenggat}</strong></p>
                                    <div class="p-3 rounded-xl bg-white border border-neutral-border text-xs text-slate-700">
                                        <strong>Catatan Pemeriksaan:</strong> ${d.catatan || '-'}
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-neutral-border flex items-center justify-between gap-2">
                                    <button onclick="downloadSimulatedFile('${d.namaBerkas}', '${d.namaBerkas}')" class="text-xs font-semibold text-primary hover:underline flex items-center gap-1">
                                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i> Unduh Berkas Mahasiswa
                                    </button>
                                    <button onclick="openValidationReviewModal('${d.id}')" class="px-3.5 py-2 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs shadow-xs">
                                        Input Hasil Validasi
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function renderDosenRevisi() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Catatan &amp; Riwayat Perbaikan Bimbingan</h2>
                            <p class="text-xs text-neutral-muted">Kelola arahan perbaikan skripsi dan pantau status tindak lanjut mahasiswa.</p>
                        </div>
                        <button onclick="openRevisionModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Catatan Revisi
                        </button>
                    </div>

                    <div class="space-y-3.5">
                        ${state.revisions.map(r => `
                            <div class="p-4 rounded-2xl border border-neutral-border bg-neutral-bg/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-primary">${r.id}</span>
                                        <span class="font-bold text-xs text-neutral-text">${r.mahasiswa} (${r.nim})</span>
                                        <span class="text-xs text-neutral-muted">• ${r.bagian}</span>
                                        ${badgeStatus(r.status)}
                                    </div>
                                    <p class="text-xs text-slate-700 leading-relaxed">${r.arahan}</p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button onclick="openRevisionModal('${r.id}')" class="p-2 rounded-xl border border-neutral-border bg-white text-primary hover:bg-primary-surface" title="Ubah"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                    <button onclick="confirmDelete('revisions', '${r.id}', 'catatan revisi ini')" class="p-2 rounded-xl border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        // =========================================================================
        // G. TAMPILAN PERAN 3: ADMIN / KOORDINATOR SKRIPSI
        // =========================================================================
        function renderAdminDashboard() {
            const totalMhs = state.academicProfiles.length;
            const totalTopics = state.topics.length;
            const totalSK = state.supervisors.length;
            const totalDocs = state.documents.length;

            // Data Grafik Batang CSS/SVG Murni
            const monthlyStats = [
                { bulan: 'Jul', bimbingan: 28, selesai: 18 },
                { bulan: 'Agu', bimbingan: 35, selesai: 24 },
                { bulan: 'Sep', bimbingan: 42, selesai: 31 },
                { bulan: 'Okt', bimbingan: 50, selesai: 38 },
                { bulan: 'Nov', bimbingan: 58, selesai: 45 },
                { bulan: 'Des', bimbingan: 64, selesai: 52 }
            ];

            return `
                <!-- 4 Kartu KPI Koordinator Prodi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-neutral-border shadow-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-muted">Mahasiswa Skripsi</span>
                            <div class="w-10 h-10 rounded-xl bg-primary-surface text-primary flex items-center justify-center"><i data-lucide="users" class="w-5 h-5"></i></div>
                        </div>
                        <p class="font-display font-extrabold text-3xl text-neutral-text mt-2">${totalMhs}</p>
                        <p class="text-xs text-emerald-700 font-medium mt-2">Prodi Pendidikan Ilmu Komputer</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-neutral-border shadow-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-muted">Topik Terdaftar</span>
                            <div class="w-10 h-10 rounded-xl bg-accent-light text-accent-text flex items-center justify-center"><i data-lucide="book-open" class="w-5 h-5"></i></div>
                        </div>
                        <p class="font-display font-extrabold text-3xl text-neutral-text mt-2">${totalTopics}</p>
                        <p class="text-xs text-neutral-muted mt-2">${state.topics.filter(t => t.status === 'Menunggu').length} topik menunggu persetujuan</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-neutral-border shadow-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-muted">SK Pembimbing Terbit</span>
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i data-lucide="award" class="w-5 h-5"></i></div>
                        </div>
                        <p class="font-display font-extrabold text-3xl text-neutral-text mt-2">${totalSK}</p>
                        <p class="text-xs text-neutral-muted mt-2">Terdistribusi ke dosen prodi</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-neutral-border shadow-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-muted">Berkas &amp; Instrumen</span>
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-primary flex items-center justify-center"><i data-lucide="file-check" class="w-5 h-5"></i></div>
                        </div>
                        <p class="font-display font-extrabold text-3xl text-neutral-text mt-2">${totalDocs}</p>
                        <p class="text-xs text-neutral-muted mt-2">Media, soal &amp; proposal terunggah</p>
                    </div>
                </div>

                <!-- Grafik Batang CSS/SVG Murni + Ekspor CSV -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                            <div>
                                <h3 class="font-display font-bold text-base text-neutral-text">Rekapitulasi Aktivitas Bimbingan &amp; Penyelesaian Revisi</h3>
                                <p class="text-xs text-neutral-muted">Grafik perbandingan sesi konsultasi (#00537A) dan revisi tuntas (#FFBA42)</p>
                            </div>
                            <button onclick="exportAdminCSV()" class="px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-light text-white text-xs font-semibold flex items-center gap-1.5 self-start">
                                <i data-lucide="download" class="w-3.5 h-3.5 text-accent"></i> Ekspor Rekap CSV
                            </button>
                        </div>

                        <!-- Bar Chart CSS Murni -->
                        <div class="h-56 flex items-end justify-between gap-3 sm:gap-6 pt-6 px-2 border-b border-neutral-border">
                            ${monthlyStats.map(st => `
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full flex items-end justify-center gap-1.5 h-44">
                                        <div title="Sesi Bimbingan: ${st.bimbingan}" class="w-4 sm:w-6 bg-primary rounded-t-md transition-all hover:opacity-85" style="height: ${(st.bimbingan / 70) * 100}%"></div>
                                        <div title="Revisi Selesai: ${st.selesai}" class="w-4 sm:w-6 bg-accent rounded-t-md transition-all hover:opacity-85" style="height: ${(st.selesai / 70) * 100}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-neutral-muted pb-2">${st.bulan}</span>
                                </div>
                            `).join('')}
                        </div>
                        <div class="mt-4 flex items-center justify-center gap-6 text-xs">
                            <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs bg-primary inline-block"></span> Sesi Konsultasi Bimbingan</span>
                            <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs bg-accent inline-block"></span> Revisi Terselesaikan</span>
                        </div>
                    </div>

                    <!-- Persetujuan Topik Penelitian Mahasiswa -->
                    <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-neutral-border shadow-card flex flex-col justify-between">
                        <div>
                            <h3 class="font-display font-bold text-base text-neutral-text mb-1">Verifikasi Topik Penelitian</h3>
                            <p class="text-xs text-neutral-muted mb-4">Setujui atau minta revisi topik yang diajukan mahasiswa.</p>
                            <div class="space-y-3">
                                ${state.topics.map(t => `
                                    <div class="p-3.5 rounded-xl border border-neutral-border bg-neutral-bg/70 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-primary">${t.mahasiswa}</span>
                                            ${badgeStatus(t.status)}
                                        </div>
                                        <p class="text-xs font-medium text-neutral-text line-clamp-2">${t.judul}</p>
                                        <div class="flex items-center gap-2 pt-1">
                                            <button onclick="approveTopicStatus('${t.id}', 'Disetujui')" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-semibold">Setujui</button>
                                            <button onclick="approveTopicStatus('${t.id}', 'Revisi Judul')" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-semibold">Revisi</button>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderAdminAkun() {
            return `
                <div class="space-y-6">
                    <!-- Manajemen Akun Pengguna -->
                    <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-display font-bold text-lg text-neutral-text">Manajemen Akun Pengguna &amp; Hak Akses</h2>
                                <p class="text-xs text-neutral-muted">Tambah, ubah, atau hapus akun Mahasiswa, Dosen, dan Administrator.</p>
                            </div>
                            <button onclick="openAccountModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs flex items-center gap-1.5 self-start">
                                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Akun Baru
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                        <th class="py-3 px-4">ID</th>
                                        <th class="py-3 px-4">Nama Lengkap</th>
                                        <th class="py-3 px-4">Username</th>
                                        <th class="py-3 px-4">Surel</th>
                                        <th class="py-3 px-4">Peran</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                    ${state.accounts.map(a => `
                                        <tr class="hover:bg-neutral-bg/60">
                                            <td class="py-3 px-4 font-mono text-xs font-bold text-primary">${a.id}</td>
                                            <td class="py-3 px-4 font-semibold">${a.name}</td>
                                            <td class="py-3 px-4 font-mono text-xs">${a.username}</td>
                                            <td class="py-3 px-4 text-xs text-neutral-muted">${a.email}</td>
                                            <td class="py-3 px-4"><span class="px-2.5 py-0.5 rounded-md bg-primary-surface text-primary text-xs font-bold">${a.role}</span></td>
                                            <td class="py-3 px-4">${badgeStatus(a.status)}</td>
                                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                                <button onclick="openAccountModal('${a.id}')" class="p-1.5 rounded-lg text-primary hover:bg-primary-surface"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                                <button onclick="confirmDelete('accounts', '${a.id}', 'akun ${a.name}')" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Manajemen Data Identitas Akademik -->
                    <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-display font-bold text-lg text-neutral-text">Data Identitas Akademik Mahasiswa</h2>
                                <p class="text-xs text-neutral-muted">Kelola NIM, semester penelitian, dan bidang kajian tugas akhir mahasiswa.</p>
                            </div>
                            <button onclick="openAcademicModal()" class="px-4 py-2.5 rounded-xl bg-primary text-white font-semibold text-xs flex items-center gap-1.5 self-start">
                                <i data-lucide="plus" class="w-4 h-4 text-accent"></i> Tambah Identitas Akademik
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                        <th class="py-3 px-4">NIM</th>
                                        <th class="py-3 px-4">Nama Mahasiswa</th>
                                        <th class="py-3 px-4">Program Studi</th>
                                        <th class="py-3 px-4">Semester / Angkatan</th>
                                        <th class="py-3 px-4">Bidang Kajian</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                    ${state.academicProfiles.map(ak => `
                                        <tr class="hover:bg-neutral-bg/60">
                                            <td class="py-3 px-4 font-mono text-xs font-bold text-primary">${ak.nim}</td>
                                            <td class="py-3 px-4 font-semibold">${ak.nama}</td>
                                            <td class="py-3 px-4 text-xs">${ak.prodi}</td>
                                            <td class="py-3 px-4 text-xs text-neutral-muted">${ak.semester}</td>
                                            <td class="py-3 px-4 text-xs font-medium">${ak.bidang}</td>
                                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                                <button onclick="openAcademicModal('${ak.id}')" class="p-1.5 rounded-lg text-primary hover:bg-primary-surface"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                                <button onclick="confirmDelete('academicProfiles', '${ak.id}', 'data akademik ${ak.nama}')" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderAdminPembimbing() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-lg text-neutral-text">Pengelolaan Penugasan Dosen Pembimbing &amp; SK</h2>
                            <p class="text-xs text-neutral-muted">Cocokkan mahasiswa dengan Dosen Pembimbing 1 &amp; 2 serta terbitkan nomor Surat Keputusan (SK).</p>
                        </div>
                        <button onclick="openSupervisorModal()" class="px-4 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-bold text-xs flex items-center gap-1.5 self-start">
                            <i data-lucide="plus" class="w-4 h-4"></i> Tetapkan Pembimbing &amp; SK
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">Nomor SK</th>
                                    <th class="py-3 px-4">Mahasiswa</th>
                                    <th class="py-3 px-4">Pembimbing Utama (1)</th>
                                    <th class="py-3 px-4">Pembimbing Pendamping (2)</th>
                                    <th class="py-3 px-4">Tgl Penugasan</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${state.supervisors.map(s => `
                                    <tr class="hover:bg-neutral-bg/60">
                                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-primary">${s.nomorSK}</td>
                                        <td class="py-3.5 px-4 font-semibold">${s.mahasiswa} <span class="text-xs font-normal text-neutral-muted">(${s.nim})</span></td>
                                        <td class="py-3.5 px-4 text-xs font-medium">${s.pembimbing1}</td>
                                        <td class="py-3.5 px-4 text-xs text-neutral-muted">${s.pembimbing2}</td>
                                        <td class="py-3.5 px-4 text-xs whitespace-nowrap">${s.tanggal}</td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                            <button onclick="openSupervisorModal('${s.id}')" class="p-1.5 rounded-lg text-primary hover:bg-primary-surface"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                            <button onclick="confirmDelete('supervisors', '${s.id}', 'penugasan SK ${s.nomorSK}')" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        function renderAdminValidator() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="mb-6">
                        <h2 class="font-display font-bold text-lg text-neutral-text">Pembagian Penugasan Dosen Validator Instrumen &amp; Media</h2>
                        <p class="text-xs text-neutral-muted mt-0.5">Atur dosen validator berdasarkan keahlian dan beban pemeriksaan berkas media, soal, dan instrumen mahasiswa.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">Mahasiswa</th>
                                    <th class="py-3 px-4">Kategori &amp; Nama Berkas</th>
                                    <th class="py-3 px-4">Dosen Validator Ditugaskan</th>
                                    <th class="py-3 px-4">Tenggat</th>
                                    <th class="py-3 px-4">Status Validasi</th>
                                    <th class="py-3 px-4 text-right">Ubah Penugasan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${state.documents.map(d => `
                                    <tr class="hover:bg-neutral-bg/60">
                                        <td class="py-3.5 px-4 font-semibold">${d.mahasiswa} <span class="block font-mono text-[11px] text-primary font-normal">${d.nim}</span></td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2 py-0.5 rounded bg-primary-surface text-primary text-[11px] font-bold">${d.kategori}</span>
                                            <p class="text-xs font-medium mt-1">${d.namaBerkas}</p>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-primary">${d.validator}</td>
                                        <td class="py-3.5 px-4 text-xs whitespace-nowrap">${d.tenggat}</td>
                                        <td class="py-3.5 px-4">${badgeStatus(d.statusValidasi)}</td>
                                        <td class="py-3.5 px-4 text-right">
                                            <button onclick="openAssignValidatorModal('${d.id}')" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-primary-light">Atur Validator</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        function renderAdminTahapan() {
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="mb-6">
                        <h2 class="font-display font-bold text-lg text-neutral-text">Pelacakan &amp; Pembaruan Tahapan Penyelesaian Skripsi</h2>
                        <p class="text-xs text-neutral-muted">Perbarui status Seminar Proposal, Seminar Hasil, dan Sidang Akhir seluruh mahasiswa.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-neutral-bg border-b border-neutral-border text-[11px] font-bold uppercase tracking-wider text-neutral-muted">
                                    <th class="py-3 px-4">Mahasiswa</th>
                                    <th class="py-3 px-4">Sempro</th>
                                    <th class="py-3 px-4">Semhas</th>
                                    <th class="py-3 px-4">Sidang Akhir</th>
                                    <th class="py-3 px-4">Progres</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-border text-xs sm:text-sm">
                                ${state.milestones.map(m => `
                                    <tr class="hover:bg-neutral-bg/60">
                                        <td class="py-3.5 px-4 font-bold">${m.mahasiswa} <span class="font-mono text-xs font-normal text-primary">(${m.nim})</span></td>
                                        <td class="py-3.5 px-4">${badgeStatus(m.sempro)}</td>
                                        <td class="py-3.5 px-4">${badgeStatus(m.semhas)}</td>
                                        <td class="py-3.5 px-4">${badgeStatus(m.sidangAkhir)}</td>
                                        <td class="py-3.5 px-4 font-bold text-primary">${m.progresPersen}%</td>
                                        <td class="py-3.5 px-4 text-right">
                                            <button onclick="openMilestoneModal('${m.id}')" class="px-3 py-1.5 rounded-lg bg-accent text-primary-dark font-bold text-xs">Ubah Tahapan</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        // =========================================================================
        // H. TAMPILAN PERAN 4: GUEST (PENGUNJUNG PUBLIK)
        // =========================================================================
        function renderGuestInfo() {
            const flow = [
                { step: '01', title: 'Pengajuan Topik & Judul', desc: 'Mahasiswa mengajukan topik penelitian sesuai bidang kajian Program Studi Pendidikan Ilmu Komputer.' },
                { step: '02', title: 'Penetapan SK Pembimbing', desc: 'Koordinator Skripsi memverifikasi judul dan menerbitkan SK Pembimbing 1 & Pembimbing 2.' },
                { step: '03', title: 'Bimbingan & Validasi Instrumen', desc: 'Konsultasi rutin terjadwal serta pemeriksaan media pembelajaran, soal, dan instrumen oleh dosen validator.' },
                { step: '04', title: 'Seminar Proposal (Sempro)', desc: 'Pemaparan rancangan penelitian Bab I–III di hadapan tim penguji proposal.' },
                { step: '05', title: 'Seminar Hasil (Semhas)', desc: 'Penyajian hasil uji coba lapangan, analisis data penelitian, dan kelayakan produk.' },
                { step: '06', title: 'Sidang Akhir Skripsi', desc: 'Ujian komprehensif pertanggungjawaban tugas akhir sebagai syarat kelulusan sarjana.' }
            ];

            return `
                <!-- Hero Banner Publik Guest -->
                <div class="rounded-3xl bg-gradient-to-br from-primary-dark via-primary to-primary-light text-white p-7 sm:p-10 shadow-soft relative overflow-hidden">
                    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-accent/15 pointer-events-none"></div>
                    <div class="max-w-3xl space-y-4 relative z-10">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-accent">
                            <i data-lucide="globe" class="w-3.5 h-3.5"></i> Portal Informasi Publik Tugas Akhir
                        </span>
                        <h2 class="font-display font-extrabold text-2xl sm:text-3xl leading-tight">
                            Panduan &amp; Alur Tahapan Penelitian Tugas Akhir Mahasiswa
                        </h2>
                        <p class="text-sm text-sky-100 leading-relaxed">
                            Selamat datang di SIMFONI TA Program Studi Pendidikan Ilmu Komputer. Halaman ini menyajikan informasi terbuka mengenai persyaratan pengajuan skripsi, alur bimbingan, serta jadwal akademik penting.
                        </p>
                        <div class="pt-2 flex flex-wrap gap-3">
                            <button onclick="openLoginPortal()" class="px-5 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-primary-dark font-display font-bold text-sm shadow-xs transition-all">
                                Masuk ke Akun Mahasiswa / Dosen &rarr;
                            </button>
                            <button onclick="switchMenu('gst-topik')" class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm border border-white/20">
                                Lihat Katalog Judul Disetujui
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 6 Alur Tahapan Skripsi -->
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-neutral-border shadow-card">
                    <h3 class="font-display font-bold text-lg text-neutral-text mb-1">Alur Prosedur Tugas Akhir</h3>
                    <p class="text-xs text-neutral-muted mb-6">Tahapan sistematis mulai dari registrasi topik hingga sidang akhir kelulusan.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        ${flow.map(f => `
                            <div class="p-5 rounded-2xl border border-neutral-border bg-neutral-bg/50 hover:border-primary/40 transition-all">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-primary text-accent font-display font-extrabold text-xs mb-3">TAHAP ${f.step}</span>
                                <h4 class="font-display font-bold text-base text-neutral-text">${f.title}</h4>
                                <p class="text-xs text-neutral-muted mt-1.5 leading-relaxed">${f.desc}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <!-- Syarat Pengajuan & Jadwal Penting -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                        <h3 class="font-display font-bold text-base text-neutral-text mb-4 flex items-center gap-2">
                            <i data-lucide="file-check-2" class="w-5 h-5 text-primary"></i> Persyaratan Pengajuan Tugas Akhir
                        </h3>
                        <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> Telah menempuh minimal 110 SKS dengan IPK &ge; 2,75 dan lulus mata kuliah Metodologi Penelitian.</li>
                            <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> Mengajukan rancangan topik penelitian yang belum pernah diteliti sebelumnya (lolos uji kemiripan).</li>
                            <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> Melakukan bimbingan minimal 8 kali pertemuan sebelum mendaftar Seminar Proposal maupun Sidang Akhir.</li>
                            <li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> Instrumen penelitian, soal tes, dan media pembelajaran wajib divalidasi oleh dosen validator yang ditugaskan.</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                        <h3 class="font-display font-bold text-base text-neutral-text mb-4 flex items-center gap-2">
                            <i data-lucide="calendar-days" class="w-5 h-5 text-accent-text"></i> Jadwal Penting Semester Ganjil 2026/2027
                        </h3>
                        <div class="space-y-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-primary-surface/60 flex items-center justify-between">
                                <span class="font-semibold text-neutral-text">Batas Pengajuan Topik Skripsi Baru</span>
                                <span class="font-bold text-primary">20 Desember 2026</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-accent-light/70 flex items-center justify-between">
                                <span class="font-semibold text-neutral-text">Periode Validasi Instrumen &amp; Media Tahap II</span>
                                <span class="font-bold text-accent-text">14 – 24 Desember 2026</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-neutral-bg border border-neutral-border flex items-center justify-between">
                                <span class="font-semibold text-neutral-text">Pendaftaran Seminar Proposal Gelombang 3</span>
                                <span class="font-bold text-neutral-text">05 – 12 Januari 2027</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderGuestTopik() {
            const approved = state.topics.filter(t => t.status === 'Disetujui');
            return `
                <div class="bg-white rounded-2xl p-6 border border-neutral-border shadow-card">
                    <div class="mb-6">
                        <h2 class="font-display font-bold text-lg text-neutral-text">Katalog Judul Penelitian Disetujui</h2>
                        <p class="text-xs text-neutral-muted">Referensi topik tugas akhir mahasiswa Pendidikan Ilmu Komputer untuk menghindari duplikasi judul.</p>
                    </div>
                    <div class="space-y-3.5">
                        ${approved.map(t => `
                            <div class="p-4 rounded-xl border border-neutral-border bg-neutral-bg/50">
                                <span class="px-2.5 py-0.5 rounded bg-primary-surface text-primary text-[11px] font-bold">${t.bidang}</span>
                                <h4 class="font-display font-bold text-sm text-neutral-text mt-2">${t.judul}</h4>
                                <p class="text-xs text-neutral-muted mt-1">Peneliti: ${t.mahasiswa} (${t.nim})</p>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        // =========================================================================
        // I. MODAL FORMS UNTUK SEMUA OPERASI CRUD (TAMBAH & UBAH)
        // =========================================================================
        function openCrudModal(title, bodyHTML) {
            document.getElementById('crudModalTitle').textContent = title;
            document.getElementById('crudModalBody').innerHTML = bodyHTML;
            const modal = document.getElementById('crudModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        function closeCrudModal() {
            const modal = document.getElementById('crudModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // 1. CRUD Topik Penelitian
        function openTopicModal(id = null) {
            const item = id ? state.topics.find(t => t.id === id) : null;
            openCrudModal(item ? 'Ubah Topik Penelitian' : 'Registrasi Topik Penelitian Baru', `
                <form onsubmit="saveTopic(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Judul / Topik Penelitian *</label>
                        <textarea id="f_topJudul" rows="2" required class="w-full px-3.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg focus:outline-none focus:border-primary">${item ? item.judul : ''}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Bidang Kajian *</label>
                        <select id="f_topBidang" class="w-full px-3.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            <option ${item?.bidang === 'Media Pembelajaran Interaktif' ? 'selected' : ''}>Media Pembelajaran Interaktif</option>
                            <option ${item?.bidang === 'Rekayasa Perangkat Lunak' ? 'selected' : ''}>Rekayasa Perangkat Lunak</option>
                            <option ${item?.bidang === 'Kecerdasan Buatan Pendidikan' ? 'selected' : ''}>Kecerdasan Buatan Pendidikan</option>
                            <option ${item?.bidang === 'Gamifikasi & Evaluasi Pembelajaran' ? 'selected' : ''}>Gamifikasi & Evaluasi Pembelajaran</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Deskripsi Singkat &amp; Metode *</label>
                        <textarea id="f_topDesk" rows="3" required class="w-full px-3.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg">${item ? item.deskripsi : ''}</textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-accent text-primary-dark font-bold text-xs">Simpan Topik</button>
                    </div>
                </form>
            `);
        }

        function saveTopic(e, id) {
            e.preventDefault();
            const judul = document.getElementById('f_topJudul').value.trim();
            const bidang = document.getElementById('f_topBidang').value;
            const deskripsi = document.getElementById('f_topDesk').value.trim();

            if (id) {
                const idx = state.topics.findIndex(t => t.id === id);
                if (idx !== -1) Object.assign(state.topics[idx], { judul, bidang, deskripsi });
                showToast('Topik penelitian berhasil diperbarui.', 'success');
            } else {
                state.topics.unshift({
                    id: 'TOP-' + (101 + state.topics.length),
                    nim: '2511641',
                    mahasiswa: 'Nazhira Nurfatriyah',
                    judul, bidang, deskripsi,
                    status: 'Menunggu'
                });
                showToast('Topik penelitian baru berhasil diajukan!', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function approveTopicStatus(id, newStatus) {
            const item = state.topics.find(t => t.id === id);
            if (item) {
                item.status = newStatus;
                showToast(`Status topik ${id} diubah menjadi ${newStatus}.`, 'success');
                renderActiveView();
            }
        }

        // 2. CRUD Reservasi Konsultasi
        function openConsultationModal(id = null) {
            const item = id ? state.consultations.find(c => c.id === id) : null;
            openCrudModal(item ? 'Ubah Jadwal Konsultasi' : 'Reservasi Jadwal Konsultasi', `
                <form onsubmit="saveConsultation(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Tanggal Pertemuan *</label>
                            <input type="date" id="f_konTgl" required value="${item ? item.tanggal : '2026-12-20'}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Waktu *</label>
                            <input type="text" id="f_konWaktu" required value="${item ? item.waktu : '10:00 WIB'}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Media Pertemuan *</label>
                        <select id="f_konMedia" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            <option ${item?.media.includes('Luring') ? 'selected' : ''}>Luring (Ruang Dosen Pilkom)</option>
                            <option ${item?.media.includes('Daring') ? 'selected' : ''}>Daring (Zoom Meeting)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Keterangan / Agenda Bimbingan *</label>
                        <textarea id="f_konKet" rows="3" required class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">${item ? item.keterangan : ''}</textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-accent text-primary-dark font-bold text-xs">Simpan Jadwal</button>
                    </div>
                </form>
            `);
        }

        function saveConsultation(e, id) {
            e.preventDefault();
            const tanggal = document.getElementById('f_konTgl').value;
            const waktu = document.getElementById('f_konWaktu').value.trim();
            const media = document.getElementById('f_konMedia').value;
            const keterangan = document.getElementById('f_konKet').value.trim();

            if (id) {
                const idx = state.consultations.findIndex(c => c.id === id);
                if (idx !== -1) Object.assign(state.consultations[idx], { tanggal, waktu, media, keterangan });
                showToast('Jadwal konsultasi berhasil diperbarui.', 'success');
            } else {
                state.consultations.unshift({
                    id: 'KON-' + (201 + state.consultations.length),
                    nim: '2511641',
                    mahasiswa: 'Nazhira Nurfatriyah',
                    dosen: 'Nusuki Syariati Fatimah, M.Pd',
                    tanggal, waktu, media, keterangan,
                    status: state.currentRole === 'dosen' ? 'Dikonfirmasi' : 'Menunggu Konfirmasi'
                });
                showToast('Reservasi jadwal konsultasi berhasil disimpan.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function confirmConsultationSlot(id) {
            const c = state.consultations.find(item => item.id === id);
            if (c) {
                c.status = 'Dikonfirmasi';
                showToast(`Jadwal bimbingan ${c.mahasiswa} telah dikonfirmasi.`, 'success');
                renderActiveView();
            }
        }

        // 3. CRUD Dokumen & Validasi Instrumen
        function openDocumentModal(id = null) {
            const item = id ? state.documents.find(d => d.id === id) : null;
            openCrudModal(item ? 'Perbarui Berkas Dokumen' : 'Unggah Dokumen / Instrumen Penelitian', `
                <form onsubmit="saveDocument(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Kategori Dokumen *</label>
                        <select id="f_dokKat" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            <option ${item?.kategori === 'Proposal Skripsi' ? 'selected' : ''}>Proposal Skripsi</option>
                            <option ${item?.kategori === 'Draft Bab Skripsi' ? 'selected' : ''}>Draft Bab Skripsi</option>
                            <option ${item?.kategori === 'Media Pembelajaran' ? 'selected' : ''}>Media Pembelajaran</option>
                            <option ${item?.kategori === 'Soal & Instrumen Penelitian' ? 'selected' : ''}>Soal & Instrumen Penelitian</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama File Berkas *</label>
                        <input type="text" id="f_dokNama" required placeholder="Contoh: Instrumen_Tes_Algoritma_v2.pdf" value="${item ? item.namaBerkas : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-accent text-primary-dark font-bold text-xs">Unggah Berkas</button>
                    </div>
                </form>
            `);
        }

        function saveDocument(e, id) {
            e.preventDefault();
            const kategori = document.getElementById('f_dokKat').value;
            const namaBerkas = document.getElementById('f_dokNama').value.trim();

            if (id) {
                const idx = state.documents.findIndex(d => d.id === id);
                if (idx !== -1) Object.assign(state.documents[idx], { kategori, namaBerkas, statusValidasi: 'Dalam Pemeriksaan' });
                showToast('Berkas berhasil diperbarui dan dikirim ulang ke validator.', 'success');
            } else {
                state.documents.unshift({
                    id: 'DOK-' + (401 + state.documents.length),
                    nim: '2511641',
                    mahasiswa: 'Nazhira Nurfatriyah',
                    kategori, namaBerkas,
                    validator: 'Nusuki Syariati Fatimah, M.Pd',
                    tenggat: '2026-12-22',
                    catatan: 'Menunggu pemeriksaan dosen validator.',
                    statusValidasi: 'Dalam Pemeriksaan',
                    hasilValidasiFile: ''
                });
                showToast('Berkas berhasil diunggah untuk divalidasi!', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function openValidationReviewModal(id) {
            const d = state.documents.find(item => item.id === id);
            if (!d) return;
            openCrudModal('Pemeriksaan & Hasil Validasi Instrumen', `
                <form onsubmit="saveValidationReview(event, '${id}')" class="space-y-4 text-xs sm:text-sm">
                    <div class="p-3 rounded-xl bg-primary-surface/60 text-xs">
                        <strong>Berkas:</strong> ${d.namaBerkas} (${d.mahasiswa})
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Status Hasil Validasi *</label>
                        <select id="f_valStatus" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            <option ${d.statusValidasi === 'Tervalidasi' ? 'selected' : ''}>Tervalidasi</option>
                            <option ${d.statusValidasi === 'Revisi Instrumen' ? 'selected' : ''}>Revisi Instrumen</option>
                            <option ${d.statusValidasi === 'Dalam Pemeriksaan' ? 'selected' : ''}>Dalam Pemeriksaan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Catatan Revisi / Masukan Validator *</label>
                        <textarea id="f_valCatatan" rows="3" required class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">${d.catatan}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama File Lembar Hasil Validasi (Opsional)</label>
                        <input type="text" id="f_valFile" value="${d.hasilValidasiFile || `Lembar_Validasi_${d.nim}.pdf`}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-white font-bold text-xs">Simpan Hasil Validasi</button>
                    </div>
                </form>
            `);
        }

        function saveValidationReview(e, id) {
            e.preventDefault();
            const d = state.documents.find(item => item.id === id);
            if (d) {
                d.statusValidasi = document.getElementById('f_valStatus').value;
                d.catatan = document.getElementById('f_valCatatan').value.trim();
                d.hasilValidasiFile = document.getElementById('f_valFile').value.trim();
                showToast('Hasil validasi dan catatan berhasil disimpan.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function openAssignValidatorModal(id) {
            const d = state.documents.find(item => item.id === id);
            if (!d) return;
            openCrudModal('Penugasan Dosen Validator', `
                <form onsubmit="saveValidatorAssignment(event, '${id}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Pilih Dosen Validator (Sesuai Keahlian)</label>
                        <select id="f_assignVal" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            <option ${d.validator === 'Nusuki Syariati Fatimah, M.Pd' ? 'selected' : ''}>Nusuki Syariati Fatimah, M.Pd</option>
                            <option ${d.validator === 'Dr. Hendra Wijaya, M.T.' ? 'selected' : ''}>Dr. Hendra Wijaya, M.T.</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tenggat Pemeriksaan</label>
                        <input type="date" id="f_assignTenggat" value="${d.tenggat}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-white font-bold text-xs">Tetapkan Validator</button>
                    </div>
                </form>
            `);
        }

        function saveValidatorAssignment(e, id) {
            e.preventDefault();
            const d = state.documents.find(item => item.id === id);
            if (d) {
                d.validator = document.getElementById('f_assignVal').value;
                d.tenggat = document.getElementById('f_assignTenggat').value;
                showToast('Penugasan dosen validator berhasil diperbarui.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        // 4. CRUD Catatan & Riwayat Revisi
        function openRevisionModal(id = null, prefillNim = '2511641') {
            const item = id ? state.revisions.find(r => r.id === id) : null;
            openCrudModal(item ? 'Ubah Catatan Revisi' : 'Tambah Catatan & Arahan Revisi', `
                <form onsubmit="saveRevision(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Mahasiswa Bimbingan</label>
                        <select id="f_revNim" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            ${state.academicProfiles.map(m => `<option value="${m.nim}" ${(item ? item.nim : prefillNim) === m.nim ? 'selected' : ''}>${m.nama} (${m.nim})</option>`).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Bagian yang Diperbaiki *</label>
                        <input type="text" id="f_revBagian" required placeholder="Contoh: Bab III - Instrumen Penelitian" value="${item ? item.bagian : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Arahan Perbaikan Dosen *</label>
                        <textarea id="f_revArahan" rows="3" required class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">${item ? item.arahan : ''}</textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-accent text-primary-dark font-bold text-xs">Simpan Catatan</button>
                    </div>
                </form>
            `);
        }

        function saveRevision(e, id) {
            e.preventDefault();
            const nim = document.getElementById('f_revNim').value;
            const mhsObj = state.academicProfiles.find(m => m.nim === nim);
            const bagian = document.getElementById('f_revBagian').value.trim();
            const arahan = document.getElementById('f_revArahan').value.trim();

            if (id) {
                const idx = state.revisions.findIndex(r => r.id === id);
                if (idx !== -1) Object.assign(state.revisions[idx], { nim, mahasiswa: mhsObj.nama, bagian, arahan });
                showToast('Catatan revisi berhasil diperbarui.', 'success');
            } else {
                state.revisions.unshift({
                    id: 'REV-' + (301 + state.revisions.length),
                    nim, mahasiswa: mhsObj ? mhsObj.nama : 'Mahasiswa',
                    dosen: 'Nusuki Syariati Fatimah, M.Pd',
                    bagian, arahan,
                    tanggal: '2026-12-13',
                    status: 'Perlu Revisi'
                });
                showToast('Catatan revisi baru berhasil dikirim ke mahasiswa.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function markRevisionDone(id) {
            const rev = state.revisions.find(r => r.id === id);
            if (rev) {
                rev.status = 'Selesai Diperbaiki';
                showToast('Status revisi diperbarui menjadi Selesai Diperbaiki.', 'success');
                renderActiveView();
            }
        }

        // 5. CRUD Akun & Identitas Akademik (Admin)
        function openAccountModal(id = null) {
            const item = id ? state.accounts.find(a => a.id === id) : null;
            openCrudModal(item ? 'Ubah Akun Pengguna' : 'Tambah Akun Pengguna', `
                <form onsubmit="saveAccount(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap *</label>
                        <input type="text" id="f_accName" required value="${item ? item.name : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Username / NIM *</label>
                            <input type="text" id="f_accUser" required value="${item ? item.username : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Peran Pengguna *</label>
                            <select id="f_accRole" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${item?.role === 'Mahasiswa' ? 'selected' : ''}>Mahasiswa</option>
                                <option ${item?.role === 'Dosen' ? 'selected' : ''}>Dosen</option>
                                <option ${item?.role === 'Admin' ? 'selected' : ''}>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Alamat Email *</label>
                        <input type="email" id="f_accEmail" required value="${item ? item.email : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-white font-bold text-xs">Simpan Akun</button>
                    </div>
                </form>
            `);
        }

        function saveAccount(e, id) {
            e.preventDefault();
            const name = document.getElementById('f_accName').value.trim();
            const username = document.getElementById('f_accUser').value.trim();
            const role = document.getElementById('f_accRole').value;
            const email = document.getElementById('f_accEmail').value.trim();

            if (id) {
                const idx = state.accounts.findIndex(a => a.id === id);
                if (idx !== -1) Object.assign(state.accounts[idx], { name, username, role, email });
                showToast('Data akun pengguna diperbarui.', 'success');
            } else {
                state.accounts.unshift({ id: 'USR-0' + (state.accounts.length + 1), name, username, role, email, status: 'Aktif' });
                showToast('Akun pengguna baru ditambahkan.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        function openAcademicModal(id = null) {
            const item = id ? state.academicProfiles.find(a => a.id === id) : null;
            openCrudModal(item ? 'Ubah Identitas Akademik' : 'Tambah Identitas Akademik', `
                <form onsubmit="saveAcademic(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">NIM *</label>
                            <input type="text" id="f_akdNim" required value="${item ? item.nim : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Nama Mahasiswa *</label>
                            <input type="text" id="f_akdNama" required value="${item ? item.nama : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Semester / Angkatan *</label>
                        <input type="text" id="f_akdSem" required value="${item ? item.semester : 'Semester 7 (Angkatan 2023)'}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Bidang Kajian *</label>
                        <input type="text" id="f_akdBidang" required value="${item ? item.bidang : ''}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-white font-bold text-xs">Simpan Data</button>
                    </div>
                </form>
            `);
        }

        function saveAcademic(e, id) {
            e.preventDefault();
            const nim = document.getElementById('f_akdNim').value.trim();
            const nama = document.getElementById('f_akdNama').value.trim();
            const semester = document.getElementById('f_akdSem').value.trim();
            const bidang = document.getElementById('f_akdBidang').value.trim();

            if (id) {
                const idx = state.academicProfiles.findIndex(a => a.id === id);
                if (idx !== -1) Object.assign(state.academicProfiles[idx], { nim, nama, semester, bidang });
                showToast('Identitas akademik diperbarui.', 'success');
            } else {
                state.academicProfiles.unshift({ id: 'AKD-0' + (state.academicProfiles.length + 1), nim, nama, prodi: 'Pendidikan Ilmu Komputer', semester, bidang, statusAktif: 'Aktif Bimbingan', lastActivityDays: 1 });
                showToast('Identitas akademik mahasiswa ditambahkan.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        // 6. CRUD Penugasan Pembimbing & SK (Admin)
        function openSupervisorModal(id = null) {
            const item = id ? state.supervisors.find(s => s.id === id) : null;
            openCrudModal(item ? 'Ubah Penugasan Pembimbing & SK' : 'Penugasan Pembimbing & Penerbitan SK', `
                <form onsubmit="saveSupervisor(event, '${id || ''}')" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Mahasiswa *</label>
                        <select id="f_supNim" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                            ${state.academicProfiles.map(m => `<option value="${m.nim}" ${item?.nim === m.nim ? 'selected' : ''}>${m.nama} (${m.nim})</option>`).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nomor Surat Keputusan (SK) *</label>
                        <input type="text" id="f_supSK" required value="${item ? item.nomorSK : 'SK/220/UN40.F4/TD.06/2026'}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Pembimbing 1 *</label>
                            <select id="f_supP1" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${item?.pembimbing1 === 'Nusuki Syariati Fatimah, M.Pd' ? 'selected' : ''}>Nusuki Syariati Fatimah, M.Pd</option>
                                <option ${item?.pembimbing1 === 'Dr. Hendra Wijaya, M.T.' ? 'selected' : ''}>Dr. Hendra Wijaya, M.T.</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Pembimbing 2 *</label>
                            <select id="f_supP2" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${item?.pembimbing2 === 'Dr. Hendra Wijaya, M.T.' ? 'selected' : ''}>Dr. Hendra Wijaya, M.T.</option>
                                <option ${item?.pembimbing2 === 'Nusuki Syariati Fatimah, M.Pd' ? 'selected' : ''}>Nusuki Syariati Fatimah, M.Pd</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-accent text-primary-dark font-bold text-xs">Simpan Penugasan</button>
                    </div>
                </form>
            `);
        }

        function saveSupervisor(e, id) {
            e.preventDefault();
            const nim = document.getElementById('f_supNim').value;
            const mhs = state.academicProfiles.find(m => m.nim === nim);
            const nomorSK = document.getElementById('f_supSK').value.trim();
            const pembimbing1 = document.getElementById('f_supP1').value;
            const pembimbing2 = document.getElementById('f_supP2').value;

            if (id) {
                const idx = state.supervisors.findIndex(s => s.id === id);
                if (idx !== -1) Object.assign(state.supervisors[idx], { nim, mahasiswa: mhs.nama, nomorSK, pembimbing1, pembimbing2 });
                showToast('Data penugasan pembimbing & SK diperbarui.', 'success');
            } else {
                state.supervisors.unshift({ id: 'SK-00' + (state.supervisors.length + 1), nim, mahasiswa: mhs.nama, nomorSK, pembimbing1, pembimbing2, tanggal: '2026-12-13' });
                showToast('SK Penugasan Pembimbing berhasil diterbitkan!', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        // 7. CRUD Tahapan Penyelesaian (Admin)
        function openMilestoneModal(id) {
            const m = state.milestones.find(item => item.id === id);
            if (!m) return;
            openCrudModal(`Perbarui Tahapan Skripsi — ${m.mahasiswa}`, `
                <form onsubmit="saveMilestone(event, '${id}')" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Sempro</label>
                            <select id="f_mlSempro" class="w-full px-2.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${m.sempro === 'Belum' ? 'selected' : ''}>Belum</option>
                                <option ${m.sempro === 'Terjadwal' ? 'selected' : ''}>Terjadwal</option>
                                <option ${m.sempro === 'Selesai' ? 'selected' : ''}>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Semhas</label>
                            <select id="f_mlSemhas" class="w-full px-2.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${m.semhas === 'Belum' ? 'selected' : ''}>Belum</option>
                                <option ${m.semhas === 'Terjadwal' ? 'selected' : ''}>Terjadwal</option>
                                <option ${m.semhas === 'Selesai' ? 'selected' : ''}>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Sidang Akhir</label>
                            <select id="f_mlSidang" class="w-full px-2.5 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                                <option ${m.sidangAkhir === 'Belum' ? 'selected' : ''}>Belum</option>
                                <option ${m.sidangAkhir === 'Terjadwal' ? 'selected' : ''}>Terjadwal</option>
                                <option ${m.sidangAkhir === 'Selesai' ? 'selected' : ''}>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Persentase Progres (%)</label>
                        <input type="number" min="0" max="100" id="f_mlPersen" value="${m.progresPersen}" class="w-full px-3 py-2 border border-neutral-border rounded-xl bg-neutral-bg">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-neutral-border">
                        <button type="button" onclick="closeCrudModal()" class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-white font-bold text-xs">Simpan Tahapan</button>
                    </div>
                </form>
            `);
        }

        function saveMilestone(e, id) {
            e.preventDefault();
            const m = state.milestones.find(item => item.id === id);
            if (m) {
                m.sempro = document.getElementById('f_mlSempro').value;
                m.semhas = document.getElementById('f_mlSemhas').value;
                m.sidangAkhir = document.getElementById('f_mlSidang').value;
                m.progresPersen = parseInt(document.getElementById('f_mlPersen').value, 10) || 0;
                showToast('Tahapan penyelesaian mahasiswa diperbarui.', 'success');
            }
            closeCrudModal();
            renderActiveView();
        }

        // =========================================================================
        // J. KONFIRMASI HAPUS UNIVERSAL, UNDUH BERKAS & UTILITAS UI
        // =========================================================================
        function confirmDelete(collectionKey, id, label) {
            document.getElementById('deleteConfirmText').textContent = `Apakah Anda yakin ingin menghapus ${label}? Data akan dihapus secara permanen dari sesi ini.`;
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('confirmDeleteBtn').onclick = () => {
                state[collectionKey] = state[collectionKey].filter(item => item.id !== id);
                closeDeleteModal();
                renderActiveView();
                showToast(`Data berhasil dihapus.`, 'info');
            };
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function downloadSimulatedFile(fileName, sourceDoc) {
            const content = `SIMFONI TA - LEMBAR DOKUMEN / HASIL VALIDASI\nNama Berkas: ${fileName}\nDokumen Terkait: ${sourceDoc}\nProgram Studi: Pendidikan Ilmu Komputer\nTanggal Unduh: 13 Desember 2026\nStatus: Sah & Terverifikasi Sistem`;
            const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = fileName.replace(/\.(pdf|zip|docx)$/i, '.txt');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast(`Mengunduh berkas: ${fileName}`, 'success');
        }

        function exportAdminCSV() {
            const headers = ['NIM', 'Mahasiswa', 'Semester', 'Bidang_Kajian', 'Progres_Persen'];
            const rows = state.academicProfiles.map(m => {
                const ml = state.milestones.find(x => x.nim === m.nim);
                return [m.nim, `"${m.nama}"`, `"${m.semester}"`, `"${m.bidang}"`, ml ? ml.progresPersen : 0];
            });
            const csv = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
            const a = document.createElement('a');
            a.href = encodeURI(csv);
            a.download = 'Rekapitulasi_Tugas_Akhir_Pilkom_2026.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            showToast('Rekapitulasi CSV berhasil diunduh.', 'success');
        }

        function badgeStatus(status) {
            const green = ['Disetujui', 'Dikonfirmasi', 'Tervalidasi', 'Selesai', 'Selesai Diperbaiki', 'Aktif'];
            const amber = ['Menunggu', 'Menunggu Konfirmasi', 'Dalam Pemeriksaan', 'Revisi Judul', 'Revisi Instrumen', 'Perlu Revisi', 'Terjadwal'];
            if (green.includes(status)) {
                return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>${status}</span>`;
            }
            if (amber.includes(status)) {
                return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-accent-light text-accent-text border border-accent/40"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>${status}</span>`;
            }
            return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">${status}</span>`;
        }

        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('sidebar');
            const texts = document.querySelectorAll('.sidebar-text');
            if (sidebar.classList.contains('w-20')) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-68');
                texts.forEach(t => t.classList.remove('hidden'));
            } else {
                sidebar.classList.remove('w-68');
                sidebar.classList.add('w-20');
                texts.forEach(t => t.classList.add('hidden'));
            }
        }

        function toggleMobileSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('mobileOverlay').classList.toggle('hidden');
        }

        function toggleNotifMenu() {
            document.getElementById('notifDropdown').classList.toggle('hidden');
        }

        function renderNotifications() {
            const body = document.getElementById('notifListBody');
            const hasUnread = state.notifications.some(n => n.unread);
            document.getElementById('notifIndicator').style.display = hasUnread ? 'block' : 'none';
            body.innerHTML = state.notifications.map(n => `
                <div class="p-3.5 text-xs ${n.unread ? 'bg-primary-surface/40' : ''}">
                    <div class="flex justify-between font-bold text-neutral-text">
                        <span>${n.title}</span>
                        <span class="text-[10px] font-normal text-neutral-muted">${n.time}</span>
                    </div>
                    <p class="text-neutral-muted mt-1 leading-relaxed">${n.desc}</p>
                </div>
            `).join('');
        }

        function markNotificationsRead() {
            state.notifications.forEach(n => n.unread = false);
            renderNotifications();
            showToast('Semua notifikasi ditandai sudah dibaca.', 'info');
        }

        function showToast(msg, type = 'success') {
            const container = document.getElementById('toastContainer');
            const el = document.createElement('div');
            el.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-float text-xs font-semibold animate-fade-in ${type === 'success' ? 'bg-primary text-white' : 'bg-slate-800 text-white'}`;
            el.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle-2' : 'info'}" class="w-4 h-4 text-accent shrink-0"></i><span>${msg}</span>`;
            container.appendChild(el);
            lucide.createIcons();
            setTimeout(() => {
                el.style.opacity = '0';
                el.style.transition = 'opacity 0.25s';
                setTimeout(() => el.remove(), 250);
            }, 3000);
        }

        function logoutSimfoni() {
            sessionStorage.removeItem('simfoniRole');
            window.location.href = '/login';
}
    </script>
</body>
</html>