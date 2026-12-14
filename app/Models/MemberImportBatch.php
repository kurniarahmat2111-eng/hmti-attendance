<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberImportBatch extends Model
{
    protected $table = 'member_import_batches';

    protected $fillable = [
        'batch_key',
        'status',
        'total_records',
        'imported_records',
        'skipped_records',
        'started_at',
        'completed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_records' => 'integer',
            'imported_records' => 'integer',
            'skipped_records' => 'integer',
        ];
    }
}
