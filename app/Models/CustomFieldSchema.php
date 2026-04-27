<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomFieldSchema extends Model
{
    protected $fillable = [
        'entity_type',
        'field_key',
        'field_type',
        'label',
        'options',
        'is_required',
        'is_searchable',
    ];

    protected $casts = [
        'options'       => 'array',
        'is_required'   => 'boolean',
        'is_searchable' => 'boolean',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(CustomFieldValue::class, 'schema_id');
    }
}
