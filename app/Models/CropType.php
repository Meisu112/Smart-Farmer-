<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'name_mm',
        'category',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Crop Type တစ်ခုမှာ Crop အများကြီးရှိနိုင်သည်။
    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class);
    }

    // Crop Type တစ်ခုမှာ Activity Template အများကြီးရှိနိုင်သည်။
    public function activityTemplates(): HasMany
    {
        return $this->hasMany(CropActivityTemplate::class);
    }
}
