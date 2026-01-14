<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ✅ 15 per halaman masing-masing, pakai query param berbeda biar nggak tabrakan
        $unread = $user->unreadNotifications()
            ->latest()
            ->paginate(15, ['*'], 'unread_page');

        $read = $user->readNotifications()
            ->latest()
            ->paginate(15, ['*'], 'read_page');

        return view('logs.index', compact('unread', 'read'));
    }


    /**
     * ✅ AJAX: klik 1 unread -> mark read -> balikin redirect url (JSON)
     */
    public function markRead(Request $request, string $id)
    {
        $n = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $data = $n->data ?? [];

        if (is_null($n->read_at)) {
            $n->markAsRead();
        }

        $url = $data['url'] ?? null;
        if (!$url && isset($data['pengaduan_id'])) {
            $url = route('pengaduan.show', $data['pengaduan_id']);
        }

        return response()->json([
            'ok' => true,
            'redirect' => $url ?? route('logs.index'),
        ]);
    }

    /**
     * Fallback (tanpa JS): klik notifikasi -> mark read -> redirect
     */
    public function open(Request $request, string $id)
    {
        $n = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $data = $n->data ?? [];

        if (is_null($n->read_at)) {
            $n->markAsRead();
        }

        $url = $data['url'] ?? null;
        if (!$url && isset($data['pengaduan_id'])) {
            $url = route('pengaduan.show', $data['pengaduan_id']);
        }

        return $url ? redirect()->to($url) : redirect()->route('logs.index');
    }

    /**
     * ✅ Tandai semua dibaca (support AJAX & non-AJAX)
     */
    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('ok', 'Semua notifikasi ditandai sebagai dibaca.');
    }

    public function readAll()
    {
        $user = auth()->user();

        $count = $user->unreadNotifications()->count();
        $user->unreadNotifications->markAsRead();

        // ✅ dipanggil via fetch/ajax -> balikin JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'ok' => true,
                'marked' => $count,
                'unread' => 0
            ]);
        }

        // fallback kalau ada akses non-ajax
        return back();
    }

    public function openPortal(Request $request, string $id)
    {
        $user = $request->user();

        // pastikan notif milik user yang login
        $n = $user->notifications()->where('id', $id)->firstOrFail();

        $data = $n->data ?? [];

        if ($n->unread())
            $n->markAsRead();

        // notifikasi kamu punya pengaduan_id dari PengaduanChanged
        if (isset($data['pengaduan_id'])) {
            $pengaduan = Pengaduan::find($data['pengaduan_id']);

            // ✅ keamanan: pastikan tiket milik pelanggan itu sendiri
            if ($pengaduan && (int) $pengaduan->user_id === (int) $user->id) {
                return redirect()->route('portal.ticket.show', $pengaduan->nomor_tiket);
            }
        }

        // fallback kalau tidak ketemu / bukan miliknya
        return redirect()->route('portal.pengaduan.mine');
    }



}
