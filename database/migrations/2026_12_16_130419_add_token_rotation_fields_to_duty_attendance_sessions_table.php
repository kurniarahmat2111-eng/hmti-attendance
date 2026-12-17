
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('duty_attendance_sessions', function (Blueprint $table) {
            $table->text('token_encrypted')->nullable();
            $table->timestamp('token_rotated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('duty_attendance_sessions', function (Blueprint $table) {
            $table->dropColumn([
                'token_encrypted',
                'token_rotated_at',
            ]);
        });
    }
};
