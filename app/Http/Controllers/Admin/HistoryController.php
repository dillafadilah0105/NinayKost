<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class HistoryController extends Controller
{
    private const COMPLETED_STATUSES = [
        'completed',
        'selesai',
        'resolved',
        'done',
        'closed',
    ];

    // Menampilkan riwayat laporan dan catatan perawatan beserta ringkasan biaya.
    public function index(): View
    {
        $admin = auth()->user();

        $profilePhoto = $this->resolveProfilePhoto($admin);

        $completedReports = Report::query()
            ->with([
                'user:id,name,username',
                'room:id,room_number',
                'updates',
            ])
            ->whereIn('status', self::COMPLETED_STATUSES)
            ->get();

        $manualMaintenanceRecords = MaintenanceRecord::query()
            ->whereNull('report_id')
            ->latest('maintenance_date')
            ->latest('id')
            ->get();

        $reportRecords = $completedReports->map(
            function (Report $report): array {
                $latestUpdate = $report->updates->last();

                $tenantName = $report->user?->name
                    ?: $report->user?->username
                    ?: 'Penghuni tidak diketahui';

                
                
                $completedDate = $report->closed_at
                    ?: $latestUpdate?->created_at
                    ?: $report->updated_at;

                $date = $completedDate
                    ? Carbon::parse($completedDate)
                        ->timezone('Asia/Jakarta')
                    : null;

                $category = Str::of(
                    (string) $report->category
                )
                    ->replace(['_', '-'], ' ')
                    ->title()
                    ->toString();

                $technician = $latestUpdate?->technician_name
                    ?: 'Tidak dicatat';

                
                $cost = (float) (
                    $latestUpdate?->estimated_cost ?? 0
                );

                $searchText = implode(' ', [
                    $report->title,
                    $category,
                    $report->description,
                    $technician,
                    $tenantName,
                    $report->room?->room_number,
                    $latestUpdate?->notes,
                ]);

                return [
                    'id' => 'report-' . $report->id,
                    'source' => 'report',
                    'source_label' => 'Laporan Penghuni',
                    'title' => $report->title,
                    'category' => $category,
                    'category_value' => $report->category,
                    'icon' => $this->categoryIcon(
                        (string) $report->category
                    ),
                    'technician' => $technician,
                    'date' => $date
                        ? $date->locale('id')->translatedFormat('d M Y')
                        : '-',
                    'timestamp' => $date?->timestamp ?? 0,
                    'month' => $date
                        ? $date->format('Y-m')
                        : 'tanpa-periode',
                    'cost' => $cost,
                    'cost_label' => 'Rp ' . number_format(
                        $cost,
                        0,
                        ',',
                        '.'
                    ),
                    'cost_type' => 'estimasi',
                    'cost_type_label' => 'Estimasi biaya',
                    'tenant_name' => $tenantName,
                    'room_number' => $report->room?->room_number ?: '-',
                    'description' => $report->description,
                    'notes' => $latestUpdate?->notes,
                    'search' => Str::lower($searchText),
                ];
            }
        );

        $maintenanceRecords = $manualMaintenanceRecords->map(
            function (MaintenanceRecord $record): array {
                $date = $record->maintenance_date
                    ? Carbon::parse($record->maintenance_date)
                        ->timezone('Asia/Jakarta')
                    : null;

                $category = Str::of(
                    (string) $record->category
                )
                    ->replace(['_', '-'], ' ')
                    ->title()
                    ->toString();

                $technician = $record->technician_name
                    ?: $record->vendor_name
                    ?: 'Tidak dicatat';

                $cost = (float) ($record->cost ?? 0);

                $searchText = implode(' ', [
                    $record->title,
                    $category,
                    $record->description,
                    $technician,
                    $record->vendor_name,
                    $record->notes,
                ]);

                return [
                    'id' => 'maintenance-' . $record->id,
                    'source' => 'maintenance',
                    'source_label' => 'Perawatan Manual',
                    'title' => $record->title,
                    'category' => $category,
                    'category_value' => $record->category,
                    'icon' => $this->categoryIcon(
                        (string) $record->category
                    ),
                    'technician' => $technician,
                    'date' => $date
                        ? $date->locale('id')->translatedFormat('d M Y')
                        : '-',
                    'timestamp' => $date?->timestamp ?? 0,
                    'month' => $date
                        ? $date->format('Y-m')
                        : 'tanpa-periode',
                    'cost' => $cost,
                    'cost_label' => 'Rp ' . number_format(
                        $cost,
                        0,
                        ',',
                        '.'
                    ),
                    'cost_type' => 'aktual',
                    'cost_type_label' => 'Biaya aktual',
                    'tenant_name' => null,
                    'room_number' => null,
                    'description' => $record->description,
                    'notes' => $record->notes,
                    'search' => Str::lower($searchText),
                ];
            }
        );

        $records = $reportRecords
            ->concat($maintenanceRecords)
            ->sortByDesc('timestamp')
            ->values();

        $allSummary = [
            'count' => $records->count(),
            'actual_cost' => (float) $records
                ->where('cost_type', 'aktual')
                ->sum('cost'),
            'estimated_cost' => (float) $records
                ->where('cost_type', 'estimasi')
                ->sum('cost'),
        ];

        $monthlySummary = $records
            ->filter(function (array $record): bool {
                return $record['month'] !== 'tanpa-periode';
            })
            ->groupBy('month')
            ->map(function (Collection $items): array {
                return [
                    'count' => $items->count(),
                    'actual_cost' => (float) $items
                        ->where('cost_type', 'aktual')
                        ->sum('cost'),
                    'estimated_cost' => (float) $items
                        ->where('cost_type', 'estimasi')
                        ->sum('cost'),
                ];
            })
            ->all();

        $monthOptions = collect(array_keys($monthlySummary))
            ->sortDesc()
            ->values()
            ->map(function (string $month): array {
                $monthDate = Carbon::createFromFormat(
                    'Y-m',
                    $month,
                    'Asia/Jakarta'
                );

                return [
                    'value' => $month,
                    'label' => $monthDate
                        ->locale('id')
                        ->translatedFormat('F Y'),
                ];
            });

        $selectedMonth = $monthOptions->first()['value']
            ?? now('Asia/Jakarta')->format('Y-m');

        $selectedMonthLabel = $monthOptions->first()['label']
            ?? Carbon::now('Asia/Jakarta')
                ->locale('id')
                ->translatedFormat('F Y');

        $selectedSummary = $monthlySummary[$selectedMonth] ?? [
            'count' => 0,
            'actual_cost' => 0,
            'estimated_cost' => 0,
        ];

        return view('admin.history', compact(
            'admin',
            'profilePhoto',
            'records',
            'allSummary',
            'monthlySummary',
            'monthOptions',
            'selectedMonth',
            'selectedMonthLabel',
            'selectedSummary'
        ));
    }

    // Menentukan ikon berdasarkan kategori perawatan.
    private function categoryIcon(string $category): string
    {
        $category = Str::lower(trim($category));

        return match (true) {
            str_contains($category, 'sanitasi'),
            str_contains($category, 'plumbing')
                => 'plumbing',

            str_contains($category, 'elektronik'),
            str_contains($category, 'ac')
                => 'ac_unit',

            str_contains($category, 'listrik')
                => 'electric_bolt',

            str_contains($category, 'wifi'),
            str_contains($category, 'internet')
                => 'wifi',

            str_contains($category, 'air')
                => 'water_damage',

            str_contains($category, 'bangunan')
                => 'home_repair_service',

            str_contains($category, 'kebersihan')
                => 'cleaning_services',

            str_contains($category, 'keamanan')
                => 'shield',

            default => 'build',
        };
    }

    // Mengambil URL foto profil admin dari Supabase atau penyimpanan lokal.
    private function resolveProfilePhoto(User $user): ?string
    {
        $path = $user->photo_path;

        if (!$path) {
            return null;
        }

        if (!Str::startsWith($path, "profiles/{$user->id}/")) {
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

        $bucket = (string) config(
            'supabase.profile_bucket',
            'profile-photos'
        );

        if (
            $supabaseUrl === '' ||
            $key === '' ||
            $bucket === ''
        ) {
            Log::warning(
                'Konfigurasi Supabase foto profil belum lengkap.'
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
                    'expiresIn' => (int) config(
                        'supabase.signed_url_ttl',
                        3600
                    ),
                ]
            );

            if (!$response->successful()) {
                Log::warning(
                    'Gagal membuat signed URL foto profil.',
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

            if (Str::startsWith($signedUrl, [
                'https://',
                'http://',
            ])) {
                return $signedUrl;
            }

            if (Str::startsWith($signedUrl, '/storage/v1/')) {
                return $supabaseUrl . $signedUrl;
            }

            return $supabaseUrl
                . '/storage/v1/'
                . ltrim($signedUrl, '/');

        } catch (Throwable $exception) {
            Log::warning(
                'Tidak dapat menghubungi Supabase foto profil.',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            return null;
        }
    }
}
