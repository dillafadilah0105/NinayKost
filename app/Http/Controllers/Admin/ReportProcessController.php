<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReportProcessController extends Controller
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

    // Menampilkan daftar laporan beserta statistik dan filter status.
    public function index(Request $request): View
    {
        $admin = auth()->user();

        $profilePhoto = $this->resolveProfilePhoto($admin);

        $totalReports = Report::query()->count();

        $pendingReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['menunggu'])
            ->count();

        $processingReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['diproses'])
            ->count();

        $completedReports = Report::query()
            ->whereIn('status', self::STATUS_GROUPS['selesai'])
            ->count();

        $statusFilter = Str::lower(
            (string) $request->query('status', 'semua')
        );

        if (!in_array(
            $statusFilter,
            ['semua', 'menunggu', 'diproses', 'selesai'],
            true
        )) {
            $statusFilter = 'semua';
        }

        $query = Report::query()
            ->with([
                'user:id,name,username',
                'room:id,room_number',
                'updates',
            ]);

        if ($statusFilter !== 'semua') {
            $query->whereIn(
                'status',
                self::STATUS_GROUPS[$statusFilter]
            );
        }

        $reports = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $reports->getCollection()->transform(
            function (Report $report): Report {
                $status = $this->presentStatus($report->status);

                $latestUpdate = $report->updates->last();

                $tenantName = $report->user?->name
                    ?: $report->user?->username
                    ?: 'Penghuni tidak diketahui';

                $categoryLabel = Str::of(
                    (string) $report->category
                )
                    ->replace(['_', '-'], ' ')
                    ->title()
                    ->toString();

                $urgencyLabel = $this->presentUrgency(
                    $report->urgency
                );

                $createdAtLabel = $report->created_at
                    ? $report->created_at
                        ->copy()
                        ->timezone('Asia/Jakarta')
                        ->locale('id')
                        ->translatedFormat('d M Y • H:i') . ' WIB'
                    : '-';

                $report->setAttribute(
                    'display_status_key',
                    $status['key']
                );

                $report->setAttribute(
                    'display_status_label',
                    $status['label']
                );

                $report->setAttribute(
                    'display_tenant_name',
                    $tenantName
                );

                $report->setAttribute(
                    'display_tenant_initials',
                    Str::upper(
                        Str::substr(trim($tenantName), 0, 2)
                    )
                );

                $report->setAttribute(
                    'display_room_number',
                    $report->room?->room_number ?: '-'
                );

                $report->setAttribute(
                    'display_category',
                    $categoryLabel
                );

                $report->setAttribute(
                    'display_urgency',
                    $urgencyLabel
                );

                $report->setAttribute(
                    'display_created_at',
                    $createdAtLabel
                );

                $report->setAttribute(
                    'display_technician',
                    $latestUpdate?->technician_name
                );

                return $report;
            }
        );

        return view('admin.process.index', compact(
            'admin',
            'profilePhoto',
            'reports',
            'statusFilter',
            'totalReports',
            'pendingReports',
            'processingReports',
            'completedReports'
        ));
    }

    // Menampilkan detail laporan beserta informasi penghuni dan tindak lanjut.
    public function show(Report $report): View
    {
        $admin = auth()->user();

        $profilePhoto = $this->resolveProfilePhoto($admin);

        $report->load([
            'user:id,name,username',
            'room:id,room_number,floor',
            'updates.admin:id,name',
        ]);

        $latestUpdate = $report->updates->last();

        $status = $this->presentStatus($report->status);

        $tenantName = $report->user?->name
            ?: $report->user?->username
            ?: 'Penghuni tidak diketahui';

        $tenantInitials = Str::upper(
            Str::substr(trim($tenantName), 0, 2)
        );

        $roomNumber = $report->room?->room_number ?: '-';

        $urgencyLabel = $this->presentUrgency(
            $report->urgency
        );

        $categoryLabel = Str::of(
            (string) $report->category
        )
            ->replace(['_', '-'], ' ')
            ->title()
            ->toString();

        $categoryIcon = $this->presentCategoryIcon(
            $report->category
        );

        $createdAtLabel = $report->created_at
            ? $report->created_at
                ->copy()
                ->timezone('Asia/Jakarta')
                ->locale('id')
                ->translatedFormat('d F Y • H:i') . ' WIB'
            : '-';

        $photoUrl = $report->photo_path
            ? $this->resolveReportPhoto($report)
            : null;

        return view('admin.process.show', compact(
            'admin',
            'profilePhoto',
            'report',
            'latestUpdate',
            'status',
            'tenantName',
            'tenantInitials',
            'roomNumber',
            'urgencyLabel',
            'categoryLabel',
            'categoryIcon',
            'createdAtLabel',
            'photoUrl'
        ));
    }

    // Memvalidasi dan menyimpan perubahan status serta tindak lanjut laporan.
    public function update(
        Request $request,
        Report $report
    ): RedirectResponse {

        $rawCost = trim(
            (string) $request->input('estimated_cost', '')
        );

        if ($rawCost !== '') {
            $rawCost = preg_replace('/[^\d]/', '', $rawCost);
        }

        $request->merge([
            'estimated_cost' => $rawCost !== ''
                ? $rawCost
                : null,
        ]);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,processing,completed',
            ],

            'technician_name' => [
                'required',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'estimated_cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ], [
            'status.required' => 'Status pengerjaan wajib dipilih.',
            'technician_name.required' => 'Nama teknisi wajib diisi.',
            'estimated_cost.numeric' => 'Perkiraan biaya harus berupa angka.',
        ]);

        DB::transaction(function () use (
            $validated,
            $report
        ): void {
            $isCompleted = $validated['status'] === 'completed';

            $report->update([
                'status' => $validated['status'],

                'closed_at' => $isCompleted
                    ? ($report->closed_at ?? now('Asia/Jakarta'))
                    : null,
            ]);

            $report->updates()->create([
                'admin_id' => auth()->id(),
                'status' => $validated['status'],
                'technician_name' => $validated['technician_name'],
                'notes' => $validated['notes'] ?? null,
                'estimated_cost' => $validated['estimated_cost'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.process.show', $report->id)
            ->with(
                'success',
                'Perubahan laporan berhasil disimpan dan diperbarui pada akun penghuni.'
            );
    }

    // Mengubah status laporan menjadi format tampilan yang konsisten.
    private function presentStatus(?string $status): array
    {
        $value = Str::lower(trim((string) $status));

        foreach (self::STATUS_GROUPS as $key => $values) {
            if (in_array($value, $values, true)) {
                return [
                    'key' => $key,
                    'label' => match ($key) {
                        'menunggu' => 'Menunggu',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        default => 'Lainnya',
                    },
                    'value' => match ($key) {
                        'menunggu' => 'pending',
                        'diproses' => 'processing',
                        'selesai' => 'completed',
                        default => 'pending',
                    },
                ];
            }
        }

        return [
            'key' => 'lainnya',
            'label' => $value !== ''
                ? Str::headline(str_replace('_', ' ', $value))
                : 'Belum ditentukan',
            'value' => 'pending',
        ];
    }

    // Mengubah tingkat urgensi laporan menjadi label yang mudah dibaca.
    private function presentUrgency(?string $urgency): string
    {
        $value = Str::lower(trim((string) $urgency));

        return match ($value) {
            'urgent', 'high', 'critical', 'segera', 'tinggi'
                => 'Mendesak',

            'low', 'rendah'
                => 'Rendah',

            'normal', 'medium', 'sedang'
                => 'Normal',

            default => $value !== ''
                ? Str::headline(str_replace('_', ' ', $value))
                : 'Normal',
        };
    }

    // Menentukan ikon tampilan berdasarkan kategori laporan.
    private function presentCategoryIcon(?string $category): string
    {
        $value = Str::lower(trim((string) $category));

        return match (true) {
            str_contains($value, 'sanitasi'),
            str_contains($value, 'pipa'),
            str_contains($value, 'plumbing')
                => 'plumbing',

            str_contains($value, 'listrik')
                => 'bolt',

            str_contains($value, 'air')
                => 'water_drop',

            str_contains($value, 'internet'),
            str_contains($value, 'wifi')
                => 'wifi',

            str_contains($value, 'bangunan')
                => 'home_repair_service',

            str_contains($value, 'kebersihan')
                => 'cleaning_services',

            str_contains($value, 'keamanan')
                => 'shield',

            default => 'handyman',
        };
    }

    // Mengambil URL foto profil admin dari Supabase atau Laravel Storage.
    private function resolveProfilePhoto(User $user): ?string
    {
        $path = $user->photo_path;

        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, "profiles/{$user->id}/")) {
            return $this->createSignedStorageUrl($path);
        }

        return Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : null;
    }

    // Mengambil URL foto bukti laporan dari Supabase atau Laravel Storage.
    private function resolveReportPhoto(Report $report): ?string
    {
        $path = $report->photo_path;

        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, "reports/{$report->user_id}/")) {
            return $this->createSignedStorageUrl($path);
        }

        return Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : null;
    }

    // Membuat signed URL untuk mengakses file pada Supabase Storage privat.
    private function createSignedStorageUrl(string $path): ?string
    {
        $supabaseUrl = rtrim(
            (string) config('supabase.url'),
            '/'
        );

        $key = trim(
            (string) config('supabase.service_role_key')
        );

        $bucket = config(
            'supabase.profile_bucket',
            'profile-photos'
        );

        if (!$supabaseUrl || !$key || !$bucket) {
            Log::warning(
                'Konfigurasi Supabase Storage belum lengkap.'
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
                    'Gagal membuat Signed URL Supabase.',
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

        } catch (\Throwable $exception) {
            Log::warning(
                'Tidak dapat menghubungi Supabase Storage.',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            return null;
        }
    }
}