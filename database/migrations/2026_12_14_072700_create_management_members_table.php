
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('management_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('management_period_id')
                ->constrained('management_periods')
                ->cascadeOnDelete();

            $table->foreignId('member_id')
                ->constrained('members')
                ->restrictOnDelete();

            $table->foreignId('position_id')
                ->constrained('positions')
                ->restrictOnDelete();

            $table->date('appointment_date')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['management_period_id', 'member_id'],
                'management_period_member_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('management_members');
    }
};
