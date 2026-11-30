<?php

namespace App\Services;

use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Models\SuratTugas;
use App\Models\User;
use App\Models\VerifikasiSurat;
use App\Models\Wasit;
use App\Notifications\AwapsiNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SuratTugasService
{
    /**
     * Validasi aturan bisnis penugasan wasit (BR-12 & BR-13).
     *
     * @param  array<int, array{pertandingan_id:int, wasit_id:int, peran_wasit:string}>  $items
     */
    public function validatePenugasan(array $items, ?int $ignoreSuratId = null): void
    {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'penugasan' => 'Minimal harus ada satu penugasan wasit pada surat tugas.',
            ]);
        }

        $pertandinganIds = collect($items)->pluck('pertandingan_id')->unique()->all();
        $wasitIds = collect($items)->pluck('wasit_id')->unique()->all();

        $pertandinganMap = Pertandingan::whereIn('id', $pertandinganIds)->get()->keyBy('id');
        $wasitMap = Wasit::with('user')->whereIn('id', $wasitIds)->get()->keyBy('id');

        $seenMatchWasit = [];
        $seenMatchPeran = [];

        foreach ($items as $index => $item) {
            $pertandingan = $pertandinganMap->get($item['pertandingan_id']);
            $wasit = $wasitMap->get($item['wasit_id']);

            if (! $pertandingan || ! $wasit) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => 'Data pertandingan atau wasit tidak ditemukan.',
                ]);
            }

            // Cek duplikat dalam form yang sama
            $mwKey = "{$pertandingan->id}-{$wasit->id}";
            if (isset($seenMatchWasit[$mwKey])) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Wasit {$wasit->user->name} tidak boleh ditugaskan dua kali pada pertandingan yang sama.",
                ]);
            }
            $seenMatchWasit[$mwKey] = true;

            $mpKey = "{$pertandingan->id}-{$item['peran_wasit']}";
            if (isset($seenMatchPeran[$mpKey])) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Peran {$item['peran_wasit']} pada pertandingan {$pertandingan->nomor_pertandingan} sudah dipilih.",
                ]);
            }
            $seenMatchPeran[$mpKey] = true;

            // BR-12: Wasit nonaktif atau berhalangan tidak dapat ditugaskan
            if (! $wasit->user->isAktif()) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Wasit {$wasit->user->name} berstatus akun nonaktif (BR-12).",
                ]);
            }

            if ($wasit->status_ketersediaan !== 'tersedia') {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Wasit {$wasit->user->name} sedang berhalangan dan tidak dapat ditugaskan (BR-12).",
                ]);
            }

            // BR-13: Cek benturan waktu pada surat aktif
            $bentrok = Penugasan::with(['pertandingan', 'suratTugas'])
                ->where('wasit_id', $wasit->id)
                ->when($ignoreSuratId, fn ($q) => $q->where('surat_tugas_id', '!=', $ignoreSuratId))
                ->whereHas('pertandingan', function ($q) use ($pertandingan) {
                    $q->whereDate('tanggal_pertandingan', $pertandingan->tanggal_pertandingan)
                      ->where('jam_kick_off', '<', $pertandingan->estimasi_selesai)
                      ->where('estimasi_selesai', '>', $pertandingan->jam_kick_off);
                })
                ->first();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Wasit {$wasit->user->name} memiliki jadwal bentrok pada tanggal {$pertandingan->tanggal_pertandingan->format('d M Y')} dengan pertandingan {$bentrok->pertandingan->nomor_pertandingan} (BR-13).",
                ]);
            }
        }
    }

    public function ajukan(SuratTugas $surat): void
    {
        if ($surat->penugasan()->count() === 0) {
            throw ValidationException::withMessages([
                'surat' => 'Surat tugas belum memiliki daftar penugasan wasit.',
            ]);
        }

        DB::transaction(function () use ($surat) {
            $surat->update([
                'status_surat' => 'Diajukan',
                'pernah_diajukan' => true,
            ]);

            $ketuaUsers = User::where('role', 'ketua')->where('status_akun', 'aktif')->get();
            foreach ($ketuaUsers as $ketua) {
                $ketua->notify(new AwapsiNotification(
                    'Pengajuan Surat Tugas Baru',
                    "Manager mengajukan surat tugas: {$surat->tujuan_penugasan}.",
                    'surat_diajukan',
                    route('verifikasi.show', $surat)
                ));
            }
        });
    }

    public function verifikasi(SuratTugas $surat, User $ketua, string $keputusan, ?string $catatan): void
    {
        if ($keputusan === 'Perlu Revisi' && blank($catatan)) {
            throw ValidationException::withMessages([
                'catatan' => 'Catatan atau alasan pengembalian wajib diisi saat mengembalikan surat untuk revisi.',
            ]);
        }

        DB::transaction(function () use ($surat, $ketua, $keputusan, $catatan) {
            VerifikasiSurat::create([
                'surat_tugas_id' => $surat->id,
                'verified_by' => $ketua->id,
                'status_verifikasi' => $keputusan,
                'catatan' => $catatan,
                'tanggal_verifikasi' => now(),
            ]);

            $surat->update([
                'status_surat' => $keputusan,
                'tanggal_penetapan' => $keputusan === 'Disetujui' ? now()->toDateString() : $surat->tanggal_penetapan,
                'nama_penandatangan' => $keputusan === 'Disetujui' ? $ketua->name : $surat->nama_penandatangan,
            ]);

            $surat->pembuat?->notify(new AwapsiNotification(
                $keputusan === 'Disetujui' ? 'Surat Tugas Disetujui Ketua' : 'Surat Tugas Perlu Revisi',
                $keputusan === 'Disetujui'
                    ? "Surat tugas '{$surat->tujuan_penugasan}' telah disetujui dan siap diterbitkan."
                    : "Surat tugas '{$surat->tujuan_penugasan}' dikembalikan untuk revisi: {$catatan}",
                $keputusan === 'Disetujui' ? 'surat_disetujui' : 'surat_revisi',
                route('surat-tugas.show', $surat)
            ));
        });
    }

    public function terbitkan(SuratTugas $surat): void
    {
        DB::transaction(function () use ($surat) {
            $urut = SuratTugas::whereNotNull('nomor_surat')->count() + 1;
            $bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][now()->month - 1];
            $nomorSurat = sprintf('%03d/ST-WASIT/AWAPSI-KBD/%s/%s', $urut, $bulanRomawi, now()->year);

            $surat->update([
                'nomor_surat' => $surat->nomor_surat ?? $nomorSurat,
                'tanggal_terbit' => now()->toDateString(),
                'status_surat' => 'Terbit',
            ]);

            $surat->load([
                'pembuat',
                'penugasan.wasit.user',
                'penugasan.pertandingan.timA',
                'penugasan.pertandingan.timB',
                'penugasan.pertandingan.stadion',
                'penugasan.pertandingan.kompetisi',
            ]);

            $pdf = Pdf::loadView('pdf.surat-tugas', compact('surat'))->setPaper('a4', 'portrait');
            $path = "surat_tugas/surat-tugas-{$surat->id}.pdf";
            Storage::disk('public')->put($path, $pdf->output());
            $surat->update(['file_surat' => $path]);

            // Notifikasi ke seluruh wasit yang ditugaskan
            $wasitUsers = $surat->penugasan->map(fn ($p) => $p->wasit?->user)->filter()->unique('id');
            foreach ($wasitUsers as $wasitUser) {
                $wasitUser->notify(new AwapsiNotification(
                    'Surat Tugas Resmi Diterbitkan',
                    "Anda mendapat penugasan resmi pada surat {$surat->nomor_surat}.",
                    'surat_terbit',
                    route('surat-tugas.show', $surat)
                ));
            }
        });
    }
}
