<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWasitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKetua() ?? false;
    }

    public function rules(): array
    {
        $wasit = $this->route('wasit');
        $userId = $wasit?->user_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:6'],
            'nomor_lisensi' => ['required', 'string', 'max:50', Rule::unique('wasit', 'nomor_lisensi')->ignore($wasit?->id)],
            'jenjang' => ['required', Rule::in(['C3', 'C2', 'C1'])],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'tanggal_lahir' => ['nullable', 'date'],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'status_ketersediaan' => ['required', Rule::in(['tersedia', 'berhalangan'])],
            'catatan_ketersediaan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
