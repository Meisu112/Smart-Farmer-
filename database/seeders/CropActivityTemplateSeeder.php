<?php

namespace Database\Seeders;

use App\Models\CropType;
use App\Models\CropActivityTemplate;
use Illuminate\Database\Seeder;

class CropActivityTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'sesame' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ရိတ်သိမ်းခြင်း'],
            ],

            'peanut' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'တူးဖော်ရိတ်သိမ်းခြင်း'],
            ],

            'sunflower' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ရိတ်သိမ်းခြင်း'],
            ],

            'onion' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['transplanting', 'Seedling Transplanting', 'ပျိုးပင်ပြောင်းစိုက်ခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ရိတ်သိမ်းခြင်း'],
            ],

            'bottle_gourd' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'အသီးခူးဆွတ်ခြင်း'],
            ],

            'pumpkin' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'အသီးခူးဆွတ်ခြင်း'],
            ],

            'jujube' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['planting', 'Planting', 'ပင်စိုက်ခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['pruning', 'Branch Pruning', 'ကိုင်းဖြတ်ခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'အသီးခူးဆွတ်ခြင်း'],
            ],

            'cotton' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ဝါဆွတ်ခြင်း'],
            ],

            'rice' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['nursery', 'Seedling Nursery', 'ပျိုးထောင်ခြင်း'],
                ['transplanting', 'Transplanting', 'ပျိုးပင်ပြောင်းစိုက်ခြင်း'],
                ['irrigation', 'Water Management', 'ရေသွင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'စပါးရိတ်သိမ်းခြင်း'],
            ],

            'maize' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ပြောင်းဖူးရိတ်သိမ်းခြင်း'],
            ],

            'chili' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['transplanting', 'Seedling Transplanting', 'ပျိုးပင်ပြောင်းစိုက်ခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ငရုတ်သီးခူးဆွတ်ခြင်း'],
            ],

            'tomato' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['transplanting', 'Seedling Transplanting', 'ပျိုးပင်ပြောင်းစိုက်ခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ခရမ်းချဉ်သီးခူးဆွတ်ခြင်း'],
            ],

            'pulses' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['sowing', 'Sowing Seeds', 'မျိုးစေ့ချခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['weeding', 'Weed Removal', 'ပေါင်းမြက်ရှင်းခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'ပဲရိတ်သိမ်းခြင်း'],
            ],

            'mango' => [
                ['land_preparation', 'Land Preparation', 'မြေပြင်ဆင်ခြင်း'],
                ['planting', 'Planting', 'ပင်စိုက်ခြင်း'],
                ['irrigation', 'Watering', 'ရေလောင်းခြင်း'],
                ['fertilizing', 'Fertilizer Application', 'မြေဩဇာကျွေးခြင်း'],
                ['pruning', 'Branch Pruning', 'ကိုင်းဖြတ်ခြင်း'],
                ['pest_control', 'Pest Control', 'ပိုးမွှားကာကွယ်ခြင်း'],
                ['harvesting', 'Harvesting', 'သရက်သီးခူးဆွတ်ခြင်း'],
            ],
        ];

        foreach ($templates as $cropTypeName => $activities) {
            $cropType = CropType::where('name', $cropTypeName)->first();

            if (! $cropType) {
                continue;
            }

            foreach ($activities as $index => $activity) {
                CropActivityTemplate::updateOrCreate(
                    [
                        'crop_type_id' => $cropType->id,
                        'activity_type' => $activity[0],
                        'activity_name' => $activity[1],
                    ],
                    [
                        'activity_name_mm' => $activity[2],
                        'is_active' => true,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }
}
