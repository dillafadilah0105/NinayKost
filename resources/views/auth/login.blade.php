<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    <title>NINAY KOST.ID - Login</title>

    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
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
            html, body {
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

        .login-input:focus {
            outline: none;
            background-color: #fff1ed;
        }

        .login-input {
            transition: background-color 150ms ease;
        }
    </style>
</head>

<body class="bg-background font-body-md text-on-surface antialiased flex flex-col min-h-full">
<main class="flex-1 w-full bg-background pt-safe pb-safe px-margin-mobile flex flex-col justify-center">
    <div class="flex flex-col w-full max-w-md mx-auto py-space-sm">

        <div class="flex flex-col items-center text-center mb-space-md">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container mb-space-sm shadow-sm">
                <span class="material-symbols-outlined text-[16px] text-primary"
                      style="font-variation-settings: 'FILL' 1;">
                    favorite
                </span>
                <span class="font-label-sm text-label-sm tracking-wide font-medium">
                    Kos Khusus Putri
                </span>
            </div>

            <!-- Official Logo -->
            <div class="flex items-center justify-center py-1 mb-2">
                <img
                    alt="Logo NINAY KOST.ID"
                    class="h-12 w-auto object-contain"
                    src="{{ asset('images/Icon.png') }}"
                />
            </div>

            <!-- Tagline -->
            <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs leading-relaxed">
                Sistem Pelaporan &amp; Perawatan Fasilitas Kos
            </p>
        </div>

        <!-- LOGIN CARD -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md sm:p-space-lg flex flex-col">
            <div class="text-center mb-space-md">
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-1">
                    Selamat Datang di Ninay Kost.id
                </h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Silakan masuk ke akun Anda
                </p>
            </div>

            <!-- LOGIN FORM -->
            <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-space-md">
                @csrf

                <!-- ROLE SELECTION -->
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-on-surface-variant font-medium">
                        Masuk Sebagai
                    </label>
                    <div class="grid grid-cols-2 p-1 bg-surface-container-low rounded-xl gap-1">

                        <!-- PENGHUNI -->
                        <label class="relative flex items-center justify-center py-2 px-3 rounded-lg cursor-pointer transition-all duration-200" id="role-penghuni-container">
                            <input 
                                class="sr-only"
                                name="user_role"
                                onchange="updateRoleVisual('penghuni')"
                                type="radio"
                                value="penghuni"
                                {{ old('user_role', 'penghuni') === 'penghuni' ? 'checked' : '' }}
                            />

                            <div class="flex items-center gap-1.5 z-10">
                                <span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">
                                    person_pin
                                </span>

                                <span class="font-label-md text-label-md font-semibold text-on-surface" id="text-role-penghuni">
                                    Penghuni Kos
                                </span>
                            </div>
                            <div class="absolute inset-0 bg-surface-container-lowest rounded-lg shadow-sm transition-all duration-200" id="bg-role-penghuni"></div>
                        </label>

                        <!-- ADMIN -->
                        <label class="relative flex items-center justify-center py-2 px-3 rounded-lg cursor-pointer transition-all duration-200" id="role-admin-container">
                            <input
                                class="sr-only"
                                name="user_role"
                                onchange="updateRoleVisual('admin')"
                                type="radio"
                                value="admin"
                                {{ old('user_role') === 'admin' ? 'checked' : '' }}
                            />

                            <div class="flex items-center gap-1.5 z-10">
                                <span class="material-symbols-outlined text-[18px] text-secondary" id="icon-role-admin">
                                    admin_panel_settings
                                </span>
                                <span class="font-label-md text-label-md font-medium text-on-surface-variant" id="text-role-admin">
                                    Pengelola (Admin)
                                </span>
                            </div>
                            <div class="absolute inset-0 bg-transparent rounded-lg transition-all duration-200" id="bg-role-admin"></div>
                        </label>
                    </div>
                </div>

                <!-- USERNAME / EMAIL -->
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center justify-between" for="username">
                        <span>Nama Pengguna / Email</span>
                        <span class="text-primary font-body-sm text-body-sm">*</span>
                    </label>

                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">
                            alternate_email
                        </span>
                        <input
                            class="login-input w-full pl-10 pr-3.5 py-2.5 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-xl placeholder:text-outline/60"
                            id="username"
                            name="username"
                            placeholder="mahasiswi@kampus.id atau admin"
                            value="{{ old('username') }}"
                            required
                            autocomplete="username"
                            type="text"
                        />

                    </div>
                    @error('username')
                        <p class="text-error text-xs mt-1" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-on-surface-variant font-medium flex items-center justify-between" for="password">
                        <span>Kata Sandi</span>
                        <span class="text-primary font-body-sm text-body-sm">*</span>
                    </label>

                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">
                            lock
                        </span>
                        <input
                            class="login-input w-full pl-10 pr-11 py-2.5 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-xl placeholder:text-outline/60"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                            type="password"
                        />

                        <button
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-2.5 p-1 rounded-lg text-secondary hover:text-on-surface focus:outline-none flex items-center justify-center transition-colors"
                            id="toggle-password"
                            onclick="togglePasswordVisibility()"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[20px]" id="eye-icon">
                                visibility
                            </span>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-error text-xs mt-1" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- LOGIN BUTTON -->
                <button class="w-full mt-2 py-3 px-space-md rounded-xl bg-primary-container text-on-primary-container font-label-lg text-label-lg font-semibold tracking-wide shadow-sm hover:opacity-95 active:scale-[0.99] transition-all duration-150 flex items-center justify-center gap-2 group" type="submit">
                    <span>Masuk ke Akun</span>
                    <span class="material-symbols-outlined text-[20px] transition-transform duration-150 group-hover:translate-x-0.5">
                        login
                    </span>
                </button>
            </form>

            <!-- HELP & ASSISTANCE -->
            <div class="mt-space-md pt-3 flex flex-col items-center text-center gap-1.5">
                <a class="inline-flex items-center gap-1 font-body-sm text-body-sm text-primary hover:underline font-medium" href="https://wa.me/082145005454">
                    <span class="material-symbols-outlined text-[16px]">
                        help_outline
                    </span>
                    <span>Lupa kata sandi? Hubungi Pengelola Kost</span>
                </a>
                <span class="font-body-sm text-body-sm text-on-surface-variant/80">
                    Resepsionis aktif pukul 08.00 - 21.00 WIB
                </span>
            </div>
        </div>

        <!-- DECORATIVE BANNER -->
        <div class="mt-space-md bg-secondary-container/60 rounded-xl p-3 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center shrink-0 shadow-sm text-primary">
                <span class="material-symbols-outlined text-[18px]">
                    home_repair_service
                </span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md font-semibold text-on-surface truncate">
                    Perawatan Cepat &amp; Tanggap
                </span>
                <span class="font-body-sm text-body-sm text-on-surface-variant truncate">
                    Laporkan kendala fasilitas kamar hanya dalam beberapa ketukan.
                </span>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="mt-space-lg text-center flex flex-col items-center gap-1">
            <div class="inline-flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[14px] text-tertiary">
                    code
                </span>
                <span>Tugas Akhir Proyek Mahasiswa PPL</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant/70">
                © 2026 NINAY KOST.ID • Hak Cipta Dilindungi
            </p>
        </footer>
    </div>
</main>

<script>
    function togglePasswordVisibility() {

        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        if (passwordInput.type === 'password') {

            passwordInput.type = 'text';
            eyeIcon.textContent = 'visibility_off';

        } else {

            passwordInput.type = 'password';
            eyeIcon.textContent = 'visibility';

        }
    }


    function updateRoleVisual(role) {

        const bgPenghuni = document.getElementById('bg-role-penghuni');
        const bgAdmin = document.getElementById('bg-role-admin');

        const textPenghuni = document.getElementById('text-role-penghuni');
        const textAdmin = document.getElementById('text-role-admin');

        const iconAdmin = document.getElementById('icon-role-admin');

        if (role === 'penghuni') {

            bgPenghuni.className = 'absolute inset-0 bg-surface-container-lowest rounded-lg shadow-sm transition-all duration-200';

            bgAdmin.className = 'absolute inset-0 bg-transparent rounded-lg transition-all duration-200';

            textPenghuni.className = 'font-label-md text-label-md font-semibold text-on-surface';

            textAdmin.className = 'font-label-md text-label-md font-medium text-on-surface-variant';

            iconAdmin.style.fontVariationSettings = "'FILL' 0";

        } else {

            bgAdmin.className = 'absolute inset-0 bg-surface-container-lowest rounded-lg shadow-sm transition-all duration-200';

            bgPenghuni.className = 'absolute inset-0 bg-transparent rounded-lg transition-all duration-200';

            textAdmin.className = 'font-label-md text-label-md font-semibold text-on-surface';

            textPenghuni.className = 'font-label-md text-label-md font-medium text-on-surface-variant';

            iconAdmin.style.fontVariationSettings = "'FILL' 1";

        }
    }

    // Restore selected role after validation
    document.addEventListener('DOMContentLoaded', function () {

        const selectedRole = document.querySelector(
            'input[name="user_role"]:checked'
        );

        if (selectedRole) {
            updateRoleVisual(selectedRole.value);
        }

    });
</script>
</body>
</html>