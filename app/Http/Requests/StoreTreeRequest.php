<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tree_type' => 'required|string|max:255',
            'tree_code' => 'required|string|unique:trees,tree_code|max:255',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'status' => 'required|in:planted,approved,growing,dead',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'species' => 'nullable|string|max:255',
            'project_id' => 'nullable|integer|exists:projects,id',
            'donation_id' => 'nullable|integer|exists:donasis,id',
        ];
    }

    public function messages(): array
    {
        return [
            'tree_type.required' => 'Jenis pohon harus diisi',
            'tree_code.required' => 'Kode pohon harus diisi',
            'tree_code.unique' => 'Kode pohon sudah digunakan',
            'lat.required' => 'Latitude harus diisi',
            'lng.required' => 'Longitude harus diisi',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
