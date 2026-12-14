<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberImportItem extends Model
{
    protected $table = 'member_import_items';

    protected $fillable = [
        'member_import_batch_id',
        'source_file',
        'source_row',
        'nim',
        'registration_number',
        'name',
        'email',
        'phone',
        'cohort_year',
        'existing_member_id',
        'status',
        'user_id',
        'member_id',
        'error_message',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            MemberImportBatch::class,
            'member_import_batch_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
