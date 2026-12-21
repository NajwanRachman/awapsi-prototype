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
        $query = SuratTugas::with(['pembuat', 'penugasan.wasit.user']);

        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pertandingan', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                    ->orWhere('status_surat', 'like', "%{$search}%")
                    ->orWhere('tanggal_mulai', 'like', "%{$search}%")
                    ->orWhere('tanggal_selesai', 'like', "%{$search}%")
                    ->orWhereHas('penugasan.wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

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

        $perPage = $this->resolvePerPage($request);

        $suratList = $query->latest()->paginate($perPage)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('arsip.surat', compact('suratList', 'wasitList', 'perPage'));
    }

    public function matchSummary(Request $request): View
    {
        $query = LaporanWasit::with(['wasit.user', 'penugasan.suratTugas']);

        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tim_a', 'like', "%{$search}%")
                    ->orWhere('nama_tim_b', 'like', "%{$search}%")
                    ->orWhere('status_laporan', 'like', "%{$search}%")
                    ->orWhereHas('wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('penugasan.suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%")
                            ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                            ->orWhere('tanggal_mulai', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status_laporan', $status);
        }
        if ($tanggal = $request->string('tanggal')->trim()->value()) {
            $query->whereHas('penugasan.suratTugas', fn ($q) => $q->whereDate('tanggal_mulai', '<=', $tanggal)->whereDate('tanggal_selesai', '>=', $tanggal));
        }
        if ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }
        if ($nomor = $request->string('nomor')->trim()->value()) {
            $query->whereHas('penugasan.suratTugas', fn ($q) => $q->where('nomor_surat', 'like', "%{$nomor}%"));
        }

        $perPage = $this->resolvePerPage($request);
        $laporanList = $query->latest()->paginate($perPage)->withQueryString();
        $wasitList = Wasit::with('user')->get();

        return view('arsip.match_summary', compact('laporanList', 'wasitList', 'perPage'));
    }

    public function riwayatPenugasan(Request $request): View
    {
        $user = $request->user();
        $query = Penugasan::with(['suratTugas', 'wasit.user', 'laporanWasit']);

        if ($user->isWasit()) {
            $query->where('wasit_id', $user->wasit?->id ?? 0);
        } elseif ($wasitId = $request->integer('wasit_id')) {
            $query->where('wasit_id', $wasitId);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->whereHas('suratTugas', fn ($sq) => $sq->where('status_surat', $status));
        }

        if ($search = $this->resolveSearch($request)) {
            $query->where(function ($q) use ($search) {
                $q->where('peran_wasit', 'like', "%{$search}%")
                    ->orWhereHas('wasit.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('suratTugas', function ($sq) use ($search) {
                        $sq->where('nama_pertandingan', 'like', "%{$search}%")
                            ->orWhere('nomor_surat', 'like', "%{$search}%")
                            ->orWhere('tempat_penugasan', 'like', "%{$search}%")
                            ->orWhere('status_surat', 'like', "%{$search}%")
                            ->orWhere('tanggal_mulai', 'like', "%{$search}%");
                    })
                    ->orWhereHas('laporanWasit', fn ($lq) => $lq->where('status_laporan', 'like', "%{$search}%"));
            });
        }

        $perPage = $this->resolvePerPage($request);
        $riwayatList = $query->latest()->paginate($perPage)->withQueryString();
        $wasitList = $user->isWasit() ? collect() : Wasit::with('user')->get();

        return view('arsip.riwayat_penugasan', compact('riwayatList', 'wasitList', 'perPage'));
    }
}
