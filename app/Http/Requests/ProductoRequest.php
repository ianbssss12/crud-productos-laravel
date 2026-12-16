<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // sin autenticación en este tutorial
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre'       => ['required', 'string', 'max:120'],
            'descripcion'  => ['nullable', 'string', 'max:500'],
            'precio'       => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock'        => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'        => 'El campo :attribute es obligatorio.',
            'numeric'         => 'El campo :attribute debe ser un número.',
            'integer'         => 'El campo :attribute debe ser un número entero.',
            'min'             => 'El campo :attribute debe ser como mínimo :min.',
            'exists'          => 'La categoría seleccionada no es válida.',
            'nombre.max'      => 'El nombre no puede superar los :max caracteres.',
            'descripcion.max' => 'La descripción no puede superar los :max caracteres.',
            'precio.max'      => 'El precio es demasiado alto.',
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoría',
            'descripcion'  => 'descripción',
        ];
    }
}
