<?php

namespace App\Http\Requests; // Lo movemos a la raíz de Requests para simplicidad

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        // Capturamos el ID del producto si estamos en una actualización (PUT/PATCH)
        $productId = $this->route('product');

        return [
            'name'       => 'required|string|max:255',
            'brand'      => 'required|string|max:100',
            'sku'        => [
                'required',
                'string',
                // Si es update, ignora el ID actual para no chocar con el unique
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|gt:cost_price',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique'    => 'El código SKU ya pertenece a otro producto.',
            'sell_price.gt' => 'El precio de venta debe ser mayor al costo para asegurar el margen de ganancia.',
        ];
    }
}