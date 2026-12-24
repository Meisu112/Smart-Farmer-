<?php

namespace App\Http\Requests;

use App\Models\Farm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Farm::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'farm_name' => ['required', 'string', 'max:255'],

            'land_type' => [
                'required',
                'string',
                Rule::in(['paddy', 'ya', 'upland', 'sandy_loam']),
            ],

            'location' => ['required', 'string', 'max:255'],
            'area_acres' => ['required', 'numeric', 'min:0.01', 'max:100000'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
