
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('management_members', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->after('position_id')
                ->constrained('departments')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('management_members', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};
