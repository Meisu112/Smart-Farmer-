<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropActivityCost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'crop_activity_id',
        'crop_activity_step_id',
        'cost_category',
        'item_name',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function cropActivity(): BelongsTo
    {
        return $this->belongsTo(CropActivity::class);
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(
            CropActivityStep::class,
            'crop_activity_step_id'
        );
    }
}
