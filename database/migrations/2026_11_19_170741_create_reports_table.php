
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Nomor tiket laporan
            $table->string('ticket_code', 30)->unique();

            // Penghuni yang membuat laporan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Kamar terkait laporan
            $table->foreignId('room_id')
                ->nullable()
                ->constrained('rooms')
                ->nullOnDelete();

            // Informasi laporan
            $table->string('title');
            $table->string('category', 30);
            $table->string('urgency', 20)->default('normal');

            $table->text('description');

            // Foto bukti kerusakan
            $table->string('photo_path')->nullable();

            // Status pengerjaan
            $table->string('status', 20)->default('pending')->index();

            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['category', 'status']);
            $table->index(['urgency', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
