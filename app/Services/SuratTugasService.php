<?php

namespace App\Services;

use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\User;
use App\Models\VerifikasiSurat;
use App\Models\Wasit;
use App\Notifications\AwapsiNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SuratTugasService
{
    /**
     * Daftar ketersediaan seluruh wasit aktif diurutkan A-Z berdasarkan nama.
     *
     * @return array<int, array{id:int, nama:string, jenjang:string, nomor_lisensi:string, tersedia:bool, keterangan:string}>
     */
    public function getKetersediaanWasit(string $tanggalMulai, string $tanggalSelesai, ?int $ignoreSuratId = null): array
    {
        $wasitList = Wasit::with('user')
            ->join('users', 'wasit.user_id', '=', 'users.id')
            ->where('users.status_akun', 'aktif')
            ->orderBy('users.name', 'asc')
            ->select('wasit.*')
            ->get();

        $penugasanTerbit = Penugasan::with('suratTugas')
            ->when($ignoreSuratId, fn ($q) => $q->where('surat_tugas_id', '!=', $ignoreSuratId))
            ->whereHas('suratTugas', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->where('status_surat', 'Terbit')
                  ->whereNotNull('tanggal_mulai')
                  ->whereNotNull('tanggal_selesai')
                  ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
                  ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
            })
            ->get()
            ->groupBy('wasit_id');

        return $wasitList->map(function (Wasit $wasit) use ($penugasanTerbit) {
            $tersedia = true;
            $keterangan = 'Tersedia';

            if ($wasit->status_ketersediaan !== 'tersedia') {
                $tersedia = false;
                $keterangan = 'Tidak Tersedia (Berhalangan)';
            } elseif ($penugasanTerbit->has($wasit->id)) {
                $bentrok = $penugasanTerbit->get($wasit->id)->first();
                $surat = $bentrok->suratTugas;
                $tersedia = false;
                $keterangan = "Tidak Tersedia (Tugas {$surat->nomor_surat})";
            }

            return [
                'id' => $wasit->id,
                'nama' => $wasit->user->name,
                'jenjang' => $wasit->jenjang,
                'nomor_lisensi' => $wasit->nomor_lisensi,
                'tersedia' => $tersedia,
                'keterangan' => $keterangan,
            ];
        })->values()->all();
    }

    /**
     * Generate otomatis teks bagian UNTUK pada Surat Tugas berdasarkan peran wasit & rentang tanggal.
     *
     * @param  array<int, array{peran_wasit:string}>  $penugasanItems
     */
    public function generateTujuanUntuk(
        string $namaPertandingan,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $tempatPenugasan,
        array $penugasanItems
    ): string {
        $peranList = collect($penugasanItems)->pluck('peran_wasit');
        $adaWasit = $peranList->contains(fn ($p) => in_array($p, ['Wasit Utama', 'Wasit Cadangan'], true));
        $adaAsisten = $peranList->contains(fn ($p) => in_array($p, ['Asisten Wasit 1', 'Asisten Wasit 2'], true));

        $sebutanPeran = match (true) {
            $adaWasit && $adaAsisten => 'Wasit dan Asisten Wasit',
            $adaAsisten => 'Asisten Wasit',
            default => 'Wasit',
        };

        Carbon::setLocale('id');
        $tglMulai = Carbon::parse($tanggalMulai);
        $tglSelesai = Carbon::parse($tanggalSelesai);

        if ($tglMulai->isSameDay($tglSelesai)) {
            $rentangTgl = $tglMulai->translatedFormat('d F Y');
        } elseif ($tglMulai->isSameMonth($tglSelesai)) {
            $rentangTgl = $tglMulai->format('d') . ' – ' . $tglSelesai->translatedFormat('d F Y');
        } else {
            $rentangTgl = $tglMulai->translatedFormat('d F Y') . ' – ' . $tglSelesai->translatedFormat('d F Y');
        }

        return implode("\n", [
            "1. Bertugas sebagai {$sebutanPeran} pada {$namaPertandingan} pada tanggal {$rentangTgl} di {$tempatPenugasan}.",
            '2. Petugas diwajibkan hadir di venue paling lambat 2 (dua) jam sebelum pertandingan dimulai.',
            '3. Melaksanakan tugas dengan penuh rasa tanggung jawab dan berkoordinasi dalam tugasnya.',
            '4. Surat tugas ini berlaku sejak ditetapkan hingga berakhirnya kegiatan.',
        ]);
    }

    /**
     * Validasi aturan bisnis penugasan wasit (BR-12, BR-13, dan ketersediaan rentang tanggal surat Terbit).
     *
     * @param  array<int, array{wasit_id:int, peran_wasit:string}>  $items
     */
    public function validatePenugasan(
        array $items,
        ?int $ignoreSuratId = null,
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): void {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'penugasan' => 'Minimal harus ada satu penugasan wasit pada surat tugas.',
            ]);
        }

        $wasitIds = collect($items)->pluck('wasit_id')->unique()->all();
        $wasitMap = Wasit::with('user')->whereIn('id', $wasitIds)->get()->keyBy('id');

        $seenSuratWasit = [];

        foreach ($items as $index => $item) {
            $wasit = $wasitMap->get($item['wasit_id']);

            if (! $wasit) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => 'Data wasit tidak ditemukan.',
                ]);
            }

            if (isset($seenSuratWasit[$wasit->id])) {
                throw ValidationException::withMessages([
                    "penugasan.{$index}" => "Wasit {$wasit->user->name} tidak boleh dipilih dua kali dalam penugasan yang sama.",
                ]);
            }
            $seenSuratWasit[$wasit->id] = true;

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

            if ($tanggalMulai && $tanggalSelesai) {
                $bentrokSurat = Penugasan::with('suratTugas')
                    ->where('wasit_id', $wasit->id)
                    ->when($ignoreSuratId, fn ($q) => $q->where('surat_tugas_id', '!=', $ignoreSuratId))
                    ->whereHas('suratTugas', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                        $q->where('status_surat', 'Terbit')
                          ->whereNotNull('tanggal_mulai')
                          ->whereNotNull('tanggal_selesai')
                          ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
                          ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
                    })
                    ->first();

                if ($bentrokSurat) {
                    throw ValidationException::withMessages([
                        "penugasan.{$index}" => "Wasit {$wasit->user->name} tidak tersedia karena sudah terikat pada surat tugas terbit {$bentrokSurat->suratTugas->nomor_surat} di rentang tanggal tersebut (BR-13).",
                    ]);
                }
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
                    "Manager mengajukan surat tugas: {$surat->nama_pertandingan}.",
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
            $surat = SuratTugas::lockForUpdate()->findOrFail($surat->id);
            if (! $surat->bisaDiverifikasi()) {
                throw ValidationException::withMessages(['keputusan' => 'Surat ini sudah diproses.']);
            }

            $waktu = now();
            if ($keputusan === 'Disetujui') {
                $items = $surat->penugasan()->lockForUpdate()->get(['wasit_id', 'peran_wasit'])->toArray();
                Wasit::whereIn('id', array_column($items, 'wasit_id'))->orderBy('id')->lockForUpdate()->get();
                $this->validatePenugasan(
                    $items, $surat->id, $surat->tanggal_mulai->toDateString(), $surat->tanggal_selesai->toDateString()
                );
            }

            VerifikasiSurat::create([
                'surat_tugas_id' => $surat->id,
                'verified_by' => $ketua->id,
                'status_verifikasi' => $keputusan,
                'catatan' => $catatan,
                'tanggal_verifikasi' => $waktu,
            ]);

            $terbit = $keputusan === 'Disetujui';
            if ($terbit) {
                $this->terbitkan($surat, $ketua, $waktu);
            } else {
                $surat->update(['status_surat' => 'Perlu Revisi', 'nama_penandatangan' => null]);
            }

            $surat->pembuat?->notify(new AwapsiNotification(
                $terbit ? 'Surat Tugas Terbit' : 'Surat Tugas Perlu Revisi',
                $terbit
                    ? "Ketua menyetujui surat tugas '{$surat->nama_pertandingan}'. Surat {$surat->nomor_surat} telah terbit."
                    : "Surat tugas '{$surat->nama_pertandingan}' dikembalikan untuk revisi: {$catatan}",
                $terbit ? 'surat_terbit' : 'surat_revisi',
                route('surat-tugas.show', $surat)
            ));
        });
    }

    private function terbitkan(SuratTugas $surat, User $ketua, Carbon $waktu): void
    {
        $urut = SuratTugas::whereNotNull('nomor_surat')->count() + 1;
        $bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$waktu->month - 1];
        $nomorSurat = sprintf('%03d/ST-WASIT/AWAPSI-KBD/%s/%s', $urut, $bulanRomawi, $waktu->year);

        $surat->update([
            'nomor_surat' => $surat->nomor_surat ?? $nomorSurat,
            'nama_penandatangan' => $ketua->name,
            'tanggal_terbit' => $waktu->toDateString(),
            'nama_sekretaris' => $surat->nama_sekretaris ?: 'Ahmad Djohara',
            'status_surat' => 'Terbit',
        ]);

        $surat->load([
            'pembuat',
            'penugasan.wasit.user',
        ]);

        $pdf = Pdf::loadView('pdf.surat-tugas', compact('surat'))->setPaper('a4', 'portrait');
        $path = "surat_tugas/surat-tugas-{$surat->id}.pdf";
        if (! Storage::disk('public')->put($path, $pdf->output())) {
            throw ValidationException::withMessages(['keputusan' => 'PDF gagal disimpan. Surat belum diterbitkan.']);
        }
        $surat->update(['file_surat' => $path]);

        $wasitUsers = $surat->penugasan->map(fn ($p) => $p->wasit?->user)->filter()->unique('id');
        foreach ($wasitUsers as $wasitUser) {
            $wasitUser->notify(new AwapsiNotification(
                'Surat Tugas Resmi Diterbitkan',
                "Anda mendapat penugasan resmi pada surat {$surat->nomor_surat}.",
                'surat_terbit',
                route('surat-tugas.show', $surat)
            ));
        }
    }
}
