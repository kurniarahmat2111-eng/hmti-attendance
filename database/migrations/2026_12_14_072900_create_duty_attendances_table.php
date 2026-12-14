<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duty_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('duty_schedule_id')
                ->constrained('duty_schedules')
                ->restrictOnDelete();

            $table->foreignId('management_member_id')
                ->constrained('management_members')
                ->restrictOnDelete();

            $table->timestamp('attended_at')->useCurrent();

            $table->enum('attendance_method', [
                'qr',
                'manual'
            ])->default('qr');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['duty_schedule_id', 'management_member_id'],
                'duty_attendance_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_attendances');
    }
};