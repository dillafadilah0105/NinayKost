<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <meta content="mobile_tab" name="shell-type">

    <title>NINAY KOST.ID</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "tertiary-fixed": "#eee0d2",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#fff1ed",
                        "tertiary": "#675d52",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#6f6165",
                        "tertiary-fixed-dim": "#d2c4b7",
                        "primary-fixed-dim": "#edb8c8",
                        "inverse-primary": "#edb8c8",
                        "on-background": "#271813",
                        "on-secondary-fixed": "#23191c",
                        "secondary-container": "#f1dee3",
                        "on-surface": "#271813",
                        "on-primary-fixed": "#30111d",
                        "surface-container-highest": "#f9dcd5",
                        "on-tertiary-fixed": "#211a12",
                        "tertiary-container": "#beb2a5",
                        "background": "#fff8f6",
                        "surface-variant": "#f9dcd5",
                        "outline-variant": "#d3c2c6",
                        "on-tertiary": "#ffffff",
                        "primary-container": "#d9a6b5",
                        "on-tertiary-fixed-variant": "#4e453b",
                        "on-surface-variant": "#504447",
                        "surface-container-high": "#ffe2da",
                        "surface-dim": "#f0d4cc",
                        "primary-fixed": "#ffd9e3",
                        "on-tertiary-container": "#4d443a",
                        "surface-tint": "#7c5360",
                        "secondary-fixed": "#f1dee3",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "inverse-on-surface": "#ffede8",
                        "outline": "#827477",
                        "secondary": "#685b5f",
                        "surface": "#fff8f6",
                        "inverse-surface": "#3e2c27",
                        "on-secondary-fixed-variant": "#504348",
                        "secondary-fixed-dim": "#d4c2c7",
                        "error": "#ba1a1a",
                        "on-primary-container": "#613a47",
                        "surface-bright": "#fff8f6"
                    },

                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },

                    spacing: {
                        "gutter": "1.25rem",
                        "margin": "2rem",
                        "space-sm": "0.5rem",
                        "space-xs": "0.25rem",
                        "space-md": "1rem",
                        "gutter-mobile": "0.75rem",
                        "space-xl": "2rem",
                        "space-lg": "1.5rem",
                        "margin-mobile": "1rem"
                    },

                    fontFamily: {
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"]
                    },

                    fontSize: {
                        "headline-lg": ["28px", { lineHeight: "36px", fontWeight: "600" }],
                        "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "headline-xl": ["36px", { lineHeight: "44px", fontWeight: "700" }],
                        "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }],
                        "headline-xl-mobile": ["28px", { lineHeight: "36px", fontWeight: "700" }],
                        "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                        "label-md": ["12px", { lineHeight: "16px", fontWeight: "500" }],
                        "headline-md": ["22px", { lineHeight: "28px", fontWeight: "600" }],
                        "body-sm": ["12px", { lineHeight: "16px", fontWeight: "400" }],
                        "label-lg": ["14px", { lineHeight: "20px", fontWeight: "600" }],
                        "headline-sm": ["18px", { lineHeight: "24px", fontWeight: "600" }],
                        "label-sm": ["11px", { lineHeight: "14px", fontWeight: "500" }]
                    }
                }
            }
        };
    </script>

    <style>
        @layer base {
            html,
            body {
                margin: 0;
                padding: 0;
                min-height: 100%;
            }

            .pb-safe {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }

            .pt-safe {
                padding-top: env(safe-area-inset-top, 0px);
            }

            main > :first-child {
                margin-top: 0 !important;
            }

            main > :last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Filter */
        .history-filter {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 4px;
            border-radius: 9999px;
            background: #ffe9e3;
            border: 1px solid #f5dfda;
            gap: 3px;
        }

        .history-filter button {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1px;
            padding: 7px 2px;
            border-radius: 9999px;
            color: #504447;
            font-size: 11px;
            font-weight: 500;
            line-height: 15px;
            white-space: nowrap;
            transition: background .2s ease;
        }

        .history-filter button.active-tab {
            color: #271813;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(112, 91, 85, 0.08);
        }

        .history-filter button .filter-count {
            font-size: 10px;
            line-height: 13px;
        }

        /* Modal */
        .history-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(39, 24, 19, 0.72);
            backdrop-filter: blur(3px);
        }

        .history-modal-overlay.show {
            display: flex;
        }

        .history-modal {
            width: 100%;
            max-width: 380px;
            max-height: 85dvh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff8f6;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(39, 24, 19, 0.18);
            animation: modalAppear .2s ease-out;
        }

        .history-modal-header {
            flex-shrink: 0;
            min-height: 60px;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffe9e3;
        }

        .history-modal-header-title {
            font-size: 14px;
            line-height: 20px;
            font-weight: 600;
            color: #271813;
        }

        .history-modal-close {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #504447;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .history-modal-body {
            padding: 20px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .history-modal-footer {
            flex-shrink: 0;
            padding: 12px 20px;
            background: #fff1ed;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 380px) {
            .history-modal-overlay {
                padding: 16px;
            }

            .history-modal-header {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>
</head>


<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    <!-- HEADER -->
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img
                    src="{{ asset('images/Icon.png') }}"
                    alt="Logo NINAY KOST.ID"
                    class="h-12 w-auto object-contain flex-shrink-0"
                >
            </div>
            <div class="flex items-center gap-space-xs">
                <button
                    type="button"
                    aria-label="Bantuan & Pengumuman"
                    class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if ($profilePhoto)
                        <img
                            src="{{ $profilePhoto }}"
                            alt="Foto profil {{ $user->name }}"
                            class="w-8 h-8 rounded-full object-cover"
                        >
                    @else
                        <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                            <span class="material-symbols-outlined text-[20px]">
                                person
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 w-full bg-background pt-16 pb-24 px-margin-mobile flex flex-col">
        <div class="flex flex-col w-full pb-6 space-y-space-md">
            <!-- PAGE HEADER  -->
            <div class="flex flex-col space-y-1">
                <div class="flex items-center justify-between">
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface tracking-tight">
                        Riwayat Laporan Saya
                    </h1>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Pantau perkembangan perbaikan fasilitas kamar & fasilitas umum Anda.
                </p>
            </div>

            <!-- SUMMARY CARD -->
            <div class="w-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-space-sm min-w-0">
                    <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">
                            home_repair_service
                        </span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-lg text-label-lg text-on-surface truncate">
                            Kamar {{ $activeRoom?->room_number ?? '-' }}
                            @if ($activeRoom?->floor)
                                • Lantai {{ $activeRoom->floor }}
                            @endif
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">
                            {{ $processingReports }} perbaikan sedang berjalan
                        </span>
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap">
                        {{ $totalReports }} Total Tiket
                    </span>
                </div>
            </div>

            <!-- FILTER STATUS -->
            <div class="w-full overflow-x-auto no-scrollbar py-0.5">
                <div class="history-filter" id="filterTabs" role="tablist">
                    <button
                        class="filter-btn active-tab"
                        data-filter="all"
                        onclick="filterReports('all', this)"
                        type="button"
                    >
                        <span>Semua</span>
                        <span class="filter-count">({{ $totalReports }})</span>
                    </button>
                    <button
                        class="filter-btn"
                        data-filter="menunggu"
                        onclick="filterReports('menunggu', this)"
                        type="button"
                    >
                        <span>Menunggu</span>
                        <span class="filter-count">({{ $pendingReports }})</span>
                    </button>
                    <button
                        class="filter-btn"
                        data-filter="diproses"
                        onclick="filterReports('diproses', this)"
                        type="button"
                    >
                        <span>Diproses</span>
                        <span class="filter-count">({{ $processingReports }})</span>
                    </button>
                    <button
                        class="filter-btn"
                        data-filter="selesai"
                        onclick="filterReports('selesai', this)"
                        type="button"
                    >
                        <span>Selesai</span>
                        <span class="filter-count">({{ $completedReports }})</span>
                    </button>
                </div>
            </div>

            <!-- REPORT CARDS -->
            <div class="flex flex-col space-y-space-md" id="reportCardsList">
                @forelse ($reports as $report)
                    @php
                        $status = $report['status_key'];
                        $categoryIcon = match ($report['category_value']) {
                            'air', 'sanitasi' => 'water_damage',
                            'listrik' => 'lightbulb',
                            'wifi' => 'wifi',
                            'elektronik' => 'devices',
                            default => 'build',
                        };
                        $iconStyle = match ($status) {
                            'menunggu' => 'bg-surface-container-high text-primary',
                            'diproses' => 'bg-primary-fixed text-on-primary-fixed',
                            'selesai' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                            default => 'bg-surface-container-high text-primary',
                        };
                        $badgeStyle = match ($status) {
                            'menunggu' => 'bg-surface-container-high text-on-surface-variant',
                            'diproses' => 'bg-primary-fixed text-on-primary-fixed',
                            'selesai' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                            default => 'bg-surface-container-high text-on-surface-variant',
                        };
                        $infoBoxStyle = match ($status) {
                            'diproses' => 'bg-secondary-container text-on-secondary-container',
                            default => 'bg-surface-container-low text-on-surface-variant',
                        };
                        $infoIcon = match ($status) {
                            'menunggu' => 'schedule',
                            'diproses' => 'engineering',
                            'selesai' => 'task_alt',
                            default => 'schedule',
                        };
                        $infoIconStyle = match ($status) {
                            'diproses' => 'text-primary',
                            default => 'text-tertiary',
                        };
                        $buttonStyle = match ($status) {
                            'diproses' => 'bg-primary text-on-primary hover:opacity-95',
                            'selesai' => 'bg-secondary-container text-on-secondary-container hover:bg-surface-container-high',
                            default => 'bg-secondary-container text-on-secondary-container hover:bg-primary-fixed',
                        };
                        $detailPayload = [
                            'title' => $report['title'],
                            'category' => $report['category'],
                            'date' => $report['date'],
                            'status' => $report['status'],
                            'description' => $report['description'] ?: 'Tidak ada deskripsi tambahan.',
                            'progress' => $report['progress'],
                            'notes' => $report['notes'] ?: 'Belum ada catatan penanganan.',
                        ];
                    @endphp
                    <div class="report-card w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm transition-all duration-200 flex flex-col space-y-3" data-status="{{ $status }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full {{ $iconStyle }} flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[16px]">
                                        {{ $categoryIcon }}
                                    </span>
                                </span>
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-label-sm text-label-sm text-on-surface-variant">
                                            {{ $report['category'] }}
                                        </span>
                                        <span class="text-outline-variant">•</span>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant">
                                            {{ $report['date'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- BADGE -->
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $badgeStyle }} font-label-sm text-label-sm shrink-0">
                                @if ($status === 'selesai')
                                    <span class="material-symbols-outlined text-[14px]">
                                        check_circle
                                    </span>
                                @elseif ($status === 'diproses')
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                @else
                                    <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                @endif
                                {{ $report['status'] }}
                            </span>
                        </div>

                        <!-- BODY -->
                        <div class="flex gap-3">
                            <div class="flex-1 min-w-0">
                                <h2 class="font-headline-sm text-headline-sm text-on-surface line-clamp-1">
                                    {{ $report['title'] }}
                                </h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-2">
                                    {{ $report['description'] ?: 'Tidak ada deskripsi tambahan.' }}
                                </p>
                            </div>

                            <!-- PHOTO -->
                            <div class="relative w-16 h-16 shrink-0">
                                @if ($report['photo_url'])
                                    <img
                                        class="absolute inset-0 w-16 h-16 rounded-lg object-cover"
                                        src="{{ $report['photo_url'] }}"
                                        alt="Foto laporan {{ $report['title'] }}"
                                        loading="lazy"
                                        onerror="
                                            this.style.display='none';
                                            this.nextElementSibling.classList.remove('hidden');
                                        "
                                    >
                                @endif
                                <div class="{{ $report['photo_url'] ? 'hidden' : '' }} absolute inset-0 w-16 h-16 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[24px]">
                                        {{ $categoryIcon }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- DETAIL FOOTER -->
                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-2 {{ $infoBoxStyle }} px-3 py-2 rounded-lg min-w-0">
                                <span class="material-symbols-outlined text-[18px] {{ $infoIconStyle }} shrink-0">
                                    {{ $infoIcon }}
                                </span>
                                <span class="font-body-sm text-body-sm truncate">
                                    {{ $report['progress'] }}
                                </span>
                            </div>
                            <button class="w-full sm:w-auto inline-flex items-center justify-center gap-1 px-4 py-2 rounded-full {{ $buttonStyle }} transition-colors font-label-md text-label-md" onclick="openDetailModal(@js($detailPayload))" type="button">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined text-[16px]">
                                    chevron_right
                                </span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl text-center space-y-3">
                        <div class="w-14 h-14 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[28px]">
                                mark_chat_read
                            </span>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">
                                Belum Ada Laporan
                            </h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                                Laporan fasilitas yang Anda kirim akan muncul di halaman ini.
                            </p>
                        </div>
                        <a
                            href="{{ route('tenant.reports.create') }}"
                            class="mt-2 px-4 py-2 rounded-full bg-surface-container text-on-surface font-label-md text-label-md"
                        >
                            Buat Laporan
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- EMPTY FILTER -->
            <div class="hidden flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl text-center space-y-3" id="emptyState">
                <div class="w-14 h-14 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[28px]">
                        mark_chat_read
                    </span>
                </div>
                <div class="flex flex-col space-y-1">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">
                        Tidak ada laporan di sini
                    </h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                        Semua fasilitas pada kategori status ini dalam keadaan baik dan nyaman.
                    </p>
                </div>
                <button class="mt-2 px-4 py-2 rounded-full bg-surface-container text-on-surface font-label-md text-label-md" onclick="filterReports('all', document.querySelector('[data-filter=all]'))" type="button">
                    Lihat Semua Riwayat
                </button>
            </div>
        </div>
    </main>

    <!-- MODAL DETAIL -->
    <div class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-on-background/40 backdrop-blur-sm transition-opacity duration-300" id="detailModal">
    <div class="w-full sm:max-w-md bg-surface rounded-t-2xl sm:rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[85vh]">

        <!-- Modal Header -->
        <div class="px-5 py-4 bg-[#ffe5df] flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                <span class="font-label-lg text-label-lg text-on-surface">
                    Detail Progres Fasilitas
                </span>
            </div>
            <button class="w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors" onclick="closeDetailModal()" type="button">
                <span class="material-symbols-outlined text-[20px]">
                    close
                </span>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-5 overflow-y-auto space-y-4">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant" id="modalCategoryDate">
                    Kategori • Tanggal
                </span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mt-0.5" id="modalTitle">
                    Judul Laporan
                </h3>
            </div>
            <div class="p-3 bg-surface-container-low rounded-xl flex items-center justify-between">
                <span class="font-body-sm text-body-sm text-on-surface-variant">
                    Status Terkini:
                </span>
                <span class="px-3 py-0.5 rounded-full font-label-sm text-label-sm bg-primary-fixed text-on-primary-fixed" id="modalBadge">
                    Diproses
                </span>
            </div>
            <div class="space-y-1.5">
                <span class="font-label-md text-label-md text-on-surface">
                    Pembaruan dari Pengelola & Teknisi
                </span>
                <div class="p-3.5 bg-surface-container-lowest rounded-xl shadow-sm text-on-surface-variant font-body-sm text-body-sm" id="modalDescription">
                    Keterangan progres perbaikan...
                </div>
            </div>
            <div class="space-y-1.5">
                <span class="font-label-md text-label-md text-on-surface">
                    Catatan Penanganan
                </span>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed bg-surface-container-lowest p-3.5 rounded-xl shadow-sm" id="modalNotes">
                    Catatan penanganan tambahan...
                </p>
            </div>
            <div class="pt-2 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-primary">
                        support_agent
                    </span>
                    Ada kendala darurat?
                </span>
                <a class="text-primary font-label-md text-label-md hover:underline" href="{{ route('tenant.profile') }}">
                    Hubungi Pengurus Kos
                </a>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-4 bg-surface-container-low flex justify-end">
            <button class="w-full py-2.5 rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-sm" onclick="closeDetailModal()" type="button">
                Tutup
            </button>
        </div>
    </div>
</div>

    <!-- Tenant Bottom Navigation -->
    <nav class="fixed bottom-0 w-full z-50 pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(112,91,85,0.06)]">
        <div class="h-16 px-space-xs flex items-center justify-around">

            <!-- Beranda -->
            <a aria-current="page" href="{{ route('tenant.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 transition-colors text-primary font-semibold">
                <span class="material-symbols-outlined text-[22px]">
                    space_dashboard
                </span>
                <span class="font-label-sm text-label-sm">
                    Beranda
                </span>
            </a>

            <!-- Lapor -->
            <a href="{{ route('tenant.reports.create') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[22px]">
                    add_circle
                </span>
                <span class="font-label-sm text-label-sm">
                    Lapor
                </span>
            </a>

            <!-- Riwayat -->
            <a href="{{ route('tenant.history') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[22px]">
                    history
                </span>
                <span class="font-label-sm text-label-sm">
                    Riwayat
                </span>
            </a>

            <!-- Profil -->
            <a href="{{ route('tenant.profile') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[22px]">
                    person
                </span>
                <span class="font-label-sm text-label-sm">
                    Profil
                </span>
            </a>

            <!-- Keluar -->
            <form action="{{ route('logout') }}" method="POST" class="flex">
                @csrf
                <button type="submit" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[22px]">
                        logout
                    </span>
                    <span class="font-label-sm text-label-sm">
                        Keluar
                    </span>
                </button>
            </form>
        </div>
    </nav>

    <!-- JAVASCRIPT -->
    <script>
        // Filter laporan.
        function filterReports(status, targetBtn) {
            const tabs = document.querySelectorAll('.filter-btn');
            tabs.forEach(tab => {
                tab.classList.remove('active-tab');
            });
            if (targetBtn) {
                targetBtn.classList.add('active-tab');
            }

            const cards = document.querySelectorAll('.report-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                if (status === 'all' || cardStatus === status) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const emptyState = document.getElementById('emptyState');
            if (visibleCount === 0 && cards.length > 0) {
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
            } else {
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
            }
        }

        // Buka modal detail.
        function openDetailModal(data) {
            document.getElementById('modalTitle').textContent =
                data.title;
            document.getElementById('modalCategoryDate').textContent =
                data.category + ' • ' + data.date;
            document.getElementById('modalDescription').textContent =
                data.progress + '\n\n' + data.description;
            document.getElementById('modalNotes').textContent =
                data.notes;

            const badge = document.getElementById('modalBadge');
            badge.textContent = data.status;
            if (data.status === 'Menunggu') {
                badge.className =
                    'px-3 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-container-high text-on-surface-variant';
            } else if (data.status === 'Diproses') {
                badge.className =
                    'px-3 py-0.5 rounded-full font-label-sm text-label-sm bg-primary-fixed text-on-primary-fixed';
            } else {
                badge.className =
                    'px-3 py-0.5 rounded-full font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed';
            }

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }


        // Klik di luar modal untuk menutup.
        function handleOverlayClick(event) {
            if (event.target.id === 'detailModal') {
                closeDetailModal();
            }
        }

        // Tombol Escape.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDetailModal();
            }
        });
    </script>
</body>
</html> 