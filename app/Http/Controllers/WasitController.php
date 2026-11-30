<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWasitRequest;
use App\Http\Requests\UpdateWasitRequest;
use App\Models\User;
use App\Models\Wasit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WasitController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Wasit::class);

        $query = Wasit::with('user')->withCount('penugasan');

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_lisensi', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($jenjang = $request->string('jenjang')->trim()->value()) {
            $query->where('jenjang', $jenjang);
        }

        if ($ketersediaan = $request->string('ketersediaan')->trim()->value()) {
            $query->where('status_ketersediaan', $ketersediaan);
        }

        if ($statusAkun = $request->string('status_akun')->trim()->value()) {
            $query->whereHas('user', fn ($uq) => $uq->where('status_akun', $statusAkun));
        }

        $wasitList = $query->orderBy('jenjang')->paginate(10)->withQueryString();

        return view('wasit.index', compact('wasitList'));
    }

    public function create(): View
    {
        Gate::authorize('create', Wasit::class);

        return view('wasit.create');
    }

    public function store(StoreWasitRequest $request): RedirectResponse
    {
        Gate::authorize('create', Wasit::class);

        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'wasit',
                'status_akun' => 'aktif',
            ]);

            Wasit::create([
                'user_id' => $user->id,
                'nomor_lisensi' => $data['nomor_lisensi'],
                'jenjang' => $data['jenjang'],
                'no_telepon' => $data['no_telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'status_ketersediaan' => $data['status_ketersediaan'],
                'catatan_ketersediaan' => $data['catatan_ketersediaan'] ?? null,
            ]);
        });

        return redirect()->route('wasit.index')->with('success', 'Data wasit berhasil ditambahkan.');
    }

    public function show(Wasit $wasit): View
    {
        Gate::authorize('view', $wasit);

        $wasit->load([
            'user',
            'penugasan.suratTugas',
            'penugasan.pertandingan.timA',
            'penugasan.pertandingan.timB',
            'penugasan.pertandingan.stadion',
            'penugasan.laporanWasit',
        ]);

        return view('wasit.show', compact('wasit'));
    }

    public function edit(Wasit $wasit): View
    {
        Gate::authorize('update', $wasit);
        $wasit->load('user');

        return view('wasit.edit', compact('wasit'));
    }

    public function update(UpdateWasitRequest $request, Wasit $wasit): RedirectResponse
    {
        Gate::authorize('update', $wasit);

        $data = $request->validated();

        DB::transaction(function () use ($data, $wasit) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'status_akun' => $data['status_akun'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $wasit->user->update($userData);

            $wasit->update([
                'nomor_lisensi' => $data['nomor_lisensi'],
                'jenjang' => $data['jenjang'],
                'no_telepon' => $data['no_telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'status_ketersediaan' => $data['status_ketersediaan'],
                'catatan_ketersediaan' => $data['catatan_ketersediaan'] ?? null,
            ]);
        });

        return redirect()->route('wasit.show', $wasit)->with('success', 'Data master wasit berhasil diperbarui.');
    }

    public function updateKetersediaan(Request $request, Wasit $wasit): RedirectResponse
    {
        Gate::authorize('updateKetersediaan', $wasit);

        $validated = $request->validate([
            'status_ketersediaan' => ['required', Rule::in(['tersedia', 'berhalangan'])],
            'catatan_ketersediaan' => ['nullable', 'string', 'max:255'],
        ]);

        $wasit->update($validated);

        return back()->with('success', 'Status ketersediaan wasit berhasil diperbarui.');
    }

    public function toggleStatusAkun(Wasit $wasit): RedirectResponse
    {
        Gate::authorize('update', $wasit);

        $newStatus = $wasit->user->isAktif() ? 'nonaktif' : 'aktif';
        $wasit->user->update(['status_akun' => $newStatus]);

        return back()->with('success', "Status akun wasit berhasil diubah menjadi {$newStatus}.");
    }

    public function destroy(Wasit $wasit): RedirectResponse
    {
        Gate::authorize('update', $wasit);

        // BR-14: Wasit yang pernah ditugaskan tidak dapat dihapus, hanya dinonaktifkan
        if ($wasit->pernahDitugaskan()) {
            return back()->with('error', 'Wasit pernah mendapatkan penugasan sehingga tidak dapat dihapus. Gunakan fitur Nonaktifkan Akun.');
        }

        DB::transaction(function () use ($wasit) {
            $user = $wasit->user;
            $wasit->delete();
            $user->delete();
        });

        return redirect()->route('wasit.index')->with('success', 'Data wasit berhasil dihapus secara permanen.');
    }
}
