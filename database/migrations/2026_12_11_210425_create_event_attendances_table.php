
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_attendances', function (Blueprint $table) {
            $table->id();

            // Relasi dengan kegiatan
            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            // Relasi dengan anggota
            $table->foreignId('member_id')
                ->constrained('members')
                ->cascadeOnDelete();

            // Waktu anggota melakukan absensi
            $table->timestamp('attended_at')->useCurrent();

            // Metode pencatatan kehadiran
            $table->string('attendance_method', 20)->default('qr');

            $table->timestamps();

            // Satu anggota hanya boleh absen sekali
            // pada satu kegiatan
            $table->unique(
                ['event_id', 'member_id'],
                'event_member_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_attendances');
    }
};
