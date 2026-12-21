<?php

namespace App\Http\Controllers;

use App\Models\LampiranLaporan;
use App\Models\LaporanKhusus;
use App\Models\SuratTugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanKhususController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $perPage = $this->resolvePerPage($request);
        $search = $this->resolveSearch($request);

        $query = LaporanKhusus::with(['pelapor', 'suratTugas', 'lampiran']);

        if ($user->isWasit()) {
            $query->where('user_id', $user->id);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_laporan', $status);
        }

        if ($jenis = $request->string('jenis')->trim()->value()) {
            $query->where('jenis_kejadian', 'like', "%{$jenis}%");
        }

        if ($search !== null) {
            $query->where(function ($q) use ($search) {
                $q->where('jenis_kejadian', 'like', "%{$search}%")
                    ->orWhere('kronologi', 'like', "%{$search}%")
                    ->orWhere('tindakan', 'like', "%{$search}%")
                    ->orWhere('status_laporan', 'like', "%{$search}%")
                    ->orWhere('tanggal_laporan', 'like', "%{$search}%")
                    ->orWhereHas('pelapor', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%")
                            ->orWhere('tempat_penugasan', 'like', "%{$search}%");
                    });
            });
        }

        $laporanList = $query->latest('tanggal_laporan')->paginate($perPage)->withQueryString();

        return view('laporan_khusus.index', compact('laporanList', 'perPage'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', LaporanKhusus::class);

        $user = $request->user();

        if ($user->isWasit()) {
            $wasit = $user->wasit;
            $suratTugasList = $wasit
                ? SuratTugas::where('status_surat', 'Terbit')
                    ->whereHas('penugasan', fn ($q) => $q->where('wasit_id', $wasit->id))
                    ->orderByDesc('tanggal_mulai')
                    ->get()
                : collect();
        } else {
            $suratTugasList = SuratTugas::where('status_surat', 'Terbit')
                ->orderByDesc('tanggal_mulai')
                ->get();
        }

        return view('laporan_khusus.create', compact('suratTugasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', LaporanKhusus::class);

        $validated = $request->validate([
            'surat_tugas_id' => ['required', 'exists:surat_tugas,id'],
            'jenis_kejadian' => ['required', 'string', 'max:150'],
            'tanggal_laporan' => ['required', 'date'],
            'kronologi' => ['required', 'string', 'max:5000'],
            'tindakan' => ['required', 'string', 'max:3000'],
            'lampiran.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ], [
            'surat_tugas_id.required' => 'Surat tugas / pertandingan wajib dipilih.',
            'jenis_kejadian.required' => 'Jenis kejadian wajib diisi.',
            'kronologi.required' => 'Kronologi kejadian wajib diisi.',
            'tindakan.required' => 'Tindakan yang dilakukan wajib diisi.',
        ]);

        $user = $request->user();
        $suratTugas = SuratTugas::findOrFail($validated['surat_tugas_id']);

        if ($suratTugas->status_surat !== 'Terbit') {
            return back()->withInput()->withErrors(['surat_tugas_id' => 'Laporan khusus hanya dapat dibuat untuk surat tugas yang sudah terbit.']);
        }

        if ($user->isWasit()) {
            $terdaftar = $user->wasit
                ? $suratTugas->penugasan()->where('wasit_id', $user->wasit->id)->exists()
                : false;
            abort_unless($terdaftar, 403, 'Anda tidak terdaftar dalam surat tugas yang dipilih.');
        }

        $laporan = DB::transaction(function () use ($validated, $user, $suratTugas, $request) {
            $laporan = LaporanKhusus::create([
                'user_id' => $user->id,
                'surat_tugas_id' => $suratTugas->id,
                'jenis_kejadian' => $validated['jenis_kejadian'],
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'kronologi' => $validated['kronologi'],
                'tindakan' => $validated['tindakan'],
                'status_laporan' => 'Dilaporkan',
            ]);

            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {
                    $path = $file->store('lampiran_khusus', 'public');
                    LampiranLaporan::create([
                        'laporan_khusus_id' => $laporan->id,
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                        'jenis_file' => $file->getClientOriginalExtension(),
                        'ukuran_file' => $file->getSize(),
                    ]);
                }
            }

            return $laporan;
        });

        return redirect()->route('laporan-khusus.show', $laporan)->with('success', 'Laporan khusus pertandingan berhasil disimpan.');
    }

    public function show(LaporanKhusus $laporanKhusus): View
    {
        Gate::authorize('view', $laporanKhusus);

        $laporanKhusus->load(['pelapor', 'suratTugas', 'lampiran']);

        return view('laporan_khusus.show', ['laporan' => $laporanKhusus]);
    }

    public function updateStatus(Request $request, LaporanKhusus $laporanKhusus): RedirectResponse
    {
        Gate::authorize('updateStatus', $laporanKhusus);

        $validated = $request->validate([
            'status_laporan' => ['required', Rule::in(['Dilaporkan', 'Ditinjau', 'Selesai'])],
        ]);

        $laporanKhusus->update($validated);

        return back()->with('success', 'Status laporan khusus berhasil diperbarui.');
    }

    public function downloadLampiran(LampiranLaporan $lampiran)
    {
        Gate::authorize('view', $lampiran->laporanKhusus);

        if (! Storage::disk('public')->exists($lampiran->path_file)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        return Storage::disk('public')->download($lampiran->path_file, $lampiran->nama_file);
    }
}
