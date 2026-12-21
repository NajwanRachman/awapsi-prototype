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

    public function index(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $search = $this->resolveSearch($request);

        $menungguQuery = SuratTugas::with(['pembuat', 'penugasan.wasit.user'])
            ->whereIn('status_surat', SuratTugas::STATUS_VERIFIKASI);

        if ($search !== null) {
            $menungguQuery->where(function ($q) use ($search) {
                $q->where('nama_pertandingan', 'like', "%{$search}%")
                    ->orWhere('tujuan_penugasan', 'like', "%{$search}%")
                    ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                    ->orWhereHas('pembuat', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('penugasan.wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $suratMenunggu = $menungguQuery->latest()->paginate($perPage)->withQueryString();

        return view('verifikasi.index', compact('suratMenunggu', 'perPage'));
    }

    public function show(SuratTugas $suratTugas): View
    {
        Gate::authorize('view', $suratTugas);

        $suratTugas->load([
            'pembuat',
            'verifikasi.verifikator',
            'penugasan.wasit.user',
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
            ? 'Surat tugas telah terbit. Manager dan wasit yang ditugaskan telah diberi tahu.'
            : 'Surat tugas dikembalikan kepada Manager untuk direvisi.';

        return redirect()->route('verifikasi.index')->with('success', $msg);
    }
}
