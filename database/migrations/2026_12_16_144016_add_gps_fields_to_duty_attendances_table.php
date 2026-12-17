
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('duty_attendances', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('accuracy_meters', 8, 2)->nullable();
            $table->decimal('distance_meters', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('duty_attendances', function (Blueprint $table) {
            $table->dropColumn([
                'latitude',
                'longitude',
                'accuracy_meters',
                'distance_meters',
            ]);
        });
    }
};
