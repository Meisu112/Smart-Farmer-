<?php

namespace App\Http\Requests;

use App\Models\Farm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCropRequest extends FormRequest
{
    public function authorize(): bool
    {
        $crop = $this->route('crop');

        return $this->user()?->isFarmer()
            && $crop
            && $crop->farm()->where('user_id', $this->user()->id)->exists();
    }

    public function rules(): array
    {
        return [
            'farm_id' => [
                'required',
                'integer',
                Rule::exists('farms', 'id')->where(
                    'user_id',
                    $this->user()->id
                ),
            ],

            'crop_type_id' => [
                'required',
                'integer',
                Rule::exists('crop_types', 'id')->where('is_active', true),
            ],

            'planting_method' => [
                'required',
                'string',
                Rule::in([
                    'direct_seeding',
                    'transplanting',
                ]),
            ],

            'season' => [
                'nullable',
                'string',
                Rule::in(['rainy', 'winter', 'summer']),
            ],

            'planted_area_acres' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'planting_date' => [
                'required',
                'date',
            ],

            'actual_harvest_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],

            'status' => [
                'required',
                Rule::in(['planned', 'growing', 'harvested', 'failed']),
            ],

            'notes' => [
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
                $farm = Farm::query()
                    ->where('user_id', $this->user()->id)
                    ->find($this->input('farm_id'));

                if (! $farm) {
                    return;
                }

                if (
                    is_numeric($this->input('planted_area_acres')) &&
                    (float) $this->input('planted_area_acres') > (float) $farm->area_acres
                ) {
                    $validator->errors()->add(
                        'planted_area_acres',
                        'စိုက်ပျိုးဧရိယာသည် Farm ၏ စုစုပေါင်းဧရိယာထက် မကျော်ရပါ။'
                    );
                }
            },
        ];
    }
}
