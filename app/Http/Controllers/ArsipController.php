<?php

namespace App\Http\Controllers;

use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArsipController extends Controller
{
    public function surat(Request $request): View
    {
        $query = SuratTugas::with(['pembuat', 'penugasan.wasit.user', 'penugasan.pertandingan.timA', 'penugasan.pertandingan.timB']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_surat', $status);
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereDate('tanggal_pembuatan', $tanggal);
        }
        if ($wasitId = $request->integer('wasit_id')) {
            $query->whereHas('penugasan', fn ($q) => $q->where('wasit_id', $wasitId));
        }
        if ($nomor = $request->string('nomor')->trim()->value()) {
            $query->where('nomor_surat', 'like', "%{$nomor}%");
        }

        $perPage = in_array((int) $request->input('per_page', 10), [5, 10, 15, 25], true)
            ? (int) $request->input('per_page', 10)
            : 10;

        $suratList = $query->latest()->paginate($perPage)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('arsip.surat', compact('suratList', 'wasitList', 'perPage'));
    }

    public function matchSummary(Request $request): View
    {
        $query = LaporanWasit::with(['pertandingan.timA', 'pertandingan.timB', 'wasit.user', 'penugasan.suratTugas']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_laporan', $status);
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('pertandingan', fn ($q) => $q->whereDate('tanggal_pertandingan', $tanggal));
        }
        if ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }
        if ($nomor = $request->string('nomor')->trim()->value()) {
            $query->whereHas('penugasan.suratTugas', fn ($q) => $q->where('nomor_surat', 'like', "%{$nomor}%"));
        }

        $laporanList = $query->latest()->paginate(10)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('arsip.match_summary', compact('laporanList', 'wasitList'));
    }

    public function riwayatPenugasan(Request $request): View
    {
        $user = $request->user();
        $query = Penugasan::with(['suratTugas', 'pertandingan.timA', 'pertandingan.timB', 'pertandingan.stadion', 'wasit.user', 'laporanWasit']);

        if ($user->isWasit()) {
            $query->where('wasit_id', $user->wasit?->id ?? 0);
        } elseif ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }

        $riwayatList = $query->latest()->paginate(15)->withQueryString();
        $wasitList = $user->isWasit() ? collect() : Wasit::with('user')->get();

        return view('arsip.riwayat_penugasan', compact('riwayatList', 'wasitList'));
    }
}
