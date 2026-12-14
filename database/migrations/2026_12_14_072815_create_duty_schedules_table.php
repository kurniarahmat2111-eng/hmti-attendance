
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duty_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('management_period_id')
                ->constrained('management_periods')
                ->restrictOnDelete();

            $table->foreignId('management_member_id')
                ->constrained('management_members')
                ->restrictOnDelete();

            $table->date('duty_date');

            $table->time('start_time');

            $table->time('end_time');

            $table->string('location')->nullable();

            $table->text('notes')->nullable();

            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled'
            ])->default('scheduled');

            $table->timestamps();

            $table->index(['duty_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_schedules');
    }
};
