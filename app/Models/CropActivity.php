<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropActivity extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'crop_id',
        'crop_activity_template_id',
        'activity_type',
        'activity_name',
        'method',
        'start_date',
        'end_date',
        'material_name',
        'quantity',
        'unit',
        'cost',
        'description',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quantity' => 'decimal:2',
            'cost' => 'decimal:2',
        ];
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(
            CropActivityTemplate::class,
            'crop_activity_template_id'
        );
    }

    public function steps(): HasMany
    {
        return $this->hasMany(CropActivityStep::class);
    }

    public function costs(): HasMany
    {
        return $this->hasMany(CropActivityCost::class);
    }
}
