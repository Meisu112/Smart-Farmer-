<?php

namespace Database\Seeders;

use App\Models\CropActivityTemplate;
use App\Models\CropActivityStepTemplate;
use Illuminate\Database\Seeder;

class CropActivityStepTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            'land_preparation' => [
                'ထယ်ထိုးခြင်း',
                'ထွန်မွှေခြင်းနှင့် အမှိုက်ကောက်ခြင်း',
                'မြေညှိခြင်းနှင့် ဇယားဆွဲခြင်း',
            ],

            'sowing' => [
                'မျိုးစေ့ရွေးချယ်ခြင်း',
                'မျိုးစေ့သန့်စင်ခြင်းနှင့် ဆေးစိမ်ခြင်း',
                'မျိုးစေ့ချခြင်း',
                'မြေဖုံးပေးခြင်း',
            ],

            'planting' => [
                'စိုက်ကျင်းပြုလုပ်ခြင်း',
                'ပင်ငယ်စိုက်ပျိုးခြင်း',
                'မြေဖုံးပေးခြင်း',
                'ရေလောင်းပေးခြင်း',
            ],

            'nursery' => [
                'ပျိုးခင်းမြေပြင်ဆင်ခြင်း',
                'မျိုးစေ့ချခြင်း',
                'ပျိုးပင်ရေလောင်းခြင်း',
                'ပျိုးပင်ပြုစုခြင်း',
                'ပျိုးပင်အရွယ်ရောက်အောင် စောင့်ရှောက်ခြင်း',
            ],

            'transplanting' => [
                'ပျိုးနုတ်ခြင်း',
                'ပျိုးသယ်ခြင်း',
                'ပျိုးစိုက်ခြင်း',
            ],

            'irrigation' => [
                'ရေပိုက်ဆင်ခြင်း သို့မဟုတ် ရေမြောင်းလုပ်ခြင်း',
            ],

            'fertilizing' => [],

            'weeding' => [],

            'pest_control' => [],

            'pruning' => [
                'ကိုင်းဖြတ်ရန် လိုအပ်သောကိုင်းများ ရွေးချယ်ခြင်း',
                'ခြောက်သွေ့သော ကိုင်းများ ဖြတ်တောက်ခြင်း',
                'ရောဂါရှိသော ကိုင်းများ ဖယ်ရှားခြင်း',
                'ဖြတ်တောက်ပြီးနောက် အပင်စစ်ဆေးခြင်း',
            ],

            'harvesting' => [
                'ရိတ်သိမ်းရန် အသင့်ဖြစ်မှု စစ်ဆေးခြင်း',
                'ရိတ်သိမ်းရန် ပြင်ဆင်ခြင်း',
                'သီးနှံရိတ်သိမ်းခြင်း သို့မဟုတ် ခူးဆွတ်ခြင်း',
                'သီးနှံစုဆောင်းခြင်း',
                'သယ်ယူပို့ဆောင်ခြင်း',
            ],
        ];

        $templates = CropActivityTemplate::query()
            ->where('is_active', true)
            ->get();

        foreach ($templates as $template) {
            $activitySteps = $steps[$template->activity_type] ?? [];

            // လက်ရှိအဆင့်အားလုံးကို အရင်ဆုံး Inactive လုပ်မယ်။
            // Database ထဲက record တွေကို မဖျက်ပါ။
            CropActivityStepTemplate::where(
                'crop_activity_template_id',
                $template->id
            )->update([
                'is_active' => false,
            ]);

            // လိုအပ်တဲ့ အဆင့်အသစ်တွေကို Active ပြန်လုပ်မယ်။
            foreach ($activitySteps as $index => $stepName) {
                CropActivityStepTemplate::updateOrCreate(
                    [
                        'crop_activity_template_id' => $template->id,
                        'step_name' => $stepName,
                    ],
                    [
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
