<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWasitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKetua() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nomor_lisensi' => ['required', 'string', 'max:50', 'unique:wasit,nomor_lisensi'],
            'jenjang' => ['required', Rule::in(['C3', 'C2', 'C1'])],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'tanggal_lahir' => ['nullable', 'date'],
            'status_ketersediaan' => ['required', Rule::in(['tersedia', 'berhalangan'])],
            'catatan_ketersediaan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wasit wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'nomor_lisensi.required' => 'Nomor lisensi wajib diisi.',
            'nomor_lisensi.unique' => 'Nomor lisensi sudah digunakan.',
            'jenjang.required' => 'Jenjang wasit wajib dipilih.',
        ];
    }
}
