<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user() && auth()->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $roleId = $this->route('role');
        
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'unique:roles,name,' . ($roleId ? $roleId->id : 'NULL'),
                'regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.min' => 'El nombre del rol debe tener al menos 2 caracteres.',
            'name.max' => 'El nombre del rol no puede exceder 50 caracteres.',
            'name.unique' => 'Ya existe un rol con este nombre.',
            'name.regex' => 'El nombre del rol debe empezar con una letra y solo puede contener letras, números y guiones bajos.',
            'description.max' => 'La descripción no puede exceder 255 caracteres.',
        ];
    }
}
