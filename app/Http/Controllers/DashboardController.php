<?php

namespace App\Http\Controllers;

use App\Models\LaporanKhusus;
use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\VerifikasiSurat;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isKetua()) {
            $totalWasit = Wasit::count();
            $stats = [
                'total_wasit' => $totalWasit,
                'wasit_tersedia' => Wasit::where('status_ketersediaan', 'tersedia')->count(),
                'menunggu_verifikasi' => SuratTugas::where('status_surat', 'Diajukan')->count(),
                'surat_terbit' => SuratTugas::where('status_surat', 'Terbit')->count(),
                'laporan_khusus' => LaporanKhusus::whereIn('status_laporan', ['Dilaporkan', 'Ditinjau'])->count(),
            ];

            $distribusiJenjang = [
                'C1' => Wasit::where('jenjang', 'C1')->count(),
                'C2' => Wasit::where('jenjang', 'C2')->count(),
                'C3' => Wasit::where('jenjang', 'C3')->count(),
            ];

            $grafikPenugasan = Wasit::with('user')
                ->withCount('penugasan')
                ->orderByDesc('penugasan_count')
                ->take(6)
                ->get();

            $pengajuanMenunggu = SuratTugas::with(['pembuat', 'penugasan.wasit.user'])
                ->where('status_surat', 'Diajukan')
                ->latest()
                ->take(5)
                ->get();

            $suratTerbaru = SuratTugas::withCount('penugasan')
                ->latest()
                ->take(5)
                ->get();

            $aktivitasTerbaru = VerifikasiSurat::with(['verifikator', 'suratTugas'])
                ->latest('tanggal_verifikasi')
                ->take(5)
                ->get();

            $laporanKhususTerbaru = LaporanKhusus::with(['pelapor', 'suratTugas'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.index', compact(
                'stats',
                'totalWasit',
                'distribusiJenjang',
                'grafikPenugasan',
                'pengajuanMenunggu',
                'suratTerbaru',
                'aktivitasTerbaru',
                'laporanKhususTerbaru'
            ));
        }

        if ($user->isManager()) {
            $stats = [
                'draft_surat' => SuratTugas::where('status_surat', 'Draft')->count(),
                'menunggu_verifikasi' => SuratTugas::where('status_surat', 'Diajukan')->count(),
                'perlu_revisi' => SuratTugas::where('status_surat', 'Perlu Revisi')->count(),
                'siap_terbit' => SuratTugas::where('status_surat', 'Disetujui')->count(),
                'surat_terbit' => SuratTugas::where('status_surat', 'Terbit')->count(),
                'match_summary_masuk' => LaporanWasit::where('status_laporan', 'Terkirim')->count(),
            ];

            $suratTerbaru = SuratTugas::with(['penugasan'])
                ->latest()
                ->take(6)
                ->get();

            $matchSummaryMasuk = LaporanWasit::with(['penugasan.suratTugas', 'wasit.user'])
                ->where('status_laporan', 'Terkirim')
                ->latest()
                ->take(5)
                ->get();

            $pertandinganMendatang = SuratTugas::withCount('penugasan')
                ->where('status_surat', 'Terbit')
                ->whereDate('tanggal_selesai', '>=', now()->toDateString())
                ->orderBy('tanggal_mulai')
                ->take(5)
                ->get();

            return view('dashboard.index', compact('stats', 'suratTerbaru', 'matchSummaryMasuk', 'pertandinganMendatang'));
        }

        // Dashboard Wasit
        $wasit = $user->wasit;
        $perPage = $this->resolvePerPage($request);
        $search = $this->resolveSearch($request);

        if ($wasit) {
            $baseQuery = Penugasan::with(['suratTugas', 'laporanWasit'])
                ->where('wasit_id', $wasit->id)
                ->whereHas('suratTugas', fn ($q) => $q->where('status_surat', 'Terbit'));

            $allPenugasan = (clone $baseQuery)->get();
            $stats = [
                'total_penugasan' => $allPenugasan->count(),
                'terlaksana' => $allPenugasan->filter(fn ($p) => $p->laporanWasit?->status_laporan === 'Terdokumentasi')->count(),
                'perlu_revisi' => $allPenugasan->filter(fn ($p) => $p->laporanWasit?->status_laporan === 'Perlu Revisi')->count(),
                'belum_lapor' => $allPenugasan->filter(fn ($p) => $p->laporanWasit === null || $p->laporanWasit->status_laporan === 'Draft')->count(),
            ];

            if ($search !== null) {
                $baseQuery->where(function ($q) use ($search) {
                    $q->where('peran_wasit', 'like', "%{$search}%")
                        ->orWhereHas('suratTugas', function ($sq) use ($search) {
                            $sq->where('nama_pertandingan', 'like', "%{$search}%")
                                ->orWhere('nomor_surat', 'like', "%{$search}%")
                                ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                                ->orWhere('tanggal_mulai', 'like', "%{$search}%");
                        })
                        ->orWhereHas('laporanWasit', fn ($lq) => $lq->where('status_laporan', 'like', "%{$search}%"));
                });
            }

            $penugasanSaya = $baseQuery->latest()->paginate($perPage)->withQueryString();
        } else {
            $stats = [
                'total_penugasan' => 0,
                'terlaksana' => 0,
                'perlu_revisi' => 0,
                'belum_lapor' => 0,
            ];
            $penugasanSaya = Penugasan::whereRaw('1 = 0')->paginate($perPage)->withQueryString();
        }

        $laporanKhususSaya = LaporanKhusus::with(['suratTugas'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.index', compact('wasit', 'stats', 'penugasanSaya', 'laporanKhususSaya', 'perPage'));
    }
}
