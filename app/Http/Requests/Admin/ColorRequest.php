<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ColorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $colorId = $this->route('color') ? $this->route('color')->id : null;

        return [
            'name' => ['required', 'string', 'max:255', 'unique:colors,name,' . $colorId],
            'hex_code' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama warna wajib diisi.',
            'name.unique' => 'Nama warna sudah digunakan.',
            'hex_code.regex' => 'Format hex code tidak valid (contoh: #FF5733 atau #F57).',
        ];
    }
}
