
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_updates', function (Blueprint $table) {
            $table->id();

            // Laporan yang diperbarui
            $table->foreignId('report_id')
                ->constrained('reports')
                ->restrictOnDelete();

            // Admin yang melakukan pembaruan
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Status setelah pembaruan
            $table->string('status', 20);

            // Informasi teknisi
            $table->string('technician_name')->nullable();

            // Catatan penanganan
            $table->text('notes')->nullable();

            // Perkiraan biaya perbaikan
            $table->decimal('estimated_cost', 12, 2)->nullable();

            // Jadwal pengerjaan
            $table->timestamp('scheduled_at')->nullable();

            $table->timestamps();

            $table->index(['report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_updates');
    }
};
