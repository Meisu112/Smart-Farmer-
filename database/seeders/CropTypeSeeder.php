<?php

namespace Database\Seeders;

use App\Models\CropType;
use Illuminate\Database\Seeder;

class CropTypeSeeder extends Seeder
{
    public function run(): void
    {
        $cropTypes = [
            [
                'name' => 'sesame',
                'name_mm' => 'နှမ်း',
                'category' => 'oilseed',
                'description' => 'နှမ်းစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'peanut',
                'name_mm' => 'မြေပဲ',
                'category' => 'oilseed',
                'description' => 'မြေပဲစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'sunflower',
                'name_mm' => 'နေကြာ',
                'category' => 'oilseed',
                'description' => 'နေကြာစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'onion',
                'name_mm' => 'ကြက်သွန်',
                'category' => 'vegetable',
                'description' => 'ကြက်သွန်စိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'bottle_gourd',
                'name_mm' => 'ဘူးသီး',
                'category' => 'vegetable',
                'description' => 'ဘူးသီးစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'pumpkin',
                'name_mm' => 'ဖရုံသီး',
                'category' => 'vegetable',
                'description' => 'ဖရုံသီးစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'jujube',
                'name_mm' => 'ဆီးသီး',
                'category' => 'fruit',
                'description' => 'ဆီးပင်စိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'cotton',
                'name_mm' => 'ဝါ',
                'category' => 'fiber',
                'description' => 'ဝါစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'rice',
                'name_mm' => 'စပါး',
                'category' => 'cereal',
                'description' => 'စပါးစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'maize',
                'name_mm' => 'ပြောင်း',
                'category' => 'cereal',
                'description' => 'ပြောင်းစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'chili',
                'name_mm' => 'ငရုတ်',
                'category' => 'vegetable',
                'description' => 'ငရုတ်စိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'tomato',
                'name_mm' => 'ခရမ်းချဉ်သီး',
                'category' => 'vegetable',
                'description' => 'ခရမ်းချဉ်သီးစိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'pulses',
                'name_mm' => 'ပဲမျိုးစုံ',
                'category' => 'pulse',
                'description' => 'ပဲမျိုးစုံ စိုက်ပျိုးခြင်း',
            ],
            [
                'name' => 'mango',
                'name_mm' => 'သရက်',
                'category' => 'fruit',
                'description' => 'သရက်ပင်စိုက်ပျိုးခြင်း',
            ],
        ];

        foreach ($cropTypes as $cropType) {
            CropType::firstOrCreate(
                ['name' => $cropType['name']],
                $cropType
            );
        }
    }
}
