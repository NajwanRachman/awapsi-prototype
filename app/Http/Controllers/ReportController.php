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

        $penugasanList = $this->queryPenugasan($request)->paginate(15)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('report.penugasan', compact('penugasanList', 'wasitList'));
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
        $laporanList = $this->queryMatchSummary($request)->paginate(15)->withQueryString();
        $wasitList = $request->user()->isWasit() ? collect() : Wasit::with('user')->get();

        return view('report.match_summary', compact('laporanList', 'wasitList'));
    }

    public function exportMatchSummaryPdf(Request $request): Response
    {
        $laporanList = $this->queryMatchSummary($request)->get();
        $pdf = Pdf::loadView('pdf.report-match-summary', compact('laporanList'))->setPaper('a4', 'landscape');

        return $pdf->download('RPT-02-laporan-match-summary.pdf');
    }

    public function laporanKhusus(Request $request): View
    {
        $laporanList = $this->queryLaporanKhusus($request)->paginate(15)->withQueryString();

        return view('report.laporan_khusus', compact('laporanList'));
    }

    public function exportLaporanKhususPdf(Request $request): Response
    {
        $laporanList = $this->queryLaporanKhusus($request)->get();
        $pdf = Pdf::loadView('pdf.report-laporan-khusus', compact('laporanList'))->setPaper('a4', 'landscape');

        return $pdf->download('RPT-03-laporan-khusus-pertandingan.pdf');
    }

    private function queryPenugasan(Request $request)
    {
        $query = Penugasan::with(['suratTugas', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'wasit.user', 'laporanWasit']);

        if ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('pertandingan', fn ($q) => $q->whereDate('tanggal_pertandingan', $tanggal));
        }
        if ($tajuk = $request->string('tajuk')->trim()->value()) {
            $query->whereHas('pertandingan', function ($q) use ($tajuk) {
                $q->whereHas('timA', fn ($tq) => $tq->where('nama_tim', 'like', "%{$tajuk}%"))
                  ->orWhereHas('timB', fn ($tq) => $tq->where('nama_tim', 'like', "%{$tajuk}%"));
            });
        }

        return $query->latest();
    }

    private function queryMatchSummary(Request $request)
    {
        $user = $request->user();
        $query = LaporanWasit::with(['pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'wasit.user', 'detailGol.tim', 'kartuPertandingan.tim']);

        if ($user->isWasit()) {
            $query->where('wasit_id', $user->wasit?->id ?? 0);
        } elseif ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }

        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('pertandingan', fn ($q) => $q->whereDate('tanggal_pertandingan', $tanggal));
        }

        return $query->latest();
    }

    private function queryLaporanKhusus(Request $request)
    {
        $user = $request->user();
        $query = LaporanKhusus::with(['pelapor', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion']);

        if ($user->isWasit()) {
            $query->where('user_id', $user->id);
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
