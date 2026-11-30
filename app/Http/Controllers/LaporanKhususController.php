<?php

namespace App\Http\Controllers;

use App\Models\LampiranLaporan;
use App\Models\LaporanKhusus;
use App\Models\Penugasan;
use App\Models\Pertandingan;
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

        $query = LaporanKhusus::with(['pelapor', 'pertandingan.timA', 'pertandingan.timB', 'lampiran']);

        if ($user->isWasit()) {
            $query->where('user_id', $user->id);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_laporan', $status);
        }

        if ($jenis = $request->string('jenis')->trim()->value()) {
            $query->where('jenis_kejadian', 'like', "%{$jenis}%");
        }

        $laporanList = $query->latest('tanggal_laporan')->paginate(10)->withQueryString();

        return view('laporan_khusus.index', compact('laporanList'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', LaporanKhusus::class);

        $user = $request->user();

        if ($user->isWasit()) {
            $wasit = $user->wasit;
            $pertandinganList = $wasit
                ? Pertandingan::with(['timA', 'timB', 'stadion'])
                    ->whereHas('penugasan', fn ($q) => $q->where('wasit_id', $wasit->id)->whereHas('suratTugas', fn ($sq) => $sq->where('status_surat', 'Terbit')))
                    ->orderByDesc('tanggal_pertandingan')
                    ->get()
                : collect();
        } else {
            $pertandinganList = Pertandingan::with(['timA', 'timB', 'stadion'])
                ->orderByDesc('tanggal_pertandingan')
                ->get();
        }

        return view('laporan_khusus.create', compact('pertandinganList'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', LaporanKhusus::class);

        $validated = $request->validate([
            'pertandingan_id' => ['required', 'exists:pertandingan,id'],
            'jenis_kejadian' => ['required', 'string', 'max:150'],
            'tanggal_laporan' => ['required', 'date'],
            'kronologi' => ['required', 'string', 'max:5000'],
            'tindakan' => ['required', 'string', 'max:3000'],
            'lampiran.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ], [
            'pertandingan_id.required' => 'Pertandingan wajib dipilih.',
            'jenis_kejadian.required' => 'Jenis kejadian wajib diisi.',
            'kronologi.required' => 'Kronologi kejadian wajib diisi.',
            'tindakan.required' => 'Tindakan yang dilakukan wajib diisi.',
        ]);

        $user = $request->user();
        $penugasanId = null;
        if ($user->isWasit() && $user->wasit) {
            $penugasan = Penugasan::where('wasit_id', $user->wasit->id)
                ->where('pertandingan_id', $validated['pertandingan_id'])
                ->first();
            $penugasanId = $penugasan?->id;
        }

        $laporan = DB::transaction(function () use ($validated, $user, $penugasanId, $request) {
            $laporan = LaporanKhusus::create([
                'user_id' => $user->id,
                'penugasan_id' => $penugasanId,
                'pertandingan_id' => $validated['pertandingan_id'],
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

        $laporanKhusus->load(['pelapor', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'lampiran']);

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
