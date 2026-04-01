<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:99',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists'  => 'Product not found.',
            'quantity.min'       => 'Minimum quantity is 1.',
            'quantity.max'       => 'Maximum quantity per item is 99.',
        ];
    }
}
