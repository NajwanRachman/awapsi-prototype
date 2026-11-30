<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratTugasRequest;
use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Models\SuratTugas;
use App\Models\Wasit;
use App\Services\SuratTugasService;
use Barryvdh\DomPDF\Facade\Pdf;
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

        $query = SuratTugas::with(['pembuat', 'penugasan.pertandingan.timA', 'penugasan.pertandingan.timB'])
            ->withCount('penugasan');

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_surat', $status);
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('tujuan_penugasan', 'like', "%{$search}%")
                  ->orWhere('tempat_penugasan', 'like', "%{$search}%");
            });
        }

        $suratList = $query->latest()->paginate(10)->withQueryString();

        return view('surat_tugas.index', compact('suratList'));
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

        return view('surat_tugas.saya', compact('suratList'));
    }

    public function create(): View
    {
        Gate::authorize('create', SuratTugas::class);

        $pertandinganList = Pertandingan::with(['timA', 'timB', 'stadion', 'kompetisi'])
            ->orderByDesc('tanggal_pertandingan')
            ->get();

        $wasitList = Wasit::with('user')
            ->whereHas('user', fn ($q) => $q->where('status_akun', 'aktif'))
            ->orderBy('jenjang')
            ->get();

        return view('surat_tugas.create', compact('pertandinganList', 'wasitList'));
    }

    public function store(StoreSuratTugasRequest $request): RedirectResponse
    {
        Gate::authorize('create', SuratTugas::class);

        $validated = $request->validated();
        $this->service->validatePenugasan($validated['penugasan']);

        $surat = DB::transaction(function () use ($validated, $request) {
            $surat = SuratTugas::create([
                'created_by' => $request->user()->id,
                'tanggal_pembuatan' => $validated['tanggal_pembuatan'],
                'tempat_penugasan' => $validated['tempat_penugasan'],
                'tujuan_penugasan' => $validated['tujuan_penugasan'],
                'status_surat' => 'Draft',
                'pernah_diajukan' => false,
            ]);

            foreach ($validated['penugasan'] as $item) {
                Penugasan::create([
                    'surat_tugas_id' => $surat->id,
                    'pertandingan_id' => $item['pertandingan_id'],
                    'wasit_id' => $item['wasit_id'],
                    'peran_wasit' => $item['peran_wasit'],
                ]);
            }

            return $surat;
        });

        return redirect()->route('surat-tugas.show', $surat)->with('success', 'Surat penugasan berhasil disimpan sebagai Draft.');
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
        $pertandinganList = Pertandingan::with(['timA', 'timB', 'stadion', 'kompetisi'])->orderByDesc('tanggal_pertandingan')->get();
        $wasitList = Wasit::with('user')->whereHas('user', fn ($q) => $q->where('status_akun', 'aktif'))->orderBy('jenjang')->get();

        return view('surat_tugas.edit', compact('suratTugas', 'pertandinganList', 'wasitList'));
    }

    public function update(StoreSuratTugasRequest $request, SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('update', $suratTugas);

        $validated = $request->validated();
        $this->service->validatePenugasan($validated['penugasan'], $suratTugas->id);

        DB::transaction(function () use ($validated, $suratTugas) {
            $suratTugas->update([
                'tanggal_pembuatan' => $validated['tanggal_pembuatan'],
                'tempat_penugasan' => $validated['tempat_penugasan'],
                'tujuan_penugasan' => $validated['tujuan_penugasan'],
            ]);

            $suratTugas->penugasan()->delete();
            foreach ($validated['penugasan'] as $item) {
                Penugasan::create([
                    'surat_tugas_id' => $suratTugas->id,
                    'pertandingan_id' => $item['pertandingan_id'],
                    'wasit_id' => $item['wasit_id'],
                    'peran_wasit' => $item['peran_wasit'],
                ]);
            }
        });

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
