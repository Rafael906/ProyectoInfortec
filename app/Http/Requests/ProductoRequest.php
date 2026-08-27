<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                Rule::unique('productos', 'nombre')->ignore($this->producto),
            ],
            'descripcion' => 'string',
            'precio' => 'required',
            'stock' => 'required',
            'categoria_id' => 'required',
            'marca_id' => 'required',
            'estado' => 'required',
        ];
    }
}