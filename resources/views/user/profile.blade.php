<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profil Saya - NINAY KOST.ID</title>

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
                        "on-primary": "#ffffff",
                        "primary": "#7c5360",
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
                        "space-xl": "2rem",
                        "space-lg": "1.5rem",
                        "gutter-mobile": "0.75rem",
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
                        "headline-lg": ["28px", {
                            lineHeight: "36px",
                            fontWeight: "600"
                        }],
                        "body-lg": ["16px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }],
                        "headline-xl": ["36px", {
                            lineHeight: "44px",
                            fontWeight: "700"
                        }],
                        "headline-lg-mobile": ["24px", {
                            lineHeight: "32px",
                            fontWeight: "600"
                        }],
                        "headline-xl-mobile": ["28px", {
                            lineHeight: "36px",
                            fontWeight: "700"
                        }],
                        "body-md": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],
                        "label-md": ["12px", {
                            lineHeight: "16px",
                            fontWeight: "500"
                        }],
                        "headline-md": ["22px", {
                            lineHeight: "28px",
                            fontWeight: "600"
                        }],
                        "body-sm": ["12px", {
                            lineHeight: "16px",
                            fontWeight: "400"
                        }],
                        "label-lg": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "600"
                        }],
                        "headline-sm": ["18px", {
                            lineHeight: "24px",
                            fontWeight: "600"
                        }],
                        "label-sm": ["11px", {
                            lineHeight: "14px",
                            fontWeight: "500"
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
        .profile-input:read-only {
            cursor: default;
        }
        .profile-input:not(:read-only) {
            background-color: #ffffff;
            box-shadow: 0 0 0 1px rgba(124, 83, 96, 0.20);
        }
        .profile-input:focus {
            outline: none;
            background-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(124, 83, 96, 0.25);
        }
        .profile-photo-button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .profile-save-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
                    class="h-10 w-auto object-contain flex-shrink-0">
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
                <button
                    type="button"
                    aria-label="Notifikasi"
                    class="w-10 h-10 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[21px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-surface-container">
                    @if ($profilePhoto)
                        <img
                            src="{{ $profilePhoto }}"
                            alt="Foto profil {{ $user->name }}"
                            class="w-8 h-8 rounded-full object-cover">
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
        <div class="flex flex-col w-full gap-space-lg pb-space-lg">
            <div class="flex flex-col gap-space-xs">
                <div class="flex items-center gap-space-xs text-primary">
                    <span class="material-symbols-outlined text-[18px]">
                        account_circle
                    </span>
                    <span class="font-label-sm text-label-sm font-semibold tracking-wider uppercase">
                        Akun Penghuni
                    </span>
                </div>
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface font-semibold tracking-tight">
                    Profil Saya
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    Kelola informasi data diri dan kontak akun penghuni kos secara mandiri dan aman.
                </p>
            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="bg-error-container rounded-xl p-3 text-on-error-container">
                    <p class="font-label-md text-label-md font-semibold mb-1">
                        Periksa kembali data yang dimasukkan.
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

            <!-- PHOTO UPLOAD ERROR -->
            <div id="photo-upload-error" class="hidden bg-error-container rounded-xl p-3 text-on-error-container font-body-sm" role="alert"></div>

            <!-- SUCCESS MESSAGE -->
            @if (session('success'))
                <div class="bg-secondary-container rounded-xl p-3 text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">
                        check_circle
                    </span>
                    <span class="font-body-sm text-body-sm">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            <!-- PROFILE FORM -->
            <form
                action="{{ route('tenant.profile.update') }}"
                method="POST"
                id="tenant-profile-form"
                data-upload-url="{{ route('tenant.profile.photo-upload-url') }}"
                class="flex flex-col gap-space-lg"
            >
                @csrf
                @method('PATCH')
                <input type="hidden" name="photo_path" id="profile-photo-path" value="">
                <input type="file" id="profile-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden">

                <!-- PROFILE HERO -->
                <div class="relative bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col items-center text-center">
                    <div class="absolute -top-3 right-4 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-sm flex items-center gap-1 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full {{ $activeOccupancy && $activeOccupancy->room ? 'bg-primary animate-pulse' : 'bg-outline' }}"></span>
                        {{ $activeOccupancy && $activeOccupancy->room ? 'Aktif Sewa' : 'Belum Aktif' }}
                    </div>
                    <div class="relative mb-space-sm mt-space-xs">
                        <div class="w-24 h-24 rounded-full overflow-hidden shadow-md bg-secondary-container flex items-center justify-center p-0.5">
                            <img
                                id="profile-photo-preview"
                                class="{{ $profilePhoto ? '' : 'hidden' }} w-full h-full object-cover rounded-full"
                                src="{{ $profilePhoto ?? '' }}"
                                data-original-src="{{ $profilePhoto ?? '' }}"
                                alt="Foto Profil {{ $user->name }}">
                            <div
                                id="profile-photo-placeholder"
                                class="{{ $profilePhoto ? 'hidden' : 'flex' }} w-full h-full rounded-full bg-primary-fixed items-center justify-center text-on-primary-fixed text-3xl font-bold"
                            >
                                {{ $userInitial }}
                            </div>
                        </div>
                        <button aria-label="Ganti Foto Profil" class="profile-photo-button absolute bottom-0 right-0 w-8 h-8 rounded-full bg-primary text-on-primary shadow-md flex items-center justify-center transition-transform active:scale-95" id="btn-upload-photo" type="button">
                            <span class="material-symbols-outlined text-[18px]">
                                photo_camera
                            </span>
                        </button>
                    </div>
                    <h2
                        class="font-headline-sm text-headline-sm text-on-surface font-semibold"
                        id="profile-display-name"
                    >
                        {{ old('name', $user->name) }}
                    </h2>
                    <div class="mt-1 flex items-center gap-1.5">
                        <span class="bg-secondary-container text-on-secondary-container px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] text-primary" style="font-variation-settings: 'FILL' 1;">
                                verified
                            </span>
                            Penghuni Kos
                        </span>
                        <span class="bg-surface-container text-on-tertiary-container px-2.5 py-0.5 rounded-full font-label-sm text-label-sm">
                            @if ($activeOccupancy && $activeOccupancy->room)
                                Kamar {{ $activeOccupancy->room->room_number }}
                            @else
                                Belum Ada Kamar
                            @endif
                        </span>
                    </div>
                </div>

                <!-- PERSONAL INFORMATION -->
                <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">
                                badge
                            </span>
                            <h3 class="font-label-lg text-label-lg text-on-surface font-semibold">
                                Informasi Pribadi
                            </h3>
                        </div>
                        <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-2 py-0.5 rounded" id="form-mode-indicator">
                            Mode Baca
                        </span>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1" for="profile-name">
                            <span>Nama Lengkap</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[18px] pointer-events-none">
                                person
                            </span>
                            <input
                                class="profile-input w-full bg-surface-container-low text-on-surface rounded-lg pl-9 pr-3 py-2.5 font-body-md text-body-md transition-all focus:bg-surface-container-lowest focus:shadow-sm focus:outline-none"
                                id="profile-name"
                                name="name"
                                maxlength="255"
                                type="text"
                                value="{{ old('name', $user->name) }}"
                                data-profile-field
                                readonly
                                required
                            >
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1" for="profile-phone">
                            <span>Nomor WhatsApp / Telepon</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[18px] pointer-events-none">
                                phone_iphone
                            </span>
                            <input
                                class="profile-input w-full bg-surface-container-low text-on-surface rounded-lg pl-9 pr-3 py-2.5 font-body-md text-body-md transition-all focus:bg-surface-container-lowest focus:shadow-sm focus:outline-none"
                                id="profile-phone"
                                name="phone"
                                maxlength="25"
                                type="tel"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="Masukkan nomor telepon"
                                data-profile-field
                                readonly
                            >
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1" for="profile-email">
                            <span>Alamat Email</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[18px] pointer-events-none">
                                mail
                            </span>
                            <input
                                class="profile-input w-full bg-surface-container-low text-on-surface rounded-lg pl-9 pr-3 py-2.5 font-body-md text-body-md transition-all focus:bg-surface-container-lowest focus:shadow-sm focus:outline-none"
                                id="profile-email"
                                name="email"
                                maxlength="255"
                                type="email"
                                value="{{ old('email', $user->email) }}"
                                data-profile-field
                                readonly
                                required
                            >
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5 bg-surface-container-low/70 p-3 rounded-lg">
                        <div class="flex items-center justify-between">
                            <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1" for="room-number">
                                <span>Nomor Kamar &amp; Lantai</span>
                            </label>
                        </div>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[18px] pointer-events-none">
                                meeting_room
                            </span>
                            <input
                                class="w-full bg-surface-container-lowest/80 text-on-surface-variant rounded-lg pl-9 pr-3 py-2 font-body-md text-body-md cursor-not-allowed opacity-90 select-none focus:outline-none"
                                disabled
                                id="room-number"
                                type="text"
                                value="@if ($activeOccupancy && $activeOccupancy->room)Kamar {{ $activeOccupancy->room->room_number }} (Lantai {{ $activeOccupancy->room->floor ?? '-' }})@else Belum ada kamar aktif @endif"
                            >
                        </div>
                        <div class="flex items-start gap-1.5 mt-0.5 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px] text-primary flex-shrink-0 mt-0.5">
                                info
                            </span>
                            <p class="font-body-sm text-body-sm leading-tight text-on-surface-variant">
                                Nomor kamar diatur langsung oleh pengelola kos dan tidak dapat diubah sendiri.
                            </p>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1" for="profile-address">
                            <span>Alamat Asal KTP / Domisili Tetap</span>
                        </label>
                        <div class="relative flex items-start">
                            <span class="material-symbols-outlined absolute left-3 top-3 text-outline text-[18px] pointer-events-none">
                                location_on
                            </span>
                            <textarea
                                class="profile-input w-full bg-surface-container-low text-on-surface rounded-lg pl-9 pr-3 py-2.5 font-body-md text-body-md resize-none transition-all focus:bg-surface-container-lowest focus:shadow-sm focus:outline-none"
                                id="profile-address"
                                name="address"
                                rows="3"
                                data-profile-field
                                readonly
                            >{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-xs pt-space-xs">
                        <div class="grid grid-cols-2 gap-space-xs">
                            <button
                                class="w-full py-2.5 px-3 rounded-lg bg-secondary-container text-on-secondary-container font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm transition-transform active:scale-[0.98]"
                                id="btn-toggle-edit"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-[18px]" id="btn-edit-icon">
                                    edit
                                </span>
                                <span id="btn-edit-text">
                                    Edit Profil
                                </span>
                            </button>

                            <button
                                class="profile-save-button w-full py-2.5 px-3 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm opacity-50 cursor-not-allowed transition-all active:scale-[0.98]"
                                disabled
                                id="btn-save-profile"
                                type="submit"
                            >
                                <span class="material-symbols-outlined text-[18px]">
                                    check
                                </span>
                                <span id="btn-save-text">
                                    Simpan
                                </span>
                            </button>
                        </div>
                        <p class="font-body-sm text-body-sm text-center text-primary hidden transition-opacity" id="save-status-msg">
                            Data perubahan berhasil diperbarui!
                        </p>
                    </div>
                </div>
            </form>

            <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-xs shadow-sm">
                <div class="flex items-center gap-2 text-primary">
                    <span
                        class="material-symbols-outlined text-[20px]"
                        style="font-variation-settings: 'FILL' 1;"
                    >
                        security
                    </span>
                    <h4 class="font-label-lg text-label-lg font-semibold text-on-surface">
                        Perlindungan Privasi Data
                    </h4>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Data diri Anda hanya digunakan oleh sistem verifikasi NINAY KOST.ID untuk pencatatan inventaris, pelaporan perawatan kamar, dan kontak darurat pengelola kos.
                </p>
                <div class="mt-1 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm pt-2">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-tertiary">
                            support_agent
                        </span>
                        Butuh bantuan kamar?
                    </span>
                    <a class="text-primary font-label-md text-label-md font-semibold" href="https://wa.me/082145005454">
                        Hubungi Admin
                    </a>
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

    <!-- PROFILE AND SUPABASE PHOTO UPLOAD -->
    <script>
        (() => {
            const form = document.getElementById('tenant-profile-form');
            if (!form) {
                return;
            }

            const editButton = document.getElementById('btn-toggle-edit');
            const saveButton = document.getElementById('btn-save-profile');

            const editText = document.getElementById('btn-edit-text');
            const editIcon = document.getElementById('btn-edit-icon');
            const saveText = document.getElementById('btn-save-text');

            const modeIndicator = document.getElementById('form-mode-indicator');
            const statusMessage = document.getElementById('save-status-msg');

            const photoButton = document.getElementById('btn-upload-photo');
            const photoInput = document.getElementById('profile-photo-input');
            const photoPathInput = document.getElementById('profile-photo-path');

            const photoPreview = document.getElementById('profile-photo-preview');
            const photoPlaceholder = document.getElementById('profile-photo-placeholder');

            const headerPhoto = document.getElementById('header-profile-photo');
            const headerInitial = document.getElementById('header-profile-initial');

            const displayName = document.getElementById('profile-display-name');
            const nameInput = document.getElementById('profile-name');

            const errorBox = document.getElementById('photo-upload-error');

            const editableFields = Array.from(
                form.querySelectorAll('[data-profile-field]')
            );

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .content;

            const uploadUrlEndpoint = form.dataset.uploadUrl;

            const originalPhotoUrl = photoPreview.dataset.originalSrc || '';

            const maxOriginalSize = 20 * 1024 * 1024;
            const maxCompressedSize = 2.5 * 1024 * 1024;

            let isEditing = false;
            let isSaving = false;
            let pendingPhoto = null;
            let previewUrl = null;

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            };

            const clearError = () => {
                errorBox.textContent = '';
                errorBox.classList.add('hidden');
            };

            const revokePreview = () => {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }
            };

           const updatePhotoPreview = (url) => {
                if (url) {
                    photoPreview.src = url;
                    photoPreview.classList.remove('hidden');
                    photoPlaceholder.classList.add('hidden');

                    headerPhoto.src = url;
                    headerPhoto.classList.remove('hidden');
                    headerInitial.classList.add('hidden');
                    headerInitial.classList.remove('flex');
                } else {
                    photoPreview.removeAttribute('src');
                    photoPreview.classList.add('hidden');
                    photoPlaceholder.classList.remove('hidden');

                    headerPhoto.removeAttribute('src');
                    headerPhoto.classList.add('hidden');
                    headerInitial.classList.remove('hidden');
                    headerInitial.classList.add('flex');
                }
            };

            const restorePhoto = () => {
                revokePreview();

                photoInput.value = '';
                photoPathInput.value = '';
                pendingPhoto = null;

                updatePhotoPreview(originalPhotoUrl);
            };

            const setEditMode = (enabled) => {
                isEditing = enabled;
                editableFields.forEach((field) => {
                    field.readOnly = !enabled;
                    if (enabled) {
                        field.classList.remove('bg-surface-container-low');
                        field.classList.add(
                            'bg-surface-container-lowest',
                            'shadow-sm'
                        );
                    } else {
                        field.classList.add('bg-surface-container-low');
                        field.classList.remove(
                            'bg-surface-container-lowest',
                            'shadow-sm'
                        );
                    }
                });

                saveButton.disabled = !enabled;
                photoButton.disabled = isSaving;

                if (enabled) {
                    saveButton.classList.remove(
                        'opacity-50',
                        'cursor-not-allowed'
                    );
                    editButton.classList.remove(
                        'bg-secondary-container',
                        'text-on-secondary-container'
                    );
                    editButton.classList.add(
                        'bg-surface-container-high',
                        'text-on-surface'
                    );
                    editText.textContent = 'Batal Edit';
                    editIcon.textContent = 'close';

                    modeIndicator.textContent = 'Sedang Mengubah';

                    modeIndicator.classList.remove(
                        'bg-surface-container-low',
                        'text-on-surface-variant'
                    );
                    modeIndicator.classList.add(
                        'bg-secondary-container',
                        'text-on-secondary-container'
                    );
                } else {
                    saveButton.classList.add(
                        'opacity-50',
                        'cursor-not-allowed'
                    );
                    editButton.classList.add(
                        'bg-secondary-container',
                        'text-on-secondary-container'
                    );
                    editButton.classList.remove(
                        'bg-surface-container-high',
                        'text-on-surface'
                    );
                    editText.textContent = 'Edit Profil';
                    editIcon.textContent = 'edit';

                    modeIndicator.textContent = 'Mode Baca';

                    modeIndicator.classList.add(
                        'bg-surface-container-low',
                        'text-on-surface-variant'
                    );
                    modeIndicator.classList.remove(
                        'bg-secondary-container',
                        'text-on-secondary-container'
                    );
                }
            };

            // ReadingImage
            async function openImage(file) {
                if ('createImageBitmap' in window) {
                    return await createImageBitmap(file);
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
                        reject(
                            new Error('Browser tidak dapat membaca gambar ini.')
                        );
                    };
                    image.src = temporaryUrl;
                });
            }

            // Compress Image
            async function compressPhoto(file) {
                if (file.size > maxOriginalSize) {
                    throw new Error(
                        'Foto asli terlalu besar. Maksimal 20 MB.'
                    );
                }
                const image = await openImage(file);
                try {
                    const originalWidth =
                        image.width || image.naturalWidth;

                    const originalHeight =
                        image.height || image.naturalHeight;

                    const attempts = [
                        { maxSide: 1400, quality: 0.84 },
                        { maxSide: 1200, quality: 0.78 },
                        { maxSide: 1000, quality: 0.72 },
                        { maxSide: 900, quality: 0.66 }
                    ];

                    let finalBlob = null;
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

                    if (!finalBlob) {
                        throw new Error(
                            'Browser gagal mengompres foto.'
                        );
                    }
                    if (finalBlob.size > maxCompressedSize) {
                        throw new Error(
                            'Hasil kompresi masih lebih dari 2,5 MB. Coba gunakan foto lain.'
                        );
                    }
                    return finalBlob;
                } finally {
                    if (typeof image.close === 'function') {
                        image.close();
                    }
                }
            }

            async function requestSignedUploadUrl() {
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
                return data;
            }

            async function uploadPhotoToSupabase(blob) {
                const signedData = await requestSignedUploadUrl();
                if (!signedData.upload_url || !signedData.path) {
                    throw new Error(
                        'Respons Signed Upload URL tidak lengkap.'
                    );
                }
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
                        detail
                    );
                    throw new Error(
                        'Upload ke Supabase gagal. Periksa bucket, ukuran file, dan koneksi.'
                    );
                }
                return signedData.path;
            }

            editButton.addEventListener('click', () => {
                if (isSaving) {
                    return;
                }
                if (!isEditing) {
                    clearError();
                    setEditMode(true);
                    nameInput.focus();
                    return;
                }
                form.reset();

                restorePhoto();
                displayName.textContent =
                    nameInput.value || 'Nama Pengguna';

                clearError();
                setEditMode(false);
            });

            photoButton.addEventListener('click', () => {
                if (isSaving) {
                    return;
                }
                if (!isEditing) {
                    clearError();
                    setEditMode(true);
                }
                photoInput.click();
            });

            photoInput.addEventListener('change', () => {
                clearError();

                const file = photoInput.files[0];
                if (!file) {
                    pendingPhoto = null;
                    return;
                }
                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];
                if (!allowedTypes.includes(file.type)) {
                    showError(
                        'Format foto harus JPG, PNG, atau WEBP.'
                    );
                    photoInput.value = '';
                    pendingPhoto = null;
                    return;
                }
                if (file.size > maxOriginalSize) {
                    showError(
                        'Ukuran foto asli maksimal 20 MB.'
                    );
                    photoInput.value = '';
                    pendingPhoto = null;
                    return;
                }
                pendingPhoto = file;
                revokePreview();
                previewUrl = URL.createObjectURL(file);
                updatePhotoPreview(previewUrl);
            });

            nameInput.addEventListener('input', () => {
                displayName.textContent =
                    nameInput.value || 'Nama Pengguna';
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!isEditing || isSaving) {
                    return;
                }

                if (!form.reportValidity()) {
                    return;
                }

                clearError();

                isSaving = true;
                saveButton.disabled = true;
                editButton.disabled = true;
                photoButton.disabled = true;

                const originalSaveText = saveText.textContent;
                try {
                    if (pendingPhoto) {
                        saveText.textContent = 'Mengompres...';
                        const compressedBlob = await compressPhoto(
                            pendingPhoto
                        );

                        revokePreview();
                        previewUrl = URL.createObjectURL(
                            compressedBlob
                        );
                        updatePhotoPreview(previewUrl);
                        saveText.textContent = 'Mengunggah...';

                        const uploadedPath = await uploadPhotoToSupabase(
                            compressedBlob
                        );
                        photoPathInput.value = uploadedPath;
                    }

                    saveText.textContent = 'Menyimpan...';
                    form.submit();

                } catch (error) {
                    console.error(error);
                    showError(
                        error.message || 'Gagal menyimpan profil.'
                    );

                    isSaving = false;
                    saveButton.disabled = false;
                    editButton.disabled = false;
                    photoButton.disabled = false;
                    saveText.textContent = originalSaveText;
                }
            });

            setEditMode(false);
            window.addEventListener(
                'beforeunload',
                revokePreview
            );
        })();
    </script>
</body>
</html>
