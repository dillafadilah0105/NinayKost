<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manage Kos | NINAY KOST.ID</title>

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
                        primary: '#7c5360',
                        'on-primary': '#ffffff',
                        'primary-container': '#d9a6b5',
                        'on-primary-container': '#613a47',
                        secondary: '#685b5f',
                        'secondary-container': '#f1dee3',
                        'on-secondary-container': '#6f6165',
                        background: '#fff8f6',
                        surface: '#fff8f6',
                        'surface-container-low': '#fff1ed',
                        'surface-container': '#ffe9e3',
                        'surface-container-high': '#ffe2da',
                        'surface-container-lowest': '#ffffff',
                        'on-surface': '#271813',
                        'on-surface-variant': '#504447',
                        outline: '#827477',
                        'outline-variant': '#d3c2c6',
                        error: '#ba1a1a',
                        'error-container': '#ffdad6'
                    },
                    fontFamily: {
                        jakarta: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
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

        .form-field {
            width: 100%;
            min-width: 0;
            padding: 11px 13px;
            border: 1px solid #eadde0;
            border-radius: 10px;
            background: #fff;
            color: #271813;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .form-field:focus {
            border-color: #b97f91;
            box-shadow: 0 0 0 3px rgba(217,166,181,.2);
        }

        .form-field::placeholder {
            color: #aa9ba0;
        }

        .section-card {
            border: 1px solid rgba(211,194,198,.45);
            background: #fff;
            border-radius: 17px;
            box-shadow: 0 3px 14px rgba(112,91,85,.035);
        }

        .action-button {
            transition: .2s ease;
        }

        .action-button:active {
            transform: scale(.98);
        }

        details > summary {
            list-style: none;
        }

        details > summary::-webkit-details-marker {
            display: none;
        }

        .expand-icon {
            transition: transform .2s ease;
        }

        details[open] > summary .expand-icon {
            transform: rotate(180deg);
        }

        .edit-panel {
            animation: reveal .18s ease-out;
        }

        @keyframes reveal {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-background text-on-surface antialiased">

    <!-- Header -->
    <header class="fixed top-0 z-40 w-full pt-safe bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(112,91,85,0.04)]">
        <div class="h-16 px-4 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <img
                    src="{{ asset('images/Icon.png') }}"
                    alt="NINAY KOST.ID"
                    class="h-12 w-auto object-contain"
                >
            </a>
                <div class="relative flex items-center justify-center p-0.5 rounded-full bg-secondary-container">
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
    </header>

    <!-- Main -->
    <main class="pt-20 pb-28 px-4">
        <div class="max-w-5xl mx-auto space-y-5">
            <section>
                <div class="flex items-center gap-2 mb-1">
                    <span class="material-symbols-outlined text-primary text-xl">
                        manage_accounts
                    </span>
                    <span class="text-[11px] font-bold tracking-[.16em] uppercase text-primary">
                        Pengaturan Operasional
                    </span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight">
                    Manage Kos
                </h1>
                <p class="text-sm text-on-surface-variant mt-1">
                    Kelola kamar, akun penghuni, dan penempatan kamar dalam satu tempat.
                </p>
            </section>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="rounded-xl bg-[#eaf2ec] border border-[#d7e8da] p-3.5 flex items-start gap-2 text-[#33533b]">
                    <span class="material-symbols-outlined text-lg">
                        check_circle
                    </span>
                    <p class="text-sm">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="rounded-xl bg-error-container border border-[#f1c6c2] p-3.5 text-on-error-container">
                    <div class="flex gap-2 items-center mb-1">
                        <span class="material-symbols-outlined text-lg">
                            error
                        </span>
                        <p class="text-sm font-semibold">
                            Ada data yang perlu diperiksa.
                        </p>
                    </div>

                    <ul class="list-disc pl-5 space-y-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Statistics -->
            <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="section-card p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-secondary-container text-primary flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined">
                            meeting_room
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        Total Kamar
                    </p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $totalRooms }}
                    </p>
                </div>
                <div class="section-card p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-[#eaf2ec] text-[#3d6a48] flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined">
                            check_circle
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        Tersedia
                    </p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $availableRooms }}
                    </p>
                </div>
                <div class="section-card p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-[#ffefed] text-[#9a5148] flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined">
                            bed
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        Terisi
                    </p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $occupiedRooms }}
                    </p>
                </div>
                <div class="section-card p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-[#f4eee5] text-[#796447] flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined">
                            groups
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        Penghuni Aktif
                    </p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $activeTenantCount }}
                    </p>
                </div>
            </section>

            <section class="section-card p-4 sm:p-5 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">
                                apartment
                            </span>
                            <h2 class="font-bold text-base">
                                Manajemen Kamar
                            </h2>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1">
                            Tambahkan kamar, ubah detail, atau kurangi jumlah kamar kos.
                        </p>
                    </div>
                    <span class="rounded-full bg-secondary-container text-primary px-3 py-1 text-xs font-semibold">
                        {{ $totalRooms }} Kamar
                    </span>
                </div>

                <!-- Add Room Toggle -->
                <details class="rounded-xl overflow-hidden">
                    <summary class="cursor-pointer action-button rounded-xl bg-primary text-white px-4 py-3.5 flex items-center justify-center gap-2 text-sm font-semibold hover:bg-[#654350]">
                        <span class="material-symbols-outlined text-lg">
                            add_circle
                        </span>
                        Tambah Kamar Baru
                        <span class="material-symbols-outlined text-lg expand-icon">
                            expand_more
                        </span>
                    </summary>

                    <!-- Add Room Form -->
                    <div class="edit-panel mt-3 rounded-xl bg-surface-container-low p-4">
                        <h3 class="text-sm font-bold mb-1 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">
                                meeting_room
                            </span>
                            Data Kamar Baru
                        </h3>
                        <p class="text-[11px] text-on-surface-variant mb-3">
                            Lengkapi informasi kamar yang ingin ditambahkan.
                        </p>
                        <form action="{{ route('admin.rooms.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Nomor Kamar
                                </label>
                                <input
                                    type="text"
                                    name="room_number"
                                    value="{{ old('room_number') }}"
                                    placeholder="Contoh: A01"
                                    maxlength="50"
                                    required
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Lantai
                                </label>
                                <input
                                    type="number"
                                    name="floor"
                                    value="{{ old('floor') }}"
                                    min="0"
                                    max="100"
                                    placeholder="Contoh: 1"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Harga per Bulan
                                </label>
                                <input
                                    type="number"
                                    name="price"
                                    value="{{ old('price') }}"
                                    min="0"
                                    step="1000"
                                    placeholder="Contoh: 750000"
                                    required
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Deskripsi (Opsional)
                                </label>
                                <input
                                    type="text"
                                    name="description"
                                    value="{{ old('description') }}"
                                    maxlength="5000"
                                    placeholder="Fasilitas kamar..."
                                    class="form-field"
                                >
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="action-button w-full sm:w-auto rounded-lg bg-primary text-white px-5 py-3 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-[#654350]">
                                    <span class="material-symbols-outlined text-lg">
                                        add
                                    </span>
                                    Simpan Kamar Baru
                                </button>
                            </div>
                        </form>
                    </div>
                </details>

                <!-- Room List -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold">
                            Daftar Kamar
                        </h3>
                        <span class="text-xs text-on-surface-variant">
                            {{ $rooms->count() }} data
                        </span>
                    </div>
                    @forelse ($rooms as $room)
                        @php
                            $roomOccupancy = $occupancyByRoom->get($room->id);
                            $roomStatus = $roomOccupancy
                                ? 'occupied'
                                : ($room->status === 'maintenance'
                                    ? 'maintenance'
                                    : 'available');
                            $roomStatusLabel = match ($roomStatus) {
                                'occupied' => 'Terisi',
                                'maintenance' => 'Perawatan',
                                default => 'Tersedia',
                            };
                        @endphp
                        <article class="rounded-xl border border-outline-variant/60 p-3.5 sm:p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined">
                                            door_front
                                        </span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h4 class="font-bold text-sm">
                                                Kamar {{ $room->room_number }}
                                            </h4>
                                            <span class="text-[10px] px-2 py-1 rounded-full font-semibold
                                                {{ $roomStatus === 'occupied'
                                                    ? 'bg-[#ffefed] text-[#9a5148]'
                                                    : ($roomStatus === 'maintenance'
                                                        ? 'bg-[#f4eee5] text-[#796447]'
                                                        : 'bg-[#eaf2ec] text-[#3d6a48]') }}">
                                                {{ $roomStatusLabel }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-on-surface-variant mt-1">
                                            Lantai {{ $room->floor ?? '-' }}
                                            <span class="mx-1">·</span>
                                            Rp{{ number_format((float) $room->price, 0, ',', '.') }}/bulan
                                        </p>
                                        @if ($roomOccupancy?->user)
                                            <p class="text-xs text-primary mt-1">
                                                Penghuni: {{ $roomOccupancy->user->name }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Room Toggle -->
                            <details class="mt-3 details-panel">
                                <summary class="cursor-pointer rounded-lg bg-surface-container-low px-3 py-3 text-xs font-semibold text-secondary flex items-center justify-center gap-1.5 hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined text-base">
                                        edit
                                    </span>
                                    Kelola Kamar
                                    <span class="material-symbols-outlined text-base expand-icon">
                                        expand_more
                                    </span>
                                </summary>
                                <div class="edit-panel mt-3 pt-3 border-t border-outline-variant/50">

                                    <!-- Edit Form -->
                                    <form
                                        id="room-update-{{ $room->id }}"
                                        action="{{ route('admin.rooms.update', $room) }}"
                                        method="POST"
                                        class="grid grid-cols-1 sm:grid-cols-2 gap-3"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Nomor Kamar
                                            </label>
                                            <input
                                                type="text"
                                                name="room_number"
                                                value="{{ $room->room_number }}"
                                                maxlength="50"
                                                required
                                                class="form-field"
                                            >
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Lantai
                                            </label>
                                            <input
                                                type="number"
                                                name="floor"
                                                value="{{ $room->floor }}"
                                                min="0"
                                                max="100"
                                                class="form-field"
                                            >
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Harga Bulanan
                                            </label>
                                            <input
                                                type="number"
                                                name="price"
                                                value="{{ $room->price }}"
                                                min="0"
                                                step="1000"
                                                required
                                                class="form-field"
                                            >
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Status Kamar
                                            </label>
                                            <select name="status" class="form-field">
                                                <option
                                                    value="available"
                                                    @selected($room->status !== 'maintenance')
                                                >
                                                    Tersedia
                                                </option>
                                                <option
                                                    value="maintenance"
                                                    @selected($room->status === 'maintenance')
                                                >
                                                    Perawatan
                                                </option>
                                            </select>
                                            <p class="text-[10px] text-on-surface-variant mt-1">
                                                Kamar yang ditempati akan berstatus Terisi otomatis.
                                            </p>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Deskripsi
                                            </label>
                                            <textarea name="description" rows="2" maxlength="5000" class="form-field resize-y">{{ $room->description }}</textarea>
                                        </div>
                                    </form>

                                    <!-- Room Action Buttons -->
                                    <div class="flex flex-col sm:flex-row gap-2 mt-3">
                                        <button type="submit" form="room-update-{{ $room->id }}" class="action-button flex-1 rounded-lg bg-primary text-white px-4 py-3 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-[#654350]">
                                            <span class="material-symbols-outlined text-base">
                                                save
                                            </span>
                                            Simpan Perubahan
                                        </button>
                                        <form
                                            action="{{ route('admin.rooms.destroy', $room) }}"
                                            method="POST"
                                            class="flex-1"
                                            onsubmit="return confirm('Yakin ingin menghapus kamar {{ $room->room_number }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button w-full rounded-lg border border-[#efc8c8] bg-[#fff1ed] text-error px-4 py-3 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-error-container">
                                                <span class="material-symbols-outlined text-base">
                                                    delete
                                                </span>
                                                Hapus Kamar
                                            </button>
                                        </form>
                                    </div>
                                    <p class="text-[10px] text-on-surface-variant mt-2 leading-relaxed">
                                        Kamar yang memiliki riwayat penghuni atau laporan tidak dapat dihapus. Gunakan status perawatan jika kamar tidak lagi digunakan.
                                    </p>
                                </div>
                            </details>
                            @if ($room->description)
                                <p class="text-xs text-on-surface-variant mt-3 pt-3 border-t border-outline-variant/40">
                                    {{ $room->description }}
                                </p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-outline-variant p-7 text-center">
                            <span class="material-symbols-outlined text-3xl text-primary">
                                meeting_room
                            </span>
                            <p class="font-semibold text-sm mt-2">
                                Belum ada kamar
                            </p>
                            <p class="text-xs text-on-surface-variant mt-1">
                                Tekan tombol Tambah Kamar Baru untuk memulai.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- =========================================
                 TENANT MANAGEMENT
            ========================================== -->
            <section class="section-card p-4 sm:p-5 space-y-4">

                <!-- Section Heading -->
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">
                                group
                            </span>
                            <h2 class="font-bold text-base">
                                Akun Penghuni
                            </h2>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1">
                            Buat akun dan hubungkan penghuni dengan kamar untuk kebutuhan laporan.
                        </p>
                    </div>
                    <span class="rounded-full bg-secondary-container text-primary px-3 py-1 text-xs font-semibold">
                        {{ $tenants->count() }} Akun
                    </span>
                </div>

                <!-- Tenant Toggle -->
                <details class="rounded-xl overflow-hidden">
                    <summary class="cursor-pointer action-button rounded-xl bg-primary text-white px-4 py-3.5 flex items-center justify-center gap-2 text-sm font-semibold hover:bg-[#654350]">
                        <span class="material-symbols-outlined text-lg">
                            person_add
                        </span>
                        Buat Akun Penghuni
                        <span class="material-symbols-outlined text-lg expand-icon">
                            expand_more
                        </span>
                    </summary>

                    <!-- Create Tenant Form -->
                    <div class="edit-panel mt-3 rounded-xl bg-surface-container-low p-4">
                        <h3 class="text-sm font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">
                                person_add
                            </span>
                            Data Akun Baru
                        </h3>
                        <p class="text-[11px] text-on-surface-variant mt-1 mb-3">
                            Isi data akses akun dan tentukan kamar penghuni.
                        </p>
                        <form
                            action="{{ route('admin.tenants.store') }}"
                            method="POST"
                            class="grid grid-cols-1 sm:grid-cols-2 gap-3"
                        >
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Nama Penghuni
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    maxlength="255"
                                    required
                                    placeholder="Nama lengkap"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Username
                                </label>
                                <input
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    maxlength="255"
                                    required
                                    placeholder="username"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Email Login
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    maxlength="255"
                                    required
                                    placeholder="nama@email.com"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Nomor Kamar
                                </label>
                                <select name="room_id" required class="form-field">
                                    <option value="">
                                        Pilih kamar tersedia
                                    </option>
                                    @foreach ($rooms as $room)
                                        @php
                                            $occupant = $occupancyByRoom->get($room->id);
                                            $canChoose = !$occupant &&
                                                $room->status !== 'maintenance';
                                        @endphp
                                        @if ($canChoose)
                                            <option
                                                value="{{ $room->id }}"
                                                @selected(old('room_id') == $room->id)
                                            >
                                                Kamar {{ $room->room_number }}
                                                · Rp{{ number_format((float) $room->price, 0, ',', '.') }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Password Awal
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    minlength="8"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Konfirmasi Password
                                </label>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    minlength="8"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="form-field"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1.5">
                                    Tanggal Mulai Menempati
                                </label>
                                <input
                                    type="date"
                                    name="start_date"
                                    value="{{ old('start_date', now('Asia/Jakarta')->toDateString()) }}"
                                    required
                                    class="form-field"
                                >
                            </div>
                            <div class="flex items-end">
                                <button
                                    type="submit"
                                    class="action-button w-full h-[42px] rounded-lg bg-primary text-white text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-[#654350]"
                                >
                                    <span class="material-symbols-outlined text-lg">
                                        person_add
                                    </span>
                                    Buat Akun
                                </button>
                            </div>
                        </form>
                        <div class="rounded-lg bg-white/80 p-3 mt-3 flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-base">
                                info
                            </span>
                            <p class="text-[11px] text-on-surface-variant leading-relaxed">
                                Admin cukup membuat akses akun dan menentukan kamar. Nomor telepon, foto profil, dan informasi pribadi lainnya dapat diisi penghuni sendiri setelah login.
                            </p>
                        </div>
                    </div>
                </details>

                <!-- Tenant List -->
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold">
                            Daftar Penghuni
                        </h3>
                        <p class="text-xs text-on-surface-variant">
                            {{ $activeTenantCount }} aktif
                            <span class="mx-1">·</span>
                            {{ $inactiveTenantCount }} nonaktif
                        </p>
                    </div>
                    @forelse ($tenants as $tenant)
                        @php
                            $tenantOccupancy = $occupancyByUser->get($tenant->id);
                            $tenantRoomId = $tenantOccupancy?->room_id;
                        @endphp
                        <article class="rounded-xl border border-outline-variant/60 p-3.5 sm:p-4">

                            <!-- Tenant Summary -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-secondary-container text-primary flex items-center justify-center font-bold shrink-0">
                                        {{ mb_strtoupper(mb_substr($tenant->name ?: 'P', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm truncate">
                                            {{ $tenant->name }}
                                        </h4>
                                        <p class="text-xs text-on-surface-variant truncate mt-0.5">
                                            {{ $tenant->email }}
                                        </p>
                                        <p class="text-[11px] text-on-surface-variant mt-1">
                                            @if ($tenantOccupancy?->room)
                                                Kamar {{ $tenantOccupancy->room->room_number }}
                                            @else
                                                Belum memiliki kamar aktif
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <span class="text-[10px] px-2.5 py-1 rounded-full font-semibold shrink-0
                                    {{ $tenant->is_active
                                        ? 'bg-[#eaf2ec] text-[#3d6a48]'
                                        : 'bg-[#ffefed] text-[#9a5148]' }}">
                                    {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <!-- Edit Tenant Toggle -->
                            <details class="mt-3 details-panel">
                                <summary class="list-none cursor-pointer rounded-lg bg-surface-container-low px-3 py-3 text-xs font-semibold text-secondary flex items-center justify-center gap-1.5 hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined text-base">
                                        manage_accounts
                                    </span>
                                    Kelola Akun
                                    <span class="material-symbols-outlined text-base expand-icon">
                                        expand_more
                                    </span>
                                </summary>
                                <div class="edit-panel mt-3 pt-3 border-t border-outline-variant/50">
                                    <form
                                        action="{{ route('admin.tenants.update', $tenant) }}"
                                        method="POST"
                                        class="grid grid-cols-1 sm:grid-cols-2 gap-3"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <!-- Name -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Nama Penghuni
                                            </label>
                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ $tenant->name }}"
                                                maxlength="255"
                                                required
                                                class="form-field"
                                            >
                                        </div>

                                        <!-- Username -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Username
                                            </label>
                                            <input
                                                type="text"
                                                name="username"
                                                value="{{ $tenant->username }}"
                                                maxlength="255"
                                                required
                                                class="form-field"
                                            >
                                        </div>

                                        <!-- Email -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Email
                                            </label>
                                            <input
                                                type="email"
                                                name="email"
                                                value="{{ $tenant->email }}"
                                                maxlength="255"
                                                required
                                                class="form-field"
                                            >
                                        </div>

                                        <!-- Room -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Kamar
                                            </label>
                                            <select name="room_id" class="form-field">
                                                <option value="">
                                                    Pilih kamar
                                                </option>

                                                @foreach ($rooms as $room)
                                                    @php
                                                        $roomOccupant = $occupancyByRoom->get($room->id);
                                                        $isCurrentRoom = (int) $tenantRoomId === (int) $room->id;
                                                        $roomTakenByOther = $roomOccupant &&
                                                            (int) $roomOccupant->user_id !== (int) $tenant->id;
                                                        $roomDisabled = $roomTakenByOther ||
                                                            $room->status === 'maintenance';
                                                    @endphp

                                                    <option value="{{ $room->id }}" @selected($isCurrentRoom) @disabled($roomDisabled)>
                                                        Kamar {{ $room->room_number }}
                                                        @if ($roomDisabled)
                                                            — Tidak tersedia
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Start Date -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Tanggal Mulai Menempati
                                            </label>
                                            <input
                                                type="date"
                                                name="start_date"
                                                value="{{ $tenantOccupancy?->start_date
                                                    ? \Illuminate\Support\Carbon::parse($tenantOccupancy->start_date)->format('Y-m-d')
                                                    : now('Asia/Jakarta')->toDateString() }}"
                                                class="form-field"
                                            >
                                        </div>

                                        <!-- Account Active -->
                                        <div class="flex items-end">
                                            <input type="hidden" name="is_active" value="0">
                                            <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer py-3">
                                                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 accent-[#7c5360]" @checked($tenant->is_active)>
                                                Akun penghuni aktif
                                            </label>
                                        </div>

                                        <!-- New Password -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Password Baru
                                            </label>
                                            <input
                                                type="password"
                                                name="password"
                                                minlength="8"
                                                autocomplete="new-password"
                                                placeholder="Kosongkan jika tidak diganti"
                                                class="form-field"
                                            >
                                            <p class="text-[10px] text-on-surface-variant mt-1">
                                                Minimal 8 karakter jika ingin mengganti.
                                            </p>
                                        </div>

                                        <!-- Confirm Password -->
                                        <div>
                                            <label class="block text-xs font-semibold mb-1.5">
                                                Konfirmasi Password Baru
                                            </label>
                                            <input
                                                type="password"
                                                name="password_confirmation"
                                                minlength="8"
                                                autocomplete="new-password"
                                                placeholder="Ulangi password baru"
                                                class="form-field"
                                            >
                                            <p class="text-[10px] text-on-surface-variant mt-1">
                                                Isi sama dengan password baru.
                                            </p>
                                        </div>

                                        <!-- Save -->
                                        <div class="sm:col-span-2">
                                            <button type="submit" class="action-button w-full sm:w-auto rounded-lg bg-primary text-white px-5 py-3 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-[#654350]">
                                                <span class="material-symbols-outlined text-base">
                                                    save
                                                </span>
                                                Simpan Perubahan Akun
                                            </button>
                                        </div>
                                    </form>
                                    <div class="rounded-lg bg-surface-container-low p-3 mt-3 space-y-1">
                                        <p class="text-[10px] text-on-surface-variant leading-relaxed">
                                            <strong class="text-on-surface">Penggantian password:</strong>
                                            Isi Password Baru dan Konfirmasi Password Baru. Jika kedua kolom kosong, password lama tidak akan berubah.
                                        </p>
                                        <p class="text-[10px] text-on-surface-variant leading-relaxed">
                                            Menonaktifkan akun akan mengakhiri penempatan kamar aktif. Riwayat laporan penghuni tetap disimpan.
                                        </p>
                                    </div>
                                </div>
                            </details>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-outline-variant p-7 text-center">
                            <span class="material-symbols-outlined text-3xl text-primary">
                                group
                            </span>
                            <p class="font-semibold text-sm mt-2">
                                Belum ada akun penghuni
                            </p>
                            <p class="text-xs text-on-surface-variant mt-1">
                                Tekan tombol Buat Akun Penghuni untuk memulai.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>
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
