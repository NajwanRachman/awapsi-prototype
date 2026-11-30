<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratTugasRequest;
use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\Wasit;
use App\Services\SuratTugasService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SuratTugasController extends Controller
{
    public function __construct(private readonly SuratTugasService $service) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SuratTugas::class);

        $pipelineCounts = [
            'Draft' => SuratTugas::where('status_surat', 'Draft')->count(),
            'Diajukan' => SuratTugas::where('status_surat', 'Diajukan')->count(),
            'Perlu Revisi' => SuratTugas::where('status_surat', 'Perlu Revisi')->count(),
            'Disetujui' => SuratTugas::where('status_surat', 'Disetujui')->count(),
        ];

        $suratAktif = SuratTugas::with(['verifikasi' => fn ($q) => $q->latest('tanggal_verifikasi')])
            ->withCount('penugasan')
            ->whereIn('status_surat', ['Perlu Revisi', 'Disetujui', 'Draft', 'Diajukan'])
            ->orderByRaw("CASE status_surat WHEN 'Perlu Revisi' THEN 1 WHEN 'Disetujui' THEN 2 WHEN 'Draft' THEN 3 WHEN 'Diajukan' THEN 4 ELSE 5 END")
            ->latest()
            ->get();

        $rekapBebanWasit = Wasit::with(['user', 'penugasan.suratTugas'])
            ->join('users', 'wasit.user_id', '=', 'users.id')
            ->where('users.status_akun', 'aktif')
            ->orderBy('users.name', 'asc')
            ->select('wasit.*')
            ->get()
            ->map(function (Wasit $w) {
                $terbit = $w->penugasan->filter(fn ($p) => $p->suratTugas?->status_surat === 'Terbit');

                return [
                    'wasit' => $w,
                    'total_aktif' => $w->penugasan->count(),
                    'total_terbit' => $terbit->count(),
                    'wasit_utama' => $terbit->where('peran_wasit', 'Wasit Utama')->count(),
                    'asisten' => $terbit->whereIn('peran_wasit', ['Asisten Wasit 1', 'Asisten Wasit 2'])->count(),
                    'cadangan' => $terbit->where('peran_wasit', 'Wasit Cadangan')->count(),
                ];
            });

        return view('surat_tugas.index', compact('pipelineCounts', 'suratAktif', 'rekapBebanWasit'));
    }

    public function saya(Request $request): View
    {
        $wasit = $request->user()->wasit;

        $suratList = $wasit
            ? SuratTugas::with(['penugasan' => fn ($q) => $q->where('wasit_id', $wasit->id)->with(['pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion'])])
                ->where('status_surat', 'Terbit')
                ->whereHas('penugasan', fn ($q) => $q->where('wasit_id', $wasit->id))
                ->latest('tanggal_terbit')
                ->paginate(10)
            : SuratTugas::whereRaw('1 = 0')->paginate(10);

        return view('surat_tugas.index', compact('suratList'));
    }

    public function cekKetersediaan(Request $request): JsonResponse
    {
        Gate::authorize('create', SuratTugas::class);

        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'ignore_surat_id' => ['nullable', 'integer'],
        ]);

        $wasitList = $this->service->getKetersediaanWasit(
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai'],
            $validated['ignore_surat_id'] ?? null
        );

        return response()->json(['wasit' => $wasitList]);
    }

    public function create(): View
    {
        Gate::authorize('create', SuratTugas::class);

        $wasitList = Wasit::with('user')
            ->join('users', 'wasit.user_id', '=', 'users.id')
            ->where('users.status_akun', 'aktif')
            ->orderBy('users.name', 'asc')
            ->select('wasit.*')
            ->get();

        return view('surat_tugas.create', compact('wasitList'));
    }

    public function store(StoreSuratTugasRequest $request): RedirectResponse
    {
        Gate::authorize('create', SuratTugas::class);

        $validated = $request->validated();
        $this->service->validatePenugasan(
            $validated['penugasan'],
            null,
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai']
        );

        $tujuanOtomatis = $this->service->generateTujuanUntuk(
            $validated['nama_pertandingan'],
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai'],
            $validated['tempat_penugasan'],
            $validated['penugasan']
        );

        $surat = DB::transaction(function () use ($validated, $request, $tujuanOtomatis) {
            $surat = SuratTugas::create([
                'created_by' => $request->user()->id,
                'dasar' => $validated['dasar'] ?? null,
                'memperhatikan' => $validated['memperhatikan'],
                'nama_pertandingan' => $validated['nama_pertandingan'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'tanggal_pembuatan' => $validated['tanggal_pembuatan'],
                'tempat_penugasan' => $validated['tempat_penugasan'],
                'tujuan_penugasan' => $tujuanOtomatis,
                'nama_sekretaris' => ! empty($validated['nama_sekretaris']) ? $validated['nama_sekretaris'] : 'Ahmad Djohara',
                'status_surat' => 'Draft',
                'pernah_diajukan' => false,
            ]);

            foreach ($validated['penugasan'] as $item) {
                Penugasan::create([
                    'surat_tugas_id' => $surat->id,
                    'pertandingan_id' => $item['pertandingan_id'] ?? null,
                    'wasit_id' => $item['wasit_id'],
                    'peran_wasit' => $item['peran_wasit'],
                ]);
            }

            return $surat;
        });

        if (($validated['aksi'] ?? 'draft') === 'ajukan') {
            $this->service->ajukan($surat);

            return redirect()->route('surat-tugas.show', $surat)
                ->with('success', 'Surat penugasan berhasil dibuat dan langsung diajukan ke Ketua AWAPSI.');
        }

        return redirect()->route('surat-tugas.show', $surat)
            ->with('success', 'Surat penugasan berhasil disimpan sebagai Draft.');
    }

    public function show(SuratTugas $suratTugas): View
    {
        Gate::authorize('view', $suratTugas);

        $suratTugas->load([
            'pembuat',
            'verifikasi.verifikator',
            'penugasan.wasit.user',
            'penugasan.pertandingan.timA',
            'penugasan.pertandingan.timB',
            'penugasan.pertandingan.stadion',
            'penugasan.pertandingan.kompetisi',
        ]);

        return view('surat_tugas.show', compact('suratTugas'));
    }

    public function edit(SuratTugas $suratTugas): View
    {
        Gate::authorize('update', $suratTugas);

        $suratTugas->load('penugasan');
        $wasitList = Wasit::with('user')
            ->join('users', 'wasit.user_id', '=', 'users.id')
            ->where('users.status_akun', 'aktif')
            ->orderBy('users.name', 'asc')
            ->select('wasit.*')
            ->get();

        return view('surat_tugas.edit', compact('suratTugas', 'wasitList'));
    }

    public function update(StoreSuratTugasRequest $request, SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('update', $suratTugas);

        $validated = $request->validated();
        $this->service->validatePenugasan(
            $validated['penugasan'],
            $suratTugas->id,
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai']
        );

        $tujuanOtomatis = $this->service->generateTujuanUntuk(
            $validated['nama_pertandingan'],
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai'],
            $validated['tempat_penugasan'],
            $validated['penugasan']
        );

        DB::transaction(function () use ($validated, $suratTugas, $tujuanOtomatis) {
            $suratTugas->update([
                'dasar' => $validated['dasar'] ?? null,
                'memperhatikan' => $validated['memperhatikan'],
                'nama_pertandingan' => $validated['nama_pertandingan'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'tanggal_pembuatan' => $validated['tanggal_pembuatan'],
                'tempat_penugasan' => $validated['tempat_penugasan'],
                'tujuan_penugasan' => $tujuanOtomatis,
                'nama_sekretaris' => ! empty($validated['nama_sekretaris']) ? $validated['nama_sekretaris'] : 'Ahmad Djohara',
            ]);

            $suratTugas->penugasan()->delete();
            foreach ($validated['penugasan'] as $item) {
                Penugasan::create([
                    'surat_tugas_id' => $suratTugas->id,
                    'pertandingan_id' => $item['pertandingan_id'] ?? null,
                    'wasit_id' => $item['wasit_id'],
                    'peran_wasit' => $item['peran_wasit'],
                ]);
            }
        });

        if (($validated['aksi'] ?? 'draft') === 'ajukan') {
            $this->service->ajukan($suratTugas);

            return redirect()->route('surat-tugas.show', $suratTugas)
                ->with('success', 'Perubahan surat penugasan disimpan dan langsung diajukan ke Ketua AWAPSI.');
        }

        return redirect()->route('surat-tugas.show', $suratTugas)->with('success', 'Perubahan surat penugasan berhasil disimpan.');
    }

    public function ajukan(SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('submit', $suratTugas);
        $this->service->ajukan($suratTugas);

        return redirect()->route('surat-tugas.show', $suratTugas)->with('success', 'Surat tugas berhasil diajukan ke Ketua AWAPSI untuk verifikasi.');
    }

    public function terbitkan(SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('publish', $suratTugas);
        $this->service->terbitkan($suratTugas);

        return redirect()->route('surat-tugas.show', $suratTugas)->with('success', 'Surat tugas resmi berhasil diterbitkan dan siap diunduh.');
    }

    public function downloadPdf(SuratTugas $suratTugas): Response
    {
        Gate::authorize('download', $suratTugas);

        if ($suratTugas->file_surat && Storage::disk('public')->exists($suratTugas->file_surat)) {
            $filename = str_replace(['/', '\\'], '-', $suratTugas->nomor_surat ?? "surat-tugas-{$suratTugas->id}") . '.pdf';
            return Storage::disk('public')->download($suratTugas->file_surat, $filename);
        }

        $surat = $suratTugas->load([
            'pembuat',
            'penugasan.wasit.user',
            'penugasan.pertandingan.timA',
            'penugasan.pertandingan.timB',
            'penugasan.pertandingan.stadion',
            'penugasan.pertandingan.kompetisi',
        ]);

        $pdf = Pdf::loadView('pdf.surat-tugas', compact('surat'))->setPaper('a4', 'portrait');
        $filename = str_replace(['/', '\\'], '-', $surat->nomor_surat ?? "surat-tugas-{$surat->id}") . '.pdf';

        return $pdf->download($filename);
    }

    public function destroy(SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('delete', $suratTugas);
        $suratTugas->delete();

        return redirect()->route('surat-tugas.index')->with('success', 'Draft surat tugas berhasil dihapus.');
    }
}
