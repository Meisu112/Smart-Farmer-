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
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],

            'material_name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'cost' => ['nullable', 'numeric', 'min:0'],

            'description' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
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

                $activity = $this->route('cropActivity');

                $templateCropTypeId = CropActivityTemplate::query()
                    ->whereKey($templateId)
                    ->value('crop_type_id');

                if (
                    ! $activity ||
                    $activity->crop->crop_type_id !== $templateCropTypeId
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
