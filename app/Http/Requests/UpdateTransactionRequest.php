<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isFarmer();
    }

    public function rules(): array
    {
        return [
            'farm_id' => [
                'nullable',
                Rule::exists('farms', 'id')
                    ->where('user_id', auth()->id())
                    ->whereNull('deleted_at'),
            ],

            'crop_id' => [
                'nullable',
                Rule::exists('crops', 'id')
                    ->whereIn(
                        'farm_id',
                        auth()->user()->farms()->select('id')
                    )
                    ->whereNull('deleted_at'),
            ],

            'transaction_type' => [
                'required',
                Rule::in(['income', 'expense']),
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999999',
            ],

            'transaction_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }
}
