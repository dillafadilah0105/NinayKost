<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    
    // Menampilkan formulir laporan beserta informasi kamar dan profil penghuni.
    public function create(): View
    {
        $user = auth()->user();

        $activeOccupancy = $this->getActiveOccupancy($user);
        $activeRoom = $activeOccupancy?->room;

        
        $profilePhoto = $this->getProfilePhotoUrl($user);

        $userInitial = Str::upper(
            Str::substr($user->name ?: 'U', 0, 1)
        );

        return view('user.reports', compact(
            'user',
            'userInitial',
            'profilePhoto',
            'activeOccupancy',
            'activeRoom'
        ));
    }
    
    // Memeriksa kelengkapan konfigurasi Supabase Storage.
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

        $request = Http::acceptJson()
            ->asJson()
            ->timeout(30)
            ->withHeaders([
                'apikey' => $key,
            ]);

        
        if (Str::startsWith($key, 'eyJ')) {
            $request = $request->withToken($key);
        }

        return $request;
    }

    
    // Membentuk endpoint API Supabase Storage.
    private function storageEndpoint(string $path): string
    {
        return rtrim(config('supabase.url'), '/')
            . '/storage/v1/'
            . ltrim($path, '/');
    }

    
    // Mengamankan setiap segmen path penyimpanan.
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

    
    // Membuat URL sementara untuk membaca foto profil dari Supabase.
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
                    'Gagal membuat signed read URL foto profil.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]
                );

                return null;
            }

            $signedUrl = $response->json('signedURL')
                ?? $response->json('signedUrl');

            if (!is_string($signedUrl) || $signedUrl === '') {
                Log::warning(
                    'Respons signed read URL tidak memiliki URL.',
                    [
                        'response' => $response->json(),
                    ]
                );

                return null;
            }

            return $this->absoluteStorageUrl($signedUrl);

        } catch (Throwable $exception) {
            Log::error(
                'Terjadi kesalahan saat mengambil foto profil.',
                [
                    'message' => $exception->getMessage(),
                ]
            );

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
     
    // Membuat URL sementara untuk mengunggah foto laporan ke Supabase.
    public function createPhotoUploadUrl(): JsonResponse
    {
        $user = auth()->user();

        $supabaseUrl = rtrim(
            (string) config('supabase.url'),
            '/'
        );

        $key = trim(
            (string) config('supabase.service_role_key')
        );

        
        $bucket = (string) config(
            'supabase.profile_bucket',
            'profile-photos'
        );

        if ($supabaseUrl === '' || $key === '' || $bucket === '') {
            Log::error(
                'Konfigurasi Supabase upload foto laporan belum lengkap.'
            );

            return response()->json([
                'message' => 'Konfigurasi penyimpanan foto belum lengkap.',
            ], 500);
        }

        
        $path = 'reports/'
            . $user->id
            . '/'
            . Str::uuid()
            . '.jpg';

        $encodedPath = $this->encodeStoragePath($path);

        try {
            $request = Http::acceptJson()
                ->asJson()
                ->timeout(30)
                ->withHeaders([
                    'apikey' => $key,
                ]);

            
            if (Str::startsWith($key, 'eyJ')) {
                $request = $request->withToken($key);
            }

            $endpoint = $supabaseUrl
                . '/storage/v1/object/upload/sign/'
                . rawurlencode($bucket)
                . '/'
                . $encodedPath;

            $response = $request->post($endpoint, []);

            if (!$response->successful()) {
                Log::error(
                    'Supabase gagal membuat signed upload URL foto laporan.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'user_id' => $user->id,
                    ]
                );

                return response()->json([
                    'message' => 'Supabase gagal menyiapkan upload foto. Periksa bucket dan akses Storage.',
                ], 422);
            }

            
            $signedUrl = $response->json('url')
                ?? $response->json('signedURL')
                ?? $response->json('signedUrl');

            if (!is_string($signedUrl) || $signedUrl === '') {
                Log::error(
                    'Respons signed upload Supabase tidak memiliki URL.',
                    [
                        'response' => $response->json(),
                        'user_id' => $user->id,
                    ]
                );

                return response()->json([
                    'message' => 'Supabase tidak memberikan URL upload.',
                ], 500);
            }

            if (Str::startsWith($signedUrl, ['https://', 'http://'])) {
                $uploadUrl = $signedUrl;
            } elseif (Str::startsWith($signedUrl, '/storage/v1/')) {
                $uploadUrl = $supabaseUrl . $signedUrl;
            } elseif (Str::startsWith($signedUrl, '/')) {
                $uploadUrl = $supabaseUrl . '/storage/v1' . $signedUrl;
            } else {
                $uploadUrl = $supabaseUrl
                    . '/storage/v1/'
                    . ltrim($signedUrl, '/');
            }

            return response()->json([
                'upload_url' => $uploadUrl,
                'path' => $path,
            ]);

        } catch (Throwable $exception) {
            Log::error(
                'Tidak dapat membuat signed upload URL foto laporan.',
                [
                    'user_id' => $user->id,
                    'message' => $exception->getMessage(),
                ]
            );

            return response()->json([
                'message' => 'Tidak dapat menghubungi Supabase. Silakan coba kembali.',
            ], 500);
        }
    }
        
    // Memvalidasi dan menyimpan laporan penghuni ke database.
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'required',
                'in:air,listrik,elektronik,wifi,sanitasi',
            ],

            'urgensi' => [
                'required',
                'in:normal,urgent',
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'photo_path' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) use ($user) {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $expectedPrefix = 'reports/' . $user->id . '/';

                    if (
                        !Str::startsWith($value, $expectedPrefix) ||
                        !Str::endsWith(Str::lower($value), '.jpg')
                    ) {
                        $fail('Path foto laporan tidak valid.');

                        return;
                    }

                    $filename = Str::after(
                        $value,
                        $expectedPrefix
                    );

                    $uuid = Str::replaceLast(
                        '.jpg',
                        '',
                        $filename
                    );

                    if (!Str::isUuid($uuid)) {
                        $fail('Identitas file foto tidak valid.');
                    }
                },
            ],
        ], [
            'judul.required' => 'Judul laporan wajib diisi.',
            'kategori.required' => 'Pilih kategori fasilitas.',
            'urgensi.required' => 'Pilih tingkat urgensi.',
        ]);
        
        $activeOccupancy = $this->getActiveOccupancy($user);

        if (!$activeOccupancy || !$activeOccupancy->room) {
            return back()
                ->withInput()
                ->withErrors([
                    'room' => 'Data kamar aktif tidak ditemukan. Silakan hubungi pengelola kos.',
                ]);
        }
     
        Report::create([
            'ticket_code' => $this->generateTicketCode(),

            'user_id' => $user->id,
            'room_id' => $activeOccupancy->room_id,

            'title' => $validated['judul'],
            'category' => $validated['kategori'],
            'urgency' => $validated['urgensi'],

            'description' => $validated['deskripsi'] ?? null,
            'photo_path' => $validated['photo_path'] ?? null,

            'status' => 'pending',
        ]);

        return redirect()
            ->route('tenant.reports.create')
            ->with(
                'success',
                'Laporan Anda berhasil dikirim dan menunggu verifikasi pengelola.'
            );
    }
    
    // Mengambil penempatan kamar aktif milik penghuni.
    private function getActiveOccupancy(User $user)
    {
        return $user->roomOccupants()
            ->with('room')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        now('Asia/Jakarta')->toDateString()
                    );
            })
            ->latest('start_date')
            ->latest('id')
            ->first();
    }
    
    // Membuat kode tiket laporan yang unik.
    private function generateTicketCode(): string
    {
        do {
            $ticketCode = 'NK-'
                . now('Asia/Jakarta')->format('ymd')
                . '-'
                . Str::upper(Str::random(4));

        } while (
            Report::query()
                ->where('ticket_code', $ticketCode)
                ->exists()
        );

        return $ticketCode;
    }
}
