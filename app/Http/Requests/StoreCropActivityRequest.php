<?php

namespace App\Http\Requests;

use App\Models\CropActivityTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCropActivityRequest extends FormRequest
{
    /**
     * Farmer ပိုင် Crop ဖြစ်ကြောင်း စစ်ဆေးခြင်း
     */
    public function authorize(): bool
    {
        $crop = $this->route('crop');

        return $crop
            && $this->user()
            && $this->user()->isFarmer()
            && $crop->farm()
                ->where('user_id', $this->user()->id)
                ->exists();
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [
            // Activity Information
            'crop_activity_template_id' => [
                'nullable',
                'integer',
                Rule::exists('crop_activity_templates', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'activity_type' => [
                'required',
                'string',
                Rule::in([
                    'land_preparation',
                    'sowing',
                    'planting',
                    'transplanting',
                    'irrigation',
                    'fertilizing',
                    'weeding',
                    'pest_control',
                    'pruning',
                    'harvesting',
                    'other',
                ]),
            ],

            'activity_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'start_date' => [
                'nullable',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'method' => [
                'nullable',
                'string',
                'max:255',
            ],

            'irrigation_setup' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Activity Steps
            'steps' => [
                'nullable',
                'array',
                'max:50',
            ],

            'steps.*.step_name' => [
                'required_with:steps',
                'string',
                'max:255',
            ],

            'steps.*.start_date' => [
                'required_with:steps',
                'date',
            ],

            'steps.*.duration_days' => [
                'required_with:steps',
                'integer',
                'min:1',
                'max:365',
            ],

            'steps.*.end_date' => [
                'nullable',
                'date',
            ],

            'steps.*.method' => [
                'nullable',
                'string',
                'max:255',
            ],

            'steps.*.description' => [
                'nullable',
                'string',
            ],

            'steps.*.notes' => [
                'nullable',
                'string',
            ],

            // Step Costs
            'steps.*.costs' => [
                'nullable',
                'array',
                'max:20',
            ],

            'steps.*.costs.*.cost_category' => [
                'required',
                Rule::in([
                    'labor_rent',
                    'seed',
                    'fertilizer',
                    'pesticide',
                    'transport',
                    'other',
                ]),
            ],

            'steps.*.costs.*.item_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'steps.*.costs.*.quantity' => [
                'nullable',
                'numeric',
                'gt:0',
            ],

            'steps.*.costs.*.unit' => [
                'nullable',
                'string',
                'max:50',
            ],

            'steps.*.costs.*.unit_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'steps.*.costs.*.amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'steps.*.costs.*.notes' => [
                'nullable',
                'string',
            ],

            // General Activity Costs
            'costs' => [
                'nullable',
                'array',
                'max:100',
            ],

            'costs.*.cost_category' => [
                'required',
                Rule::in([
                    'labor_rent',
                    'seed',
                    'fertilizer',
                    'pesticide',
                    'transport',
                    'other',
                ]),
            ],

            'costs.*.item_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'costs.*.quantity' => [
                'nullable',
                'numeric',
                'gt:0',
            ],

            'costs.*.unit' => [
                'nullable',
                'string',
                'max:50',
            ],

            'costs.*.unit_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'costs.*.amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'costs.*.notes' => [
                'nullable',
                'string',
            ],

            // Legacy Fields
            'material_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'quantity' => [
                'nullable',
                'numeric',
                'gt:0',
            ],

            'unit' => [
                'nullable',
                'string',
                'max:50',
            ],

            'cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Additional Validation
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {

                $type = $this->input('activity_type');
                $steps = $this->input('steps', []);
                $costs = $this->input('costs', []);

                // Template Crop Type Check
                $templateId = $this->input('crop_activity_template_id');

                if ($templateId) {
                    $template = CropActivityTemplate::find($templateId);
                    $crop = $this->route('crop');

                    if (
                        $template
                        && $crop
                        && $template->crop_type_id != $crop->crop_type_id
                    ) {
                        $validator->errors()->add(
                            'crop_activity_template_id',
                            'ရွေးချယ်ထားသော လုပ်ငန်းသည် သီးနှံအမျိုးအစားနှင့် မကိုက်ညီပါ။'
                        );
                    }
                }

                // Required Steps
                $stepRequiredTypes = [
                    'land_preparation',
                    'sowing',
                    'planting',
                    'transplanting',
                    'irrigation',
                    'pruning',
                    'harvesting',
                ];

                if (
                    in_array($type, $stepRequiredTypes, true)
                    && empty($steps)
                ) {
                    $validator->errors()->add(
                        'steps',
                        'လုပ်ငန်းအဆင့် အနည်းဆုံးတစ်ခု ထည့်ပေးပါ။'
                    );
                }

                // Irrigation Validation
                if ($type === 'irrigation') {

                    if (empty($this->input('irrigation_setup'))) {
                        $validator->errors()->add(
                            'irrigation_setup',
                            'ရေပိုက်ဆင်ခြင်း သို့မဟုတ် ရေမြောင်းလုပ်ခြင်း အချက်အလက် ဖြည့်ပေးပါ။'
                        );
                    }

                    foreach ($steps as $index => $step) {
                        if (empty($step['costs'])) {
                            $validator->errors()->add(
                                "steps.$index.costs",
                                'ရေပေးသည့်အကြိမ်အတွက် ဆီဖိုး ထည့်ပေးပါ။'
                            );
                        }
                    }
                }

                // Fertilizer Validation
                if ($type === 'fertilizing') {

                    if (empty($costs)) {
                        $validator->errors()->add(
                            'costs',
                            'မြေဩဇာအချက်အလက် ထည့်ပေးပါ။'
                        );
                    }

                    foreach ($costs as $index => $cost) {
                        if (
                            empty($cost['item_name'])
                            || empty($cost['quantity'])
                            || empty($cost['unit'])
                        ) {
                            $validator->errors()->add(
                                "costs.$index.item_name",
                                'မြေဩဇာအမည်၊ ပမာဏနှင့် ယူနစ်ကို ဖြည့်ပေးပါ။'
                            );
                        }
                    }
                }

                // Pest Control Validation
                if ($type === 'pest_control') {

                    if (empty($costs)) {
                        $validator->errors()->add(
                            'costs',
                            'ပိုးမွှားကာကွယ်ဆေးအချက်အလက် ထည့်ပေးပါ။'
                        );
                    }

                    foreach ($costs as $index => $cost) {
                        if (
                            empty($cost['item_name'])
                            || empty($cost['quantity'])
                            || empty($cost['unit'])
                        ) {
                            $validator->errors()->add(
                                "costs.$index.item_name",
                                'ဆေးအမည်၊ ဆေးပမာဏနှင့် ယူနစ်ကို ဖြည့်ပေးပါ။'
                            );
                        }
                    }
                }

                // Weeding Validation
                if ($type === 'weeding') {

                    $method = $this->input('method');

                    if (! in_array($method, ['manual', 'chemical'], true)) {
                        $validator->errors()->add(
                            'method',
                            'ပေါင်းရှင်းသည့်နည်းလမ်းကို ရွေးချယ်ပါ။'
                        );
                    }

                    if (empty($costs)) {
                        $validator->errors()->add(
                            'costs',
                            'ပေါင်းရှင်းခြင်းအတွက် ကုန်ကျစရိတ် ထည့်ပေးပါ။'
                        );
                    }

                    // ဆေးဖျန်းနည်းလမ်းဖြစ်ပါက ဆေးအချက်အလက်လိုအပ်သည်။
                    if ($method === 'chemical') {
                        foreach ($costs as $index => $cost) {
                            if (
                                empty($cost['item_name'])
                                || empty($cost['quantity'])
                                || empty($cost['unit'])
                            ) {
                                $validator->errors()->add(
                                    "costs.$index.item_name",
                                    'ပေါင်းသတ်ဆေးအမည်၊ ပမာဏနှင့် ယူနစ်ကို ဖြည့်ပေးပါ။'
                                );
                            }
                        }
                    }
                }
            },
        ];
    }

    /**
     * Burmese Validation Messages
     */
    public function messages(): array
    {
        return [
            'activity_type.required' =>
                'လုပ်ငန်းအမျိုးအစားကို ရွေးချယ်ပါ။',

            'steps.*.step_name.required_with' =>
                'လုပ်ငန်းအဆင့်အမည်ကို ဖြည့်ပေးပါ။',

            'steps.*.start_date.required_with' =>
                'လုပ်ငန်းအဆင့် စတင်ရက်ကို ရွေးပေးပါ။',

            'steps.*.duration_days.required_with' =>
                'လုပ်ငန်းကြာချိန်ကို ဖြည့်ပေးပါ။',

            'steps.*.costs.*.amount.required' =>
                'လုပ်ငန်းအဆင့် ကုန်ကျစရိတ်ကို ဖြည့်ပေးပါ။',

            'costs.*.cost_category.required' =>
                'ကုန်ကျစရိတ်အမျိုးအစားကို ရွေးချယ်ပါ။',

            'costs.*.amount.required' =>
                'စုစုပေါင်းကုန်ကျစရိတ်ကို ဖြည့်ပေးပါ။',
        ];
    }
}
