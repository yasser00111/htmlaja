<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanKprRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'        => ['required', 'string', 'min:3', 'max:100'],
            'nik'         => ['required', 'string', 'size:16', 'regex:/^[0-9]+$/'],
            'email'       => ['required', 'email', 'max:100'],
            'nomor_hp'    => ['required', 'string', 'min:10', 'max:15', 'regex:/^[0-9]+$/'],
            'alamat'      => ['required', 'string', 'min:10', 'max:500'],
            'pekerjaan'   => ['required', 'string', 'max:100'],
            'penghasilan' => ['required', 'numeric', 'min:1000000'],
            'harga_rumah' => ['required', 'numeric', 'min:50000000'],
            'dp'          => ['required', 'numeric', 'min:0', 'lt:harga_rumah'],
            'tenor'       => ['required', 'integer', 'in:5,10,15,20,25,30'],
            'bunga'       => ['required', 'numeric', 'min:1', 'max:30'],
            'ktp'         => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'slip_gaji'   => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'nama.min'             => 'Nama minimal 3 karakter.',
            'nik.required'         => 'NIK wajib diisi.',
            'nik.size'             => 'NIK harus 16 digit.',
            'nik.regex'            => 'NIK hanya boleh berisi angka.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'nomor_hp.required'    => 'Nomor HP wajib diisi.',
            'nomor_hp.min'         => 'Nomor HP minimal 10 digit.',
            'nomor_hp.regex'       => 'Nomor HP hanya boleh berisi angka.',
            'alamat.required'      => 'Alamat wajib diisi.',
            'alamat.min'           => 'Alamat minimal 10 karakter.',
            'pekerjaan.required'   => 'Pekerjaan wajib diisi.',
            'penghasilan.required' => 'Penghasilan wajib diisi.',
            'penghasilan.min'      => 'Penghasilan minimal Rp 1.000.000.',
            'harga_rumah.required' => 'Harga rumah wajib diisi.',
            'harga_rumah.min'      => 'Harga rumah minimal Rp 50.000.000.',
            'dp.required'          => 'Uang muka (DP) wajib diisi.',
            'dp.lt'                => 'DP harus lebih kecil dari harga rumah.',
            'tenor.required'       => 'Tenor wajib dipilih.',
            'tenor.in'             => 'Tenor harus 5, 10, 15, 20, 25, atau 30 tahun.',
            'bunga.required'       => 'Suku bunga wajib diisi.',
            'ktp.required'         => 'File KTP wajib diunggah.',
            'ktp.mimes'            => 'KTP harus berformat JPG, PNG, atau PDF.',
            'ktp.max'              => 'Ukuran KTP maksimal 2MB.',
            'slip_gaji.required'   => 'File slip gaji wajib diunggah.',
            'slip_gaji.mimes'      => 'Slip gaji harus berformat JPG, PNG, atau PDF.',
            'slip_gaji.max'        => 'Ukuran slip gaji maksimal 2MB.',
        ];
    }
}
