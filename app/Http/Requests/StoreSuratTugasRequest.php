<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSuratTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isManager() ?? false;
    }

    public function rules(): array
    {
        return [
            'tempat_penugasan' => ['required', 'string', 'max:150'],
            'tujuan_penugasan' => ['required', 'string', 'max:1000'],
            'tanggal_pembuatan' => ['required', 'date'],
            'penugasan' => ['required', 'array', 'min:1'],
            'penugasan.*.pertandingan_id' => ['required', 'exists:pertandingan,id'],
            'penugasan.*.wasit_id' => ['required', 'exists:wasit,id'],
            'penugasan.*.peran_wasit' => ['required', Rule::in(['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'])],
        ];
    }

    public function messages(): array
    {
        return [
            'tempat_penugasan.required' => 'Tempat penugasan wajib diisi.',
            'tujuan_penugasan.required' => 'Tujuan penugasan wajib diisi.',
            'penugasan.required' => 'Minimal pilih 1 penugasan wasit.',
        ];
    }
}
