<!DOCTYPE html>
<html class="h-full" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Detail Laporan - NINAY KOST.ID</title>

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
                        tertiary: '#675d52',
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
                        background: '#fff8f6',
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
                        'surface-container': '#ffe9e3',
                        'inverse-on-surface': '#ffede8',
                        outline: '#827477',
                        secondary: '#685b5f',
                        surface: '#fff8f6',
                        'inverse-surface': '#3e2c27',
                        'on-secondary-fixed-variant': '#504348',
                        'secondary-fixed-dim': '#d4c2c7',
                        error: '#ba1a1a',
                        'on-primary-fixed-variant': '#623b48',
                        'on-primary': '#ffffff',
                        'on-primary-container': '#613a47',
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

        .form-control {
            width: 100%;
            background-color: #fff1ed;
            color: #271813;
            transition: background-color 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            background-color: #ffffff;
        }

        #photo-modal {
            -webkit-tap-highlight-color: transparent;
        }

        #photo-modal img {
            max-height: 82dvh;
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    {{-- HEADER --}}
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img
                    src="{{ asset('images/Icon1.png') }}"
                    alt="Logo NINAY KOST.ID"
                    class="h-10 w-auto object-contain flex-shrink-0"
                >
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1">
                        <span class="font-label-lg text-label-lg text-on-surface truncate">
                            NINAY KOST
                        </span>
                        <span class="px-1.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[10px] uppercase tracking-wide">
                            Putri
                        </span>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">
                        Data Laporan
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-space-xs">
                <button aria-label="Bantuan dan pengumuman" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors" type="button">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if ($profilePhoto)
                        <img src="{{ $profilePhoto }}" alt="Foto profil admin" class="w-8 h-8 rounded-full object-cover">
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

            <!-- HEADING SECTION -->
            <div class="flex flex-col gap-1 pt-1">
                <div class="inline-flex items-center gap-1.5 self-start px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">
                        build_circle
                    </span>
                    <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">
                        Tindak Lanjut Admin
                    </span>
                </div>

                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">
                    Kelola Data Laporan &amp; Tindak Lanjut
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Tinjau kerusakan fasilitas dan perbarui status penanganan perbaikan.
                </p>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if (session('success'))
                <div class="rounded-xl bg-secondary-container px-4 py-3 flex items-center gap-2 text-on-surface">
                    <span class="material-symbols-outlined text-primary">
                        check_circle
                    </span>
                    <span class="font-body-sm text-body-sm">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            <!-- VALIDATION ERRORS  -->
            @if ($errors->any())
                <div class="rounded-xl bg-error-container p-3 text-on-error-container">
                    <p class="font-label-md text-label-md font-semibold mb-1">
                        Periksa kembali formulir penanganan.
                    </p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="font-body-sm text-body-sm">
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- DETAIL LAPORAN CARD -->
            <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col">

                <!-- HEADER CARD-->
                <div class="p-space-md bg-surface-container-low flex items-start justify-between gap-space-sm">
                    <div class="flex items-center gap-space-sm min-w-0">
                        <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed flex-shrink-0">
                            <span class="font-label-lg text-label-lg font-semibold">
                                {{ $tenantInitials }}
                            </span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-lg text-label-lg text-on-surface truncate">
                                {{ $tenantName }}
                            </span>
                            <div class="flex items-center gap-1.5 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[14px]">
                                    meeting_room
                                </span>
                                <span class="font-body-sm text-body-sm font-medium">
                                    Kamar {{ $roomNumber }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm flex-shrink-0 font-medium">
                        Urgensi: {{ $urgencyLabel }}
                    </span>
                </div>

                <!-- BODY CARD -->
                <div class="p-space-md flex flex-col space-y-space-md">
                    <div>
                        <div class="flex items-center gap-1.5 text-primary mb-1">
                            <span class="material-symbols-outlined text-[18px]">
                                {{ $categoryIcon }}
                            </span>
                            <span class="font-label-md text-label-md uppercase tracking-wider font-semibold">
                                Kategori {{ $categoryLabel }}
                            </span>
                        </div>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface leading-snug">
                            {{ $report->title }}
                        </h2>
                        <div class="flex items-center gap-1 mt-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px]">
                                calendar_today
                            </span>
                            <span class="font-body-sm text-body-sm">
                                {{ $createdAtLabel }}
                            </span>
                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="p-space-md rounded-xl bg-surface-container-low text-on-surface">
                        <p class="font-label-sm text-label-sm text-on-surface-variant mb-1 font-semibold uppercase tracking-wider">
                            Deskripsi Masalah
                        </p>
                        <p class="font-body-md text-body-md text-on-surface italic whitespace-pre-line">
                            “{{ $report->description }}”
                        </p>
                    </div>
                    <div class="flex flex-col space-y-1.5">
                        <span class="font-label-md text-label-md text-on-surface font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-on-surface-variant">
                                image
                            </span>
                            Foto Bukti Kerusakan
                        </span>
                        @if ($photoUrl)
                            <button
                                type="button"
                                id="open-photo-modal"
                                class="relative w-full h-48 rounded-xl overflow-hidden bg-surface-container-high shadow-sm group text-left"
                            >
                                <img
                                    class="w-full h-full object-cover"
                                    src="{{ $photoUrl }}"
                                    alt="Foto bukti kerusakan laporan {{ $report->title }}"
                                >
                                <div class="absolute bottom-2 right-2 px-2.5 py-1 rounded-full bg-inverse-surface/80 backdrop-blur text-inverse-on-surface font-label-sm text-label-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">
                                        zoom_in
                                    </span>
                                    <span>
                                        Ketuk untuk perbesar
                                    </span>
                                </div>
                            </button>
                        @else
                            <div class="relative w-full h-48 rounded-xl overflow-hidden bg-surface-container-high flex flex-col items-center justify-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[32px]">
                                    image_not_supported
                                </span>
                                <span class="font-body-sm text-body-sm mt-1">
                                    Tidak ada foto bukti kerusakan
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ADMIN ACTION FORM -->
            <form
                action="{{ route('admin.process.update', $report->id) }}"
                method="POST"
                class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col space-y-space-md"
                id="form-tindak-lanjut"
            >

                @csrf
                @method('PATCH')

                <div class="flex items-center gap-2 pb-1">
                    <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
                        <span class="material-symbols-outlined text-[18px]">
                            tune
                        </span>
                    </div>
                    <div>
                        <h3 class="font-label-lg text-label-lg text-on-surface">
                            Formulir Penanganan
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Ubah progres kerja lapangan dan informasi teknisi
                        </p>
                    </div>
                </div>

                <!-- STATUS -->
                <div class="flex flex-col space-y-2">
                    <label class="font-label-lg text-label-lg text-on-surface">
                        Status Pengerjaan <span class="text-error">*</span>
                    </label>
                    @php
                        $selectedStatus = old('status', $status['value']);
                    @endphp
                    <div class="grid grid-cols-3 gap-2">

                        <!-- MENUNGGU -->
                        <label class="cursor-pointer">
                            <input
                                class="sr-only peer"
                                name="status"
                                type="radio"
                                value="pending"
                                @checked($selectedStatus === 'pending')
                            >
                            <div class="py-2.5 px-2 rounded-xl text-center bg-surface-container flex flex-col items-center justify-center gap-1 text-on-surface-variant peer-checked:bg-secondary-container peer-checked:text-on-secondary-container peer-checked:font-semibold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[20px]">
                                    hourglass_top
                                </span>
                                <span class="font-label-sm text-label-sm">
                                    Menunggu
                                </span>
                            </div>
                        </label>

                        <!-- DIPROSES -->
                        <label class="cursor-pointer">
                            <input
                                class="sr-only peer"
                                name="status"
                                type="radio"
                                value="processing"
                                @checked($selectedStatus === 'processing')
                            >
                            <div class="py-2.5 px-2 rounded-xl text-center bg-surface-container flex flex-col items-center justify-center gap-1 text-on-surface-variant peer-checked:bg-primary-container peer-checked:text-on-primary-container peer-checked:font-semibold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">
                                    sync
                                </span>
                                <span class="font-label-sm text-label-sm">
                                    Diproses
                                </span>
                            </div>
                        </label>

                        <!-- SELESAI -->
                        <label class="cursor-pointer">
                            <input
                                class="sr-only peer"
                                name="status"
                                type="radio"
                                value="completed"
                                @checked($selectedStatus === 'completed')
                            >
                            <div class="py-2.5 px-2 rounded-xl text-center bg-surface-container flex flex-col items-center justify-center gap-1 text-on-surface-variant peer-checked:bg-tertiary-fixed peer-checked:text-on-tertiary-fixed peer-checked:font-semibold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[20px]">
                                    task_alt
                                </span>
                                <span class="font-label-sm text-label-sm">
                                    Selesai
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                 <!-- TENISI  -->
                <div class="flex flex-col space-y-1.5">
                    <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="teknisi">
                        <span>
                            Nama Teknisi / Tukang
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">
                            Wajib diisi
                        </span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[20px] pointer-events-none">
                            engineering
                        </span>
                        <input
                            class="form-control pl-10 pr-3.5 py-2.5 rounded-lg font-body-md text-body-md focus:bg-surface-container-lowest transition-colors"
                            id="teknisi"
                            name="technician_name"
                            maxlength="255"
                            placeholder="Masukkan nama teknisi yang ditugaskan"
                            required
                            type="text"
                            value="{{ old('technician_name', $latestUpdate?->technician_name) }}"
                        >
                    </div>
                </div>

                <!-- REPAIR NOTES -->
                <div class="flex flex-col space-y-1.5">
                    <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="catatan">
                        <span>
                            Catatan Perbaikan
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">
                            Riwayat tindakan
                        </span>
                    </label>

                    <textarea
                        class="form-control w-full p-3 rounded-lg font-body-md text-body-md focus:bg-surface-container-lowest resize-none transition-colors"
                        id="catatan"
                        name="notes"
                        placeholder="Tuliskan catatan kemajuan atau komponen yang diganti..."
                        rows="3"
                    >{{ old('notes', $latestUpdate?->notes) }}</textarea>
                </div>

                <!-- ESTIMATED COST -->
                <div class="flex flex-col space-y-1.5">
                    <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="biaya">
                        <span>
                            Perkiraan Biaya
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">
                            Opsional
                        </span>
                    </label>
                    @php
                        $currentCost = old(
                            'estimated_cost',
                            $latestUpdate?->estimated_cost
                        );
                    @endphp
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-on-surface-variant font-label-md text-label-md pointer-events-none font-semibold">
                            Rp
                        </span>
                        <input
                            class="form-control pl-11 pr-3.5 py-2.5 rounded-lg font-body-md text-body-md focus:bg-surface-container-lowest transition-colors"
                            id="biaya"
                            name="estimated_cost"
                            inputmode="numeric"
                            placeholder="0"
                            type="text"
                            value="{{ $currentCost !== null && $currentCost !== '' ? number_format((float) $currentCost, 0, ',', '.') : '' }}"
                        >
                    </div>
                </div>

                <!-- SUBMIT BUTTON AND INFO -->
                <div class="pt-2 flex flex-col space-y-3">
                    <button class="w-full py-3 px-4 rounded-xl bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-sm hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 disabled:opacity-60" id="btn-submit" type="submit">
                        <span class="material-symbols-outlined text-[20px]" id="submit-icon" style="font-variation-settings: 'FILL' 1;">
                            check_circle
                        </span>
                        <span id="submit-text">
                            Simpan Perubahan
                        </span>
                    </button>
                    <div class="p-3 rounded-xl bg-surface-container-low flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-primary flex-shrink-0 mt-0.5">
                            info
                        </span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Perubahan status yang disimpan akan langsung diperbarui di akun penghuni.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </main>

    @if ($photoUrl)
        <div id="photo-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4" aria-hidden="true">
            <button type="button" id="close-photo-modal" aria-label="Tutup foto" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 text-white flex items-center justify-center">
                <span class="material-symbols-outlined">
                    close
                </span>
            </button>
            <img
                src="{{ $photoUrl }}"
                alt="Foto bukti kerusakan"
                class="max-w-full object-contain rounded-lg shadow-xl"
            >
        </div>
    @endif

    <!-- SUCCESS TOAST -->
    @if (session('success'))
        <div class="fixed bottom-20 left-4 right-4 z-40" id="toast-success">
            <div class="mx-auto max-w-sm rounded-xl bg-inverse-surface text-inverse-on-surface p-3.5 shadow-md flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-[20px]">
                        check_circle
                    </span>
                    <span class="font-body-sm text-body-sm">
                        {{ session('success') }}
                    </span>
                </div>

                <button
                    class="text-inverse-on-surface/70 hover:text-inverse-on-surface"
                    onclick="document.getElementById('toast-success')?.remove()"
                    type="button"
                >
                    <span class="material-symbols-outlined text-[18px]">
                        close
                    </span>
                </button>
            </div>
        </div>
    @endif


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


    {{-- PAGE INTERACTIONS --}}
    <script>
        (() => {
            //Format biaya dengan pemisah ribuan Indonesia. Controller akan menghapus titik sebelum validasi.
            const costInput = document.getElementById('biaya');

            if (costInput) {
                costInput.addEventListener('input', () => {
                    const digits = costInput.value.replace(/\D/g, '');

                    costInput.value = digits
                        ? new Intl.NumberFormat('id-ID').format(Number(digits))
                        : '';
                });
            }

            // Loading state tombol simpan.
            const form = document.getElementById('form-tindak-lanjut');
            const submitButton = document.getElementById('btn-submit');
            const submitText = document.getElementById('submit-text');
            const submitIcon = document.getElementById('submit-icon');

            if (form && submitButton) {
                form.addEventListener('submit', () => {
                    if (!form.reportValidity()) {
                        return;
                    }

                    submitButton.disabled = true;

                    submitText.textContent = 'Menyimpan...';

                    submitIcon.textContent = 'refresh';
                    submitIcon.classList.add('animate-spin');
                });
            }

            // Modal foto bukti kerusakan.
            const photoModal = document.getElementById('photo-modal');
            const openPhotoButton = document.getElementById('open-photo-modal');
            const closePhotoButton = document.getElementById('close-photo-modal');

            const closePhotoModal = () => {
                if (!photoModal) {
                    return;
                }

                photoModal.classList.add('hidden');
                photoModal.classList.remove('flex');

                photoModal.setAttribute('aria-hidden', 'true');
            };

            if (photoModal && openPhotoButton) {
                openPhotoButton.addEventListener('click', () => {
                    photoModal.classList.remove('hidden');
                    photoModal.classList.add('flex');

                    photoModal.setAttribute('aria-hidden', 'false');
                });
            }

            if (closePhotoButton) {
                closePhotoButton.addEventListener(
                    'click',
                    closePhotoModal
                );
            }

            if (photoModal) {
                photoModal.addEventListener('click', (event) => {
                    if (event.target === photoModal) {
                        closePhotoModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closePhotoModal();
                    }
                });
            }

            // Toast sukses menghilang otomatis.
            const toast = document.getElementById('toast-success');

            if (toast) {
                window.setTimeout(() => {
                    toast.remove();
                }, 4000);
            }
        })();
    </script>
</body>
</html>
