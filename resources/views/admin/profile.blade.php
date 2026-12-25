<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profil Pengelola - NINAY KOST.ID</title>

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
                        'primary': '#7c5360',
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
                        'tertiary': '#675d52',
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
                        'background': '#fff8f6',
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
                        'outline': '#827477',
                        'secondary': '#685b5f',
                        'surface': '#fff8f6',
                        'inverse-surface': '#3e2c27',
                        'on-secondary-fixed-variant': '#504348',
                        'secondary-fixed-dim': '#d4c2c7',
                        'error': '#ba1a1a',
                        'surface-bright': '#fff8f6'
                    },

                    borderRadius: {
                        'DEFAULT': '0.25rem',
                        'lg': '0.5rem',
                        'xl': '0.75rem',
                        'full': '9999px'
                    },

                    spacing: {
                        'space-sm': '0.5rem',
                        'space-xs': '0.25rem',
                        'space-md': '1rem',
                        'space-xl': '2rem',
                        'space-lg': '1.5rem',
                        'margin-mobile': '1rem'
                    },

                    fontFamily: {
                        'headline-lg-mobile': ['Plus Jakarta Sans'],
                        'body-md': ['Plus Jakarta Sans'],
                        'label-md': ['Plus Jakarta Sans'],
                        'body-sm': ['Plus Jakarta Sans'],
                        'label-lg': ['Plus Jakarta Sans'],
                        'headline-sm': ['Plus Jakarta Sans'],
                        'label-sm': ['Plus Jakarta Sans']
                    },

                    fontSize: {
                        'headline-lg-mobile': ['24px', {
                            lineHeight: '32px',
                            fontWeight: '600'
                        }],
                        'body-md': ['14px', {
                            lineHeight: '20px',
                            fontWeight: '400'
                        }],
                        'label-md': ['12px', {
                            lineHeight: '16px',
                            fontWeight: '500'
                        }],
                        'headline-sm': ['18px', {
                            lineHeight: '24px',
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

        ::-webkit-scrollbar {
            display: none;
        }

        .profile-field {
            width: 100%;
            background-color: #fff1ed;
            border-radius: 0.5rem;
            padding: 0.625rem 0.875rem;
            color: #271813;
            outline: none;
            transition:
                background-color 0.2s ease,
                box-shadow 0.2s ease;
        }

        .profile-field[readonly] {
            cursor: default;
        }

        .profile-field:not([readonly]) {
            background-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(124, 83, 96, 0.18);
        }

        .profile-field:focus {
            background-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(124, 83, 96, 0.35);
        }

        .profile-photo-button {
            background-color: #7c5360;
            color: #ffffff;
        }

        .profile-photo-button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .profile-save-button {
            background-color: #7c5360 !important;
            color: #ffffff !important;
        }

        .profile-save-button:hover {
            background-color: #654350 !important;
        }

        .profile-save-button:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .profile-edit-button {
            background-color: #f1dee3;
            color: #504348;
        }

        .profile-edit-button:hover {
            background-color: #ffe2da;
        }

        .profile-cancel-button {
            background-color: #ffe2da;
            color: #754b50;
        }

        .profile-cancel-button:hover {
            background-color: #f9dcd5;
        }

        /*
         * Tombol simpan benar-benar tidak terlihat
         * sebelum mode edit diaktifkan.
         */
        #btn-save {
            display: none;
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(112,91,85,0.04)]">
        <div class="h-16 px-margin-mobile flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img
                    alt="Logo NINAY KOST.ID"
                    class="h-12 w-auto object-contain flex-shrink-0"
                    src="{{ asset('images/Icon.png') }}"
                >
            </div>
            <div class="flex items-center gap-space-xs">
                <button type="button" aria-label="Bantuan dan pengumuman" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">
                        notifications
                    </span>
                </button>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-secondary-container">
                    @if ($profilePhoto)
                        <img src="{{ $profilePhoto }}" alt="Foto profil {{ $user->name }}" class="w-8 h-8 rounded-full object-cover">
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
        <div class="flex flex-col w-full pb-6 space-y-space-gab-0">
            <div class="flex flex-col space-y-space-xs">
                <div class="inline-flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">
                        admin_panel_settings
                    </span>
                    <h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">
                        Profil Pengelola
                    </h2>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Informasi akun administrator dan data resmi kost.
                </p>
            </div>

            <!-- Validation Errors -->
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

            <!-- Upload Error -->
            <div id="photo-upload-error" class="hidden bg-error-container rounded-xl p-3 text-on-error-container font-body-sm" role="alert"></div>

            <!-- Success Message -->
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

            <!-- Admin Profile Form -->
            <form
                action="{{ route('admin.profile.update') }}"
                method="POST"
                id="admin-profile-form"
                data-upload-url="{{ route('admin.profile.photo-upload-url') }}"
                class="flex flex-col space-y-space-lg"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="photo_path" id="profile-photo-path" value="">
                <input type="file" id="profile-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden">

                <div class="relative bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col items-center text-center overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-secondary-container/40 pointer-events-none blur-2xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-28 h-28 rounded-full bg-surface-container-high/60 pointer-events-none blur-xl"></div>
                    <div class="relative mb-space-md">
                        <div class="w-24 h-24 rounded-full overflow-hidden shadow-sm bg-surface-container-low p-1">
                            <img
                                id="profile-photo-preview"
                                src="{{ $profilePhoto ?? '' }}"
                                data-original-src="{{ $profilePhoto ?? '' }}"
                                alt="Foto {{ $user->name }}"
                                class="{{ $profilePhoto ? '' : 'hidden' }} w-full h-full rounded-full object-cover"
                            >
                            <div id="profile-photo-placeholder" class="{{ $profilePhoto ? 'hidden' : 'flex' }} w-full h-full rounded-full bg-primary-fixed items-center justify-center text-on-primary-fixed text-3xl font-bold">
                                {{ $userInitial }}
                            </div>
                        </div>
                        <button
                            type="button"
                            id="change-photo-button"
                            aria-label="Ganti foto profil"
                            disabled
                            class="profile-photo-button absolute bottom-0 right-0 w-8 h-8 rounded-full shadow-sm flex items-center justify-center active:scale-95 transition-all"
                        >
                            <span class="material-symbols-outlined text-[16px]">
                                photo_camera
                            </span>
                        </button>
                    </div>

                    <h3 class="font-headline-sm text-headline-sm text-on-surface" id="profile-display-name">
                        {{ old('name', $user->name) }}
                    </h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Penanggung Jawab Operasional &amp; Fasilitas
                    </p>
                    <div class="mt-space-sm inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase">
                            Administrator
                        </span>
                    </div>
                </div>

                <!-- Account and Kost Information -->
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm space-y-space-md">
                    <div class="flex items-center justify-between pb-space-xs">
                        <span class="font-label-lg text-label-lg text-on-surface font-semibold flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-primary text-[18px]">
                                badge
                            </span>
                            Rincian Identitas Akun
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-surface-container-low font-label-sm text-label-sm text-primary font-medium">
                            {{ $user->is_active ? 'Akun Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>

                    <!-- Name -->
                    <div class="space-y-1">
                        <label for="profile-name" class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px] text-tertiary">
                                person
                            </span>
                            Nama Lengkap
                        </label>
                        <input
                            class="profile-field font-body-md text-body-md"
                            id="profile-name"
                            name="name"
                            type="text"
                            maxlength="255"
                            value="{{ old('name', $user->name) }}"
                            data-profile-field
                            readonly
                            required
                        >
                    </div>

                    <!-- Phone -->
                    <div class="space-y-1">
                        <label for="profile-phone" class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px] text-tertiary">
                                call
                            </span>
                            Nomor Telepon
                        </label>
                        <input
                            class="profile-field font-body-md text-body-md"
                            id="profile-phone"
                            name="phone"
                            type="tel"
                            maxlength="25"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="Masukkan nomor telepon"
                            data-profile-field
                            readonly
                        >
                    </div>

                    <!-- Email -->
                    <div class="space-y-1">
                        <label for="profile-email" class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px] text-tertiary">
                                mail
                            </span>
                            Email
                        </label>
                        <input
                            class="profile-field font-body-md text-body-md"
                            id="profile-email"
                            name="email"
                            type="email"
                            maxlength="255"
                            value="{{ old('email', $user->email) }}"
                            data-profile-field
                            readonly
                            required
                        >
                    </div>

                    <!-- Kost Information -->
                        <div class="space-y-1">
                            <label for="kost-name" class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-tertiary">
                                    apartment
                                </span>
                                Nama Kos
                            </label>
                            <input
                                class="profile-field font-body-md text-body-md"
                                id="kost-name"
                                name="kost_name"
                                type="text"
                                maxlength="255"
                                value="{{ old('kost_name', $kostOwner?->kost_name) }}"
                                placeholder="Masukkan nama resmi kost"
                                data-profile-field
                                readonly
                            >
                        </div>

                        <!-- Kost Address -->
                        <div class="space-y-1">
                            <label for="kost-address" class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-tertiary">
                                    location_on
                                </span>
                                Alamat Kos
                            </label>

                            <textarea
                                class="profile-field font-body-md text-body-md resize-none"
                                id="kost-address"
                                name="address"
                                rows="3"
                                maxlength="5000"
                                placeholder="Masukkan alamat lengkap kost"
                                data-profile-field
                                readonly
                            >{{ old('address', $kostOwner?->address) }}</textarea>
                        </div>
                </div>

                <!-- Service Hours -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-start gap-space-sm">
                    <div class="w-9 h-9 rounded-full bg-secondary-container text-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="material-symbols-outlined text-[18px]">
                            schedule
                        </span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">
                            Jam Pelayanan &amp; Respon Kantor
                        </span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                            Setiap hari pukul
                            <span class="font-semibold text-primary">
                                08.00 - 21.00 WIB
                            </span>.
                            Pesan darurat setelah jam operasional ditangani satpam kos siaga.
                        </p>
                    </div>
                </div>

                <!-- Profile Actions -->
                <div class="flex justify-center items-center gap-space-sm pt-space-xs">
                    <button class="profile-edit-button w-full max-w-[220px] h-11 rounded-lg font-label-lg text-label-lg flex items-center justify-center gap-1.5 active:scale-[0.98] transition-transform" id="btn-edit" type="button">
                        <span class="material-symbols-outlined text-[18px]">
                            edit
                        </span>
                        Edit Profil
                    </button>
                    <button class="profile-save-button w-full h-11 rounded-lg shadow-sm font-label-lg text-label-lg items-center justify-center gap-1.5 active:scale-[0.98] transition-transform" id="btn-save" type="submit" disabled>
                        <span class="material-symbols-outlined text-[18px]">
                            check
                        </span>
                        <span id="btn-save-label">
                            Simpan Perubahan
                        </span>
                    </button>
                </div>
            </form>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="pt-3">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin keluar dari akun administrator?')" class="w-full max-w-[220px] mx-auto h-11 rounded-lg border border-[#efd2d5] bg-[#fff1ed] text-[#9a5148] font-semibold text-sm flex items-center justify-center gap-1.5 hover:bg-[#ffdad6] active:scale-[0.98] transition-all">
                    <span class="material-symbols-outlined text-[19px]">
                        logout
                    </span>
                    Keluar dari Akun
                </button>
            </form>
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

    <!-- Profile and Supabase Upload -->
    <script>
        (() => {
            const form = document.getElementById('admin-profile-form');

            const editButton = document.getElementById('btn-edit');
            const saveButton = document.getElementById('btn-save');
            const saveLabel = document.getElementById('btn-save-label');

            const photoButton = document.getElementById('change-photo-button');
            const photoInput = document.getElementById('profile-photo-input');
            const photoPathInput = document.getElementById('profile-photo-path');

            const photoPreview = document.getElementById('profile-photo-preview');
            const photoPlaceholder = document.getElementById('profile-photo-placeholder');

            const displayName = document.getElementById('profile-display-name');
            const nameInput = document.getElementById('profile-name');

            const errorBox = document.getElementById('photo-upload-error');
            const editableFields = form.querySelectorAll('[data-profile-field]');

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const uploadUrlEndpoint = form.dataset.uploadUrl;
            const originalPhotoUrl = photoPreview.dataset.originalSrc || '';

            const maxOriginalSize = 20 * 1024 * 1024;
            const maxCompressedSize = 2.5 * 1024 * 1024;

            let isEditing = false;
            let isSaving = false;
            let pendingPhoto = null;
            let previewUrl = null;

            // Tampilkan pesan error.      
            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            };

            //Hapus pesan error.
            const clearError = () => {
                errorBox.textContent = '';
                errorBox.classList.add('hidden');
            };

            //Bersihkan URL preview sementara.
            const revokePreview = () => {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }
            };

            //Kembalikan foto ke kondisi awal.
            const restorePhoto = () => {
                revokePreview();

                photoInput.value = '';
                photoPathInput.value = '';
                pendingPhoto = null;

                if (originalPhotoUrl) {
                    photoPreview.src = originalPhotoUrl;
                    photoPreview.classList.remove('hidden');
                    photoPlaceholder.classList.add('hidden');
                } else {
                    photoPreview.removeAttribute('src');
                    photoPreview.classList.add('hidden');
                    photoPlaceholder.classList.remove('hidden');
                }
            };

            // Mode edit.

            // Saat enabled = false:
            // - Field menjadi readonly.
            // - Tombol kamera dinonaktifkan.
            // - Tombol Simpan disembunyikan.

            // Saat enabled = true:
            // - Field bisa diedit.
            // - Tombol kamera aktif.
            // - Tombol Simpan ditampilkan.
            const setEditMode = (enabled) => {
                isEditing = enabled;

                editableFields.forEach((field) => {
                    field.readOnly = !enabled;
                });

                photoButton.disabled = !enabled;
                saveButton.disabled = !enabled;

                // Tombol Simpan hanya ditampilkan ketika sedang edit.
                saveButton.style.display = enabled ? 'flex' : 'none';

                if (enabled) {
                    editButton.classList.remove('profile-edit-button');
                    editButton.classList.add('profile-cancel-button');
                    editButton.innerHTML = `
                        <span class="material-symbols-outlined text-[18px]">
                            close
                        </span>
                        Batal
                    `;

                    nameInput.focus();
                } else {
                    editButton.classList.remove('profile-cancel-button');
                    editButton.classList.add('profile-edit-button');
                    editButton.innerHTML = `
                        <span class="material-symbols-outlined text-[18px]">
                            edit
                        </span>
                        Edit Profil
                    `;
                }
            };

            // Membaca gambar yang dipilih.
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

            // Kompresi foto menjadi JPEG.
            // Kompresi hanya berlangsung saat tombol Simpan ditekan.
            async function compressPhoto(file) {
                if (file.size > maxOriginalSize) {
                    throw new Error(
                        'Foto asli terlalu besar. Maksimal 20 MB.'
                    );
                }

                const image = await openImage(file);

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

                if (typeof image.close === 'function') {
                    image.close();
                }

                if (!finalBlob) {
                    throw new Error('Browser gagal mengompres foto.');
                }

                if (finalBlob.size > maxCompressedSize) {
                    throw new Error(
                        'Hasil kompresi masih lebih dari 2,5 MB. Coba gunakan foto lain.'
                    );
                }

                return finalBlob;
            }

            // Meminta Signed Upload URL kepada Laravel.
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

            //Mengunggah foto langsung ke Supabase.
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

            photoButton.addEventListener('click', () => {
                if (isEditing && !isSaving) {
                    photoInput.click();
                }
            });

            // Preview foto saat dipilih.
            // Belum mengunggah foto ke Supabase.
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

                photoPreview.src = previewUrl;
                photoPreview.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');
            });

            nameInput.addEventListener('input', () => {
                displayName.textContent =
                    nameInput.value || 'Nama Pengguna';
            });

            // Edit Profil dan Batal.
            editButton.addEventListener('click', () => {
                if (isSaving) {
                    return;
                }

                if (!isEditing) {
                    clearError();
                    setEditMode(true);
                    return;
                }

                // Kembalikan field ke nilai awal.
                form.reset();

                // Kembalikan foto ke kondisi awal.
                restorePhoto();

                displayName.textContent =
                    nameInput.value || 'Nama Pengguna';

                clearError();

                // Kembali ke mode normal.
                setEditMode(false);
            });

            // Simpan perubahan.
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
                photoButton.disabled = true;
                editButton.disabled = true;

                const originalSaveLabel = saveLabel.textContent;

                try {
                    if (pendingPhoto) {
                        saveLabel.textContent = 'Mengompres Foto...';
                        const compressedBlob = await compressPhoto(
                            pendingPhoto
                        );
                        revokePreview();
                        previewUrl = URL.createObjectURL(
                            compressedBlob
                        );
                        photoPreview.src = previewUrl;
                        photoPreview.classList.remove('hidden');
                        photoPlaceholder.classList.add('hidden');
                        saveLabel.textContent = 'Mengunggah Foto...';

                        const uploadedPath = await uploadPhotoToSupabase(
                            compressedBlob
                        );
                        photoPathInput.value = uploadedPath;
                    }

                    saveLabel.textContent = 'Menyimpan...';
                    form.submit();

                } catch (error) {
                    console.error(error);

                    showError(
                        error.message || 'Gagal menyimpan profil.'
                    );

                    isSaving = false;

                    saveButton.disabled = false;
                    photoButton.disabled = false;
                    editButton.disabled = false;

                    saveLabel.textContent = originalSaveLabel;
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