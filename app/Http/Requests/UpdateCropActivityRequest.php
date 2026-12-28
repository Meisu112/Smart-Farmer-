<?php

namespace App\Http\Requests;

use App\Models\CropActivity;
use App\Models\CropActivityTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCropActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $activity = $this->route('cropActivity');

        return $this->user()?->isFarmer()
            && $activity instanceof CropActivity
            && $activity->crop()
                ->whereHas('farm', function ($query) {
                    $query->where('user_id', $this->user()->id);
                })
                ->exists();
    }

    public function rules(): array
    {
        return [
            // Activity information
            'crop_activity_template_id' => [
                'nullable',
                'integer',
                Rule::exists('crop_activity_templates', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'activity_type' => ['required', 'string', 'max:100'],
            'activity_name' => ['required', 'string', 'max:255'],
            'method' => ['nullable', 'string', 'max:255'],

            'start_date' => ['required', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'material_name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'cost' => ['nullable', 'numeric', 'min:0'],

            'description' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'irrigation_setup' => ['nullable', 'string','max:255',],

            // Steps
            'steps' => ['nullable', 'array'],

            'steps.*.id' => [
                'nullable',
                'integer',
            ],

            'steps.*.step_name' => [
                'required',
                'string',
                'max:255',
            ],

            'steps.*.method' => [
                'nullable',
                'string',
                'max:255',
            ],

            'steps.*.start_date' => [
                'required',
                'date',
            ],

            'steps.*.end_date' => [
                'nullable',
                'date',
                'after_or_equal:steps.*.start_date',
            ],

            'steps.*.description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'steps.*.notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            // Step costs
            'steps.*.costs' => [
                'nullable',
                'array',
            ],

            'steps.*.costs.*.id' => [
                'nullable',
                'integer',
            ],

            'steps.*.costs.*.cost_category' => [
                'required',
                'string',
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
                'required',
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
                'max:5000',
            ],

            // Activity-level costs
            'costs' => [
                'nullable',
                'array',
            ],

            'costs.*.id' => [
                'nullable',
                'integer',
            ],

            'costs.*.cost_category' => [
                'required',
                'string',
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
                'required',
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
                'max:5000',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $activity = $this->route('cropActivity');

                if (! $activity instanceof CropActivity) {
                    return;
                }

                // Check template belongs to the current crop type
                $templateId = $this->input('crop_activity_template_id');

                if ($templateId) {
                    $templateCropTypeId = CropActivityTemplate::query()
                        ->whereKey($templateId)
                        ->value('crop_type_id');

                    if (
                        ! $templateCropTypeId ||
                        $activity->crop->crop_type_id != $templateCropTypeId
                    ) {
                        $validator->errors()->add(
                            'crop_activity_template_id',
                            'ရွေးချယ်ထားသော Activity သည် ဤသီးနှံအတွက် မဟုတ်ပါ။'
                        );
                    }
                }

                // Check existing step IDs belong to this activity
                foreach ($this->input('steps', []) as $stepIndex => $step) {
                    if (! empty($step['id'])) {
                        $stepExists = $activity->steps()
                            ->whereKey($step['id'])
                            ->exists();

                        if (! $stepExists) {
                            $validator->errors()->add(
                                "steps.{$stepIndex}.id",
                                'ရွေးချယ်ထားသော လုပ်ငန်းအဆင့် မှတ်တမ်း မမှန်ကန်ပါ။'
                            );
                        }
                    }

                    // Check existing step cost IDs belong to this step
                    foreach ($step['costs'] ?? [] as $costIndex => $cost) {
                        if (empty($cost['id'])) {
                            continue;
                        }

                        $stepId = $step['id'] ?? null;

                        if (! $stepId) {
                            $validator->errors()->add(
                                "steps.{$stepIndex}.costs.{$costIndex}.id",
                                'လုပ်ငန်းအဆင့် မရှိဘဲ ကုန်ကျစရိတ်ကို ပြင်ဆင်၍ မရပါ။'
                            );

                            continue;
                        }

                        $costExists = $activity->steps()
                            ->whereKey($stepId)
                            ->whereHas('costs', function ($query) use ($cost) {
                                $query->whereKey($cost['id']);
                            })
                            ->exists();

                        if (! $costExists) {
                            $validator->errors()->add(
                                "steps.{$stepIndex}.costs.{$costIndex}.id",
                                'ရွေးချယ်ထားသော ကုန်ကျစရိတ် မှတ်တမ်း မမှန်ကန်ပါ။'
                            );
                        }
                    }
                }

                // Check activity-level cost IDs belong to this activity
                foreach ($this->input('costs', []) as $costIndex => $cost) {
                    if (empty($cost['id'])) {
                        continue;
                    }

                    $costExists = $activity->costs()
                        ->whereKey($cost['id'])
                        ->whereNull('crop_activity_step_id')
                        ->exists();

                    if (! $costExists) {
                        $validator->errors()->add(
                            "costs.{$costIndex}.id",
                            'ရွေးချယ်ထားသော ကုန်ကျစရိတ် မှတ်တမ်း မမှန်ကန်ပါ။'
                        );
                    }
                }
            },
        ];
    }
}
