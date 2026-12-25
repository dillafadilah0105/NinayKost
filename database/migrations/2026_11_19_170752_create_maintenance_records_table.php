
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();

            // Laporan asal, jika perawatan berasal dari laporan
            $table->foreignId('report_id')
                ->nullable()
                ->constrained('reports')
                ->nullOnDelete();

            // Admin yang mencatat perawatan
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informasi fasilitas
            $table->string('category', 30);
            $table->string('title');
            $table->text('description')->nullable();

            // Teknisi dan vendor
            $table->string('technician_name')->nullable();
            $table->string('vendor_name')->nullable();

            // Tanggal dan biaya perawatan
            $table->date('maintenance_date');
            $table->decimal('cost', 12, 2)->default(0);

            // Bukti pembayaran
            $table->string('receipt_path')->nullable();

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['maintenance_date', 'category']);
            $table->index('report_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
