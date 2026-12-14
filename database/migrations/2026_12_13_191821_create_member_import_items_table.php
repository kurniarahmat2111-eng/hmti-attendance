
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_import_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('member_import_batch_id')
                ->constrained('member_import_batches')
                ->cascadeOnDelete();

            $table->string('source_file');
            $table->unsignedInteger('source_row');

            $table->string('nim')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedSmallInteger('cohort_year')->nullable();

            $table->unsignedBigInteger('existing_member_id')->nullable();

            $table->enum('status', [
                'pending',
                'processing',
                'imported',
                'skipped',
                'failed',
            ])->default('pending');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('member_id')
                ->nullable()
                ->constrained('members')
                ->nullOnDelete();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->unique(
                ['member_import_batch_id', 'source_file', 'source_row'],
                'member_import_items_source_unique'
            );

            $table->index(['member_import_batch_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_import_items');
    }
};
