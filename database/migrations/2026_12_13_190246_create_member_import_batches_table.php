
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_import_batches', function (Blueprint $table) {
            $table->id();

            // Identitas unik proses impor
            $table->string('batch_key')->unique();

            // Status proses impor
            $table->enum('status', [
                'processing',
                'completed',
                'failed',
            ])->default('processing');

            // Jumlah data anggota
            $table->unsignedInteger('total_records')->default(0);
            $table->unsignedInteger('imported_records')->default(0);
            $table->unsignedInteger('skipped_records')->default(0);

            // Waktu proses
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Keterangan tambahan jika terjadi kegagalan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_import_batches');
    }
};
