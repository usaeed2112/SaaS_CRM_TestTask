<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomFieldValue extends Model
{
    protected $fillable = [
        'schema_id',
        'entity_type',
        'entity_id',
        'value',
    ];

    public function schema(): BelongsTo
    {
        return $this->belongsTo(CustomFieldSchema::class, 'schema_id');
    }
}
