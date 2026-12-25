<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Beranda Penghuni - NINAY KOST.ID</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'tertiary-fixed': '#eee0d2',
                        'on-error-container': '#93000a',
                        'surface-container-low': '#fff1ed',
                        'tertiary': '#675d52',
                        'on-secondary': '#ffffff',
                        'on-secondary-container': '#6f6165',
                        'tertiary-fixed-dim': '#d2c4b7',
                        'primary-fixed-dim': '#edb8c8',
                        'inverse-primary': '#edb8c8',
                        'on-background': '#271813',
                        'on-secondary-fixed': '#23191c',
                        'secondary-container': '#f1dee3',
                        'on-surface': '#271813',
                        'on-primary-fixed': '#30111d',
                        'surface-container-highest': '#f9dcd5',
                        'on-tertiary-fixed': '#211a12',
                        'tertiary-container': '#beb2a5',
                        'background': '#fff8f6',
                        'surface-variant': '#f9dcd5',
                        'outline-variant': '#d3c2c6',
                        'on-tertiary': '#ffffff',
                        'primary-container': '#d9a6b5',
                        'on-tertiary-fixed-variant': '#4e453b',
                        'on-surface-variant': '#504447',
                        'surface-container-high': '#ffe2da',
                        'surface-dim': '#f0d4cc',
                        'primary-fixed': '#ffd9e3',
                        'on-tertiary-container': '#4d443a',
                        'surface-tint': '#7c5360',
                        'secondary-fixed': '#f1dee3',
                        'surface-container-lowest': '#ffffff',
                        'on-error': '#ffffff',
                        'error-container': '#ffdad6',
                        'on-primary-fixed-variant': '#623b48',
                        'surface-container': '#ffe9e3',
                        'on-primary': '#ffffff',
                        'inverse-on-surface': '#ffede8',
                        'outline': '#827477',
                        'secondary': '#685b5f',
                        'surface': '#fff8f6',
                        'inverse-surface': '#3e2c27',
                        'on-secondary-fixed-variant': '#504348',
                        'secondary-fixed-dim': '#d4c2c7',
                        'error': '#ba1a1a',
                        'on-primary-container': '#613a47',
                        'surface-bright': '#fff8f6'
                    },
                    borderRadius: {
                        'DEFAULT': '0.25rem',
                        'lg': '0.5rem',
                        'xl': '0.75rem',
                        'full': '9999px'
                    },
                    spacing: {
                        'gutter': '1.25rem',
                        'margin': '2rem',
                        'space-sm': '0.5rem',
                        'space-xs': '0.25rem',
                        'space-md': '1rem',
                        'gutter-mobile': '0.75rem',
                        'space-xl': '2rem',
                        'space-lg': '1.5rem',
                        'margin-mobile': '1rem'
                    },

                    fontFamily: {
                        'headline-lg': ['Plus Jakarta Sans'],
                        'body-lg': ['Plus Jakarta Sans'],
                        'headline-xl': ['Plus Jakarta Sans'],
                        'headline-lg-mobile': ['Plus Jakarta Sans'],
                        'headline-xl-mobile': ['Plus Jakarta Sans'],
                        'body-md': ['Plus Jakarta Sans'],
                        'label-md': ['Plus Jakarta Sans'],
                        'headline-md': ['Plus Jakarta Sans'],
                        'body-sm': ['Plus Jakarta Sans'],
                        'label-lg': ['Plus Jakarta Sans'],
                        'headline-sm': ['Plus Jakarta Sans'],
                        'label-sm': ['Plus Jakarta Sans']
                    },

                    fontSize: {
                        'headline-lg': ['28px', {
                            lineHeight: '36px',
                            fontWeight: '600'
                        }],

                        'body-lg': ['16px', {
                            lineHeight: '24px',
                            fontWeight: '400'
                        }],

                        'headline-xl': ['36px', {
                            lineHeight: '44px',
                            fontWeight: '700'
                        }],

                        'headline-lg-mobile': ['24px', {
                            lineHeight: '32px',
                            fontWeight: '600'
                        }],

                        'headline-xl-mobile': ['28px', {
                            lineHeight: '36px',
                            fontWeight: '700'
                        }],

                        'body-md': ['14px', {
                            lineHeight: '20px',
                            fontWeight: '400'
                        }],

                        'label-md': ['12px', {
                            lineHeight: '16px',
                            fontWeight: '500'
                        }],

                        'headline-md': ['22px', {
                            lineHeight: '28px',
                            fontWeight: '600'
                        }],

                        'body-sm': ['12px', {
                            lineHeight: '16px',
                            fontWeight: '400'
                        }],

                        'label-lg': ['14px', {
                            lineHeight: '20px',
                            fontWeight: '600'
                        }],

                        'headline-sm': ['18px', {
                            lineHeight: '24px',
                            fontWeight: '600'
                        }],

                        'label-sm': ['11px', {
                            lineHeight: '14px',
                            fontWeight: '500'
                        }]
                    }
                }
            }
        };
    </script>


    <style>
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

        ::-webkit-scrollbar {
            display: none;
        }

        #reportDetailModal {
            overscroll-behavior: contain;
        }

        #reportDetailModal > div {
            max-height: calc(100vh - 2rem);
            max-height: calc(100dvh - 2rem);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>


