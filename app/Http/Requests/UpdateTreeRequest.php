<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tree_type' => 'sometimes|required|string|max:255',
            'tree_code' => 'sometimes|required|string|unique:trees,tree_code,' . $this->tree->id . '|max:255',
            'lat' => 'sometimes|required|numeric|between:-90,90',
            'lng' => 'sometimes|required|numeric|between:-180,180',
            'status' => 'sometimes|required|in:planted,approved,growing,dead',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'species' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'tree_type.required' => 'Jenis pohon harus diisi',
            'tree_code.unique' => 'Kode pohon sudah digunakan',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
