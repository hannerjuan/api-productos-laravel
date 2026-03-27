<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // ¡Cambiamos a true para permitir que pase la petición!
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:255'],
            'product_description' => ['nullable', 'string'],
            'product_price' => ['required', 'numeric', 'min:0'], // numeric acepta decimales (double)
            'product_stock' => ['required', 'integer', 'min:0'],
            'product_status' => ['nullable', 'boolean']
        ];
    }
}