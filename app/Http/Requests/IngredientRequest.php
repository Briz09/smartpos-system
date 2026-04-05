<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IngredientRequest extends FormRequest
{
    /**
     * Allow the request
     */
    public function authorize(): bool
    {
        return true; // VERY IMPORTANT
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        // This ignores the current ingredient when updating
        $ingredientId = $this->route('ingredient')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ingredients', 'name')->ignore($ingredientId),
            ],

            'unit' => [
                'required',
                Rule::in(['g','ml','pcs']),
            ],

            'current_stock' => [
                'required',
                'numeric',
                'min:0',
            ],

            'threshold_level' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }
}
