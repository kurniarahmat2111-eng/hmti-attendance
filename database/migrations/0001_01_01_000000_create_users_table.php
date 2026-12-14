
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();

            // Identitas anggota
            $table->string('nim', 20)->unique();
            $table->string('name', 150);
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable();

            // Informasi keanggotaan
            $table->unsignedSmallInteger('cohort_year');

            $table->string('membership_status', 20)
                  ->default('active');

            // Identitas QR Code
            $table->string('qr_token', 64)
                  ->nullable()
                  ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
