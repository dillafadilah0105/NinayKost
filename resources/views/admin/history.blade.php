<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">

    <title>Riwayat Laporan | NINAY KOST.ID</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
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
                        "on-primary-fixed-variant": "#623b48",
                        "surface-container": "#ffe9e3",
                        "on-primary": "#ffffff",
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
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        gutter: "1.25rem",
                        margin: "2rem",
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

        .maintenance-card {
            transition: opacity .2s ease, transform .2s ease;
        }

        .maintenance-card.hidden {
            display: none;
        }

        @media print {
            body {
                background: white !important;
            }

            header,
            nav,
            #btnExport,
            #searchInput,
            #filterBulan,
            .no-print {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }

            .maintenance-card {
                break-inside: avoid;
                box-shadow: none !important;
                border: 1px solid #eee !important;
            }
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">
    @php   
        $completedReports = collect($records ?? [])
            ->filter(fn ($record) => ($record['source'] ?? null) === 'report')
            ->sortByDesc('timestamp')
            ->values();

        $monthOptions = $completedReports
            ->filter(fn ($record) => !empty($record['month']) && $record['month'] !== 'tanpa-periode')
            ->unique('month')
            ->sortByDesc('timestamp')
            ->map(function ($record) {
                try {
                    $date = \Carbon\Carbon::createFromFormat(
                        'Y-m',
                        $record['month'],
                        'Asia/Jakarta'
                    );

                    return [
                        'value' => $record['month'],
                        'label' => $date->locale('id')->translatedFormat('F Y'),
                    ];
                } catch (\Throwable $e) {
                    return null;
                }
            })
            ->filter()
            ->values();

        $selectedMonth = $monthOptions->first()['value'] ?? 'all';
        $selectedMonthLabel = $monthOptions->first()['label'] ?? 'Semua Riwayat';

        $selectedMonthReports = $selectedMonth === 'all'
            ? $completedReports
            : $completedReports->where('month', $selectedMonth);

        $selectedMonthCost = (float) $selectedMonthReports->sum('cost');
        $selectedMonthCount = $selectedMonthReports->count();
        $allCompletedCost = (float) $completedReports->sum('cost');
        $allCompletedCount = $completedReports->count();
    @endphp


    {{-- HEADER --}}
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img
                    alt="Logo NINAY KOST.ID"
                    class="h-10 w-auto object-contain flex-shrink-0"
                    src="{{ asset('images/Icon1.png') }}"
                >
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1">
                        <span class="font-label-lg text-label-lg text-on-surface truncate">
                            NINAY KOST
                        </span>
                        <span class="px-1.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[10px] uppercase tracking-wide">
                            Admin
                        </span>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">
                        Riwayat Perawatan
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-space-xs">
                <button aria-label="Notifikasi" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors" type="button">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if (!empty($profilePhoto))
                        <img alt="Foto profil admin" class="w-8 h-8 rounded-full object-cover" src="{{ $profilePhoto }}">
                    @else
                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-semibold text-xs">
                            {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 w-full bg-background pt-16 pb-24 px-margin-mobile flex flex-col">
        <div class="flex flex-col w-full pb-6 space-y-4">
            <div class="relative overflow-hidden rounded-xl bg-surface-container-low p-4 shadow-sm">
                <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-secondary-container/40 blur-xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-col">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm w-fit mb-1.5">
                        <span class="material-symbols-outlined text-[14px]">
                            verified
                        </span>
                        <span>Rekap Arsip Pemeliharaan</span>
                    </div>
                    <h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">
                        Riwayat Perawatan Fasilitas
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                        Daftar seluruh laporan kerusakan fasilitas yang telah selesai ditangani.
                    </p>
                </div>
            </div>

            <!-- SUMMARY CARD -->
            <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-tertiary-fixed via-secondary-container to-surface-container p-4 shadow-sm">
                <div class="flex items-center justify-between pb-3 gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-surface/80 flex items-center justify-center text-primary shadow-sm flex-shrink-0">
                            <span class="material-symbols-outlined text-[18px]">
                                account_balance_wallet
                            </span>
                        </div>
                        <span class="font-label-lg text-label-lg text-on-tertiary-fixed font-semibold">
                            Ringkasan Operasional
                        </span>
                    </div>

                    <!-- BULAN -->
                    <span id="summaryPeriod" class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface/70 text-on-tertiary-container font-medium whitespace-nowrap">
                        Bulan {{ $selectedMonthLabel }}
                    </span>
                </div>

                <!-- SUMMARY ITEMS -->
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="flex flex-col p-3 rounded-lg bg-surface/90 shadow-sm backdrop-blur-sm">
                        <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] text-primary">
                                payments
                            </span>
                            Total Pengeluaran
                        </span>
                        <span id="summary-total-cost" class="font-headline-sm text-headline-sm text-on-surface mt-1 font-bold tracking-tight">
                            Rp {{ number_format($selectedMonthCost, 0, ',', '.') }}
                        </span>
                        <span class="font-label-sm text-[10px] text-tertiary mt-0.5">
                            Termasuk material &amp; jasa
                        </span>
                    </div>

                    <!-- SELESAI DIPERBAIKI -->
                    <div class="flex flex-col p-3 rounded-lg bg-surface/90 shadow-sm backdrop-blur-sm">
                        <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] text-primary">
                                task_alt
                            </span>
                            Selesai Diperbaiki
                        </span>
                        <span id="summary-completed-count" class="font-headline-sm text-headline-sm text-primary mt-1 font-bold">
                            {{ number_format($selectedMonthCount, 0, ',', '.') }} Laporan
                        </span>
                        <span class="font-label-sm text-[10px] text-tertiary mt-0.5">
                            Laporan tuntas ditangani
                        </span>
                    </div>
                </div>
            </div>

            <!-- FILTER AND SEARCH -->
            <div class="flex flex-col gap-2.5 pt-1">
                <div class="flex items-center justify-between gap-2">
                    <div class="relative flex-1">
                        <label class="sr-only" for="filterBulan">
                            Pilih Periode Bulan
                        </label>
                        <div class="flex items-center bg-surface-container-lowest rounded-lg shadow-sm px-3 py-2 text-on-surface">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant mr-2">
                                calendar_month
                            </span>
                            <select class="w-full bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer" id="filterBulan">
                                <option value="all">
                                    Semua Riwayat
                                </option>
                                @foreach ($monthOptions as $month)
                                    <option value="{{ $month['value'] }}" {{ $selectedMonth === $month['value'] ? 'selected' : '' }}>
                                        {{ $month['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- EXPORT -->
                    <button class="flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-secondary-container text-on-secondary-container hover:bg-primary-container transition-colors shadow-sm font-label-md text-label-md flex-shrink-0" id="btnExport" type="button">
                        <span class="material-symbols-outlined text-[18px]">
                            print
                        </span>
                        <span>Cetak PDF</span>
                    </button>
                </div>

                <!-- SEARCH -->
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-[18px] text-on-surface-variant">
                        search
                    </span>
                    <input class="w-full bg-surface-container-lowest rounded-lg py-2 pl-9 pr-3 font-body-sm text-body-sm text-on-surface placeholder:text-outline shadow-sm focus:outline-none focus:bg-surface-container-low transition-colors" id="searchInput" placeholder="Cari nama penghuni, fasilitas, teknisi, atau kategori..." type="text">
                </div>
            </div>

            <!-- SECTION LABEL -->
            <div class="flex items-center justify-between pt-1">
                <span class="font-label-lg text-label-lg text-on-surface font-semibold flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-primary">
                        history_edu
                    </span>
                    Daftar Perbaikan Selesai
                </span>
                <span class="font-label-sm text-label-sm text-on-surface-variant" id="resultCount">
                    {{ $completedReports->count() }} Data
                </span>
            </div>

            <!-- LIST CARDS -->
            <div class="flex flex-col gap-3" id="maintenanceList">
                @forelse ($completedReports as $record)
                    <article
                        class="maintenance-card rounded-xl bg-surface-container-lowest p-3.5 shadow-sm transition-all hover:shadow-md flex flex-col gap-2.5"
                        data-search="{{ $record['search'] ?? '' }}"
                        data-month="{{ $record['month'] ?? '' }}"
                        data-cost="{{ $record['cost'] ?? 0 }}"
                    >

                        <!-- CARD HEADER -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-surface-container-low flex items-center justify-center text-primary flex-shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">
                                        {{ $record['icon'] ?? 'build' }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <span class="font-label-sm text-[10px] uppercase font-bold tracking-wider text-secondary">
                                        {{ $record['category'] ?? 'Umum' }}
                                    </span>
                                    <h3 class="font-headline-sm text-headline-sm text-on-surface leading-tight break-words">
                                        {{ $record['title'] ?? 'Laporan Perbaikan' }}
                                    </h3>
                                </div>
                            </div>

                            <!-- STATUS -->
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#EAF2EC] text-[#405946] font-label-sm text-[11px] font-semibold flex-shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#405946]"></span>
                                Selesai
                            </span>
                        </div>
                        <div class="flex items-center gap-1 flex-wrap">
                            <span class="font-label-sm text-[10px] text-on-surface-variant">
                                {{ $record['tenant_name'] ?? 'Penghuni tidak diketahui' }}
                            </span>
                            @if (!empty($record['room_number']))
                                <span class="font-label-sm text-[10px] text-on-surface-variant">
                                    • Kamar {{ $record['room_number'] }}
                                </span>
                            @endif
                        </div>

                        <!-- TECHNICIAN AND DATE -->
                        <div class="flex items-center justify-between gap-2 text-on-surface-variant text-body-sm bg-surface-container-low/60 rounded-lg px-2.5 py-1.5">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="material-symbols-outlined text-[14px] flex-shrink-0">
                                    person
                                </span>
                                <span class="font-label-md text-label-md text-on-surface font-medium truncate">
                                    {{ $record['technician'] ?? 'Tidak dicatat' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <span class="material-symbols-outlined text-[14px]">
                                    calendar_today
                                </span>
                                <span class="font-label-md text-label-md">
                                    {{ $record['date'] ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- COST -->
                        <div class="flex items-center justify-between pt-1 gap-2">
                            <span class="font-label-sm text-label-sm text-outline">
                                Estimasi Biaya Perbaikan
                            </span>
                            <span class="font-label-lg text-label-lg font-bold text-on-surface">
                                {{ $record['cost_label'] ?? 'Rp 0' }}
                            </span>
                        </div>

                        <!-- DESCRIPTION -->
                        @if (!empty($record['description']))
                            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                {{ $record['description'] }}
                            </p>
                        @endif

                        <!-- HANDLING NOTES -->
                        @if (!empty($record['notes']))
                            <div class="rounded-lg bg-surface-container-low/60 px-3 py-2">
                                <p class="font-label-sm text-label-sm text-secondary font-semibold mb-0.5">
                                    Catatan Penanganan
                                </p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    {{ $record['notes'] }}
                                </p>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 px-4 text-center rounded-xl bg-surface-container-lowest shadow-sm">
                        <div class="w-14 h-14 rounded-full bg-secondary-container flex items-center justify-center text-primary mb-3">
                            <span class="material-symbols-outlined text-[28px]">
                                history
                            </span>
                        </div>
                        <p class="font-headline-sm text-headline-sm text-on-surface">
                            Belum Ada Riwayat
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Laporan yang sudah selesai ditangani akan muncul di halaman ini.
                        </p>
                    </div>
                @endforelse
            </div>
            <div class="hidden flex-col items-center justify-center py-10 px-4 text-center rounded-xl bg-surface-container-lowest shadow-sm" id="emptyNotice">
                <div class="w-14 h-14 rounded-full bg-secondary-container flex items-center justify-center text-primary mb-3">
                    <span class="material-symbols-outlined text-[28px]">
                        search_off
                    </span>
                </div>
                <p class="font-headline-sm text-headline-sm text-on-surface">
                    Data Tidak Ditemukan
                </p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Coba gunakan kata kunci pencarian yang lain.
                </p>
            </div>

            <!-- FOOTER NOTE -->
            <div class="mt-2 p-3 rounded-xl bg-surface-container-high/60 flex items-start gap-2.5">
                <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">
                    info
                </span>
                <div class="flex flex-col text-on-surface-variant font-body-sm text-body-sm leading-relaxed">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">
                        Informasi Riwayat:
                    </span>
                    Halaman ini hanya menampilkan laporan penghuni yang telah selesai ditangani oleh pengelola kost.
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


    <!-- JAVASCRIPT -->
    <script>
        (() => {

            const searchInput = document.getElementById('searchInput');
            const cards = Array.from(
                document.querySelectorAll('.maintenance-card')
            );

            const emptyNotice = document.getElementById('emptyNotice');
            const btnExport = document.getElementById('btnExport');
            const filterBulan = document.getElementById('filterBulan');
            const resultCount = document.getElementById('resultCount');
            const summaryPeriod = document.getElementById('summaryPeriod');
            const summaryTotalCost = document.getElementById('summary-total-cost');
            const summaryCompletedCount = document.getElementById('summary-completed-count');

            // Data ringkasan per bulan hanya berasal dari laporan penghuni
            // yang telah selesai ditangani.
            const monthlySummary = {};

            cards.forEach(card => {

                const month = card.dataset.month;

                if (!month || month === 'tanpa-periode') {
                    return;
                }
                if (!monthlySummary[month]) {
                    monthlySummary[month] = {
                        count: 0,
                        cost: 0
                    };
                }

                monthlySummary[month].count++;

                // Nilai biaya dikirim dari server melalui data-cost.
                monthlySummary[month].cost +=
                    Number(card.dataset.cost || 0);

            });

            // Ringkasan semua laporan selesai.
            const allSummary = {
                count: cards.length,
                cost: Object.values(monthlySummary).reduce(
                    (total, item) => total + item.cost,
                    0
                )
            };

            const moneyFormatter = new Intl.NumberFormat('id-ID');
            const numberFormatter = new Intl.NumberFormat('id-ID');

            // Perbarui ringkasan sesuai bulan yang dipilih.
            const updateSummary = () => {
                const selectedMonth = filterBulan.value;
                let summary;

                if (selectedMonth === 'all') {
                    summary = allSummary;
                    summaryPeriod.textContent = 'Semua Riwayat';
                } else {
                    summary = monthlySummary[selectedMonth] || {
                        count: 0,
                        cost: 0
                    };
                    const selectedOption =
                        filterBulan.options[filterBulan.selectedIndex];
                    summaryPeriod.textContent =
                        'Bulan ' + selectedOption.textContent.trim();
                }
                summaryTotalCost.textContent =
                    'Rp ' + moneyFormatter.format(summary.cost || 0);
                summaryCompletedCount.textContent =
                    numberFormatter.format(summary.count || 0) + ' Laporan';
            };

            // Filter laporan berdasarkan bulan dan pencarian.
            const filterCards = () => {
                const selectedMonth = filterBulan.value;
                const query = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;
                cards.forEach(card => {
                    const content = (
                        card.getAttribute('data-search') || ''
                    ).toLowerCase();
                    const cardMonth =
                        card.getAttribute('data-month') || '';
                    const matchesMonth =
                        selectedMonth === 'all' ||
                        cardMonth === selectedMonth;
                    const matchesSearch =
                        content.includes(query);
                    if (matchesMonth && matchesSearch) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                resultCount.textContent =
                    numberFormatter.format(visibleCount) + ' Data';
                if (visibleCount === 0) {
                    emptyNotice.classList.remove('hidden');
                    emptyNotice.classList.add('flex');
                } else {
                    emptyNotice.classList.add('hidden');
                    emptyNotice.classList.remove('flex');
                }
            };

            // Pencarian langsung.
            if (searchInput) {
                searchInput.addEventListener('input', filterCards);
            }

            if (filterBulan) {
                filterBulan.addEventListener('change', () => {
                    updateSummary();
                    filterCards();
                });
            }

            // Cetak PDF menggunakan print browser.
            if (btnExport) {
                btnExport.addEventListener('click', () => {
                    const originalText = btnExport.innerHTML;
                    btnExport.innerHTML = `
                        <span class="material-symbols-outlined text-[18px] animate-spin">
                            refresh
                        </span>
                        <span>Menyiapkan...</span> `;
                    btnExport.disabled = true;

                    setTimeout(() => {
                        btnExport.innerHTML = originalText;
                        btnExport.disabled = false;
                        window.print();
                    }, 500);
                });
            }

            updateSummary();
            filterCards();
        })();
    </script>
</body>
</html>
