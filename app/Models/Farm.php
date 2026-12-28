<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Farm extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'farm_name',
        'land_type',
        'location',
        'area_acres',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'area_acres' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class);
    }
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
