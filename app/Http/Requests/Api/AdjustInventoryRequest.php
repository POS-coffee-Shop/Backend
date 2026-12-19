<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AdjustInventoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'mode' => ['required', 'in:add,subtract,set'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'type' => ['sometimes', 'in:adjustment,waste,usage'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}