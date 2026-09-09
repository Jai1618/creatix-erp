<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LmsMaterial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'module_id',
        'uploaded_by',
        'title',
        'type',
        'file_path',
        'external_url',
        'file_size_kb',
        'order',
        'is_published',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'order'        => 'integer',
            'file_size_kb' => 'integer',
            'meta'         => 'array',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(LmsModule::class, 'module_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
