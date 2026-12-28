<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'farm_id',
        'crop_type_id',
        'planting_method',
        'season',
        'planted_area_acres',
        'planting_date',
        'expected_harvest_date',
        'actual_harvest_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'planted_area_acres' => 'decimal:2',
            'planting_date' => 'date',
            'expected_harvest_date' => 'date',
            'actual_harvest_date' => 'date',
        ];
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function cropType(): BelongsTo
    {
        return $this->belongsTo(CropType::class);
    }

    public function cropActivities(): HasMany
    {
        return $this->hasMany(CropActivity::class);
    }
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
