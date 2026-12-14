
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            // Identitas kegiatan
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('location', 150)->nullable();

            // Jadwal kegiatan
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();

            // Status kegiatan: draft, open, closed
            $table->string('status', 20)->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
