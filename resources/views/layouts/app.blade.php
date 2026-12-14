<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMFONI TA')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Konfigurasi Tailwind -->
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

    <!-- CSS Tambahan -->
    <style>
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }

        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        .sidebar-transition {
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1),
                        transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.25s ease-out forwards;
        }
    </style>
</head>

<body data-role="{{ $role ?? '' }}"
      class="bg-neutral-bg text-neutral-text antialiased selection:bg-accent selection:text-primary-dark overflow-x-hidden">

    <!-- SHELL APLIKASI UTAMA -->
    <div id="appShell" class="flex min-h-screen">

        <!-- Overlay Mobile -->
        <div id="mobileOverlay"
             onclick="toggleMobileSidebar()"
             class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity">
        </div>

        <!-- SIDEBAR -->
        <aside id="sidebar"
               class="sidebar-transition fixed lg:sticky top-0 left-0 z-50 h-screen w-68 bg-primary text-white flex flex-col justify-between shadow-float -translate-x-full lg:translate-x-0 select-none">

            <div class="overflow-y-auto flex-1">

                <!-- Logo -->
                <div class="h-18 px-5 flex items-center justify-between border-b border-white/10">

                    <a href="#"
                       onclick="resetToDefaultMenu(); return false;"
                       class="flex items-center gap-3 overflow-hidden">

                        <div class="w-10 h-10 rounded-xl bg-accent flex items-center justify-center shrink-0 shadow-sm text-primary-dark">
                            <i data-lucide="graduation-cap" class="w-6 h-6 stroke-[2.3]"></i>
                        </div>

                        <div class="sidebar-text">
                            <span class="font-display font-extrabold text-lg tracking-tight block leading-none text-white">
                                SIMFONI TA
                            </span>
                            <span class="text-[10px] text-sky-200/85 font-medium tracking-wider uppercase mt-1 block">
                                Sistem Tugas Akhir
                            </span>
                        </div>
                    </a>

                    <button id="collapseBtn"
                            onclick="toggleDesktopSidebar()"
                            title="Perkecil / Perluas Sidebar"
                            class="hidden lg:flex w-8 h-8 rounded-lg items-center justify-center text-sky-200 hover:text-white hover:bg-white/10 transition-colors">
                        <i data-lucide="panel-left-close" class="w-4 h-4"></i>
                    </button>

                    <button onclick="toggleMobileSidebar()"
                            class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-sky-200 hover:text-white hover:bg-white/10">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Menu -->
                <div class="px-3 py-5">
                    <p id="sidebarRoleLabel"
                       class="sidebar-text px-3 text-[11px] font-semibold uppercase tracking-wider text-accent mb-3">
                        Menu Mahasiswa
                    </p>

                    <nav class="space-y-1.5" id="sidebarNavContainer">
                    </nav>
                </div>
            </div>

            <!-- Profil Pengguna -->
            <div class="p-3 border-t border-white/10 space-y-2.5 bg-primary-dark/30">

                <div class="flex items-center gap-3 p-2 rounded-xl bg-white/5">
                    <div id="sidebarUserAvatar"
                         class="w-9 h-9 rounded-xl bg-accent text-primary-dark font-display font-extrabold text-xs flex items-center justify-center shrink-0">
                        NN
                    </div>

                    <div class="sidebar-text min-w-0 flex-1">
                        <p id="sidebarUserName" class="text-xs font-bold text-white truncate">
                            Nazhira Nurfatriyah
                        </p>
                        <p id="sidebarUserSub" class="text-[11px] text-sky-200/80 truncate">
                            NIM 2511641 • Mahasiswa
                        </p>
                    </div>
                </div>

                <button onclick="logoutSimfoni()"
                        class="w-full py-2 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-colors flex items-center justify-center gap-2">

                    <i data-lucide="log-out" class="w-3.5 h-3.5 text-accent"></i>
                    <span class="sidebar-text">Logout</span>
                </button>
            </div>
        </aside>

        <!-- AREA KONTEN -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR -->
            <header class="sticky top-0 z-30 min-h-[72px] bg-white/95 backdrop-blur-md border-b border-neutral-border px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">

                <!-- Judul Halaman -->
                <div class="flex items-center gap-3">

                    <button onclick="toggleMobileSidebar()"
                            class="lg:hidden p-2.5 rounded-xl border border-neutral-border text-neutral-text hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <div>
                        <div class="flex items-center gap-1.5 text-[11px] text-neutral-muted">
                            <span>SIMFONI TA</span>
                            <i data-lucide="chevron-right" class="w-3 h-3"></i>
                            <span id="topbarRoleBadge" class="font-semibold text-primary">
                                Mahasiswa
                            </span>
                        </div>

                        <h1 id="topbarPageTitle"
                            class="font-display font-bold text-base sm:text-lg text-neutral-text tracking-tight">
                            Dashboard Progres Skripsi
                        </h1>
                    </div>
                </div>

                <!-- Tombol dan Notifikasi -->
                <div class="flex items-center gap-2.5 sm:gap-3">

                    <!-- Switch Role -->
                    <div class="flex items-center gap-2 bg-primary-surface/80 border border-primary/20 px-3 py-1.5 rounded-xl">

                        <i data-lucide="user-check" class="w-4 h-4 text-primary shrink-0"></i>

                        <span class="text-[11px] font-semibold text-primary hidden md:inline">
                            Peran Aktif:
                        </span>

                        <select id="quickRoleSwitcher"
                                onchange="enterRole(this.value)"
                                aria-label="Pilih Peran Pengguna"
                                class="bg-transparent text-xs font-bold text-primary-dark focus:outline-none cursor-pointer pr-1">

                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin / Koordinator</option>
                            <option value="guest">Guest (Pengunjung)</option>
                        </select>
                    </div>

                    <!-- Notifikasi -->
                    <div class="relative" id="notifWrapper">

                        <button onclick="toggleNotifMenu()"
                                class="relative p-2.5 rounded-xl border border-neutral-border bg-white hover:bg-neutral-subtle transition-colors"
                                title="Notifikasi Sistem">

                            <i data-lucide="bell" class="w-4 h-4 text-slate-700"></i>

                            <span id="notifIndicator"
                                  class="absolute top-2 right-2 w-2 h-2 rounded-full bg-accent ring-2 ring-white">
                            </span>
                        </button>

                        <div id="notifDropdown"
                             class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-float border border-neutral-border overflow-hidden z-50 animate-fade-in">

                            <div class="px-4 py-3 bg-primary text-white flex items-center justify-between">

                                <span class="font-display font-bold text-xs">
                                    Notifikasi Jadwal, Revisi &amp; Validasi
                                </span>

                                <button onclick="markNotificationsRead()"
                                        class="text-[11px] text-accent hover:underline">
                                    Tandai dibaca
                                </button>
                            </div>

                            <div id="notifListBody"
                                 class="divide-y divide-neutral-border max-h-72 overflow-y-auto">
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <button id="topbarPrimaryCta"
                            onclick="triggerPrimaryAction()"
                            class="flex items-center gap-1.5 bg-accent hover:bg-accent-hover text-primary-dark font-display font-bold text-xs sm:text-sm px-3.5 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">

                        <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>

                        <span id="topbarPrimaryCtaLabel" class="hidden sm:inline">
                            Ajukan Topik
                        </span>
                    </button>
                </div>
            </header>

            <!-- KONTEN DINAMIS -->
            <main id="mainContentArea"
                  class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto space-y-6">
            </main>

            <!-- FOOTER -->
            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-neutral-border bg-white text-xs text-neutral-muted flex flex-col sm:flex-row items-center justify-between gap-2">

                <span>
                    &copy; 2026 SIMFONI TA — Sistem Informasi Penelitian &amp; Konsultasi Tugas Akhir Mahasiswa (Prodi Pendidikan Ilmu Komputer)
                </span>

                <span class="font-medium text-primary">
                    Nazhira Nurfatriyah (2511641)
                </span>
            </footer>
        </div>
    </div>

    <!-- MODAL FORM -->
    <div id="crudModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">

        <div class="bg-white rounded-2xl max-w-xl w-full shadow-float border border-neutral-border overflow-hidden animate-fade-in max-h-[90vh] flex flex-col">

            <div class="px-6 py-4 bg-primary text-white flex items-center justify-between shrink-0">

                <div class="flex items-center gap-2.5">

                    <div class="w-8 h-8 rounded-lg bg-accent text-primary-dark flex items-center justify-center">
                        <i data-lucide="file-edit" class="w-4 h-4 stroke-[2.4]"></i>
                    </div>

                    <h3 id="crudModalTitle" class="font-display font-bold text-base">
                        Formulir Data
                    </h3>
                </div>

                <button onclick="closeCrudModal()"
                        class="text-sky-200 hover:text-white p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="crudModalBody" class="p-6 overflow-y-auto space-y-4">
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteConfirmModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">

        <div class="bg-white rounded-2xl max-w-md w-full shadow-float border border-neutral-border p-6 animate-fade-in">

            <div class="flex items-start gap-3.5">

                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>

                <div>
                    <h3 class="font-display font-bold text-base text-neutral-text">
                        Konfirmasi Penghapusan Data
                    </h3>

                    <p id="deleteConfirmText"
                       class="text-xs text-neutral-muted mt-1.5 leading-relaxed">
                        Apakah Anda yakin ingin menghapus data ini dari sistem?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">

                <button onclick="closeDeleteModal()"
                        class="px-4 py-2 rounded-xl border border-neutral-border text-xs font-semibold text-neutral-muted hover:bg-neutral-subtle">
                    Batal
                </button>

                <button id="confirmDeleteBtn"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs">
                    Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="toastContainer"
         class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none">
    </div>

    <!-- JavaScript SIMFONI TA -->
    <script src="{{ asset('js/simfoni.js') }}"></script>

</body>
</html>
