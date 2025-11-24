<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donor_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:10000|max:999999999',
            'tree_type' => 'required|string|max:255',
            'donation_date' => 'required|date',
            'description' => 'nullable|string|max:1000',
            'user_id' => 'nullable|integer|exists:users,id',
            'tree_id' => 'nullable|integer|exists:trees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'donor_name.required' => 'Nama donatur harus diisi',
            'amount.required' => 'Jumlah donasi harus diisi',
            'amount.min' => 'Jumlah donasi minimal Rp 10.000',
            'tree_type.required' => 'Jenis pohon harus dipilih',
            'donation_date.required' => 'Tanggal donasi harus diisi',
        ];
    }
}
