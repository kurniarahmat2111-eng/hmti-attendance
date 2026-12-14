
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom user_id sudah ditambahkan oleh migrasi sebelumnya.
        // Tidak perlu menambahkannya kembali.
    }

    public function down(): void
    {
        // Jangan menghapus user_id karena dikelola
        // oleh migrasi 2026_12_13_155147.
    }
};
