<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    
    private const STATUS_GROUPS = [
        'pending' => [
            'pending',
            'menunggu',
            'waiting',
        ],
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

    
    // Menampilkan statistik, laporan terbaru, dan catatan perawatan pada dashboard.
    public function index(): View
    {
        $user = auth()->user();
        $admin = $user;        
        
        $totalReports = Report::query()->count();

        $pendingReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['pending'])
            ->count();

        $processingReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['processing'])
            ->count();

        $completedReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['completed'])
            ->count();

        $reportRecords = Report::query()
            ->with([
                'user:id,name,username',
                'room:id,room_number',
                'updates',
            ])
            ->latest()
            ->limit(50)
            ->get();

        $reportPhotoUrls = $this->resolveReportPhotos(
            $reportRecords
        );
        
        $reports = $reportRecords->map(
            function (Report $report) use ($reportPhotoUrls): array {

                $status = $this->presentStatus(
                    $report->status
                );

                $latestUpdate = $report->updates->last();

                $tenantName = $report->user?->name
                    ?: $report->user?->username
                    ?: 'Penghuni tidak diketahui';
                
                $date = $report->created_at
                    ? $report->created_at
                        ->copy()
                        ->timezone('Asia/Jakarta')
                        ->locale('id')
                        ->translatedFormat('d M Y • H:i') . ' WIB'
                    : '-';

                $closedAt = $report->closed_at
                    ? $report->closed_at
                        ->copy()
                        ->timezone('Asia/Jakarta')
                        ->locale('id')
                        ->translatedFormat('d M Y • H:i')
                    : null;
                
                $urgencyValue = Str::lower(
                    (string) $report->urgency
                );

                $urgencyLabel = match ($urgencyValue) {
                    'urgent',
                    'high',
                    'critical',
                    'segera',
                    'tinggi' => 'Mendesak',

                    'low',
                    'rendah' => 'Rendah',

                    'normal',
                    'medium',
                    'sedang' => 'Normal',

                    default => Str::headline(
                        str_replace('_', ' ', $urgencyValue)
                    ),
                };
                
                $categoryLabel = Str::of(
                    (string) $report->category
                )
                    ->replace(['_', '-'], ' ')
                    ->title()
                    ->toString();

                return [
                    'id' => $report->id,
                    'title' => $report->title,
                    'tenant_name' => $tenantName,
                    'tenant_initials' => Str::upper(
                        Str::substr(trim($tenantName), 0, 2)
                    ),
                    'room_number' => $report->room?->room_number ?: '-',
                    'created_at_label' => $date,
                    'category_label' => $categoryLabel,
                    'description' => $report->description,
                    'urgency_label' => $urgencyLabel,
                    'status' => $report->status,
                    'status_value' => match ($status['key']) {
                        'menunggu' => 'pending',
                        'diproses' => 'processing',
                        'selesai' => 'completed',
                        default => 'pending',
                    },
                    'status_key' => $status['key'],
                    'status_label' => $status['label'],
                    'technician_name' => $latestUpdate?->technician_name,
                    'latest_notes' => $latestUpdate?->notes,
                    'closed_at_label' => $closedAt,
                    'photo_url' => $reportPhotoUrls[$report->id] ?? null,
                    'update_url' => route(
                        'admin.reports.status',
                        $report->id
                    ),
                ];
            }
        );
        
        $maintenanceRecords = MaintenanceRecord::query()
            ->latest('maintenance_date')
            ->latest('id')
            ->limit(2)
            ->get()
            ->map(function (MaintenanceRecord $record): array {

                return [
                    'id' => $record->id,
                    'title' => $record->title,
                    'category' => Str::of(
                        $record->category
                    )
                        ->replace(['_', '-'], ' ')
                        ->title()
                        ->toString(),
                    'category_value' => $record->category,
                    'description' => $record->description,
                    'technician_name' => $record->technician_name,
                    'vendor_name' => $record->vendor_name,
                    'maintenance_date' => $record->maintenance_date
                        ? $record->maintenance_date->format('Y-m-d')
                        : '',
                    'maintenance_date_label' => $record->maintenance_date
                        ? $record->maintenance_date
                            ->locale('id')
                            ->translatedFormat('d M Y')
                        : '-',
                    'cost' => $record->cost,
                    'notes' => $record->notes,
                ];
            });

        $currentMonth = Carbon::now('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('F Y');

        $profilePhoto = $this->resolveProfilePhoto($user);

        return view('admin.dashboard', compact(
            'admin',
            'user',
            'profilePhoto',
            'currentMonth',
            'totalReports',
            'pendingReports',
            'processingReports',
            'completedReports',
            'reports',
            'maintenanceRecords'
        ));
    }    

    // Memvalidasi dan memperbarui status laporan beserta riwayat pembaruannya.
    public function updateStatus(
        Request $request,
        Report $report
    ): RedirectResponse {

        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,processing,completed',
            ],
            'technician_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use ($validated, $report): void {

            $isCompleted = $validated['status'] === 'completed';

            $report->update([
                'status' => $validated['status'],
                'closed_at' => $isCompleted
                    ? now('Asia/Jakarta')
                    : null,
            ]);

            $report->updates()->create([
                'admin_id' => auth()->id(),
                'status' => $validated['status'],
                'technician_name' => $validated['technician_name'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

        });

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Status laporan berhasil diperbarui.'
            );
    }

    // Memvalidasi dan menyimpan catatan perawatan baru.
    public function storeMaintenance(
        Request $request
    ): RedirectResponse {

        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                'max:30',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'technician_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendor_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'maintenance_date' => [
                'required',
                'date',
            ],
            'cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        MaintenanceRecord::create([
            ...$validated,
            'admin_id' => auth()->id(),
            'cost' => $validated['cost'] ?? 0,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Catatan perawatan berhasil disimpan.'
            );
    }

    // Memvalidasi dan memperbarui catatan perawatan yang dipilih.
    public function updateMaintenance(
        Request $request,
        MaintenanceRecord $maintenanceRecord
    ): RedirectResponse {

        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                'max:30',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'technician_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendor_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'maintenance_date' => [
                'required',
                'date',
            ],
            'cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $maintenanceRecord->update([
            ...$validated,
            'cost' => $validated['cost'] ?? 0,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Catatan perawatan berhasil diperbarui.'
            );
    }

    // Menghapus catatan perawatan yang dipilih.
    public function destroyMaintenance(
        MaintenanceRecord $maintenanceRecord
    ): RedirectResponse {

        $maintenanceRecord->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Catatan perawatan berhasil dihapus.'
            );
    }

    // Mengambil URL foto laporan dari Laravel Storage atau Supabase.
    private function resolveReportPhotos(
        Collection $reports
    ): array {

        $photoUrls = [];
        $supabasePaths = [];
        foreach ($reports as $report) {
            $path = $report->photo_path;
            if (!$path) {
                continue;
            }

            $supabasePrefix = "reports/{$report->user_id}/";
            if (Str::startsWith($path, $supabasePrefix)) {
                $supabasePaths[$report->id] = $path;
                continue;
            }
            try {
                $photoUrls[$report->id] =
                    Storage::disk('public')->exists($path)
                        ? Storage::disk('public')->url($path)
                        : null;
            } catch (Throwable $exception) {
                Log::warning(
                    'Tidak dapat membaca foto laporan dari Laravel Storage.',
                    [
                        'report_id' => $report->id,
                        'message' => $exception->getMessage(),
                    ]
                );
                $photoUrls[$report->id] = null;
            }
        }

        if (empty($supabasePaths)) {
            return $photoUrls;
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
                'Konfigurasi Supabase foto laporan belum lengkap.'
            );

            return $photoUrls;
        }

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

            $response = $request->post(
                "{$supabaseUrl}/storage/v1/object/sign/"
                    . rawurlencode($bucket),
                [
                    'expiresIn' => 3600,
                    'paths' => array_values($supabasePaths),
                ]
            );

            if (!$response->successful()) {

                Log::warning(
                    'Gagal membuat signed URL foto laporan Supabase.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]
                );

                return $photoUrls;
            }

            $responseData = $response->json();

            if (!is_array($responseData)) {

                Log::warning(
                    'Format respons signed URL Supabase tidak valid.'
                );
                return $photoUrls;
            }

            $reportIdByPath = array_flip($supabasePaths);

            foreach ($responseData as $item) {

                if (!is_array($item)) {
                    continue;
                }

                $path = $item['path'] ?? null;

                $signedUrl = $item['signedURL']
                    ?? $item['signedUrl']
                    ?? null;

                if (
                    !$path ||
                    !$signedUrl ||
                    !isset($reportIdByPath[$path])
                ) {
                    continue;
                }

                $reportId = $reportIdByPath[$path];

                if (
                    Str::startsWith(
                        $signedUrl,
                        ['https://', 'http://']
                    )
                ) {
                    $photoUrls[$reportId] = $signedUrl;

                } elseif (
                    Str::startsWith(
                        $signedUrl,
                        '/storage/v1/'
                    )
                ) {
                    $photoUrls[$reportId] =
                        $supabaseUrl . $signedUrl;

                } else {
                    $photoUrls[$reportId] =
                        $supabaseUrl
                        . '/storage/v1/'
                        . ltrim($signedUrl, '/');
                }
            }

        } catch (Throwable $exception) {
            Log::error(
                'Terjadi kesalahan saat mengambil foto laporan Supabase.',
                [
                    'message' => $exception->getMessage(),
                ]
            );
        }

        return $photoUrls;
    }

    // Mengambil URL foto profil admin dari Laravel Storage atau Supabase.
    private function resolveProfilePhoto(
        User $user
    ): ?string {

        $path = $user->photo_path;

        if (!$path) {
            return null;
        }

        if (!Str::startsWith($path, "profiles/{$user->id}/")) {

            try {

                return Storage::disk('public')->exists($path)
                    ? Storage::disk('public')->url($path)
                    : null;

            } catch (Throwable $exception) {

                Log::warning(
                    'Tidak dapat membaca foto profil Admin dari Laravel Storage.',
                    [
                        'user_id' => $user->id,
                        'message' => $exception->getMessage(),
                    ]
                );

                return null;
            }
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
                    'expiresIn' => 3600,
                ]
            );

            if (!$response->successful()) {

                Log::warning(
                    'Gagal mengambil signed URL foto profil Admin.',
                    [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'user_id' => $user->id,
                    ]
                );

                return null;
            }

            $signedUrl = $response->json('signedURL')
                ?? $response->json('signedUrl');
            if (!$signedUrl) {
                return null;
            }
            if (
                Str::startsWith(
                    $signedUrl,
                    ['https://', 'http://']
                )
            ) {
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
                'Tidak dapat menghubungi Supabase foto profil Admin.',
                [
                    'user_id' => $user->id,
                    'message' => $exception->getMessage(),
                ]
            );

            return null;
        }
    }

    // Menormalisasi status laporan menjadi kunci dan label tampilan.
    private function presentStatus(
        ?string $status
    ): array {

        $value = Str::lower(
            trim((string) $status)
        );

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
                ? Str::headline(
                    str_replace('_', ' ', $value)
                )
                : 'Belum ditentukan',
        ];
    }
}