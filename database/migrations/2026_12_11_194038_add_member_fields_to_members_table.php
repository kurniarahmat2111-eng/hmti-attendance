
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('nim', 20)->nullable()->unique();
            $table->string('name', 150)->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->unsignedSmallInteger('cohort_year')->nullable();
            $table->string('membership_status', 20)->default('active');
            $table->string('qr_token', 64)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['nim']);
            $table->dropUnique(['email']);
            $table->dropUnique(['qr_token']);

            $table->dropColumn([
                'nim',
                'name',
                'email',
                'phone',
                'cohort_year',
                'membership_status',
                'qr_token',
            ]);
        });
    }
};
