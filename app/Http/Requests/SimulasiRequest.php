<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimulasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'harga_rumah' => ['required', 'numeric', 'min:50000000'],
            'dp'          => ['required', 'numeric', 'min:0'],
            'tenor'       => ['required', 'integer', 'in:5,10,15,20,25,30'],
            'bunga'       => ['required', 'numeric', 'min:0.1', 'max:30'],
            'penghasilan' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'harga_rumah.required' => 'Harga rumah wajib diisi.',
            'harga_rumah.min'      => 'Harga rumah minimal Rp 50.000.000.',
            'dp.required'          => 'DP wajib diisi.',
            'tenor.required'       => 'Tenor wajib dipilih.',
            'tenor.in'             => 'Tenor harus 5, 10, 15, 20, 25, atau 30 tahun.',
            'bunga.required'       => 'Suku bunga wajib diisi.',
        ];
    }
}
