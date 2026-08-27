<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Autorizar request
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'carnet' => 'required|string|max:20',
            'estado' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8',
        ];
    }
}