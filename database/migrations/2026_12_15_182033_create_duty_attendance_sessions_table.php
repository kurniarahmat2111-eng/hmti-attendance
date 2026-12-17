
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duty_attendance_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('duty_schedule_id')
                ->unique()
                ->constrained('duty_schedules')
                ->restrictOnDelete();

            $table->string('token_hash', 64)->nullable();

            $table->timestamp('expires_at')->nullable();

            $table->boolean('is_active')->default(false);

            $table->timestamp('started_at')->nullable();

            $table->timestamp('ended_at')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_attendance_sessions');
    }
};
