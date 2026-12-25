<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="shell-type" content="mobile_tab">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NINAY KOST.ID</title>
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
                        'headline-lg': ['28px', { lineHeight: '36px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                        'headline-xl': ['36px', { lineHeight: '44px', fontWeight: '700' }],
                        'headline-lg-mobile': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                        'headline-xl-mobile': ['28px', { lineHeight: '36px', fontWeight: '700' }],
                        'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                        'label-md': ['12px', { lineHeight: '16px', fontWeight: '500' }],
                        'headline-md': ['22px', { lineHeight: '28px', fontWeight: '600' }],
                        'body-sm': ['12px', { lineHeight: '16px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
                        'headline-sm': ['18px', { lineHeight: '24px', fontWeight: '600' }],
                        'label-sm': ['11px', { lineHeight: '14px', fontWeight: '500' }]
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

        /* Filter buttons */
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

        /* Save button */
        .maintenance-save-button {
            background-color: #7c5360 !important;
            color: #ffffff !important;
            border: none;
        }

        .maintenance-save-button:hover {
            background-color: #654350 !important;
            color: #ffffff !important;
        }

        /* Delete button */
        .maintenance-delete-button {
            background-color: #ffdad6 !important;
            color: #93000a !important;
        }

        .maintenance-delete-button:hover {
            background-color: #ffc8c1 !important;
            color: #93000a !important;
        }

        /* Hide scrollbar without disabling scrolling */
        ::-webkit-scrollbar {
            display: none;
        }

        /* Maintenance modal */
        #maintenance-modal {
            position: fixed;
            inset: 0;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
        }

        #maintenance-modal > div {
            width: 100%;
            max-width: 28rem;
            max-height: calc(100vh - 2rem);
            max-height: calc(100dvh - 2rem);
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
        }

        #maintenance-modal .modal-scroll {
            max-height: none !important;
            min-height: auto !important;
            overflow: visible !important;
        }

        /* Report modal scroll */
        #action-modal > div {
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
                    src="{{ asset('images/Icon.png') }}"
                    alt="Logo NINAY KOST.ID"
                    class="h-12 w-auto object-contain flex-shrink-0">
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

    <!-- Main Content -->
    <main class="flex-1 w-full bg-background pt-16 pb-24 px-margin-mobile flex flex-col">
        <div class="flex flex-col w-full pb-6 space-y-5">

            <!-- Profile Banner -->
            <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative w-12 h-12 rounded-full overflow-hidden flex-shrink-0 bg-primary-fixed flex items-center justify-center">
                        @if ($profilePhoto)
                            <img
                                src="{{ $profilePhoto }}"
                                alt="Foto profil {{ $user->name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="material-symbols-outlined text-[28px] text-on-primary-fixed">
                                person
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-col min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-headline-sm text-headline-sm text-on-surface truncate">
                                Dashboard Pengelola
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm">
                                Admin
                            </span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                            {{ $admin->name ?: $admin->username }} • Pemilik / Pengelola Kost
                        </p>
                    </div>
                </div>
                <button type="button" aria-label="Pengaturan Fasilitas" class="w-10 h-10 rounded-full flex items-center justify-center bg-surface-container hover:bg-surface-container-high transition-colors text-primary flex-shrink-0">
                    <span class="material-symbols-outlined text-[20px]">
                        tune
                    </span>
                </button>
            </div>

            <!-- Announcement Banner -->
            <div class="bg-secondary-container/50 rounded-xl p-3.5 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center flex-shrink-0 text-primary">
                    <span class="material-symbols-outlined text-[18px]">
                        verified
                    </span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-lg text-label-lg text-on-surface">
                        Kelola laporan &amp; perawatan fasilitas
                    </span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        Pastikan kenyamanan dan keamanan hunian putri tetap prima.
                    </span>
                </div>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="rounded-xl bg-secondary-container px-4 py-3 text-sm text-on-surface">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Validation Error -->
            @if ($errors->any())
                <div class="rounded-xl bg-error-container px-4 py-3 text-sm text-on-error-container">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Metric Summary -->
            <div>
                <div class="flex items-center justify-between mb-2.5 px-0.5">
                    <h2 class="font-label-lg text-label-lg text-on-surface">
                        Ringkasan Laporan Fasilitas
                    </h2>
                    <span class="font-label-sm text-label-sm text-primary">
                        Bulan {{ $currentMonth }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2.5">

                    <!-- Total Laporan -->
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

                    <!-- Laporan Menunggu -->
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

                    <!-- Laporan Selesai -->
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

            <!-- Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="filter-container">
                <button class="filter-btn active-filter px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-label-md shadow-sm transition-all" data-status="semua" type="button">
                    Semua ({{ $totalReports }})
                </button>
                <button class="filter-btn px-3.5 py-1.5 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-all" data-status="menunggu" type="button">
                    Menunggu ({{ $pendingReports }})
                </button>
                <button class="filter-btn px-3.5 py-1.5 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-all" data-status="diproses" type="button">
                    Diproses ({{ $processingReports }})
                </button>
                <button class="filter-btn px-3.5 py-1.5 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-all" data-status="selesai" type="button">
                    Selesai ({{ $completedReports }})
                </button>
            </div>

            <!-- Recent Reports -->
            <div class="flex flex-col space-y-3" id="laporan">
                <div class="flex items-center justify-between px-0.5">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">
                        Laporan Terbaru Penghuni
                    </h2>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                        Update Otomatis
                    </span>
                </div>
                @forelse ($reports as $report)
                    @php
                        $statusBadgeClass = match ($report['status_key']) {
                            'menunggu' => 'bg-secondary-container text-on-secondary-fixed',
                            'diproses' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                            'selesai' => 'bg-secondary-fixed text-on-secondary-fixed',
                            default => 'bg-surface-container text-on-surface-variant',
                        };
                        $statusDotClass = match ($report['status_key']) {
                            'menunggu' => 'bg-primary',
                            'diproses' => 'bg-tertiary',
                            'selesai' => 'bg-primary',
                            default => 'bg-outline',
                        };
                        $reportPayload = [
                            'id' => $report['id'],
                            'title' => $report['title'],
                            'tenant_name' => $report['tenant_name'],
                            'room_number' => $report['room_number'],
                            'created_at_label' => $report['created_at_label'],
                            'category_label' => $report['category_label'],
                            'description' => $report['description'],
                            'urgency_label' => $report['urgency_label'],
                            'status' => $report['status'],
                            'status_value' => $report['status_value'],
                            'status_key' => $report['status_key'],
                            'status_label' => $report['status_label'],
                            'technician_name' => $report['technician_name'],
                            'latest_notes' => $report['latest_notes'],
                            'photo_url' => $report['photo_url'],
                            'update_url' => $report['update_url'],
                        ];
                    @endphp
                    <div class="ticket-card bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col space-y-3 transition-transform hover:-translate-y-0.5" data-category="{{ $report['status_key'] }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-secondary-container flex items-center justify-center font-label-lg text-label-lg text-on-secondary-container flex-shrink-0">
                                    {{ $report['tenant_initials'] }}
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <span class="font-label-lg text-label-lg text-on-surface truncate">
                                            {{ $report['tenant_name'] }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-on-surface font-semibold whitespace-nowrap">
                                            Kmr {{ $report['room_number'] }}
                                        </span>
                                    </div>
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                                        {{ $report['created_at_label'] }}
                                    </span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full {{ $statusBadgeClass }} font-label-sm text-label-sm flex items-center gap-1 flex-shrink-0">
                                @if ($report['status_key'] === 'selesai')
                                    <span class="material-symbols-outlined text-[14px]">
                                        check_circle
                                    </span>
                                @else
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDotClass }}"></span>
                                @endif
                                {{ $report['status_label'] }}
                            </span>
                        </div>
                        <div class="bg-surface-container-low/70 rounded-lg p-3 flex flex-col space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-lg text-label-lg text-on-surface">
                                    {{ $report['title'] }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-sm text-label-sm whitespace-nowrap">
                                    {{ $report['category_label'] }}
                                </span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                                {{ $report['description'] }}
                            </p>
                        </div>
                        <div class="flex items-center justify-between pt-1 gap-2">
                            @if ($report['status_key'] === 'selesai')
                                <span class="font-label-sm text-label-sm text-on-surface-variant">
                                    Tuntas{{ $report['closed_at_label'] ? ' • ' . $report['closed_at_label'] : '' }}
                                </span>
                            @elseif ($report['technician_name'])
                                <span class="font-label-sm text-label-sm text-on-surface-variant">
                                    Teknisi: {{ $report['technician_name'] }}
                                </span>
                            @else
                                <span class="font-label-sm text-label-sm text-on-surface-variant">
                                    Tingkat Urgensi: {{ $report['urgency_label'] }}
                                </span>
                            @endif
                            <button type="button" class="detail-btn px-4 py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center gap-1.5 hover:bg-surface-container-high transition-all flex-shrink-0" data-report="{{ base64_encode(json_encode($reportPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) }}">
                                <span class="material-symbols-outlined text-[16px]">
                                    visibility
                                </span>
                                Detail
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="bg-surface-container-lowest rounded-xl p-6 text-center shadow-sm">
                        <span class="material-symbols-outlined text-[32px] text-on-surface-variant">
                            inbox
                        </span>
                        <p class="mt-2 font-label-lg text-label-lg text-on-surface">
                            Belum ada laporan penghuni
                        </p>
                        <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">
                            Laporan yang dibuat penghuni akan muncul di sini.
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Recent Maintenance Records -->
            <div id="riwayat-perawatan" class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-label-lg text-label-lg text-on-surface">
                            Catatan Perawatan Terbaru
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Riwayat perawatan fasilitas yang tercatat
                        </p>
                    </div>
                    <button type="button" id="open-maintenance-modal" aria-label="Kelola catatan perawatan" class="w-10 h-10 rounded-full flex items-center justify-center text-primary hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[22px]">
                            calendar_month
                        </span>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1">
                    @forelse ($maintenanceRecords as $record)
                        <div class="rounded-lg p-3 bg-surface-container-low flex flex-col gap-1">
                            <div class="flex items-center gap-1.5 text-primary">
                                <span class="material-symbols-outlined text-[18px]">
                                    build
                                </span>
                                <span class="font-label-md text-label-md font-semibold">
                                    {{ $record['category'] }}
                                </span>
                            </div>
                            <span class="font-label-md text-label-md text-on-surface">
                                {{ $record['title'] }}
                            </span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">
                                {{ $record['maintenance_date_label'] }}
                            </span>
                            @if ($record['technician_name'])
                                <span class="font-body-sm text-body-sm text-on-surface-variant">
                                    Teknisi: {{ $record['technician_name'] }}
                                </span>
                            @elseif ($record['vendor_name'])
                                <span class="font-body-sm text-body-sm text-on-surface-variant">
                                    Vendor: {{ $record['vendor_name'] }}
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-2 rounded-lg p-4 bg-surface-container-low text-center">
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Belum ada catatan perawatan fasilitas.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Maintenance Management Modal -->
            <div id="maintenance-modal" class="fixed inset-0 z-[70] bg-black/40 backdrop-blur-sm hidden items-center justify-center p-4" aria-hidden="true">
                <div class="bg-surface-container-lowest rounded-2xl max-w-md w-full p-5 shadow-xl flex flex-col">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                                <span class="material-symbols-outlined text-[20px]">
                                    calendar_month
                                </span>
                            </div>
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">
                                    Kelola Perawatan
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Maksimal 2 catatan terbaru ditampilkan
                                </p>
                            </div>
                        </div>
                        <button type="button" id="close-maintenance-modal" aria-label="Tutup popup" class="w-9 h-9 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container">
                            <span class="material-symbols-outlined">
                                close
                            </span>
                        </button>
                    </div>

                    <!-- Saved Records -->
                    <div class="space-y-2 mb-4">
                        <h4 class="font-label-md text-label-md text-on-surface">
                            Catatan Tersimpan
                        </h4>
                        @forelse ($maintenanceRecords as $record)
                            <div class="rounded-xl bg-surface-container-low p-3 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-label-lg text-label-lg text-on-surface truncate">
                                        {{ $record['title'] }}
                                    </p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                                        {{ $record['category'] }} • {{ $record['maintenance_date_label'] }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">

                                    <!-- Edit Button -->
                                    <button
                                        type="button" class="edit-maintenance-button px-3 py-2 rounded-lg bg-surface-container text-on-surface font-label-md flex items-center gap-1" data-record="{{ base64_encode(json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) }}" data-update-url="{{ route('admin.maintenance.update', $record['id']) }}">
                                        <span class="material-symbols-outlined text-[16px]">
                                            edit
                                        </span>
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <form
                                        action="{{ route('admin.maintenance.destroy', $record['id']) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus catatan perawatan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="maintenance-delete-button px-3 py-2 rounded-lg font-label-md flex items-center gap-1 transition-all">
                                            <span class="material-symbols-outlined text-[16px]">
                                                delete
                                            </span>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-lg bg-surface-container-low p-4 text-center">
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Belum ada catatan perawatan.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Maintenance Form -->
                    <div class="border-t border-outline-variant/40 pt-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-label-lg text-label-lg text-on-surface" id="maintenance-form-title">
                                Tambah Catatan Perawatan
                            </h4>
                            <button type="button" id="reset-maintenance-form" class="text-primary font-label-sm underline">
                                Form Baru
                            </button>
                        </div>
                        <form
                            id="maintenance-form"
                            action="{{ route('admin.maintenance.store') }}"
                            method="POST"
                            class="space-y-3 pr-1">
                            @csrf
                            <input type="hidden" id="maintenance-method" name="_method" value="PUT" disabled>

                            <!-- Category -->
                            <div class="space-y-1">
                                <label for="maintenance-category" class="font-label-md text-label-md text-on-surface">
                                    Kategori Perawatan
                                </label>

                                <select id="maintenance-category" name="category" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface">
                                    <option value="">Pilih kategori</option>
                                    <option value="sanitasi">Sanitasi</option>
                                    <option value="listrik">Listrik</option>
                                    <option value="air">Air</option>
                                    <option value="internet">Internet / WiFi</option>
                                    <option value="bangunan">Bangunan</option>
                                    <option value="kebersihan">Kebersihan</option>
                                    <option value="keamanan">Keamanan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Title -->
                            <div class="space-y-1">
                                <label for="maintenance-title" class="font-label-md text-label-md text-on-surface">
                                    Nama Perawatan
                                </label>
                                <input 
                                    type="text"
                                    id="maintenance-title"
                                    name="title"
                                    required
                                    maxlength="255"
                                    placeholder="Contoh: Pembersihan tandon air"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                >
                            </div>

                            <!-- Date -->
                            <div class="space-y-1">
                                <label for="maintenance-date" class="font-label-md text-label-md text-on-surface">
                                    Tanggal Perawatan
                                </label>
                                <input
                                    type="date"
                                    id="maintenance-date"
                                    name="maintenance_date"
                                    required
                                    value="{{ now('Asia/Jakarta')->format('Y-m-d') }}"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                >
                            </div>

                            <!-- Description -->
                            <div class="space-y-1">
                                <label for="maintenance-description" class="font-label-md text-label-md text-on-surface">
                                    Deskripsi Perawatan
                                </label>
                                <textarea
                                    id="maintenance-description"
                                    name="description"
                                    rows="2"
                                    maxlength="5000"
                                    placeholder="Jelaskan pekerjaan yang dilakukan..."
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                ></textarea>
                            </div>

                            <!-- Technician -->
                            <div class="space-y-1">
                                <label for="maintenance-technician" class="font-label-md text-label-md text-on-surface">
                                    Nama Teknisi
                                </label>

                                <input
                                    type="text"
                                    id="maintenance-technician"
                                    name="technician_name"
                                    maxlength="255"
                                    placeholder="Nama teknisi (opsional)"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                >
                            </div>

                            <!-- Vendor -->
                            <div class="space-y-1">
                                <label for="maintenance-vendor" class="font-label-md text-label-md text-on-surface">
                                    Vendor / Penyedia Jasa
                                </label>
                                <input
                                    type="text"
                                    id="maintenance-vendor"
                                    name="vendor_name"
                                    maxlength="255"
                                    placeholder="Nama vendor (opsional)"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                >
                            </div>

                            <!-- Cost -->
                            <div class="space-y-1">
                                <label for="maintenance-cost" class="font-label-md text-label-md text-on-surface">
                                    Biaya Perawatan (Rp)
                                </label>
                                <input
                                    type="number"
                                    id="maintenance-cost"
                                    name="cost"
                                    min="0"
                                    step="0.01"
                                    value="0"
                                    placeholder="0"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                >
                            </div>

                            <!-- Additional Notes -->
                            <div class="space-y-1">
                                <label for="maintenance-notes" class="font-label-md text-label-md text-on-surface">
                                    Catatan Tambahan
                                </label>

                                <textarea
                                    id="maintenance-notes"
                                    name="notes"
                                    rows="2"
                                    maxlength="5000"
                                    placeholder="Catatan tambahan (opsional)"
                                    class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                                ></textarea>
                            </div>

                            <!-- Form Actions -->
                            <div class="flex gap-2 pt-2">
                                <button type="button" id="cancel-maintenance-form" class="w-full py-2.5 rounded-lg bg-surface-container text-on-surface font-label-lg">
                                    Batal
                                </button>

                                <button type="submit" class="maintenance-save-button w-full py-2.5 rounded-lg font-label-lg shadow-sm transition-all">
                                    <span class="flex items-center justify-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px]">
                                            save
                                        </span>
                                        Simpan
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Report Detail / Edit Modal -->
            <div class="fixed inset-0 z-[60] bg-black/40 backdrop-blur-sm hidden items-center justify-center p-4" id="action-modal" aria-hidden="true">
                <div class="bg-surface-container-lowest rounded-2xl max-w-sm w-full p-5 shadow-xl flex flex-col space-y-4">
                    <div class="flex items-center justify-between flex-shrink-0">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                                <span class="material-symbols-outlined text-[18px]" id="modal-heading-icon">
                                    description
                                </span>
                            </div>
                            <span class="font-headline-sm text-headline-sm text-on-surface" id="modal-heading">
                                Detail Laporan
                            </span>
                        </div>
                        <button
                            type="button"
                            id="close-modal"
                            aria-label="Tutup"
                            class="w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors"
                        >
                            <span class="material-symbols-outlined text-[20px]">
                                close
                            </span>
                        </button>
                    </div>

                    <!-- Detail View -->
                    <div class="modal-scroll space-y-3" id="detail-view">
                        <div class="space-y-1">
                            <p class="font-label-lg text-label-lg text-on-surface" id="modal-report-title">
                                Judul Laporan
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant" id="modal-tenant-info">
                                Nama Penghuni • Kamar
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="rounded-lg bg-surface-container-low p-3">
                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                    Kategori
                                </p>
                                <p class="font-label-md text-label-md text-on-surface mt-1" id="modal-category">
                                    -
                                </p>
                            </div>
                            <div class="rounded-lg bg-surface-container-low p-3">
                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                    Status
                                </p>
                                <p class="font-label-md text-label-md text-on-surface mt-1" id="modal-status">
                                    -
                                </p>
                            </div>
                            <div class="rounded-lg bg-surface-container-low p-3">
                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                    Urgensi
                                </p>
                                <p class="font-label-md text-label-md text-on-surface mt-1" id="modal-urgency">
                                    -
                                </p>
                            </div>
                            <div class="rounded-lg bg-surface-container-low p-3">
                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                    Tanggal Laporan
                                </p>
                                <p class="font-label-md text-label-md text-on-surface mt-1" id="modal-created-at">
                                    -
                                </p>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="font-label-md text-label-md text-on-surface">
                                Deskripsi Laporan
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-pre-line" id="modal-description">
                                -
                            </p>
                        </div>
                        <div class="space-y-1">
                            <p class="font-label-md text-label-md text-on-surface">
                                Teknisi
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant" id="modal-technician">
                                Belum ditentukan
                            </p>
                        </div>
                        <div class="space-y-1">
                            <p class="font-label-md text-label-md text-on-surface">
                                Catatan tindak lanjut
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-pre-line" id="modal-notes">
                                Belum ada catatan.
                            </p>
                        </div>
                        <a href="#" target="_blank" rel="noopener" id="modal-photo-link" class="hidden text-primary font-label-md underline">
                            Lihat foto laporan
                        </a>
                    </div>

                    <!-- Edit View -->
                    <form method="POST" id="edit-status-form" class="hidden modal-scroll space-y-3">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-1">
                            <p class="font-label-lg text-label-lg text-on-surface" id="edit-report-title">
                                Edit Status Laporan
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant" id="edit-report-tenant">
                                Penghuni
                            </p>
                        </div>
                        <div class="space-y-1">
                            <label for="edit-status" class="font-label-md text-label-md text-on-surface">
                                Status Laporan
                            </label>
                            <select name="status" id="edit-status" required class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface">
                                <option value="pending">Menunggu</option>
                                <option value="processing">Sedang Diproses</option>
                                <option value="completed">Selesai Diperbaiki</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label for="edit-technician" class="font-label-md text-label-md text-on-surface">
                                Nama Teknisi
                            </label>
                            <input
                                type="text"
                                name="technician_name"
                                id="edit-technician"
                                maxlength="255"
                                placeholder="Contoh: Pak Joko"
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                            >
                        </div>
                        <div class="space-y-1">
                            <label for="edit-notes" class="font-label-md text-label-md text-on-surface">
                                Catatan Tindak Lanjut
                            </label>
                            <textarea
                                name="notes"
                                id="edit-notes"
                                rows="3"
                                maxlength="5000"
                                placeholder="Tambahkan catatan perkembangan perbaikan..."
                                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-3 text-sm text-on-surface"
                            ></textarea>
                        </div>
                    </form>

                    <!-- Detail Actions -->
                    <div class="flex gap-2 flex-shrink-0" id="detail-actions">
                        <button type="button" id="cancel-modal" class="w-full py-2.5 rounded-lg bg-surface-container text-on-surface font-label-lg">
                            Batal
                        </button>
                        <button type="button" id="edit-report-button" class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-label-lg shadow-sm flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px]">
                                edit
                            </span>
                            Edit
                        </button>
                    </div>

                    <!-- Edit Actions -->
                    <div class="hidden flex gap-2 flex-shrink-0" id="edit-actions">
                        <button type="button" id="cancel-edit-button" class="w-full py-2.5 rounded-lg bg-surface-container text-on-surface font-label-lg">
                            Batal
                        </button>
                        <button type="submit" form="edit-status-form" class="maintenance-save-button w-full py-2.5 rounded-lg font-label-lg shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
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

    <!-- Dashboard JavaScript -->
    <script>
        (() => {
            
            //--------------------------------------------------------------------------
            // REPORT FILTER
            //--------------------------------------------------------------------------
            const filterButtons = document.querySelectorAll('.filter-btn');
            const reportCards = document.querySelectorAll('.ticket-card');

            filterButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    filterButtons.forEach((filterButton) => {
                        filterButton.classList.remove(
                            'active-filter',
                            'bg-primary',
                            'text-on-primary'
                        );
                        filterButton.classList.add(
                            'bg-surface-container-lowest',
                            'text-on-surface-variant'
                        );
                    });
                    button.classList.add('active-filter');
                    button.classList.remove(
                        'bg-surface-container-lowest',
                        'text-on-surface-variant'
                    );
                    button.classList.add(
                        'bg-primary',
                        'text-on-primary'
                    );

                    const selectedStatus = button.dataset.status;

                    reportCards.forEach((card) => {
                        const shouldShow =
                            selectedStatus === 'semua' ||
                            card.dataset.category === selectedStatus;
                        card.style.display = shouldShow ? 'flex' : 'none';
                    });
                });
            });

            //--------------------------------------------------------------------------
            // MAINTENANCE MODAL
            //--------------------------------------------------------------------------
            const maintenanceModal = document.getElementById(
                'maintenance-modal'
            );

            const maintenanceModalCard =
                maintenanceModal.querySelector(':scope > div');

            const openMaintenanceButton = document.getElementById(
                'open-maintenance-modal'
            );

            const closeMaintenanceButton = document.getElementById(
                'close-maintenance-modal'
            );

            const cancelMaintenanceButton = document.getElementById(
                'cancel-maintenance-form'
            );

            const resetMaintenanceButton = document.getElementById(
                'reset-maintenance-form'
            );

            const maintenanceForm = document.getElementById(
                'maintenance-form'
            );

            const maintenanceMethod = document.getElementById(
                'maintenance-method'
            );

            const maintenanceFormTitle = document.getElementById(
                'maintenance-form-title'
            );

            const maintenanceFields = {
                category: document.getElementById('maintenance-category'),
                title: document.getElementById('maintenance-title'),
                date: document.getElementById('maintenance-date'),
                description: document.getElementById('maintenance-description'),
                technician: document.getElementById('maintenance-technician'),
                vendor: document.getElementById('maintenance-vendor'),
                cost: document.getElementById('maintenance-cost'),
                notes: document.getElementById('maintenance-notes')
            };

            const maintenanceCreateUrl = maintenanceForm.action;

            const openMaintenanceModal = () => {
                maintenanceModal.classList.remove('hidden');
                maintenanceModal.classList.add('flex');
                maintenanceModal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                maintenanceModal.scrollTop = 0;
                maintenanceModalCard.scrollTop = 0;
            };

            const closeMaintenanceModal = () => {
                maintenanceModal.classList.add('hidden');
                maintenanceModal.classList.remove('flex');
                maintenanceModal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            const resetMaintenanceForm = () => {
                maintenanceForm.reset();
                maintenanceForm.action = maintenanceCreateUrl;
                maintenanceMethod.disabled = true;
                maintenanceMethod.value = 'PUT';

                maintenanceFields.date.value =
                    new Date().toLocaleDateString('en-CA', {
                        timeZone: 'Asia/Jakarta'
                    });

                maintenanceFields.cost.value = '0';
                maintenanceFormTitle.textContent =
                    'Tambah Catatan Perawatan';
            };

            const decodeMaintenanceRecord = (encodedRecord) => {
                const binary = window.atob(encodedRecord);
                const bytes = Uint8Array.from(
                    binary,
                    (character) => character.charCodeAt(0)
                );
                return JSON.parse(
                    new TextDecoder().decode(bytes)
                );
            };

            openMaintenanceButton.addEventListener('click', () => {
                resetMaintenanceForm();
                openMaintenanceModal();
            });

            closeMaintenanceButton.addEventListener(
                'click',
                closeMaintenanceModal
            );

            cancelMaintenanceButton.addEventListener(
                'click',
                closeMaintenanceModal
            );

            resetMaintenanceButton.addEventListener('click', () => {
                resetMaintenanceForm();

                maintenanceModalCard.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            maintenanceModal.addEventListener('click', (event) => {
                if (event.target === maintenanceModal) {
                    closeMaintenanceModal();
                }
            });

            document
                .querySelectorAll('.edit-maintenance-button')
                .forEach((button) => {
                    button.addEventListener('click', () => {
                        try {
                            const record = decodeMaintenanceRecord(
                                button.dataset.record
                            );

                            maintenanceForm.reset();

                            maintenanceForm.action =
                                button.dataset.updateUrl;

                            maintenanceMethod.disabled = false;
                            maintenanceMethod.value = 'PUT';

                            maintenanceFields.category.value =
                                record.category_value || '';

                            maintenanceFields.title.value =
                                record.title || '';

                            maintenanceFields.date.value =
                                record.maintenance_date || '';

                            maintenanceFields.description.value =
                                record.description || '';

                            maintenanceFields.technician.value =
                                record.technician_name || '';

                            maintenanceFields.vendor.value =
                                record.vendor_name || '';

                            maintenanceFields.cost.value =
                                record.cost ?? 0;

                            maintenanceFields.notes.value =
                                record.notes || '';

                            maintenanceFormTitle.textContent =
                                'Edit Catatan Perawatan';

                            maintenanceModalCard.scrollTo({
                                top: maintenanceForm.offsetTop - 20,
                                behavior: 'smooth'
                            });

                        } catch (error) {
                            console.error(
                                'Gagal membuka catatan perawatan:',
                                error
                            );
                        }
                    });
                });

            //--------------------------------------------------------------------------
            // REPORT DETAIL AND EDIT MODAL
            //--------------------------------------------------------------------------

            const reportModal = document.getElementById('action-modal');
            const reportDetailView = document.getElementById('detail-view');
            const reportEditForm = document.getElementById('edit-status-form');
            const reportDetailActions = document.getElementById('detail-actions');
            const reportEditActions = document.getElementById('edit-actions');
            const reportTitle = document.getElementById('modal-report-title');
            const reportTenant = document.getElementById('modal-tenant-info');
            const reportCategory = document.getElementById('modal-category');
            const reportStatus = document.getElementById('modal-status');
            const reportUrgency = document.getElementById('modal-urgency');
            const reportCreatedAt = document.getElementById('modal-created-at');
            const reportDescription = document.getElementById('modal-description');
            const reportTechnician = document.getElementById('modal-technician');
            const reportNotes = document.getElementById('modal-notes');
            const reportPhotoLink = document.getElementById('modal-photo-link');
            const editReportTitle = document.getElementById('edit-report-title');
            const editReportTenant = document.getElementById('edit-report-tenant');
            const editReportStatus = document.getElementById('edit-status');
            const editReportTechnician = document.getElementById('edit-technician');
            const editReportNotes = document.getElementById('edit-notes');

            let activeReport = null;

            const decodeReport = (encodedReport) => {
                const binary = window.atob(encodedReport);
                const bytes = Uint8Array.from(
                    binary,
                    (character) => character.charCodeAt(0)
                );
                return JSON.parse(
                    new TextDecoder().decode(bytes)
                );
            };

            const setReportEditMode = (enabled) => {
                reportDetailView.classList.toggle('hidden', enabled);
                reportEditForm.classList.toggle('hidden', !enabled);
                reportDetailActions.classList.toggle('hidden', enabled);
                reportEditActions.classList.toggle('hidden', !enabled);
                document.getElementById('modal-heading').textContent =
                    enabled ? 'Edit Laporan' : 'Detail Laporan';
                document.getElementById('modal-heading-icon').textContent =
                    enabled ? 'edit_note' : 'description';
            };

            const closeReportModal = () => {
                reportModal.classList.add('hidden');
                reportModal.classList.remove('flex');
                reportModal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                setReportEditMode(false);
                activeReport = null;
            };

            const openReportModal = (report) => {
                activeReport = report;
                reportTitle.textContent =
                    report.title || 'Laporan Fasilitas';
                reportTenant.textContent =
                    `${report.tenant_name || 'Penghuni'} • Kamar ${report.room_number || '-'}`;
                reportCategory.textContent =
                    report.category_label || '-';
                reportStatus.textContent =
                    report.status_label || '-';
                reportUrgency.textContent =
                    report.urgency_label || '-';
                reportCreatedAt.textContent =
                    report.created_at_label || '-';
                reportDescription.textContent =
                    report.description || 'Tidak ada deskripsi.';
                reportTechnician.textContent =
                    report.technician_name || 'Belum ditentukan';
                reportNotes.textContent =
                    report.latest_notes || 'Belum ada catatan tindak lanjut.';
                editReportTitle.textContent =
                    report.title || 'Edit Laporan';
                editReportTenant.textContent =
                    `${report.tenant_name || 'Penghuni'} • Kamar ${report.room_number || '-'}`;
                editReportStatus.value =
                    report.status_value || 'pending';
                editReportTechnician.value =
                    report.technician_name || '';
                editReportNotes.value =
                    report.latest_notes || '';
                reportEditForm.action = report.update_url;
                if (report.photo_url) {
                    reportPhotoLink.href = report.photo_url;
                    reportPhotoLink.classList.remove('hidden');
                } else {
                    reportPhotoLink.classList.add('hidden');
                    reportPhotoLink.removeAttribute('href');
                }

                setReportEditMode(false);
                reportModal.classList.remove('hidden');
                reportModal.classList.add('flex');
                reportModal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            document.querySelectorAll('.detail-btn').forEach((button) => {
                button.addEventListener('click', () => {
                    try {
                        const report = decodeReport(
                            button.dataset.report
                        );
                        openReportModal(report);
                    } catch (error) {
                        console.error(
                            'Gagal membaca detail laporan:',
                            error
                        );
                    }
                });
            });

            document
                .getElementById('close-modal')
                .addEventListener('click', closeReportModal);
            document
                .getElementById('cancel-modal')
                .addEventListener('click', closeReportModal);
            document
                .getElementById('edit-report-button')
                .addEventListener('click', () => {
                    if (activeReport) {
                        setReportEditMode(true);
                    }
                });
            document
                .getElementById('cancel-edit-button')
                .addEventListener('click', () => {
                    setReportEditMode(false);
                });
            reportModal.addEventListener('click', (event) => {
                if (event.target === reportModal) {
                    closeReportModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }
                if (!maintenanceModal.classList.contains('hidden')) {
                    closeMaintenanceModal();
                }
                if (!reportModal.classList.contains('hidden')) {
                    closeReportModal();
                }
            });
        })();
    </script>
</body>
</html>