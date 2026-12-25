<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Proses Laporan - NINAY KOST.ID</title>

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
                        primary: '#7c5360',
                        'on-primary': '#ffffff',
                        'primary-fixed': '#ffd9e3',
                        'primary-fixed-dim': '#edb8c8',
                        'primary-container': '#d9a6b5',
                        'on-primary-container': '#613a47',
                        'on-primary-fixed': '#30111d',
                        'on-primary-fixed-variant': '#623b48',

                        'tertiary-fixed': '#eee0d2',
                        'on-error-container': '#93000a',
                        'surface-container-low': '#fff1ed',
                        tertiary: '#675d52',
                        'on-secondary': '#ffffff',
                        'on-secondary-container': '#6f6165',
                        'tertiary-fixed-dim': '#d2c4b7',
                        'inverse-primary': '#edb8c8',
                        'on-background': '#271813',
                        'on-secondary-fixed': '#23191c',
                        'secondary-container': '#f1dee3',
                        'on-surface': '#271813',
                        'surface-container-highest': '#f9dcd5',
                        'on-tertiary-fixed': '#211a12',
                        'tertiary-container': '#beb2a5',
                        background: '#fff8f6',
                        'surface-variant': '#f9dcd5',
                        'outline-variant': '#d3c2c6',
                        'on-tertiary': '#ffffff',
                        'on-tertiary-fixed-variant': '#4e453b',
                        'on-surface-variant': '#504447',
                        'surface-container-high': '#ffe2da',
                        'surface-dim': '#f0d4cc',
                        'on-tertiary-container': '#4d443a',
                        'surface-tint': '#7c5360',
                        'secondary-fixed': '#f1dee3',
                        'surface-container-lowest': '#ffffff',
                        'on-error': '#ffffff',
                        'error-container': '#ffdad6',
                        'surface-container': '#ffe9e3',
                        'inverse-on-surface': '#ffede8',
                        outline: '#827477',
                        secondary: '#685b5f',
                        surface: '#fff8f6',
                        'inverse-surface': '#3e2c27',
                        'on-secondary-fixed-variant': '#504348',
                        'secondary-fixed-dim': '#d4c2c7',
                        error: '#ba1a1a',
                        'surface-bright': '#fff8f6'
                    },

                    borderRadius: {
                        DEFAULT: '0.25rem',
                        lg: '0.5rem',
                        xl: '0.75rem',
                        full: '9999px'
                    },

                    spacing: {
                        gutter: '1.25rem',
                        margin: '2rem',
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
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .filter-btn {
            color: #271813 !important;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .filter-btn:hover,
        .filter-btn:focus,
        .filter-btn:focus-visible {
            background-color: #f1dee3 !important;
            color: #271813 !important;
        }

        .filter-btn.active-filter {
            background-color: #f1dee3 !important;
            color: #271813 !important;
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    {{-- HEADER --}}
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
                <button type="button" aria-label="Bantuan dan pengumuman" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if ($profilePhoto)
                        <img
                            src="{{ $profilePhoto }}"
                            alt="Foto profil {{ $admin->name }}"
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
        <div class="flex flex-col w-full pb-8 space-y-space-md">
            <div>
                <div class="flex items-center justify-between mb-2.5 px-0.5">
                    <h2 class="font-label-lg text-label-lg text-on-surface">
                        Ringkasan Laporan
                    </h2>
                    <span class="font-label-sm text-label-sm text-primary">
                        Semua Periode
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="bg-tertiary-fixed/60 rounded-xl p-3 flex flex-col justify-between shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-2">
                            <span class="material-symbols-outlined text-tertiary text-[20px]">
                                assignment
                            </span>
                            <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                        </div>
                        <div>
                            <span class="font-headline-lg-mobile text-headline-lg-mobile text-on-tertiary-fixed block font-bold leading-tight">
                                {{ number_format($totalReports, 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant leading-none">
                                Total Masuk
                            </span>
                        </div>
                    </div>


                     <!-- PENDING -->
                    <div class="bg-secondary-container rounded-xl p-3 flex flex-col justify-between shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">
                                pending_actions
                            </span>
                            <span class="flex h-2 w-2 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-error opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-error"></span>
                            </span>
                        </div>
                        <div>
                            <span class="font-headline-lg-mobile text-headline-lg-mobile text-on-secondary-fixed block font-bold leading-tight">
                                {{ number_format($pendingReports, 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-on-secondary-fixed-variant leading-none">
                                Menunggu
                            </span>
                        </div>
                    </div>


                    <!-- COMPLETED -->
                    <div class="bg-primary-container/60 rounded-xl p-3 flex flex-col justify-between shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-2">
                            <span class="material-symbols-outlined text-on-primary-container text-[20px]">
                                task_alt
                            </span>
                            <span class="w-2 h-2 rounded-full bg-on-primary-container"></span>
                        </div>
                        <div>
                            <span class="font-headline-lg-mobile text-headline-lg-mobile text-on-primary-container block font-bold leading-tight">
                                {{ number_format($completedReports, 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-on-primary-container leading-none">
                                Selesai
                            </span>
                        </div>
                    </div>
                </div>
            </div>


            <!-- FILTER TABS -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="filter-container">
                <a
                    href="{{ route('admin.process', ['status' => 'semua']) }}"
                    class="filter-btn {{ $statusFilter === 'semua' ? 'active-filter' : '' }} px-3.5 py-1.5 rounded-full {{ $statusFilter === 'semua' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }} font-label-md text-label-md shadow-sm transition-all whitespace-nowrap"
                >
                    Semua ({{ $totalReports }})
                </a>

                <a
                    href="{{ route('admin.process', ['status' => 'menunggu']) }}"
                    class="filter-btn {{ $statusFilter === 'menunggu' ? 'active-filter' : '' }} px-3.5 py-1.5 rounded-full {{ $statusFilter === 'menunggu' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }} font-label-md text-label-md shadow-sm transition-all whitespace-nowrap"
                >
                    Menunggu ({{ $pendingReports }})
                </a>

                <a
                    href="{{ route('admin.process', ['status' => 'diproses']) }}"
                    class="filter-btn {{ $statusFilter === 'diproses' ? 'active-filter' : '' }} px-3.5 py-1.5 rounded-full {{ $statusFilter === 'diproses' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }} font-label-md text-label-md shadow-sm transition-all whitespace-nowrap"
                >
                    Diproses ({{ $processingReports }})
                </a>

                <a
                    href="{{ route('admin.process', ['status' => 'selesai']) }}"
                    class="filter-btn {{ $statusFilter === 'selesai' ? 'active-filter' : '' }} px-3.5 py-1.5 rounded-full {{ $statusFilter === 'selesai' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }} font-label-md text-label-md shadow-sm transition-all whitespace-nowrap"
                >
                    Selesai ({{ $completedReports }})
                </a>
            </div>


            <!-- REPORT LIST -->
            <div class="flex flex-col space-y-3" id="laporan">
                <div class="flex items-center justify-between px-0.5 gap-2">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">
                        Semua Data Laporan
                    </h2>
                    <span class="font-label-sm text-label-sm text-on-surface-variant text-right">
                        {{ $reports->total() }} laporan
                    </span>
                </div>
                @forelse ($reports as $report)
                    @php
                        $statusBadgeClass = match ($report->display_status_key) {
                            'menunggu' => 'bg-secondary-container text-on-secondary-fixed',
                            'diproses' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                            'selesai' => 'bg-secondary-fixed text-on-secondary-fixed',
                            default => 'bg-surface-container text-on-surface-variant',
                        };
                        $statusDotClass = match ($report->display_status_key) {
                            'menunggu' => 'bg-primary',
                            'diproses' => 'bg-tertiary',
                            'selesai' => 'bg-primary',
                            default => 'bg-outline',
                        };
                        $latestUpdate = $report->updates->last();
                    @endphp

                    <a
                        href="{{ route('admin.process.show', $report->id) }}"
                        class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col space-y-3 transition-transform hover:-translate-y-0.5 active:scale-[0.99]"
                    >

                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-secondary-container flex items-center justify-center font-label-lg text-label-lg text-on-secondary-container flex-shrink-0">
                                    {{ $report->display_tenant_initials }}
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex items-center gap-1.5 min-w-0 flex-wrap">
                                        <span class="font-label-lg text-label-lg text-on-surface truncate">
                                            {{ $report->display_tenant_name }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-on-surface font-semibold whitespace-nowrap">
                                            Kmr {{ $report->display_room_number }}
                                        </span>
                                    </div>
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                                        {{ $report->display_created_at }}
                                    </span>
                                </div>
                            </div>

                            <!-- STATUS BADGE -->
                            <span class="px-2.5 py-1 rounded-full {{ $statusBadgeClass }} font-label-sm text-label-sm flex items-center gap-1 flex-shrink-0">
                                @if ($report->display_status_key === 'selesai')
                                    <span class="material-symbols-outlined text-[14px]">
                                        check_circle
                                    </span>
                                @else
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDotClass }}"></span>
                                @endif
                                {{ $report->display_status_label }}
                            </span>
                        </div>

                        <!-- REPORT INFORMATION -->
                        <div class="bg-surface-container-low/70 rounded-lg p-3 flex flex-col space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-lg text-label-lg text-on-surface">
                                    {{ $report->title }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-sm text-label-sm whitespace-nowrap">
                                    {{ $report->display_category }}
                                </span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                                {{ $report->description }}
                            </p>
                        </div>

                        <!-- REPORT FOOTER -->
                        <div class="flex items-center justify-between pt-1 gap-2">
                            <div class="flex flex-col min-w-0">
                                @if ($report->display_status_key === 'selesai')
                                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                                        Laporan telah diselesaikan
                                    </span>
                                @elseif ($latestUpdate?->technician_name)
                                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">
                                        Teknisi: {{ $latestUpdate->technician_name }}
                                    </span>
                                @else
                                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                                        Urgensi: {{ $report->display_urgency }}
                                    </span>
                                @endif
                            </div>
                            <span class="px-4 py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center gap-1.5 flex-shrink-0">
                                <span class="material-symbols-outlined text-[16px]">
                                    visibility
                                </span>
                                Buka Detail
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="bg-surface-container-lowest rounded-xl p-6 text-center shadow-sm">
                        <span class="material-symbols-outlined text-[32px] text-on-surface-variant">
                            inbox
                        </span>
                        <p class="mt-2 font-label-lg text-label-lg text-on-surface">
                            Belum ada laporan
                        </p>
                        <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">
                            Laporan yang dibuat penghuni akan muncul di halaman ini.
                        </p>
                    </div>
                @endforelse

                 <!-- PAGINATION -->
                @if ($reports->hasPages())
                    <div class="bg-surface-container-lowest rounded-xl p-3 shadow-sm flex items-center justify-between gap-3">
                        @if ($reports->onFirstPage())
                            <span class="px-3 py-2 rounded-lg bg-surface-container-low text-outline font-label-md text-label-md">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $reports->previousPageUrl() }}" class="px-3 py-2 rounded-lg bg-secondary-container text-on-secondary-container font-label-md text-label-md">
                                Sebelumnya
                            </a>
                        @endif
                        <span class="font-label-sm text-label-sm text-on-surface-variant text-center">
                            Halaman {{ $reports->currentPage() }} dari {{ $reports->lastPage() }}
                        </span>
                        @if ($reports->hasMorePages())
                            <a href="{{ $reports->nextPageUrl() }}" class="px-3 py-2 rounded-lg bg-secondary-container text-on-secondary-container font-label-md text-label-md">
                                Berikutnya
                            </a>
                        @else
                            <span class="px-3 py-2 rounded-lg bg-surface-container-low text-outline font-label-md text-label-md">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Admin Bottom Navigation -->
    <nav class="fixed bottom-0 z-40 w-full pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(112,91,85,0.06)]">
        <div class="h-16 px-1 flex items-center justify-around">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-[22px]">
                    space_dashboard
                </span>
                <span class="text-[10px]">
                    Beranda
                </span>
            </a>
            <a href="{{ route('admin.process') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-[22px]">
                    pending_actions
                </span>
                <span class="text-[10px]">
                    Proses
                </span>
            </a>
            <a href="{{ route('admin.history') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-[22px]">
                    history
                </span>
                <span class="text-[10px]">
                    Riwayat
                </span>
            </a>
            <a href="{{ route('admin.profile') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-[22px]">
                    person
                </span>
                <span class="text-[10px]">
                    Profil
                </span>
            </a>
            <a href="{{ route('admin.manage') }}" aria-current="page" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-12 text-primary font-semibold">
                <span class="material-symbols-outlined text-[22px]">
                    manage_accounts
                </span>
                <span class="text-[10px]">
                    Manage
                </span>
            </a>
        </div>
    </nav>
</body>
</html>