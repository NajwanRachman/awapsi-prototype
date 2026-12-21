<?php

namespace App\Http\Controllers;

use App\Models\LaporanKhusus;
use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\Wasit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('report.index');
    }

    public function penugasan(Request $request): View
    {
        abort_unless(in_array($request->user()->role, ['manager', 'ketua'], true), 403);

        $perPage = $this->resolvePerPage($request);
        $penugasanList = $this->queryPenugasan($request)->paginate($perPage)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('report.penugasan', compact('penugasanList', 'wasitList', 'perPage'));
    }

    public function exportPenugasanPdf(Request $request): Response
    {
        abort_unless(in_array($request->user()->role, ['manager', 'ketua'], true), 403);

        $penugasanList = $this->queryPenugasan($request)->get();
        $pdf = Pdf::loadView('pdf.report-penugasan', compact('penugasanList'))->setPaper('a4', 'landscape');

        return $pdf->download('RPT-01-laporan-penugasan-wasit.pdf');
    }

    public function matchSummary(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $laporanList = $this->queryMatchSummary($request)->paginate($perPage)->withQueryString();
        $wasitList = $request->user()->isWasit() ? collect() : Wasit::with('user')->get();

        return view('report.match_summary', compact('laporanList', 'wasitList', 'perPage'));
    }

    public function exportMatchSummaryPdf(Request $request): Response
    {
        $laporanList = $this->queryMatchSummary($request)->get();
        $pdf = Pdf::loadView('pdf.report-match-summary', compact('laporanList'))->setPaper('a4', 'landscape');

        return $pdf->download('RPT-02-laporan-match-summary.pdf');
    }

    public function laporanKhusus(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $laporanList = $this->queryLaporanKhusus($request)->paginate($perPage)->withQueryString();

        return view('report.laporan_khusus', compact('laporanList', 'perPage'));
    }

    public function exportLaporanKhususPdf(Request $request): Response
    {
        $laporanList = $this->queryLaporanKhusus($request)->get();
        $pdf = Pdf::loadView('pdf.report-laporan-khusus', compact('laporanList'))->setPaper('a4', 'landscape');

        return $pdf->download('RPT-03-laporan-khusus-pertandingan.pdf');
    }

    private function queryPenugasan(Request $request)
    {
        $query = Penugasan::with(['suratTugas', 'wasit.user', 'laporanWasit']);

        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('peran_wasit', 'like', "%{$search}%")
                    ->orWhereHas('wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%")
                            ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                            ->orWhere('status_surat', 'like', "%{$search}%");
                    });
            });
        }
        if ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('suratTugas', fn ($q) => $q->whereDate('tanggal_mulai', '<=', $tanggal)->whereDate('tanggal_selesai', '>=', $tanggal));
        }
        if ($tajuk = $request->string('tajuk')->trim()->value()) {
            $query->whereHas('suratTugas', fn ($q) => $q->where('nama_pertandingan', 'like', "%{$tajuk}%"));
        }

        return $query->latest();
    }

    private function queryMatchSummary(Request $request)
    {
        $user = $request->user();
        $query = LaporanWasit::with(['penugasan.suratTugas', 'wasit.user', 'detailGol', 'kartuPertandingan']);

        if ($user->isWasit()) {
            $query->where('wasit_id', $user->wasit?->id ?? 0);
        } elseif ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }

        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tim_a', 'like', "%{$search}%")
                    ->orWhere('nama_tim_b', 'like', "%{$search}%")
                    ->orWhere('status_laporan', 'like', "%{$search}%")
                    ->orWhereHas('wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('penugasan.suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%")
                            ->orWhere('tempat_penugasan', 'like', "%{$search}%");
                    });
            });
        }

        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('penugasan.suratTugas', fn ($sq) => $sq->whereDate('tanggal_mulai', '<=', $tanggal)->whereDate('tanggal_selesai', '>=', $tanggal));
        }

        return $query->latest();
    }

    private function queryLaporanKhusus(Request $request)
    {
        $user = $request->user();
        $query = LaporanKhusus::with(['pelapor', 'suratTugas']);

        if ($user->isWasit()) {
            $query->where('user_id', $user->id);
        }
        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('jenis_kejadian', 'like', "%{$search}%")
                    ->orWhere('kronologi', 'like', "%{$search}%")
                    ->orWhere('tindakan', 'like', "%{$search}%")
                    ->orWhere('status_laporan', 'like', "%{$search}%")
                    ->orWhereHas('pelapor', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%");
                    });
            });
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereDate('tanggal_laporan', $tanggal);
        }
        if ($jenis = $request->string('jenis')->trim()->value()) {
            $query->where('jenis_kejadian', 'like', "%{$jenis}%");
        }
        if ($namaWasit = $request->string('nama_wasit')->trim()->value()) {
            $query->whereHas('pelapor', fn ($q) => $q->where('name', 'like', "%{$namaWasit}%"));
        }

        return $query->latest('tanggal_laporan');
    }
}
