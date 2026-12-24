<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropActivityStepTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'crop_activity_template_id',
        'step_name',
        'method',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function cropActivityTemplate(): BelongsTo
    {
        return $this->belongsTo(CropActivityTemplate::class);
    }
}
