<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropActivityStep extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'crop_activity_id',
        'step_name',
        'method',
        'start_date',
        'end_date',
        'description',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function cropActivity(): BelongsTo
    {
        return $this->belongsTo(CropActivity::class);
    }

    public function costs(): HasMany
    {
        return $this->hasMany(CropActivityCost::class);
    }
}
