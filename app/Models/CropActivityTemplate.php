<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropActivityTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'crop_type_id',
        'activity_type',
        'activity_name',
        'activity_name_mm',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function cropType(): BelongsTo
    {
        return $this->belongsTo(CropType::class);
    }

    public function cropActivities(): HasMany
    {
        return $this->hasMany(CropActivity::class);
    }
    public function stepTemplates(): HasMany
    {
        return $this->hasMany(CropActivityStepTemplate::class);
    }
}
