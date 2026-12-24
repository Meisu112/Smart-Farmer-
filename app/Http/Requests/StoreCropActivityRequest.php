<?php

namespace App\Http\Requests;

use App\Models\Crop;
use App\Models\CropActivityTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCropActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $crop = Crop::query()
            ->whereHas('farm', function ($query) {
                $query->where('user_id', $this->user()?->id);
            })
            ->find($this->input('crop_id'));

        return $this->user()?->isFarmer() && $crop !== null;
    }

    public function rules(): array
    {
        return [
            // Main Activity
            'crop_id' => [
                'required',
                'integer',
                Rule::exists('crops', 'id')->whereNull('deleted_at'),
            ],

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
                'max:100',
            ],

            'activity_name' => [
                'required',
                'string',
                'max:255',
            ],

            'method' => [
                'nullable',
                'string',
                'max:255',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            // Legacy fields - existing records compatibility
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
                'max:5000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            // Activity Steps
            'steps' => [
                'nullable',
                'array',
                'max:50',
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

            // Step duration
            'steps.*.duration_days' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],

            // End date is calculated by Controller
            'steps.*.end_date' => [
                'nullable',
                'date',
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

            // Costs for the whole Activity
            'costs' => [
                'nullable',
                'array',
                'max:100',
            ],

            'costs.*.cost_category' => [
                'required',
                'string',
                'max:100',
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
                'max:5000',
            ],

            // Legacy compatibility: Costs for individual Steps
            'steps.*.costs' => [
                'nullable',
                'array',
                'max:100',
            ],

            'steps.*.costs.*.cost_category' => [
                'required',
                'string',
                'max:100',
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
                'max:5000',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $templateId = $this->input('crop_activity_template_id');

                if (! $templateId) {
                    return;
                }

                $crop = Crop::find($this->input('crop_id'));

                $templateCropTypeId = CropActivityTemplate::query()
                    ->whereKey($templateId)
                    ->value('crop_type_id');

                if (
                    ! $crop ||
                    (int) $crop->crop_type_id !== (int) $templateCropTypeId
                ) {
                    $validator->errors()->add(
                        'crop_activity_template_id',
                        'ရွေးချယ်ထားသော Activity သည် ဤသီးနှံအတွက် မဟုတ်ပါ။'
                    );
                }
            },
        ];
    }
}
