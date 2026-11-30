<?php

namespace App\Http\Controllers;

use App\Models\SuratTugas;
use App\Services\SuratTugasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VerifikasiSuratController extends Controller
{
    public function __construct(private readonly SuratTugasService $service) {}

    public function index(): View
    {
        $suratMenunggu = SuratTugas::with(['pembuat', 'penugasan.pertandingan.timA', 'penugasan.pertandingan.timB'])
            ->where('status_surat', 'Diajukan')
            ->latest()
            ->paginate(10);

        $riwayatVerifikasi = SuratTugas::with(['pembuat', 'verifikasi.verifikator'])
            ->whereIn('status_surat', ['Disetujui', 'Perlu Revisi', 'Terbit'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('verifikasi.index', compact('suratMenunggu', 'riwayatVerifikasi'));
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

        return view('verifikasi.show', compact('suratTugas'));
    }

    public function proses(Request $request, SuratTugas $suratTugas): RedirectResponse
    {
        Gate::authorize('verify', $suratTugas);

        $validated = $request->validate([
            'keputusan' => ['required', Rule::in(['Disetujui', 'Perlu Revisi'])],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->verifikasi(
            $suratTugas,
            $request->user(),
            $validated['keputusan'],
            $validated['catatan'] ?? null
        );

        $msg = $validated['keputusan'] === 'Disetujui'
            ? 'Surat tugas telah disetujui dan siap diterbitkan oleh Manager.'
            : 'Surat tugas dikembalikan kepada Manager untuk direvisi.';

        return redirect()->route('verifikasi.index')->with('success', $msg);
    }
}
