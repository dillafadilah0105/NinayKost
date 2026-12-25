<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HistoryController extends Controller
{
    private const STATUS_GROUPS = [
        'menunggu' => [
            'pending',
            'menunggu',
            'waiting',
        ],

        'diproses' => [
            'processing',
            'diproses',
            'in_progress',
            'in progress',
        ],

        'selesai' => [
            'completed',
            'selesai',
            'resolved',
            'done',
            'closed',
        ],
    ];

    // Menampilkan riwayat laporan, ringkasan status, dan kamar aktif penghuni.
    public function index(): View
    {
        $user = auth()->user();

        $reports = Report::query()
            ->where('user_id', $user->id)
            ->with([
                'room',
                'updates',
            ])
            ->latest()
            ->get();

        
        $photoUrls = $this->resolveReportPhotos(
            $reports,
            $user
        );
        
        $totalReports = $reports->count();

        $pendingReports = $reports->filter(
            fn ($report) => $this->statusKey($report->status) === 'menunggu'
        )->count();

        $processingReports = $reports->filter(
            fn ($report) => $this->statusKey($report->status) === 'diproses'
        )->count();

        $completedReports = $reports->filter(
            fn ($report) => $this->statusKey($report->status) === 'selesai'
        )->count();

        
        $activeOccupancy = $user->roomOccupants()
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

        $activeRoom = $activeOccupancy?->room;
        
        $profilePhoto = $this->resolveProfilePhoto($user);
        
        $reports = $reports->map(function (Report $report) use ($photoUrls) {
            $statusKey = $this->statusKey($report->status);

            $latestUpdate = $report->updates->last();

            $category = Str::of((string) $report->category)
                ->replace(['_', '-'], ' ')
                ->title()
                ->toString();

            $date = $report->created_at
                ? $report->created_at
                    ->copy()
                    ->timezone('Asia/Jakarta')
                    ->locale('id')
                    ->translatedFormat('d M Y')
                : '-';

            $technician = $latestUpdate?->technician_name;

            $statusLabel = match ($statusKey) {
                'menunggu' => 'Menunggu',
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
                default => 'Menunggu',
            };

            $progressText = match ($statusKey) {
                'menunggu' => 'Menunggu penugasan teknisi oleh pengelola',

                'diproses' => $technician
                    ? "Teknisi: {$technician}"
                    : 'Laporan sedang ditangani pengelola',

                'selesai' => 'Perbaikan selesai, laporan telah ditutup.',

                default => 'Menunggu penugasan teknisi oleh pengelola',
            };

            return [
                'id' => $report->id,

                'ticket_code' => $report->ticket_code,

                'title' => $report->title,

                'category' => $category,

                'category_value' => $report->category,

                'date' => $date,

                'description' => $report->description,

                'status' => $statusLabel,

                'status_key' => $statusKey,

                'progress' => $progressText,

                'technician' => $technician,

                'notes' => $latestUpdate?->notes,

                'photo_url' => $photoUrls[$report->id] ?? null,

                'room_number' => $report->room?->room_number ?? '-',
            ];
        });

        return view('user.history', compact(
            'user',
            'profilePhoto',
            'activeRoom',
            'totalReports',
            'pendingReports',
            'processingReports',
            'completedReports',
            'reports'
        ));
    }

    // Menormalisasi status laporan ke dalam kelompok status yang digunakan aplikasi.
    private function statusKey(?string $status): string
    {
        $status = Str::lower(trim((string) $status));

        foreach (self::STATUS_GROUPS as $key => $values) {
            if (in_array($status, $values, true)) {
                return $key;
            }
        }

        return 'menunggu';
    }

    // Mengambil URL foto laporan dari Supabase atau Laravel Storage.
    private function resolveReportPhotos(
        Collection $reports,
        User $user
    ): array {
        $photoUrls = [];
        $supabasePaths = [];

        foreach ($reports as $report) {
            $path = $report->photo_path;

            if (!$path) {
                continue;
            }

            
            if (Str::startsWith($path, ['https://', 'http://'])) {
                $photoUrls[$report->id] = $path;
                continue;
            }

            
            if (Str::startsWith($path, "reports/{$user->id}/")) {
                $supabasePaths[$report->id] = $path;
                continue;
            }

            
            if (Storage::disk('public')->exists($path)) {
                $photoUrls[$report->id] = Storage::disk('public')
                    ->url($path);
            }
        }

        if (empty($supabasePaths)) {
            return $photoUrls;
        }

        $baseUrl = rtrim(
            (string) config('supabase.url'),
            '/'
        );

        $key = trim(
            (string) config('supabase.service_role_key')
        );

        $bucket = config('supabase.profile_bucket');

        if (!$baseUrl || !$key || !$bucket) {
            Log::warning(
                'Konfigurasi Supabase foto laporan belum lengkap.'
            );

            return $photoUrls;
        }

        try {
            $reportIds = array_keys($supabasePaths);

            $request = Http::acceptJson()
                ->asJson()
                ->timeout(20)
                ->withHeaders([
                    'apikey' => $key,
                ]);

            
            if (Str::startsWith($key, 'eyJ')) {
                $request = $request->withToken($key);
            }
    
            $response = $request->post(
                "{$baseUrl}/storage/v1/object/sign/"
                    . rawurlencode($bucket),
                [
                    'expiresIn' => 3600,
                    'paths' => array_values($supabasePaths),
                ]
            );

            if (!$response->successful()) {
                Log::warning(
                    'Gagal membuat Signed URL foto laporan.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]
                );

                return $photoUrls;
            }

            $signedItems = $response->json();

            if (!is_array($signedItems)) {
                return $photoUrls;
            }

            $pathToReportId = array_flip($supabasePaths);

            foreach ($signedItems as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $path = $item['path'] ?? null;

                $signedUrl = $item['signedURL']
                    ?? $item['signedUrl']
                    ?? null;

                if (!$signedUrl) {
                    continue;
                }

                
                $reportId = $path
                    ? ($pathToReportId[$path] ?? null)
                    : null;

                
                if (!$reportId && isset($reportIds[$index])) {
                    $reportId = $reportIds[$index];
                }

                if (!$reportId) {
                    continue;
                }

                $photoUrls[$reportId] = $this->absoluteSignedUrl(
                    $baseUrl,
                    $signedUrl
                );
            }

        } catch (\Throwable $exception) {
            Log::warning(
                'Tidak dapat mengambil foto laporan Supabase.',
                [
                    'message' => $exception->getMessage(),
                ]
            );
        }

        return $photoUrls;
    }

    // Mengambil URL foto profil penghuni dari Supabase atau Laravel Storage.
    private function resolveProfilePhoto(User $user): ?string
    {
        $path = $user->photo_path;

        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['https://', 'http://'])) {
            return $path;
        }

        
        if (!Str::startsWith($path, "profiles/{$user->id}/")) {
            return Storage::disk('public')->exists($path)
                ? Storage::disk('public')->url($path)
                : null;
        }

        $baseUrl = rtrim(
            (string) config('supabase.url'),
            '/'
        );

        $key = trim(
            (string) config('supabase.service_role_key')
        );

        $bucket = config('supabase.profile_bucket');

        if (!$baseUrl || !$key || !$bucket) {
            return null;
        }

        try {
            $request = Http::acceptJson()
                ->asJson()
                ->timeout(20)
                ->withHeaders([
                    'apikey' => $key,
                ]);

            if (Str::startsWith($key, 'eyJ')) {
                $request = $request->withToken($key);
            }

            $encodedPath = implode(
                '/',
                array_map(
                    'rawurlencode',
                    explode('/', $path)
                )
            );

            $response = $request->post(
                "{$baseUrl}/storage/v1/object/sign/"
                    . rawurlencode($bucket)
                    . "/{$encodedPath}",
                [
                    'expiresIn' => 3600,
                ]
            );

            if (!$response->successful()) {
                Log::warning(
                    'Gagal membuat Signed URL foto profil.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]
                );

                return null;
            }

            $signedUrl = $response->json('signedURL')
                ?? $response->json('signedUrl');

            if (!$signedUrl) {
                return null;
            }

            return $this->absoluteSignedUrl(
                $baseUrl,
                $signedUrl
            );

        } catch (\Throwable $exception) {
            Log::warning(
                'Tidak dapat mengambil foto profil.',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            return null;
        }
    }

    // Mengubah Signed URL Supabase menjadi URL absolut.
    private function absoluteSignedUrl(
        string $baseUrl,
        string $signedUrl
    ): string {
        if (Str::startsWith(
            $signedUrl,
            ['https://', 'http://']
        )) {
            return $signedUrl;
        }

        if (Str::startsWith($signedUrl, '/storage/v1/')) {
            return $baseUrl . $signedUrl;
        }

        return $baseUrl
            . '/storage/v1/'
            . ltrim($signedUrl, '/');
    }
}