<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img 
                    alt="Logo NINAY KOST.ID"
                    class="h-12 w-auto object-contain flex-shrink-0"
                    src="{{ asset('images/Icon.png') }}"
                >
            </div>
            <div class="flex items-center gap-space-xs">
                <button aria-label="Bantuan dan Pengumuman" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors" type="button">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>

                <!-- Foto Profil Header -->
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if ($profilePhoto)
                        <img
                            src="{{ $profilePhoto }}"
                            alt="Foto profil {{ $user->name }}"
                            class="w-8 h-8 rounded-full object-cover"
                        >
                    @else
                        <span class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-semibold">
                            {{ $userInitial }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </header>



    <!-- Main Content -->
    <main class="flex-1 w-full bg-background pt-16 pb-24 px-margin-mobile flex flex-col">
        <div class="flex flex-col w-full pb-6 space-y-5">
            <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex items-center justify-between gap-3">
                <div class="flex flex-col min-w-0">
                    <div class="inline-flex items-center gap-1.5 mb-1">
                        <span class="font-headline-sm text-headline-sm text-on-surface truncate">
                            Halo, {{ $firstName }}!
                        </span>
                        <span class="text-base select-none">
                            👋
                        </span>
                    </div>

                    <p class="font-label-md text-label-md text-primary font-semibold truncate">
                        {{ $user->name ?: $user->username }}
                        <span class="text-on-surface-variant font-normal">
                            • Kamar {{ $roomNumber ?: 'Belum ditentukan' }}
                        </span>
                    </p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 line-clamp-1">
                        Laporkan kerusakan fasilitas kos dengan mudah.
                    </p>
                </div>

                <!-- Foto Profil -->
                <div class="relative flex-shrink-0">
                    @if ($profilePhoto)
                        <img
                            alt="Foto profil {{ $user->name }}"
                            class="w-14 h-14 rounded-full object-cover shadow-sm bg-surface-container"
                            src="{{ $profilePhoto }}"
                        >
                    @else
                        <div class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed text-xl font-semibold shadow-sm">
                            {{ $userInitial }}
                        </div>
                    @endif
                    <span class="absolute bottom-0 right-0 w-3.5 h-3.5 {{ $user->is_active ? 'bg-emerald-500' : 'bg-outline' }} rounded-full shadow-sm border-2 border-white"></span>
                </div>
            </div>

            <!-- Tombol Aksi Cepat Buat Laporan -->
            <div id="buat-laporan">
                <a class="w-full h-12 bg-primary-container text-on-primary-container font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-2 shadow-sm hover:opacity-95 active:scale-[0.99] transition-all bg-primary-container text-on-primary-container hover:bg-primary hover:text-on-primary hover:shadow-md active:scale-[0.98] transition-all duration-200 ease-in-out"
                    href="{{ route('tenant.reports.create') }}">
                    <span class="material-symbols-outlined text-[20px]">
                        add_circle
                    </span>
                    <span>
                        Buat Laporan Baru
                    </span>
                </a>
            </div>



            <!-- Ringkasan Statistik Laporan -->
            <div class="grid grid-cols-3 gap-2.5">
                <div class="bg-tertiary-fixed rounded-xl p-3 flex flex-col items-center text-center justify-between shadow-sm min-h-[92px]">
                    <div class="w-7 h-7 rounded-full bg-surface-container-lowest/80 flex items-center justify-center text-on-tertiary-container mb-1">
                        <span class="material-symbols-outlined text-[16px]">
                            folder_open
                        </span>
                    </div>
                    <div>
                        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-on-tertiary-container block leading-tight">
                            {{ number_format($totalReports, 0, ',', '.') }}
                        </span>
                        <span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant leading-tight block mt-0.5">
                            Total
                        </span>
                    </div>
                </div>

                <!-- Laporan Menunggu -->
                <div class="bg-secondary-container rounded-xl p-3 flex flex-col items-center text-center justify-between shadow-sm min-h-[92px]">
                    <div class="w-7 h-7 rounded-full bg-surface-container-lowest/80 flex items-center justify-center text-on-secondary-container mb-1">
                        <span class="material-symbols-outlined text-[16px]">
                            hourglass_top
                        </span>
                    </div>
                    <div>
                        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-on-secondary-container block leading-tight">
                            {{ number_format($pendingReports, 0, ',', '.') }}
                        </span>
                        <span class="font-label-sm text-label-sm text-on-secondary-fixed-variant leading-tight block mt-0.5">
                            Menunggu
                        </span>
                    </div>
                </div>

                <!-- Laporan Selesai -->
                <div class="bg-surface-container-high rounded-xl p-3 flex flex-col items-center text-center justify-between shadow-sm min-h-[92px]">
                    <div class="w-7 h-7 rounded-full bg-surface-container-lowest/80 flex items-center justify-center text-primary mb-1">
                        <span class="material-symbols-outlined text-[16px]">
                            task_alt
                        </span>
                    </div>
                    <div>
                        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-primary block leading-tight">
                            {{ number_format($completedReports, 0, ',', '.') }}
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant leading-tight block mt-0.5">
                            Selesai
                        </span>
                    </div>
                </div>
            </div>

            <!-- Catatan Ringkas Penghuni -->
            <div class="bg-surface-container-low rounded-xl p-3.5 flex items-start gap-3 shadow-sm">
                <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">
                    info
                </span>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Laporan diproses maksimal
                    <strong class="text-on-surface font-medium">
                        1x24 jam
                    </strong>
                    pada jam operasional pengelola (08:00 - 17:00 WIB).
                </p>
            </div>

            <!-- Daftar Laporan Terbaru -->
            <div class="flex flex-col space-y-3 pt-1" id="riwayat-penghuni">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
                            Laporan Terbaru
                        </h2>
                        <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-semibold">
                            {{ $activeReportsCount }} aktif
                        </span>
                    </div>

                    <a class="font-label-md text-label-md text-primary font-medium hover:underline inline-flex items-center gap-0.5"
                        href="#riwayat-penghuni">
                        Lihat Semua
                        <span class="material-symbols-outlined text-[14px]">
                            chevron_right
                        </span>
                    </a>
                </div>

                <!-- List of Reports -->
                <div class="flex flex-col space-y-3">
                    @forelse ($recentReports as $report)
                        @php
                            $statusBadgeClass = match ($report['status_key']) {
                                'menunggu' => 'bg-error-container text-on-error-container',
                                'diproses' => 'bg-secondary-container text-on-secondary-container',
                                'selesai' => 'bg-surface-container-high text-primary',
                                default => 'bg-surface-container text-on-surface-variant',
                            };

                            $reportPayload = [
                                'title' => $report['title'],
                                'category' => $report['category'],
                                'date' => $report['date_label'],
                                'status' => $report['status_label'],
                                'status_key' => $report['status_key'],
                                'description' => $report['description'],
                                'note' => $report['admin_note'],
                                'ticket' => $report['ticket_code'],
                            ];

                            $encodedReport = base64_encode(json_encode(
                                $reportPayload,
                                JSON_UNESCAPED_UNICODE |
                                JSON_UNESCAPED_SLASHES |
                                JSON_INVALID_UTF8_SUBSTITUTE
                            ));
                        @endphp

                        <div class="bg-surface-container-lowest rounded-xl p-3.5 shadow-sm flex flex-col space-y-2.5">

                            <!-- Header Laporan -->
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-surface-container-low text-primary flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-[18px]">
                                            {{ $report['category_icon'] }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label-sm text-label-sm text-on-surface-variant">
                                            {{ $report['category'] }} • {{ $report['date_label'] }}
                                        </span>
                                        <h3 class="font-label-lg text-label-lg text-on-surface font-semibold truncate">
                                            {{ $report['title'] }}
                                        </h3>
                                    </div>
                                </div>
                                <span class="flex-shrink-0 px-2.5 py-0.5 rounded-full {{ $statusBadgeClass }} font-label-sm text-[11px] font-medium">
                                    {{ $report['status_label'] }}
                                </span>
                            </div>

                            <!-- Deskripsi -->
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                                {{ $report['description'] }}
                            </p>

                            <!-- Footer Laporan -->
                            <div class="pt-2 flex items-center justify-between gap-2">
                                <span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant truncate">
                                    Tiket #{{ $report['ticket_code'] }}
                                </span>
                                <button
                                    class="report-detail-button px-3 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high transition-colors inline-flex items-center gap-1 flex-shrink-0"
                                    data-report="{{ $encodedReport }}"
                                    type="button">
                                    <span>
                                        Lihat Detail
                                    </span>
                                    <span class="material-symbols-outlined text-[14px]">
                                        arrow_forward
                                    </span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="bg-surface-container-lowest rounded-xl p-6 text-center shadow-sm">
                            <span class="material-symbols-outlined text-[32px] text-on-surface-variant">
                                inbox
                            </span>
                            <p class="mt-2 font-label-lg text-label-lg text-on-surface">
                                Belum ada laporan
                            </p>
                            <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">
                                Laporan yang kamu buat akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Modal PopUp Deskripsi Laporan -->
            <div
                class="hidden fixed inset-0 z-[70] items-end sm:items-center justify-center bg-black/40 backdrop-blur-sm p-4"
                id="reportDetailModal"
                aria-hidden="true">
                <div class="bg-surface-container-lowest w-full max-w-sm rounded-2xl p-5 shadow-xl flex flex-col space-y-4">

                    <!-- Modal Header -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <span class="font-label-sm text-label-sm text-primary font-medium" id="modalCategory"></span>
                            <h4 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-0.5 break-words" id="modalTitle"></h4>
                            <p class="font-label-sm text-label-sm text-on-surface-variant mt-1" id="modalTicket"></p>
                        </div>

                        <button
                            class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant flex-shrink-0"
                            id="closeReportModal"
                            aria-label="Tutup detail laporan"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[18px]">
                                close
                            </span>
                        </button>
                    </div>

                    <!-- Tanggal dan Status -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="text-on-surface-variant font-label-sm">
                                Tanggal Pengajuan:
                            </span>
                            <span class="text-on-surface font-label-sm font-semibold text-right" id="modalDate"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="text-on-surface-variant font-label-sm">
                                Status Saat Ini:
                            </span>
                            <span class="px-2 py-0.5 rounded-full font-label-sm text-[11px] font-medium" id="modalStatusBadge"></span>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="bg-surface-container-low p-3 rounded-xl">
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-semibold mb-1">
                            Keterangan:
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface whitespace-pre-line break-words" id="modalDesc"></p>
                    </div>

                    <!-- Catatan Pengelola -->
                    <div class="bg-surface-container p-3 rounded-xl">
                        <p class="font-label-sm text-label-sm text-on-tertiary-container font-semibold mb-1">
                            Catatan Pengelola:
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-pre-line break-words" id="modalAdminNote"></p>
                    </div>

                    <button
                        class="w-full py-2.5 rounded-xl bg-primary-container text-on-primary-container font-label-lg text-label-lg font-semibold"
                        id="closeReportModalBottom"
                        type="button"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </main>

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

    <!-- Interaksi Modal Laporan -->
    <script>
        (() => {
            const modal = document.getElementById('reportDetailModal');
            const closeButton = document.getElementById('closeReportModal');
            const closeBottomButton = document.getElementById('closeReportModalBottom');
            const modalCategory = document.getElementById('modalCategory');
            const modalTitle = document.getElementById('modalTitle');
            const modalTicket = document.getElementById('modalTicket');
            const modalDate = document.getElementById('modalDate');

            const modalStatusBadge = document.getElementById('modalStatusBadge');
            const modalDescription = document.getElementById('modalDesc');
            const modalAdminNote = document.getElementById('modalAdminNote');

            // Membuka modal detail laporan.
            const openModal = (report) => {
                modalCategory.textContent =
                    report.category || 'Laporan fasilitas';
                modalTitle.textContent =
                    report.title || '-';
                modalTicket.textContent =
                    report.ticket
                        ? `Tiket #${report.ticket}`
                        : '';
                modalDate.textContent =
                    report.date || '-';
                modalDescription.textContent =
                    report.description || '-';
                modalAdminNote.textContent =
                    report.note || 'Belum ada catatan dari pengelola.';
                modalStatusBadge.textContent =
                    report.status || 'Belum ditentukan';

                const statusClasses = {
                    menunggu: 'bg-error-container text-on-error-container',
                    diproses: 'bg-secondary-container text-on-secondary-container',
                    selesai: 'bg-surface-container-high text-primary',
                    lainnya: 'bg-surface-container text-on-surface-variant'
                };

                modalStatusBadge.className =
                    'px-2 py-0.5 rounded-full font-label-sm text-[11px] font-medium ' +
                    (
                        statusClasses[report.status_key]
                        || statusClasses.lainnya
                    );

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            // Menutup modal (Informasi Deskripsi PopUp)
            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            //Decode data laporan yang dikirim dari Blade.
            const decodeReport = (encoded) => {
                const binary = window.atob(encoded);
                const bytes = Uint8Array.from(
                    binary,
                    (character) => character.charCodeAt(0)
                );

                return JSON.parse(
                    new TextDecoder().decode(bytes)
                );
            };

            // Event tombol Lihat Detail.
            document
                .querySelectorAll('.report-detail-button')
                .forEach((button) => {
                    button.addEventListener('click', () => {
                        try {
                            const report = decodeReport(
                                button.dataset.report
                            );
                            openModal(report);
                        } catch (error) {
                            console.error(
                                'Gagal membuka detail laporan:',
                                error
                            );
                        }
                    });
                });

            closeButton.addEventListener(
                'click',
                closeModal
            );

            closeBottomButton.addEventListener(
                'click',
                closeModal
            );

            // Tutup jika area gelap di luar modal ditekan.
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            // Tutup menggunakan tombol Escape.
            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });

        })();
    </script>
</body>
</html>