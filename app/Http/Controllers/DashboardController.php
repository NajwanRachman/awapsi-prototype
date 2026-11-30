<?php

namespace App\Http\Controllers;

use App\Models\LaporanKhusus;
use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\Pertandingan;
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

            $pengajuanMenunggu = SuratTugas::with(['pembuat', 'penugasan.pertandingan.timA', 'penugasan.pertandingan.timB'])
                ->where('status_surat', 'Diajukan')
                ->latest()
                ->take(5)
                ->get();

            $suratTerbaru = SuratTugas::withCount('penugasan')
                ->latest()
                ->take(5)
                ->get();

            $pertandinganTerbaru = Pertandingan::with(['timA', 'timB', 'stadion', 'kompetisi'])
                ->orderByDesc('tanggal_pertandingan')
                ->take(5)
                ->get();

            $aktivitasTerbaru = VerifikasiSurat::with(['verifikator', 'suratTugas'])
                ->latest('tanggal_verifikasi')
                ->take(5)
                ->get();

            $laporanKhususTerbaru = LaporanKhusus::with(['pelapor', 'pertandingan.timA', 'pertandingan.timB'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.ketua', compact(
                'stats',
                'totalWasit',
                'distribusiJenjang',
                'grafikPenugasan',
                'pengajuanMenunggu',
                'suratTerbaru',
                'pertandinganTerbaru',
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

            $matchSummaryMasuk = LaporanWasit::with(['pertandingan.timA', 'pertandingan.timB', 'wasit.user'])
                ->where('status_laporan', 'Terkirim')
                ->latest()
                ->take(5)
                ->get();

            $pertandinganMendatang = Pertandingan::with(['timA', 'timB', 'stadion', 'kompetisi'])
                ->whereDate('tanggal_pertandingan', '>=', now()->toDateString())
                ->orderBy('tanggal_pertandingan')
                ->take(5)
                ->get();

            return view('dashboard.manager', compact('stats', 'suratTerbaru', 'matchSummaryMasuk', 'pertandinganMendatang'));
        }

        // Dashboard Wasit
        $wasit = $user->wasit;
        $penugasanSaya = $wasit
            ? Penugasan::with(['suratTugas', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'laporanWasit'])
                ->where('wasit_id', $wasit->id)
                ->whereHas('suratTugas', fn ($q) => $q->where('status_surat', 'Terbit'))
                ->latest()
                ->get()
            : collect();

        $laporanKhususSaya = LaporanKhusus::with(['pertandingan.timA', 'pertandingan.timB'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'total_penugasan' => $penugasanSaya->count(),
            'terlaksana' => $penugasanSaya->filter(fn ($p) => $p->laporanWasit?->status_laporan === 'Terdokumentasi')->count(),
            'perlu_revisi' => $penugasanSaya->filter(fn ($p) => $p->laporanWasit?->status_laporan === 'Perlu Revisi')->count(),
            'belum_lapor' => $penugasanSaya->filter(fn ($p) => $p->laporanWasit === null || $p->laporanWasit->status_laporan === 'Draft')->count(),
        ];

        return view('dashboard.wasit', compact('wasit', 'stats', 'penugasanSaya', 'laporanKhususSaya'));
    }
}
