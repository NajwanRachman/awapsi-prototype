<?php

namespace App\Http\Controllers;

use App\Models\DetailGol;
use App\Models\FotoMatchSummary;
use App\Models\KartuPertandingan;
use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Notifications\AwapsiNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class MatchSummaryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isWasit()) {
            $wasit = $user->wasit;
            // Hanya Wasit Utama yang membuat laporan Match Summary
            $penugasanList = $wasit
                ? Penugasan::with(['suratTugas', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'laporanWasit'])
                    ->where('wasit_id', $wasit->id)
                    ->where('peran_wasit', 'Wasit Utama')
                    ->whereHas('suratTugas', fn ($q) => $q->where('status_surat', 'Terbit'))
                    ->latest()
                    ->paginate(10)
                : Penugasan::whereRaw('1 = 0')->paginate(10);

            return view('match_summary.wasit_index', compact('penugasanList'));
        }

        $query = LaporanWasit::with(['pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'wasit.user', 'penugasan.suratTugas']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_laporan', $status);
        }

        $laporanList = $query->latest()->paginate(10)->withQueryString();

        return view('match_summary.index', compact('laporanList'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isWasit(), 403);

        $penugasan = Penugasan::with(['suratTugas', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'pertandingan.kompetisi', 'pertandingan.penugasan.wasit.user', 'laporanWasit'])
            ->findOrFail($request->integer('penugasan_id'));

        if (
            $penugasan->wasit_id !== $user->wasit?->id
            || $penugasan->peran_wasit !== 'Wasit Utama'
            || $penugasan->suratTugas->status_surat !== 'Terbit'
        ) {
            abort(403, 'Hanya Wasit Utama yang ditugaskan pada surat resmi yang dapat membuat Match Summary.');
        }

        if ($penugasan->laporanWasit) {
            return redirect()->route('match-summary.edit', $penugasan->laporanWasit);
        }

        $perangkatDefault = [
            'asisten_wasit_1' => $penugasan->pertandingan->penugasan->firstWhere('peran_wasit', 'Asisten Wasit 1')?->wasit?->user?->name ?? '',
            'asisten_wasit_2' => $penugasan->pertandingan->penugasan->firstWhere('peran_wasit', 'Asisten Wasit 2')?->wasit?->user?->name ?? '',
            'wasit_pengganti' => $penugasan->pertandingan->penugasan->firstWhere('peran_wasit', 'Wasit Cadangan')?->wasit?->user?->name ?? '',
        ];

        return view('match_summary.form', [
            'penugasan' => $penugasan,
            'laporan' => null,
            'perangkatDefault' => $perangkatDefault,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isWasit(), 403);

        $penugasan = Penugasan::with(['suratTugas', 'pertandingan', 'laporanWasit'])->findOrFail($request->integer('penugasan_id'));

        if (
            $penugasan->wasit_id !== $user->wasit?->id
            || $penugasan->peran_wasit !== 'Wasit Utama'
            || $penugasan->suratTugas->status_surat !== 'Terbit'
        ) {
            abort(403, 'Hanya Wasit Utama yang ditugaskan pada pertandingan ini yang berwenang membuat Match Summary.');
        }

        if ($penugasan->laporanWasit) {
            return redirect()->route('match-summary.show', $penugasan->laporanWasit);
        }

        $validated = $this->validatePayload($request, $penugasan->pertandingan);
        $aksi = $request->input('aksi', 'draft');
        $statusLaporan = $aksi === 'kirim' ? 'Terkirim' : 'Draft';

        $laporan = DB::transaction(function () use ($validated, $penugasan, $statusLaporan, $request) {
            $laporan = LaporanWasit::create([
                'penugasan_id' => $penugasan->id,
                'pertandingan_id' => $penugasan->pertandingan_id,
                'wasit_id' => $penugasan->wasit_id,
                'asisten_wasit_1' => $validated['asisten_wasit_1'],
                'asisten_wasit_2' => $validated['asisten_wasit_2'],
                'wasit_pengganti' => $validated['wasit_pengganti'] ?? null,
                'skor_babak_pertama_a' => $validated['skor_babak_pertama_a'] ?? 0,
                'skor_babak_pertama_b' => $validated['skor_babak_pertama_b'] ?? 0,
                'skor_babak_kedua_a' => $validated['skor_babak_kedua_a'] ?? 0,
                'skor_babak_kedua_b' => $validated['skor_babak_kedua_b'] ?? 0,
                'skor_extra_time_a' => $validated['skor_extra_time_a'] ?? null,
                'skor_extra_time_b' => $validated['skor_extra_time_b'] ?? null,
                'skor_penalty_a' => $validated['skor_penalty_a'] ?? null,
                'skor_penalty_b' => $validated['skor_penalty_b'] ?? null,
                'skor_akhir_a' => $validated['skor_akhir_a'],
                'skor_akhir_b' => $validated['skor_akhir_b'],
                'tambahan_waktu_babak_1' => $validated['tambahan_waktu_babak_1'] ?? 0,
                'tambahan_waktu_babak_2' => $validated['tambahan_waktu_babak_2'] ?? 0,
                'sikap_pemain_a' => $validated['sikap_pemain_a'] ?? null,
                'sikap_pemain_b' => $validated['sikap_pemain_b'] ?? null,
                'sikap_penonton' => $validated['sikap_penonton'] ?? null,
                'kejadian' => $validated['kejadian'] ?? null,
                'status_laporan' => $statusLaporan,
                'tanggal_pengiriman' => $statusLaporan === 'Terkirim' ? now() : null,
            ]);

            $this->syncEvents($laporan, $validated);
            $this->storePhotos($laporan, $request);

            return $laporan;
        });

        if ($statusLaporan === 'Terkirim') {
            $this->notifyManagers($laporan);
        }

        return redirect()->route('match-summary.show', $laporan)
            ->with('success', $statusLaporan === 'Terkirim' ? 'Match Summary berhasil dikirim ke Manager.' : 'Match Summary berhasil disimpan sebagai Draft.');
    }

    public function show(LaporanWasit $matchSummary): View
    {
        Gate::authorize('view', $matchSummary);

        $matchSummary->load([
            'pertandingan.timA',
            'pertandingan.timB',
            'pertandingan.stadion',
            'pertandingan.kompetisi',
            'wasit.user',
            'penugasan.suratTugas',
            'reviewer',
            'detailGol.tim',
            'kartuPertandingan.tim',
            'fotoBukti',
        ]);

        return view('match_summary.show', ['laporan' => $matchSummary]);
    }

    public function edit(LaporanWasit $matchSummary): View
    {
        Gate::authorize('update', $matchSummary);

        $matchSummary->load([
            'penugasan.pertandingan.timA',
            'penugasan.pertandingan.timB',
            'penugasan.pertandingan.stadion',
            'penugasan.pertandingan.kompetisi',
            'detailGol',
            'kartuPertandingan',
            'fotoBukti',
        ]);

        return view('match_summary.form', [
            'penugasan' => $matchSummary->penugasan,
            'laporan' => $matchSummary,
            'perangkatDefault' => [
                'asisten_wasit_1' => $matchSummary->asisten_wasit_1 ?? '',
                'asisten_wasit_2' => $matchSummary->asisten_wasit_2 ?? '',
                'wasit_pengganti' => $matchSummary->wasit_pengganti ?? '',
            ],
        ]);
    }

    public function update(Request $request, LaporanWasit $matchSummary): RedirectResponse
    {
        Gate::authorize('update', $matchSummary);

        $validated = $this->validatePayload($request, $matchSummary->pertandingan);
        $aksi = $request->input('aksi', 'draft');
        $statusLaporan = $aksi === 'kirim' ? 'Terkirim' : $matchSummary->status_laporan;

        DB::transaction(function () use ($validated, $matchSummary, $statusLaporan, $request) {
            $matchSummary->update([
                'asisten_wasit_1' => $validated['asisten_wasit_1'],
                'asisten_wasit_2' => $validated['asisten_wasit_2'],
                'wasit_pengganti' => $validated['wasit_pengganti'] ?? null,
                'skor_babak_pertama_a' => $validated['skor_babak_pertama_a'] ?? 0,
                'skor_babak_pertama_b' => $validated['skor_babak_pertama_b'] ?? 0,
                'skor_babak_kedua_a' => $validated['skor_babak_kedua_a'] ?? 0,
                'skor_babak_kedua_b' => $validated['skor_babak_kedua_b'] ?? 0,
                'skor_extra_time_a' => $validated['skor_extra_time_a'] ?? null,
                'skor_extra_time_b' => $validated['skor_extra_time_b'] ?? null,
                'skor_penalty_a' => $validated['skor_penalty_a'] ?? null,
                'skor_penalty_b' => $validated['skor_penalty_b'] ?? null,
                'skor_akhir_a' => $validated['skor_akhir_a'],
                'skor_akhir_b' => $validated['skor_akhir_b'],
                'tambahan_waktu_babak_1' => $validated['tambahan_waktu_babak_1'] ?? 0,
                'tambahan_waktu_babak_2' => $validated['tambahan_waktu_babak_2'] ?? 0,
                'sikap_pemain_a' => $validated['sikap_pemain_a'] ?? null,
                'sikap_pemain_b' => $validated['sikap_pemain_b'] ?? null,
                'sikap_penonton' => $validated['sikap_penonton'] ?? null,
                'kejadian' => $validated['kejadian'] ?? null,
                'status_laporan' => $statusLaporan,
                'tanggal_pengiriman' => $statusLaporan === 'Terkirim' ? now() : $matchSummary->tanggal_pengiriman,
            ]);

            $matchSummary->detailGol()->delete();
            $matchSummary->kartuPertandingan()->delete();
            $this->syncEvents($matchSummary, $validated);
            $this->storePhotos($matchSummary, $request);
        });

        if ($statusLaporan === 'Terkirim') {
            $this->notifyManagers($matchSummary);
        }

        return redirect()->route('match-summary.show', $matchSummary)
            ->with('success', $statusLaporan === 'Terkirim' ? 'Match Summary berhasil dikirim ke Manager.' : 'Perubahan Match Summary berhasil disimpan.');
    }

    public function lihatFoto(FotoMatchSummary $foto): Response
    {
        Gate::authorize('view', $foto->laporanWasit);

        if (! Storage::disk('public')->exists($foto->path_file)) {
            abort(404, 'File foto bukti tidak ditemukan.');
        }

        return Storage::disk('public')->response($foto->path_file, $foto->nama_file);
    }

    public function hapusFoto(FotoMatchSummary $foto): RedirectResponse
    {
        $laporan = $foto->laporanWasit;
        Gate::authorize('update', $laporan);

        if (Storage::disk('public')->exists($foto->path_file)) {
            Storage::disk('public')->delete($foto->path_file);
        }
        $foto->delete();

        return back()->with('success', 'Foto bukti pertandingan berhasil dihapus.');
    }

    public function review(Request $request, LaporanWasit $matchSummary): RedirectResponse
    {
        Gate::authorize('review', $matchSummary);

        $validated = $request->validate([
            'keputusan' => ['required', Rule::in(['Terdokumentasi', 'Perlu Revisi'])],
            'catatan_revisi' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['keputusan'] === 'Perlu Revisi' && blank($validated['catatan_revisi'])) {
            return back()->withErrors(['catatan_revisi' => 'Catatan perbaikan wajib diisi saat mengembalikan Match Summary untuk revisi.']);
        }

        $matchSummary->update([
            'status_laporan' => $validated['keputusan'],
            'reviewed_by' => $request->user()->id,
            'catatan_revisi' => $validated['keputusan'] === 'Perlu Revisi' ? $validated['catatan_revisi'] : null,
            'tanggal_dokumentasi' => $validated['keputusan'] === 'Terdokumentasi' ? now() : null,
        ]);

        $matchSummary->wasit?->user?->notify(new AwapsiNotification(
            $validated['keputusan'] === 'Terdokumentasi' ? 'Match Summary Terdokumentasi' : 'Match Summary Perlu Revisi',
            $validated['keputusan'] === 'Terdokumentasi'
                ? "Match Summary {$matchSummary->pertandingan->tajuk} telah ditetapkan sebagai dokumentasi final."
                : "Match Summary {$matchSummary->pertandingan->tajuk} dikembalikan: {$validated['catatan_revisi']}",
            $validated['keputusan'] === 'Terdokumentasi' ? 'ms_terdokumentasi' : 'ms_revisi',
            route('match-summary.show', $matchSummary)
        ));

        return redirect()->route('match-summary.show', $matchSummary)->with('success', "Status Match Summary berhasil ditetapkan menjadi {$validated['keputusan']}.");
    }

    public function downloadPdf(LaporanWasit $matchSummary): Response
    {
        Gate::authorize('view', $matchSummary);

        $matchSummary->load([
            'pertandingan.timA',
            'pertandingan.timB',
            'pertandingan.stadion',
            'pertandingan.kompetisi',
            'wasit.user',
            'penugasan.suratTugas',
            'detailGol.tim',
            'kartuPertandingan.tim',
            'fotoBukti',
        ]);

        $pdf = Pdf::loadView('pdf.match-summary', ['laporan' => $matchSummary])->setPaper('a4', 'portrait');

        return $pdf->download("match-summary-{$matchSummary->pertandingan->nomor_pertandingan}.pdf");
    }

    private function validatePayload(Request $request, Pertandingan $pertandingan): array
    {
        $timValid = [$pertandingan->tim_a_id, $pertandingan->tim_b_id];

        return $request->validate([
            'asisten_wasit_1' => ['required', 'string', 'max:150'],
            'asisten_wasit_2' => ['required', 'string', 'max:150'],
            'wasit_pengganti' => ['nullable', 'string', 'max:150'],

            'skor_babak_pertama_a' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_babak_pertama_b' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_babak_kedua_a' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_babak_kedua_b' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_extra_time_a' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_extra_time_b' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_penalty_a' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_penalty_b' => ['nullable', 'integer', 'min:0', 'max:50'],
            'skor_akhir_a' => ['required', 'integer', 'min:0', 'max:50'],
            'skor_akhir_b' => ['required', 'integer', 'min:0', 'max:50'],
            'tambahan_waktu_babak_1' => ['nullable', 'integer', 'min:0', 'max:30'],
            'tambahan_waktu_babak_2' => ['nullable', 'integer', 'min:0', 'max:30'],
            'sikap_pemain_a' => ['nullable', 'string', 'max:1000'],
            'sikap_pemain_b' => ['nullable', 'string', 'max:1000'],
            'sikap_penonton' => ['nullable', 'string', 'max:1000'],
            'kejadian' => ['nullable', 'string', 'max:2000'],

            'bukti_foto' => ['nullable', 'array'],
            'bukti_foto.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'gol' => ['nullable', 'array'],
            'gol.*.tim_id' => ['required_with:gol', Rule::in($timValid)],
            'gol.*.nama_pencetak_gol' => ['nullable', 'string', 'max:150'],
            'gol.*.menit' => ['required_with:gol', 'integer', 'min:1', 'max:150'],
            'gol.*.jenis_gol' => ['required_with:gol', Rule::in(['Normal', 'Penalti', 'Bunuh Diri'])],

            'kartu' => ['nullable', 'array'],
            'kartu.*.nama_pemain' => ['required_with:kartu', 'string', 'max:150'],
            'kartu.*.nomor_punggung' => ['nullable', 'string', 'max:10'],
            'kartu.*.tim_id' => ['required_with:kartu', Rule::in($timValid)],
            'kartu.*.jenis_kartu' => ['required_with:kartu', Rule::in(['Kuning', 'Merah'])],
            'kartu.*.menit' => ['required_with:kartu', 'integer', 'min:1', 'max:150'],
            'kartu.*.alasan' => ['nullable', 'string', 'max:255'],
        ], [
            'asisten_wasit_1.required' => 'Nama Asisten Wasit 1 wajib diisi.',
            'asisten_wasit_2.required' => 'Nama Asisten Wasit 2 wajib diisi.',
            'skor_akhir_a.required' => 'Skor akhir tim tuan rumah wajib diisi.',
            'skor_akhir_b.required' => 'Skor akhir tim tamu wajib diisi.',
            'bukti_foto.*.mimes' => 'File bukti harus berupa foto JPG, JPEG, PNG, atau WEBP.',
            'bukti_foto.*.max' => 'Ukuran setiap foto bukti maksimal 5 MB.',
            'kartu.*.nama_pemain.required_with' => 'Nama pemain pada catatan kartu wajib diisi.',
            'kartu.*.tim_id.in' => 'Tim pada kartu harus salah satu dari kedua tim yang bertanding.',
            'kartu.*.menit.required_with' => 'Menit kejadian kartu wajib diisi.',
        ]);
    }

    private function syncEvents(LaporanWasit $laporan, array $validated): void
    {
        foreach ($validated['gol'] ?? [] as $g) {
            if (empty($g['tim_id']) || empty($g['menit'])) {
                continue;
            }
            DetailGol::create([
                'laporan_wasit_id' => $laporan->id,
                'tim_id' => $g['tim_id'],
                'nama_pencetak_gol' => $g['nama_pencetak_gol'] ?? null,
                'menit' => $g['menit'],
                'jenis_gol' => $g['jenis_gol'] ?? 'Normal',
            ]);
        }

        foreach ($validated['kartu'] ?? [] as $k) {
            if (empty($k['nama_pemain']) || empty($k['tim_id']) || empty($k['menit'])) {
                continue;
            }
            KartuPertandingan::create([
                'laporan_wasit_id' => $laporan->id,
                'tim_id' => $k['tim_id'],
                'nama_pemain' => $k['nama_pemain'],
                'nomor_punggung' => $k['nomor_punggung'] ?? null,
                'jenis_kartu' => $k['jenis_kartu'],
                'menit' => $k['menit'],
                'alasan' => $k['alasan'] ?? null,
            ]);
        }
    }

    private function storePhotos(LaporanWasit $laporan, Request $request): void
    {
        if (! $request->hasFile('bukti_foto')) {
            return;
        }

        foreach ($request->file('bukti_foto') as $file) {
            $path = $file->store('match_summary_foto', 'public');
            FotoMatchSummary::create([
                'laporan_wasit_id' => $laporan->id,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'ukuran_file' => $file->getSize(),
            ]);
        }
    }

    private function notifyManagers(LaporanWasit $laporan): void
    {
        $managers = \App\Models\User::where('role', 'manager')->where('status_akun', 'aktif')->get();
        foreach ($managers as $manager) {
            $manager->notify(new AwapsiNotification(
                'Match Summary Dikirim Wasit',
                "Match Summary pertandingan {$laporan->pertandingan->tajuk} telah dikirim dan menunggu pemeriksaan.",
                'ms_terkirim',
                route('match-summary.show', $laporan)
            ));
        }
    }
}
