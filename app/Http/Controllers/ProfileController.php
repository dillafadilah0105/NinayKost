<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    // Mengambil akun Admin pertama sebagai sumber informasi kost.
    private function getKostOwner(): ?User
    {
        return User::query()
            ->where('role', 'admin')
            ->orderBy('id')
            ->first();
    }

    // Memeriksa kelengkapan konfigurasi Supabase Storage.
    private function supabaseConfigured(): bool
    {
        return filled(config('supabase.url'))
            && filled(config('supabase.service_role_key'))
            && filled(config('supabase.profile_bucket'));
    }

    // Menyiapkan HTTP client untuk permintaan ke Supabase Storage.
    private function supabaseHttp()
    {
        $key = trim(
            (string) config('supabase.service_role_key')
        );

        if (
            !$this->supabaseConfigured() ||
            $key === ''
        ) {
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
 
    // Mengodekan setiap bagian path penyimpanan tanpa mengubah pemisah folder.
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

    // Membuat signed URL untuk membaca foto dari bucket privat.
    private function createSignedReadUrl(string $path): ?string
    {
        try {
            $bucket = rawurlencode(config('supabase.profile_bucket'));
            $encodedPath = $this->encodeStoragePath($path);

            $response = $this->supabaseHttp()->post(
                $this->storageEndpoint(
                    "object/sign/{$bucket}/{$encodedPath}"
                ),
                [
                    'expiresIn' => config('supabase.signed_url_ttl', 3600),
                ]
            );

            if (!$response->successful()) {
                Log::warning('Gagal membuat signed read URL Supabase.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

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
            return $this->createSignedReadUrl($user->photo_path);
        }

        if (Storage::disk('public')->exists($user->photo_path)) {
            return Storage::disk('public')->url($user->photo_path);
        }

        return null;
    }

    // Membuat signed upload URL untuk mengunggah foto profil ke Supabase.
    public function createPhotoUploadUrl(): JsonResponse
    {
        $user = Auth::user();

        if (!$this->supabaseConfigured()) {
            return response()->json([
                'message' => 'Konfigurasi Supabase Storage belum lengkap. Periksa file .env.',
            ], 503);
        }

        try {
            $bucket = rawurlencode(config('supabase.profile_bucket'));

            $path = 'profiles/'
                . $user->id
                . '/'
                . Str::uuid()
                . '.jpg';

            $encodedPath = $this->encodeStoragePath($path);

            $response = $this->supabaseHttp()->post(
                $this->storageEndpoint(
                    "object/upload/sign/{$bucket}/{$encodedPath}"
                ),
                []
            );

            if (!$response->successful()) {
                Log::error('Supabase gagal membuat signed upload URL.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'message' => 'Supabase gagal menyiapkan upload foto. Periksa konfigurasi bucket dan kredensial Storage.',
                ], 502);
            }

            $relativeUrl = $response->json('url');

            if (!$relativeUrl) {
                Log::error('Respons signed upload URL tidak memiliki url.', [
                    'response' => $response->json(),
                ]);

                return response()->json([
                    'message' => 'Supabase tidak mengembalikan URL upload yang valid.',
                ], 502);
            }

            return response()->json([
                'path' => $path,
                'upload_url' => $this->absoluteStorageUrl($relativeUrl),
            ])->header('Cache-Control', 'no-store');

        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Tidak dapat terhubung ke Supabase Storage.',
            ], 502);
        }
    }
    
    // Memeriksa keberadaan foto pada Supabase Storage.
    private function supabaseObjectExists(string $path): bool
    {
        $bucket = rawurlencode(config('supabase.profile_bucket'));
        $encodedPath = $this->encodeStoragePath($path);

        $response = $this->supabaseHttp()->get(
            $this->storageEndpoint(
                "object/info/{$bucket}/{$encodedPath}"
            )
        );
        return $response->successful();
    }

    // Memvalidasi bahwa path foto dimiliki oleh pengguna yang sedang login.
    private function isOwnPhotoPath(User $user, ?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $pattern = '/\Aprofiles\/'
            . preg_quote((string) $user->id, '/')
            . '\/[a-f0-9-]{36}\.jpg\z/i';

        return preg_match($pattern, $path) === 1;
    }
  
    // Menghapus foto dari Supabase Storage.
    private function deleteSupabasePhoto(string $path): void
    {
        try {
            $bucket = rawurlencode(config('supabase.profile_bucket'));

            $response = $this->supabaseHttp()->delete(
                $this->storageEndpoint("object/{$bucket}"),
                [
                    'prefixes' => [$path],
                ]
            );

            if (!$response->successful()) {
                Log::warning('Gagal menghapus foto lama Supabase.', [
                    'path' => $path,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

        } catch (Throwable $exception) {
            report($exception);
        }
    }

    // Menghapus foto lama dari Supabase atau Laravel Storage.
    private function deleteOldPhoto(?string $path, User $user): void
    {
        if (!$path) {
            return;
        }

        if (Str::startsWith($path, 'profiles/' . $user->id . '/')) {
            $this->deleteSupabasePhoto($path);
            return;
        }

        Storage::disk('public')->delete($path);
    }

    // Menampilkan halaman profil sesuai role pengguna.
    public function show(): View
    {
        $user = Auth::user();
        $kostOwner = $this->getKostOwner();

        if (!$kostOwner && $user->isAdmin()) {
            $kostOwner = $user;
        }

        $profilePhoto = $this->getProfilePhotoUrl($user);

        $userInitial = mb_strtoupper(
            mb_substr($user->name ?: 'U', 0, 1)
        );

        $activeOccupancy = null;

        if ($user->isTenant()) {
            $activeOccupancy = $user->roomOccupants()
                ->with('room')
                ->where('status', 'active')
                ->latest('start_date')
                ->first();
        }

        $view = $user->isAdmin()
            ? 'admin.profile'
            : 'user.profile';

        return view($view, compact(
            'user',
            'kostOwner',
            'profilePhoto',
            'userInitial',
            'activeOccupancy'
        ));
    }

    // Memvalidasi dan menyimpan perubahan profil serta foto pengguna.
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        $isTenant = $user->isTenant();

        $profileRoute = $isAdmin
            ? 'admin.profile'
            : 'tenant.profile';

        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:25',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'photo_path' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($user) {
                    if (
                        $value &&
                        !$this->isOwnPhotoPath($user, $value)
                    ) {
                        $fail('Lokasi foto tidak valid untuk akun ini.');
                    }
                },
            ],
        ];

        if ($isAdmin) {
            $rules['kost_name'] = [
                'nullable',
                'string',
                'max:255',
            ];

            $rules['address'] = [
                'nullable',
                'string',
                'max:5000',
            ];
        }

        if ($isTenant) {
            $rules['address'] = [
                'nullable',
                'string',
                'max:5000',
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        if ($validator->fails()) {
            $pendingPath = $request->input('photo_path');

            if (
                $pendingPath &&
                $pendingPath !== $user->photo_path &&
                $this->isOwnPhotoPath($user, $pendingPath)
            ) {
                $this->deleteSupabasePhoto($pendingPath);
            }

            return redirect()
                ->route($profileRoute)
                ->withErrors($validator)
                ->withInput($request->except('photo_path'));
        }

        $validated = $validator->validated();

        $newPhotoPath = $validated['photo_path'] ?? null;
        $oldPhotoPath = $user->photo_path;      

        if (
            $newPhotoPath &&
            $newPhotoPath !== $oldPhotoPath
        ) {
            try {
                if (!$this->supabaseConfigured()) {
                    throw new \RuntimeException(
                        'Konfigurasi Supabase belum tersedia.'
                    );
                }

                if (!$this->supabaseObjectExists($newPhotoPath)) {
                    $this->deleteSupabasePhoto($newPhotoPath);

                    return redirect()
                        ->route($profileRoute)
                        ->withErrors([
                            'photo_path' => 'Foto belum berhasil diunggah ke Supabase. Silakan coba kembali.',
                        ])
                        ->withInput($request->except('photo_path'));
                }

            } catch (Throwable $exception) {
                report($exception);

                $this->deleteSupabasePhoto($newPhotoPath);

                return redirect()
                    ->route($profileRoute)
                    ->withErrors([
                        'photo_path' => 'Gagal memverifikasi foto di Supabase Storage.',
                    ])
                    ->withInput($request->except('photo_path'));
            }
        }

        try {
            DB::transaction(function () use (
                $user,
                $validated,
                $newPhotoPath,
                $isAdmin,
                $isTenant
            ): void {
                $user->name = $validated['name'];
                $user->phone = $validated['phone'] ?? null;
                $user->email = $validated['email'];
                
                if ($isTenant) {
                    $user->address = $validated['address'] ?? null;
                }

                if (
                    $newPhotoPath &&
                    $newPhotoPath !== $user->photo_path
                ) {
                    $user->photo_path = $newPhotoPath;
                }

                $user->save();
                
                if ($isAdmin) {
                    $kostOwner = $this->getKostOwner() ?? $user;

                    $kostOwner->kost_name =
                        $validated['kost_name'] ?? null;

                    $kostOwner->address =
                        $validated['address'] ?? null;

                    $kostOwner->save();
                }
            });

        } catch (Throwable $exception) {
            if (
                $newPhotoPath &&
                $newPhotoPath !== $oldPhotoPath
            ) {
                $this->deleteSupabasePhoto($newPhotoPath);
            }

            report($exception);

            return redirect()
                ->route($profileRoute)
                ->withErrors([
                    'profile' => 'Perubahan profil gagal disimpan. Silakan coba kembali.',
                ])
                ->withInput($request->except('photo_path'));
        }
      
        if (
            $newPhotoPath &&
            $newPhotoPath !== $oldPhotoPath
        ) {
            $this->deleteOldPhoto($oldPhotoPath, $user);
        }

        return redirect()
            ->route($profileRoute)
            ->with('success', 'Profil berhasil diperbarui.');
    }
}