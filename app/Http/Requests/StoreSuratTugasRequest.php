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
            'dasar' => ['nullable', 'string', 'max:2000'],
            'memperhatikan' => ['required', 'string', 'max:2000'],
            'nama_pertandingan' => ['required', 'string', 'max:200'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'tempat_penugasan' => ['required', 'string', 'max:150'],
            'tujuan_penugasan' => ['nullable', 'string', 'max:2000'],
            'nama_sekretaris' => ['nullable', 'string', 'max:150'],
            'tanggal_pembuatan' => ['required', 'date'],
            'aksi' => ['nullable', Rule::in(['draft', 'ajukan'])],
            'penugasan' => ['required', 'array', 'min:1'],
            'penugasan.*.pertandingan_id' => ['nullable', 'exists:pertandingan,id'],
            'penugasan.*.wasit_id' => ['required', 'exists:wasit,id'],
            'penugasan.*.peran_wasit' => ['required', Rule::in(['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'])],
        ];
    }

    public function messages(): array
    {
        return [
            'memperhatikan.required' => 'Poin Memperhatikan pada surat tugas wajib diisi.',
            'nama_pertandingan.required' => 'Nama pertandingan / kegiatan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal pertandingan dimulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal pertandingan berakhir wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal dimulai.',
            'tempat_penugasan.required' => 'Tempat penugasan wajib diisi.',
            'penugasan.required' => 'Minimal pilih 1 penugasan wasit.',
        ];
    }
}
