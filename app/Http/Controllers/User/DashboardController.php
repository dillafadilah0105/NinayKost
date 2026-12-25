<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const STATUS_GROUPS = [
        'pending' => ['pending', 'menunggu', 'waiting'],

        'processing' => [
            'processing',
            'diproses',
            'in_progress',
            'in progress',
        ],

        'completed' => [
            'completed',
            'selesai',
            'resolved',
            'done',
            'closed',
        ],
    ];

    // Menampilkan ringkasan laporan dan informasi akun penghuni pada dashboard.
    public function index(): View
    {
        
        $user = auth()->user();

        $activeOccupancy = $user->roomOccupants()
            ->with('room')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate(
                        'end_date',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->latest('start_date')
            ->latest('id')
            ->first();

        $room = $activeOccupancy?->room;

        $userReports = Report::query()
            ->where('user_id', $user->id);

        $totalReports = (clone $userReports)->count();

        $pendingReports = (clone $userReports)
            ->whereIn(
                'status',
                self::STATUS_GROUPS['pending']
            )
            ->count();

        $processingReports = (clone $userReports)
            ->whereIn(
                'status',
                self::STATUS_GROUPS['processing']
            )
            ->count();

        $completedReports = (clone $userReports)
            ->whereIn(
                'status',
                self::STATUS_GROUPS['completed']
            )
            ->count();

        $activeReportsCount = $pendingReports + $processingReports;

        $recentReports = (clone $userReports)
            ->with([
                'room:id,room_number',
                'updates',
            ])
            ->latest('created_at')
            ->latest('id')
            ->limit(3)
            ->get()
            ->map(function (Report $report): array {
                $status = $this->presentStatus($report->status);

                $latestUpdate = $report->updates->last();

                $categoryValue = Str::lower(
                    trim((string) $report->category)
                );

                $categoryLabel = Str::of(
                    (string) $report->category
                )
                    ->replace(['_', '-'], ' ')
                    ->title()
                    ->toString();

                if (
                    in_array(
                        $categoryValue,
                        ['wifi', 'wi fi', 'internet'],
                        true
                    )
                ) {
                    $categoryLabel = 'WiFi';
                }

                $dateLabel = $report->created_at
                    ? $report->created_at
                        ->copy()
                        ->timezone('Asia/Jakarta')
                        ->locale('id')
                        ->translatedFormat('d M Y')
                    : '-';

                $note = trim(
                    (string) ($latestUpdate?->notes ?? '')
                );

                if ($note === '') {
                    $note = 'Belum ada catatan dari pengelola.';
                }

                return [
                    'id' => $report->id,
                    'ticket_code' => $report->ticket_code,
                    'title' => $report->title,
                    'category' => $categoryLabel,
                    'category_icon' => $this->categoryIcon(
                        $categoryValue
                    ),
                    'date_label' => $dateLabel,
                    'description' => $report->description,
                    'status_key' => $status['key'],
                    'status_label' => $status['label'],
                    'admin_note' => $note,
                    'room_number' => $report->room?->room_number,
                ];
            });      

        $fullName = trim(
            (string) (
                $user->name
                ?: $user->username
                ?: 'Penghuni'
            )
        );

        $nameParts = preg_split('/\s+/', $fullName) ?: [];

        $firstName = $nameParts[0] ?? 'Penghuni';

        $userInitial = Str::upper(
            Str::substr($fullName, 0, 1)
        );

        $roomNumber = $room?->room_number;

        $profilePhoto = $this->resolveProfilePhoto($user);

        return view('user.dashboard', compact(
            'user',
            'firstName',
            'userInitial',
            'profilePhoto',
            'activeOccupancy',
            'room',
            'roomNumber',
            'totalReports',
            'pendingReports',
            'processingReports',
            'completedReports',
            'activeReportsCount',
            'recentReports'
        ));
    }

    


    // Menyeragamkan status laporan menjadi kunci dan label yang ditampilkan.
    private function presentStatus(?string $status): array
    {
        $value = Str::lower(trim((string) $status));

        if (in_array(
            $value,
            self::STATUS_GROUPS['pending'],
            true
        )) {
            return [
                'key' => 'menunggu',
                'label' => 'Menunggu',
            ];
        }

        if (in_array(
            $value,
            self::STATUS_GROUPS['processing'],
            true
        )) {
            return [
                'key' => 'diproses',
                'label' => 'Diproses',
            ];
        }

        if (in_array(
            $value,
            self::STATUS_GROUPS['completed'],
            true
        )) {
            return [
                'key' => 'selesai',
                'label' => 'Selesai',
            ];
        }

        return [
            'key' => 'lainnya',

            'label' => $value !== ''
                ? Str::headline(str_replace('_', ' ', $value))
                : 'Belum ditentukan',
        ];
    }

    // Menentukan ikon yang sesuai berdasarkan kategori laporan.
    private function categoryIcon(string $category): string
    {
        return match ($category) {
            'sanitasi',
            'air',
            'plumbing',
            'kamar_mandi',
            'kamar mandi' => 'water_drop',

            'listrik',
            'electrical' => 'lightbulb',

            'wifi',
            'wi fi',
            'internet' => 'wifi',

            'kebersihan',
            'cleaning' => 'cleaning_services',

            'keamanan',
            'security' => 'security',

            'bangunan',
            'building' => 'construction',

            default => 'report_problem',
        };
    }

    // Mengambil URL foto profil dari Supabase atau penyimpanan lokal Laravel.
    private function resolveProfilePhoto(User $user): ?string
    {
        $path = $user->photo_path;

        if (!$path) {
            return null;
        }

        if (!Str::startsWith(
            $path,
            "profiles/{$user->id}/"
        )) {
            return Storage::disk('public')->exists($path)
                ? Storage::disk('public')->url($path)
                : null;
        }

        $supabaseUrl = rtrim(
            (string) config('supabase.url'),
            '/'
        );

        $key = trim(
            (string) config('supabase.service_role_key')
        );

        $bucket = config('supabase.profile_bucket');

        if (
            $supabaseUrl === '' ||
            $key === '' ||
            !$bucket
        ) {
            Log::warning(
                'Konfigurasi Supabase foto profil penghuni belum lengkap.'
            );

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
                "{$supabaseUrl}/storage/v1/object/sign/"
                    . rawurlencode($bucket)
                    . "/{$encodedPath}",
                [
                    'expiresIn' => 3600,
                ]
            );

            if (!$response->successful()) {
                Log::warning(
                    'Gagal mengambil foto profil penghuni dari Supabase.',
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

            if (Str::startsWith(
                $signedUrl,
                ['https://', 'http://']
            )) {
                return $signedUrl;
            }

            if (Str::startsWith(
                $signedUrl,
                '/storage/v1/'
            )) {
                return $supabaseUrl . $signedUrl;
            }

            return $supabaseUrl
                . '/storage/v1/'
                . ltrim($signedUrl, '/');

        } catch (\Throwable $exception) {
            Log::warning(
                'Tidak dapat menghubungi Supabase foto profil penghuni.',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            return null;
        }
    }
}