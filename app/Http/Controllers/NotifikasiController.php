<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $search = $this->resolveSearch($request);

        $query = $request->user()->notifications();
        if ($search !== null) {
            $query->where('data', 'like', "%{$search}%");
        }

        $notifications = $query->paginate($perPage)->withQueryString();

        return view('notifikasi.index', compact('notifications', 'perPage'));
    }

    public function markRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        return $url ? redirect($url) : back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Seluruh notifikasi telah ditandai sudah dibaca.');
    }
}
