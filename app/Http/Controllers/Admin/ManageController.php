<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Room;
use App\Models\RoomOccupant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ManageController extends Controller
{
    // Memeriksa kelengkapan konfigurasi Supabase.
    private function supabaseConfigured(): bool
    {
        return filled(config('supabase.url'))
            && filled(config('supabase.service_role_key'))
            && filled(config('supabase.profile_bucket'));
    }

    // Menyiapkan HTTP client dengan autentikasi Supabase.
    private function supabaseHttp()
    {
        $key = trim(
            (string) config('supabase.service_role_key')
        );

        if (!$this->supabaseConfigured() || $key === '') {
            throw new \RuntimeException(
                'Konfigurasi Supabase Storage belum lengkap.'
            );
        }

        $client = Http::acceptJson()
            ->asJson()
            ->timeout(30)
            ->withHeaders([
                'apikey' => $key,
            ]);

        if (Str::startsWith($key, 'eyJ')) {
            $client = $client->withToken($key);
        }

        return $client;
    }

    // Membentuk URL endpoint Supabase Storage.
    private function storageEndpoint(string $path): string
    {
        return rtrim(config('supabase.url'), '/')
            . '/storage/v1/'
            . ltrim($path, '/');
    }

    // Mengamankan setiap segmen path Storage.
    private function encodeStoragePath(string $path): string
    {
        return implode(
            '/',
            array_map('rawurlencode', explode('/', $path))
        );
    }

    // Mengubah URL Storage relatif menjadi URL absolut.
    private function absoluteStorageUrl(string $url): string
    {
        if (Str::startsWith($url, ['https://', 'http://'])) {
            return $url;
        }

        return rtrim(config('supabase.url'), '/')
            . '/storage/v1/'
            . ltrim($url, '/');
    }

    // Membuat signed URL untuk membaca file privat.
    private function createSignedReadUrl(string $path): ?string
    {
        try {
            $bucket = rawurlencode(
                config('supabase.profile_bucket')
            );

            $encodedPath = $this->encodeStoragePath($path);

            $response = $this->supabaseHttp()->post(
                $this->storageEndpoint(
                    "object/sign/{$bucket}/{$encodedPath}"
                ),
                [
                    'expiresIn' => config(
                        'supabase.signed_url_ttl',
                        3600
                    ),
                ]
            );

            if (!$response->successful()) {
                Log::warning(
                    'Gagal membuat signed read URL Supabase.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]
                );

                return null;
            }

            $signedUrl = $response->json('signedURL')
                ?? $response->json('signedUrl');

            return $signedUrl
                ? $this->absoluteStorageUrl($signedUrl)
                : null;

        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    // Mengambil URL foto profil dari Supabase atau Laravel Storage.
    private function getProfilePhotoUrl(User $user): ?string
    {
        if (!$user->photo_path) {
            return null;
        }

        if (Str::startsWith(
            $user->photo_path,
            'profiles/' . $user->id . '/'
        )) {
            return $this->createSignedReadUrl(
                $user->photo_path
            );
        }

        if (Storage::disk('public')->exists($user->photo_path)) {
            return Storage::disk('public')->url(
                $user->photo_path
            );
        }

        return null;
    }

    // Menampilkan data kamar, penghuni, dan statistik pengelolaan.
    public function index(): View
    {

        $user = auth()->user();

        $profilePhoto = $this->getProfilePhotoUrl($user);

        $userInitial = mb_strtoupper(
            mb_substr($user->name ?: 'A', 0, 1)
        );

        $rooms = Room::query()
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $tenants = User::query()
            ->where('role', 'tenant')
            ->orderBy('name')
            ->get();

        $activeOccupancies = RoomOccupant::query()
            ->with(['user', 'room'])
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        today('Asia/Jakarta')
                    );
            })
            ->get();

        $occupancyByRoom = $activeOccupancies->keyBy('room_id');
        $occupancyByUser = $activeOccupancies->keyBy('user_id');

        $totalRooms = $rooms->count();

        $occupiedRooms = $occupancyByRoom->count();

        $maintenanceRooms = $rooms
            ->where('status', 'maintenance')
            ->count();

        $availableRooms = max(
            0,
            $totalRooms - $occupiedRooms - $maintenanceRooms
        );

        $activeTenantCount = $tenants
            ->where('is_active', true)
            ->count();

        $inactiveTenantCount = $tenants
            ->where('is_active', false)
            ->count();

        return view('admin.manage', compact(
            'user',
            'userInitial',
            'profilePhoto',
            'rooms',
            'tenants',
            'occupancyByRoom',
            'occupancyByUser',
            'totalRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'availableRooms',
            'activeTenantCount',
            'inactiveTenantCount'
        ));
    }

    // Memvalidasi dan menyimpan kamar baru.
    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                'unique:rooms,room_number',
            ],
            'floor' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $room = new Room();
        $room->room_number = $validated['room_number'];
        $room->floor = $validated['floor'] ?? null;
        $room->price = $validated['price'];
        $room->description = $validated['description'] ?? null;
        $room->status = 'available';
        $room->save();

        return redirect()
            ->route('admin.manage')
            ->with('success', 'Kamar baru berhasil ditambahkan.');
    }

    // Memperbarui data dan status kamar.
    public function updateRoom(
        Request $request,
        Room $room
    ): RedirectResponse {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')->ignore($room->id),
            ],
            'floor' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'status' => [
                'required',
                Rule::in(['available', 'maintenance']),
            ],
        ]);

        $hasActiveOccupant = $this->roomHasActiveOccupant($room->id);

        $room->room_number = $validated['room_number'];
        $room->floor = $validated['floor'] ?? null;
        $room->price = $validated['price'];
        $room->description = $validated['description'] ?? null;

        $room->status = $hasActiveOccupant
            ? 'occupied'
            : $validated['status'];

        $room->save();

        return redirect()
            ->route('admin.manage')
            ->with('success', 'Informasi kamar berhasil diperbarui.');
    }

    // Menghapus kamar jika belum memiliki riwayat.
    public function destroyRoom(Room $room): RedirectResponse
    {
        $hasOccupancyHistory = RoomOccupant::query()
            ->where('room_id', $room->id)
            ->exists();

        $hasReportHistory = Report::query()
            ->where('room_id', $room->id)
            ->exists();

        if ($hasOccupancyHistory || $hasReportHistory) {
            return redirect()
                ->route('admin.manage')
                ->withErrors([
                    'room_delete' =>
                        "Kamar {$room->room_number} tidak dapat dihapus karena sudah memiliki riwayat penghuni atau laporan. Ubah statusnya menjadi perawatan apabila kamar tidak lagi digunakan.",
                ]);
        }

        $room->delete();

        return redirect()
            ->route('admin.manage')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    // Membuat akun penghuni dan menetapkan kamar.
    public function storeTenant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'username' => [
                'required',
                'string',
                'max:255',
                'unique:users,username',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'room_id' => [
                'required',
                'integer',
                'exists:rooms,id',
            ],
            'start_date' => [
                'required',
                'date',
            ],
        ]);

        DB::transaction(function () use ($validated): void {
            $room = $this->getAssignableRoom(
                (int) $validated['room_id']
            );

            $tenant = new User();
            $tenant->name = $validated['name'];
            $tenant->username = $validated['username'];
            $tenant->email = $validated['email'];
            $tenant->password = Hash::make($validated['password']);
            $tenant->role = 'tenant';
            $tenant->is_active = true;
            $tenant->save();

            $this->assignRoom(
                $tenant,
                $room,
                $validated['start_date']
            );
        });

        return redirect()
            ->route('admin.manage')
            ->with('success', 'Akun penghuni berhasil dibuat dan ditempatkan ke kamar.');
    }

    // Memperbarui akun, status, dan penempatan penghuni.
    public function updateTenant(
        Request $request,
        User $tenant
    ): RedirectResponse {
        abort_unless($tenant->role === 'tenant', 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($tenant->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($tenant->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'room_id' => [
                'nullable',
                'required_if:is_active,1',
                'integer',
                'exists:rooms,id',
            ],
            'start_date' => [
                'nullable',
                'required_if:is_active,1',
                'date',
            ],
        ]);

        DB::transaction(function () use (
            $tenant,
            $validated
        ): void {
            $tenant->name = $validated['name'];
            $tenant->username = $validated['username'];
            $tenant->email = $validated['email'];
            $tenant->is_active = (bool) $validated['is_active'];

            if (!empty($validated['password'])) {
                $tenant->password = Hash::make(
                    $validated['password']
                );
            }

            $tenant->save();

            if (!$tenant->is_active) {
                $this->closeActiveOccupancies($tenant);
                return;
            }

            $room = $this->getAssignableRoom(
                (int) $validated['room_id'],
                $tenant->id
            );

            $this->assignRoom(
                $tenant,
                $room,
                $validated['start_date']
            );
        });

        return redirect()
            ->route('admin.manage')
            ->with('success', 'Akun dan penempatan penghuni berhasil diperbarui.');
    }

    // Memastikan kamar tersedia dan belum ditempati.
    private function getAssignableRoom(
        int $roomId,
        ?int $ignoreUserId = null
    ): Room {
        $room = Room::query()
            ->lockForUpdate()
            ->findOrFail($roomId);

        if ($room->status === 'maintenance') {
            throw ValidationException::withMessages([
                'room_id' => 'Kamar tersebut sedang dalam perawatan.',
            ]);
        }

        $query = RoomOccupant::query()
            ->where('room_id', $room->id)
            ->where('status', 'active')
            ->where(function ($builder) {
                $builder->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        today('Asia/Jakarta')
                    );
            });

        if ($ignoreUserId !== null) {
            $query->where('user_id', '!=', $ignoreUserId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'room_id' => 'Kamar tersebut sudah ditempati penghuni lain.',
            ]);
        }

        return $room;
    }

    // Menempatkan penghuni dan memperbarui status kamar.
    private function assignRoom(
        User $tenant,
        Room $room,
        string $startDate
    ): void {
        $currentOccupancy = $this->activeOccupancyForTenant(
            $tenant->id
        );

        if (
            $currentOccupancy &&
            (int) $currentOccupancy->room_id === (int) $room->id
        ) {
            $currentOccupancy->start_date = $startDate;
            $currentOccupancy->end_date = null;
            $currentOccupancy->status = 'active';
            $currentOccupancy->save();
        } else {
            $this->closeActiveOccupancies($tenant);

            $occupancy = new RoomOccupant();
            $occupancy->user_id = $tenant->id;
            $occupancy->room_id = $room->id;
            $occupancy->start_date = $startDate;
            $occupancy->end_date = null;
            $occupancy->status = 'active';
            $occupancy->save();
        }

        $room->status = 'occupied';
        $room->save();
    }

    // Mengambil penempatan aktif milik penghuni.
    private function activeOccupancyForTenant(
        int $tenantId
    ): ?RoomOccupant {
        return RoomOccupant::query()
            ->where('user_id', $tenantId)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        today('Asia/Jakarta')
                    );
            })
            ->latest('start_date')
            ->latest('id')
            ->lockForUpdate()
            ->first();
    }

    // Menutup penempatan aktif dan menyinkronkan status kamar.
    private function closeActiveOccupancies(User $tenant): void
    {
        $occupancies = RoomOccupant::query()
            ->where('user_id', $tenant->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        today('Asia/Jakarta')
                    );
            })
            ->lockForUpdate()
            ->get();

        foreach ($occupancies as $occupancy) {
            $roomId = $occupancy->room_id;

            $occupancy->status = 'ended';
            $occupancy->end_date = today('Asia/Jakarta');
            $occupancy->save();

            $this->syncRoomStatus($roomId);
        }
    }

    // Menyesuaikan status kamar berdasarkan penghuni aktif.
    private function syncRoomStatus(int $roomId): void
    {
        $room = Room::query()->find($roomId);

        if (!$room) {
            return;
        }

        $hasActiveOccupant = $this->roomHasActiveOccupant($roomId);

        if ($hasActiveOccupant) {
            $room->status = 'occupied';
        } elseif ($room->status === 'occupied') {
            $room->status = 'available';
        }

        $room->save();
    }

    // Memeriksa apakah kamar memiliki penghuni aktif.
    private function roomHasActiveOccupant(int $roomId): bool
    {
        return RoomOccupant::query()
            ->where('room_id', $roomId)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        today('Asia/Jakarta')
                    );
            })
            ->exists();
    }
}