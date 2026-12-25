
<!DOCTYPE html>
<html class="h-full" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Formulir Laporan | NINAY KOST.ID</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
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
                        'on-primary-fixed-variant': '#623b48',
                        'surface-container': '#ffe9e3',
                        outline: '#827477',
                        secondary: '#685b5f',
                        surface: '#fff8f6',
                        'inverse-surface': '#3e2c27',
                        'on-secondary-fixed-variant': '#504348',
                        'secondary-fixed-dim': '#d4c2c7',
                        error: '#ba1a1a',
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
                        'headline-lg-mobile': [
                            '24px',
                            {
                                lineHeight: '32px',
                                fontWeight: '600'
                            }
                        ],

                        'headline-xl-mobile': [
                            '28px',
                            {
                                lineHeight: '36px',
                                fontWeight: '700'
                            }
                        ],

                        'body-md': [
                            '14px',
                            {
                                lineHeight: '20px',
                                fontWeight: '400'
                            }
                        ],

                        'label-md': [
                            '12px',
                            {
                                lineHeight: '16px',
                                fontWeight: '500'
                            }
                        ],

                        'body-sm': [
                            '12px',
                            {
                                lineHeight: '16px',
                                fontWeight: '400'
                            }
                        ],

                        'label-lg': [
                            '14px',
                            {
                                lineHeight: '20px',
                                fontWeight: '600'
                            }
                        ],

                        'label-sm': [
                            '11px',
                            {
                                lineHeight: '14px',
                                fontWeight: '500'
                            }
                        ]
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

        input,
        textarea,
        button {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .form-field {
            width: 100%;
            background: #ffffff;
            color: #271813;
            font-size: 14px;
            line-height: 20px;
            border: 1px solid #eadde0;
            border-radius: 10px;
            padding: 12px 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-field:focus {
            border-color: #b97f91;
            box-shadow: 0 0 0 3px rgba(217, 166, 181, 0.2);
        }

        .form-field::placeholder {
            color: #aa9ba0;
        }

        .category-option input:checked + .category-card {
            background: #d9a6b5;
            color: #613a47;
            border-color: #d9a6b5;
        }

        .urgency-option input:checked + .urgency-card {
            border-color: #c58b9d;
            background: #f1dee3;
            box-shadow: 0 0 0 1px #c58b9d;
        }

        .urgency-option.urgent input:checked + .urgency-card {
            border-color: #e6a18e;
            background: #ffdacf;
            box-shadow: 0 0 0 1px #e6a18e;
        }

        .upload-zone.dragging {
            background: #ffe2da;
            border-color: #b97f91;
        }

        .error-text {
            color: #ba1a1a;
            font-size: 12px;
            line-height: 18px;
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <img
                    src="{{ asset('images/Icon1.png') }}"
                    alt="Logo NINAY KOST.ID"
                    class="h-10 w-auto object-contain flex-shrink-0"
                >
                <div class="flex flex-col min-w-0">
                    <span class="text-sm font-bold text-on-surface tracking-tight">
                        NINAY KOST.ID
                    </span>
                    <span class="text-[10px] text-on-surface-variant">
                        Penghuni
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" aria-label="Notifikasi" class="w-10 h-10 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[21px]">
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

    <!-- Main -->
    <main class="flex-1 w-full bg-background pt-20 pb-28 px-margin-mobile">
        <div class="flex flex-col w-full max-w-2xl mx-auto pb-8">
            <!-- Success Alert -->
            @if (session('success'))
                <div id="alert-banner" class="w-full mb-4 bg-[#eaf2ec] text-[#33533b] p-3.5 rounded-xl flex items-start justify-between shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-[#d2e7d7] text-[#2d4934] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">
                                check_circle
                            </span>
                        </div>
                        <p class="font-body-sm leading-snug">
                            <strong class="font-semibold block sm:inline">
                                Laporan Terkirim!
                            </strong>
                            {{ session('success') }}
                        </p>
                    </div>
                    <button type="button" aria-label="Tutup notifikasi" onclick="document.getElementById('alert-banner').remove()" class="text-[#33533b] p-1 -mr-1 rounded-lg hover:bg-[#d8ebd9] transition-colors" >
                        <span class="material-symbols-outlined text-[18px]">
                            close
                        </span>
                    </button>
                </div>
            @endif

            <!-- General Error -->
            @if ($errors->has('room'))
                <div class="mb-4 p-3.5 rounded-xl bg-[#ffefed] text-[#8f3027] border border-[#f5d0ca] flex gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0">
                        info
                    </span>
                    <p class="text-sm">
                        {{ $errors->first('room') }}
                    </p>
                </div>
            @endif

            <div class="mb-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-primary-container"></span>
                    <span class="text-[11px] font-semibold text-primary tracking-wider uppercase">
                        Ninay Care Service
                    </span>
                </div>
                <h1 class="text-headline-lg-mobile text-on-surface">
                    Formulir Laporan Kerusakan
                </h1>
                <p class="text-body-md text-on-surface-variant mt-1">
                    Isi detail kerusakan fasilitas kos yang perlu diperbaiki.
                </p>

                @if ($activeRoom)
                    <div class="mt-3 inline-flex items-center gap-2 bg-secondary-container text-on-primary-container px-3 py-2 rounded-lg">
                        <span class="material-symbols-outlined text-[18px]">
                            meeting_room
                        </span>
                        <span class="text-xs font-semibold">
                            Laporan untuk Kamar {{ $activeRoom->room_number }}
                        </span>
                    </div>
                @else
                    <div class="mt-3 p-3 bg-[#ffefed] text-[#8f3027] rounded-lg text-sm">
                        Data kamar aktif tidak ditemukan. Hubungi pengelola sebelum membuat laporan.
                    </div>
                @endif
            </div>

            <!-- Form Card -->
            <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm">
                <form
                    action="{{ route('tenant.reports.store') }}"
                    method="POST"
                    id="form-laporan"
                    data-upload-url="{{ route('tenant.reports.photo-upload-url') }}"
                    class="flex flex-col gap-5">
                    @csrf
                    <input
                        type="hidden"
                        name="photo_path"
                        id="photo-path-input"
                        value="{{ old('photo_path') }}"
                    >

                    <!-- Judul Laporan -->
                    <div class="flex flex-col gap-1.5">
                        <label for="judul-laporan" class="text-label-lg text-on-surface flex items-center justify-between">
                            <span>Judul Laporan</span>
                            <span class="text-xs text-primary">
                                *Wajib
                            </span>
                        </label>

                        <input
                            type="text"
                            id="judul-laporan"
                            name="judul"
                            value="{{ old('judul') }}"
                            placeholder="Contoh: AC Kamar Tidak Dingin"
                            maxlength="255"
                            required
                            class="form-field @error('judul') border-red-400 @enderror"
                        >

                        <p class="text-body-sm text-on-surface-variant">
                            Tuliskan kendala singkat dan nomor area (misal: Kamar 12).
                        </p>
                        @error('judul')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="flex flex-col gap-2">
                        <label class="text-label-lg text-on-surface">
                            Kategori Fasilitas
                        </label>
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                            
                            <!-- Air -->
                            <label class="category-option cursor-pointer">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="air"
                                    class="sr-only"
                                    {{ old('kategori', 'air') === 'air' ? 'checked' : '' }}
                                >
                                <div class="category-card min-h-[76px] p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-center flex flex-col items-center justify-center gap-1 border border-transparent transition-all">
                                    <span class="material-symbols-outlined text-[21px]">
                                        water_drop
                                    </span>
                                    <span class="text-label-sm font-semibold">
                                        Air
                                    </span>
                                </div>
                            </label>
                            
                            <!-- Listrik -->
                            <label class="category-option cursor-pointer">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="listrik"
                                    class="sr-only"
                                    {{ old('kategori') === 'listrik' ? 'checked' : '' }}
                                >
                                <div class="category-card min-h-[76px] p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-center flex flex-col items-center justify-center gap-1 border border-transparent transition-all">
                                    <span class="material-symbols-outlined text-[21px]">
                                        bolt
                                    </span>
                                    <span class="text-label-sm font-semibold">
                                        Listrik
                                    </span>
                                </div>
                            </label>
                            
                            <!-- Elektronik -->
                            <label class="category-option cursor-pointer">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="elektronik"
                                    class="sr-only"
                                    {{ old('kategori') === 'elektronik' ? 'checked' : '' }}
                                >
                                <div class="category-card min-h-[76px] p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-center flex flex-col items-center justify-center gap-1 border border-transparent transition-all">
                                    <span class="material-symbols-outlined text-[21px]">
                                        devices
                                    </span>
                                    <span class="text-label-sm font-semibold">
                                        Elektronik
                                    </span>
                                </div>
                            </label>
                            
                            <!-- WiFi -->
                            <label class="category-option cursor-pointer">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="wifi"
                                    class="sr-only"
                                    {{ old('kategori') === 'wifi' ? 'checked' : '' }}
                                >
                                <div class="category-card min-h-[76px] p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-center flex flex-col items-center justify-center gap-1 border border-transparent transition-all">
                                    <span class="material-symbols-outlined text-[21px]">
                                        wifi
                                    </span>
                                    <span class="text-label-sm font-semibold">
                                        WiFi
                                    </span>
                                </div>
                            </label>

                            <!-- Sanitasi -->
                            <label class="category-option cursor-pointer col-span-2 sm:col-span-1">
                                <input
                                    type="radio"
                                    name="kategori"
                                    value="sanitasi"
                                    class="sr-only"
                                    {{ old('kategori') === 'sanitasi' ? 'checked' : '' }}
                                >

                                <div class="category-card min-h-[76px] p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant text-center flex flex-col items-center justify-center gap-1 border border-transparent transition-all">
                                    <span class="material-symbols-outlined text-[21px]">
                                        cleaning_services
                                    </span>

                                    <span class="text-label-sm font-semibold">
                                        Sanitasi
                                    </span>
                                </div>
                            </label>

                        </div>
                        @error('kategori')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Urgensi -->
                    <div class="flex flex-col gap-2">
                        <label class="text-label-lg text-on-surface">
                            Tingkat Urgensi
                        </label>
                        <div class="grid grid-cols-2 gap-2.5">

                            <!-- Normal -->
                            <label class="urgency-option cursor-pointer">
                                <input
                                    type="radio"
                                    name="urgensi"
                                    value="normal"
                                    class="sr-only"
                                    {{ old('urgensi', 'normal') === 'normal' ? 'checked' : '' }}
                                >
                                <div class="urgency-card h-full p-3 rounded-xl bg-surface-container-low text-on-surface flex flex-col gap-1 border border-transparent transition-all">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-label-sm">
                                            Biasa
                                        </span>
                                        <span class="material-symbols-outlined text-[18px] text-primary">
                                            schedule
                                        </span>
                                    </div>
                                    <p class="text-label-lg mt-0.5">
                                        Normal
                                    </p>
                                    <p class="text-body-sm text-on-surface-variant">
                                        Diproses dalam 1x24 jam kerja
                                    </p>
                                </div>
                            </label>

                            <!-- Darurat -->
                            <label class="urgency-option urgent cursor-pointer">
                                <input
                                    type="radio"
                                    name="urgensi"
                                    value="urgent"
                                    class="sr-only"
                                    {{ old('urgensi') === 'urgent' ? 'checked' : '' }}
                                >
                                <div class="urgency-card h-full p-3 rounded-xl bg-surface-container-low text-on-surface flex flex-col gap-1 border border-transparent transition-all">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2 py-0.5 rounded-full bg-[#ffdad6] text-[#93000a] text-label-sm font-semibold">
                                            Prioritas
                                        </span>
                                        <span class="material-symbols-outlined text-[18px] text-error">
                                            warning
                                        </span>
                                    </div>
                                    <p class="text-label-lg mt-0.5">
                                        Darurat
                                    </p>
                                    <p class="text-body-sm text-on-surface-variant">
                                        Penanganan segera (≤ 2 jam)
                                    </p>
                                </div>
                            </label>
                        </div>
                        @error('urgensi')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="flex flex-col gap-1.5">
                        <label for="deskripsi-laporan" class="text-label-lg text-on-surface">
                            Deskripsi Kerusakan
                        </label>
                        <textarea
                            id="deskripsi-laporan"
                            name="deskripsi"
                            rows="4"
                            maxlength="5000"
                            placeholder="Jelaskan secara singkat kronologi kerusakan, posisi tepat, atau tanda-tanda yang tampak agar tim teknisi siap membawa peralatan yang pas..."
                            class="form-field resize-none"
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto -->
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-label-lg text-on-surface">
                                Unggah Foto Kerusakan
                            </label>
                            <span class="text-body-sm text-on-surface-variant">
                                Otomatis dikompres
                            </span>
                        </div>

                        <!-- Upload Zone -->
                        <label for="file-input" id="upload-zone" class="upload-zone relative w-full bg-surface-container-low rounded-xl border-2 border-dashed border-[#ead5da] p-5 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-container transition-colors">
                            <input type="file" id="file-input" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only">
                            <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-primary mb-2 shadow-sm">
                                <span class="material-symbols-outlined text-[24px]">
                                    add_a_photo
                                </span>
                            </div>
                            <span class="text-label-md text-on-surface font-semibold">
                                Sentuh atau Tarik Foto ke Sini
                            </span>
                            <span class="text-body-sm text-on-surface-variant mt-1">
                                Mendukung format JPG, JPEG, PNG, dan WEBP
                            </span>
                            <span class="text-[11px] text-on-surface-variant mt-1">
                                Maks. 20 MB sebelum kompresi · Hasil maks. 2,5 MB
                            </span>
                        </label>

                        <!-- File Preview -->
                        <div id="file-preview" class="hidden bg-surface-container-low rounded-xl p-2.5 items-center justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-14 h-14 rounded-lg overflow-hidden shrink-0 bg-surface-container flex items-center justify-center">
                                    <img id="preview-image" src="" alt="Pratinjau foto laporan" class="hidden w-full h-full object-cover">
                                    <span id="preview-icon" class="material-symbols-outlined text-2xl text-primary">
                                        image
                                    </span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span id="preview-name" class="text-label-md text-on-surface truncate font-semibold"></span>
                                    <span id="preview-size" class="text-body-sm text-on-surface-variant"></span>
                                    <span class="text-label-sm text-[#405946] flex items-center gap-0.5 mt-0.5">
                                        <span class="material-symbols-outlined text-[13px]">
                                            check
                                        </span>
                                        Siap diunggah
                                    </span>
                                </div>
                            </div>
                            <button
                                type="button"
                                id="remove-photo"
                                aria-label="Hapus foto"
                                class="w-8 h-8 rounded-full bg-surface-container-lowest text-on-surface-variant flex items-center justify-center hover:text-error transition-colors shrink-0 shadow-sm"
                            >
                                <span class="material-symbols-outlined text-[18px]">
                                    delete
                                </span>
                            </button>
                        </div>
                        <p id="file-error" class="hidden error-text" role="alert"></p>
                        @error('photo_path')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="pt-1">
                        <button
                            type="submit"
                            id="submit-button"
                            @disabled(!$activeRoom)
                            class="w-full py-3.5 px-4 rounded-xl bg-primary-container text-on-primary-container font-label-lg shadow-sm hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span id="submit-icon" class="material-symbols-outlined text-[20px]">
                                send
                            </span>
                            <span id="submit-text">
                                Kirim Laporan
                            </span>
                        </button>
                    </div>

                    <!-- Footer Note -->
                    <div class="p-3 bg-surface-container-low rounded-xl flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5">
                            sentiment_satisfied
                        </span>
                        <p class="text-body-sm text-on-surface-variant leading-relaxed">
                            <strong class="text-label-sm text-on-surface">
                                Catatan Pengelola:
                            </strong>
                            Laporan darurat akan segera ditindaklanjuti dalam waktu maksimal 2 jam oleh tim pengelola kos Ninay. Kenyamanan dan keamanan Anda adalah prioritas kami.
                        </p>
                    </div>
                </form>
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

    <script>
        (() => {
            const fileInput = document.getElementById('file-input');
            const uploadZone = document.getElementById('upload-zone');
            const preview = document.getElementById('file-preview');

            const previewImage = document.getElementById('preview-image');
            const previewIcon = document.getElementById('preview-icon');
            const previewName = document.getElementById('preview-name');
            const previewSize = document.getElementById('preview-size');

            const removeButton = document.getElementById('remove-photo');
            const fileError = document.getElementById('file-error');

            const form = document.getElementById('form-laporan');
            const submitButton = document.getElementById('submit-button');
            const submitText = document.getElementById('submit-text');
            const submitIcon = document.getElementById('submit-icon');
            const photoPathInput = document.getElementById('photo-path-input');

            if (
                !fileInput ||
                !uploadZone ||
                !preview ||
                !previewImage ||
                !previewIcon ||
                !previewName ||
                !previewSize ||
                !removeButton ||
                !fileError ||
                !form ||
                !submitButton ||
                !submitText ||
                !submitIcon ||
                !photoPathInput
            ) {
                console.error('Elemen formulir laporan tidak lengkap.');
                return;
            }

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.content;

            const uploadUrlEndpoint = form.dataset.uploadUrl;

            const maxOriginalSize = 20 * 1024 * 1024;
            const maxCompressedSize = 2.5 * 1024 * 1024;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            const allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];

            let previewObjectUrl = null;
            let isSubmitting = false;

            function showFileError(message) {
                fileError.textContent = message;
                fileError.classList.remove('hidden');
            }

            function clearFileError() {
                fileError.textContent = '';
                fileError.classList.add('hidden');
            }

            function revokePreview() {
                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                    previewObjectUrl = null;
                }
            }

            function clearPreviewImage() {
                revokePreview();

                previewImage.removeAttribute('src');
                previewImage.classList.add('hidden');
                previewIcon.classList.remove('hidden');
            }

            function resetPreview() {
                fileInput.value = '';
                photoPathInput.value = '';

                clearPreviewImage();

                preview.classList.add('hidden');
                preview.classList.remove('flex');

                previewName.textContent = '';
                previewSize.textContent = '';
            }

            function formatFileSize(bytes) {
                if (bytes < 1024 * 1024) {
                    return (bytes / 1024).toFixed(0) + ' KB';
                }

                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            function isValidFile(file) {
                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                const validExtension = allowedExtensions.includes(extension);
                const validMime = !file.type || allowedTypes.includes(file.type);

                return validExtension && validMime;
            }

            function showPreview(file) {
                clearFileError();

                if (!file) {
                    resetPreview();
                    return;
                }

                if (file.size > maxOriginalSize) {
                    resetPreview();
                    showFileError('Ukuran foto asli maksimal 20 MB.');
                    return;
                }

                if (!isValidFile(file)) {
                    resetPreview();
                    showFileError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                    return;
                }

                // Foto baru dipilih: path upload sebelumnya tidak berlaku.
                photoPathInput.value = '';

                clearPreviewImage();

                previewName.textContent = file.name;
                previewSize.textContent = formatFileSize(file.size);

                preview.classList.remove('hidden');
                preview.classList.add('flex');

                previewObjectUrl = URL.createObjectURL(file);

                previewImage.src = previewObjectUrl;
                previewImage.classList.remove('hidden');
                previewIcon.classList.add('hidden');
            }

            /**
             * Buka gambar menggunakan createImageBitmap.
             * Fallback ke Image untuk browser yang belum mendukungnya.
             */
            async function openImage(file) {
                if ('createImageBitmap' in window) {
                    try {
                        return await createImageBitmap(file);
                    } catch (error) {
                        console.warn(
                            'createImageBitmap gagal, mencoba Image.',
                            error
                        );
                    }
                }

                return await new Promise((resolve, reject) => {
                    const image = new Image();
                    const temporaryUrl = URL.createObjectURL(file);

                    image.onload = () => {
                        URL.revokeObjectURL(temporaryUrl);
                        resolve(image);
                    };

                    image.onerror = () => {
                        URL.revokeObjectURL(temporaryUrl);

                        reject(new Error(
                            'Browser tidak dapat membaca gambar. Coba gunakan JPG atau PNG.'
                        ));
                    };

                    image.src = temporaryUrl;
                });
            }

            async function compressPhoto(file) {
                if (file.size > maxOriginalSize) {
                    throw new Error('Foto asli terlalu besar. Maksimal 20 MB.');
                }

                const image = await openImage(file);

                const originalWidth = image.width || image.naturalWidth;
                const originalHeight = image.height || image.naturalHeight;

                if (!originalWidth || !originalHeight) {
                    if (typeof image.close === 'function') {
                        image.close();
                    }

                    throw new Error('Ukuran gambar tidak dapat dibaca.');
                }

                const attempts = [
                    { maxSide: 1600, quality: 0.86 },
                    { maxSide: 1400, quality: 0.82 },
                    { maxSide: 1200, quality: 0.76 },
                    { maxSide: 1000, quality: 0.70 },
                    { maxSide: 900, quality: 0.64 }
                ];

                let finalBlob = null;

                try {
                    for (const attempt of attempts) {
                        const scale = Math.min(
                            1,
                            attempt.maxSide / Math.max(
                                originalWidth,
                                originalHeight
                            )
                        );

                        const width = Math.max(
                            1,
                            Math.round(originalWidth * scale)
                        );

                        const height = Math.max(
                            1,
                            Math.round(originalHeight * scale)
                        );

                        const canvas = document.createElement('canvas');

                        canvas.width = width;
                        canvas.height = height;

                        const context = canvas.getContext('2d', {
                            alpha: false
                        });

                        if (!context) {
                            throw new Error(
                                'Browser tidak mendukung proses kompresi gambar.'
                            );
                        }

                        context.fillStyle = '#ffffff';
                        context.fillRect(0, 0, width, height);

                        context.drawImage(
                            image,
                            0,
                            0,
                            width,
                            height
                        );

                        finalBlob = await new Promise((resolve) => {
                            canvas.toBlob(
                                resolve,
                                'image/jpeg',
                                attempt.quality
                            );
                        });

                        if (
                            finalBlob &&
                            finalBlob.size <= maxCompressedSize
                        ) {
                            break;
                        }
                    }
                } finally {
                    if (typeof image.close === 'function') {
                        image.close();
                    }
                }

                if (!finalBlob) {
                    throw new Error('Browser gagal mengompres foto.');
                }

                if (finalBlob.size > maxCompressedSize) {
                    throw new Error(
                        'Foto masih melebihi 2,5 MB setelah kompresi. Coba gunakan foto dengan resolusi lebih kecil.'
                    );
                }

                return finalBlob;
            }

            async function requestSignedUploadUrl() {
                if (!csrfToken || !uploadUrlEndpoint) {
                    throw new Error(
                        'Konfigurasi upload foto tidak ditemukan.'
                    );
                }

                const response = await fetch(uploadUrlEndpoint, {
                    method: 'POST',

                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(
                        data.message ||
                        'Gagal meminta URL upload ke server.'
                    );
                }

                if (!data.upload_url || !data.path) {
                    throw new Error(
                        'Supabase tidak memberikan URL upload yang lengkap.'
                    );
                }

                return data;
            }

            async function uploadPhotoToSupabase(blob) {
                const signedData = await requestSignedUploadUrl();

                const uploadResponse = await fetch(
                    signedData.upload_url,
                    {
                        method: 'PUT',

                        headers: {
                            'Content-Type': 'image/jpeg',
                            'cache-control': '3600'
                        },

                        body: blob
                    }
                );

                if (!uploadResponse.ok) {
                    const detail = await uploadResponse.text();

                    console.error(
                        'Supabase upload error:',
                        uploadResponse.status,
                        detail
                    );

                    throw new Error(
                        'Upload foto ke Supabase gagal (HTTP ' +
                        uploadResponse.status +
                        '). Periksa bucket, izin Storage, dan koneksi.'
                    );
                }

                return signedData.path;
            }

            // Pilih foto.
            fileInput.addEventListener('change', () => {
                const file = fileInput.files?.[0] || null;
                showPreview(file);
            });

            // Hapus foto yang dipilih.
            removeButton.addEventListener('click', () => {
                resetPreview();
                clearFileError();
            });

            // Drag and drop.
            uploadZone.addEventListener('dragover', (event) => {
                event.preventDefault();
                uploadZone.classList.add('dragging');
            });

            uploadZone.addEventListener('dragleave', (event) => {
                if (!uploadZone.contains(event.relatedTarget)) {
                    uploadZone.classList.remove('dragging');
                }
            });

            uploadZone.addEventListener('drop', (event) => {
                event.preventDefault();
                uploadZone.classList.remove('dragging');

                const droppedFiles = event.dataTransfer?.files;

                if (!droppedFiles || !droppedFiles.length) {
                    return;
                }

                const transfer = new DataTransfer();
                transfer.items.add(droppedFiles[0]);

                fileInput.files = transfer.files;

                showPreview(fileInput.files[0]);
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (isSubmitting) {
                    return;
                }

                if (!form.reportValidity()) {
                    return;
                }

                clearFileError();

                isSubmitting = true;
                submitButton.disabled = true;

                const originalText = submitText.textContent;
                const originalIcon = submitIcon.textContent;

                try {
                    const file = fileInput.files?.[0] || null;

                    if (file) {
                        submitText.textContent = 'Mengompres Foto...';
                        submitIcon.textContent = 'image';

                        const compressedBlob = await compressPhoto(file);
                        console.info(
                            'Hasil kompresi foto:',
                            formatFileSize(compressedBlob.size)
                        );
                        submitText.textContent = 'Mengunggah ke Supabase...';
                        submitIcon.textContent = 'cloud_upload';

                        const uploadedPath = await uploadPhotoToSupabase(
                            compressedBlob
                        );
                        photoPathInput.value = uploadedPath;
                        console.info(
                            'Foto berhasil diunggah ke Supabase:',
                            uploadedPath
                        );

                        fileInput.value = '';
                    }

                    submitText.textContent = 'Menyimpan Laporan...';
                    submitIcon.textContent = 'database';

                    form.submit();

                } catch (error) {
                    console.error(
                        'Proses pengiriman laporan gagal:',
                        error
                    );
                    showFileError(
                        error.message ||
                        'Terjadi kesalahan saat mengirim laporan.'
                    );

                    isSubmitting = false;
                    submitButton.disabled = false;
                    submitText.textContent = originalText;
                    submitIcon.textContent = originalIcon;
                }
            });
            window.addEventListener('beforeunload', revokePreview);
        })();
    </script>
</body>
</html>
