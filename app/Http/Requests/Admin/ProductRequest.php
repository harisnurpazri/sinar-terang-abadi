<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
        $productId = $this->route('product') ? $this->route('product')->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'product_code' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'color_id' => ['nullable', 'exists:colors,id'],
            'colors' => ['nullable', 'array'],
            'colors.*' => ['exists:colors,id'],
            'type' => ['nullable', 'string', 'max:255'],
            'package_size' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'], // Increased to 5MB
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'], // Increased to 5MB
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'brand_id.required' => 'Brand wajib dipilih.',
            'brand_id.exists' => 'Brand tidak valid.',
            'color_id.exists' => 'Warna tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, jpg, png, gif, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',
            'gallery.array' => 'Gallery harus berupa array.',
            'gallery.*.image' => 'File harus berupa gambar.',
            'gallery.*.mimes' => 'Format gambar harus jpeg, jpg, png, gif, atau webp.',
            'gallery.*.max' => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}