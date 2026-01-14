<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PortalComplaintController extends Controller
{
    /**
     * Form buat pengaduan dari portal.
     * View: resources/views/portal/pengaduan/create.blade.php
     */
    public function create()
    {
        $categories = config('pengaduan_kategori', []); // ['air_mati'=>..., ...]
        return view('portal.pengaduan.create', compact('categories'));
    }

    /**
     * Simpan pengaduan baru dari pelanggan (frontend portal).
     * Status awal & nomor_tiket diisi otomatis oleh Model (booted()).
     */
    public function store(Request $request)
    {
        $validKategori = array_keys(config('pengaduan_kategori', []));

        $validated = $request->validate([
            // identitas pelanggan
            'id_pelanggan'  => ['required', 'string', 'max:100'],   // -> no_pelanggan
            'nama'          => ['required', 'string', 'max:150'],   // -> nama_pelanggan
            'telepon'       => ['required', 'string', 'max:50'],    // -> no_telepon
            'alamat'        => ['required', 'string', 'max:1000'],

            /**
             * KOORDINAT
             * Bisa datang dari beberapa nama field:
             * - latitude / longitude       (punyamu yang lama)
             * - lat / lng                  (kalau dari map langsung)
             * - koordinat = "lat,lng"      (kalau digabung string)
             */
            'latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180'],
            'lat'           => ['nullable', 'numeric', 'between:-90,90'],
            'lng'           => ['nullable', 'numeric', 'between:-180,180'],
            'koordinat'     => ['nullable', 'string'],

            // inti pengaduan
            'judul'         => ['required', 'string', 'max:255'],
            'kategori_kode' => ['required', Rule::in($validKategori)],
            'deskripsi'     => ['required', 'string', 'max:5000'],

            // file foto opsional
            'foto_bukti'    => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ], [
            'id_pelanggan.required'  => 'ID pelanggan wajib diisi.',
            'nama.required'          => 'Nama pelanggan wajib diisi.',
            'telepon.required'       => 'Nomor telepon wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'judul.required'         => 'Judul pengaduan wajib diisi.',
            'kategori_kode.required' => 'Kategori pengaduan wajib dipilih.',
            'kategori_kode.in'       => 'Kategori tidak valid.',
            'deskripsi.required'     => 'Deskripsi pengaduan wajib diisi.',
            'foto_bukti.image'       => 'File foto bukti harus berupa gambar.',
            'foto_bukti.max'         => 'Ukuran foto maksimal 2MB.',
        ]);

        // ================== NORMALISASI LAT / LNG ==================
        // Prioritas: latitude/longitude -> lat/lng -> koordinat "lat,lng"
        $lat = $validated['latitude'] ?? $validated['lat'] ?? null;
        $lng = $validated['longitude'] ?? $validated['lng'] ?? null;

        if ((!$lat || !$lng) && !empty($validated['koordinat'] ?? null)) {
            [$latStr, $lngStr] = array_pad(explode(',', $validated['koordinat']), 2, null);
            $lat = is_numeric($latStr) ? (float) $latStr : null;
            $lng = is_numeric($lngStr) ? (float) $lngStr : null;
        }
        // ===========================================================

        // mapping input -> kolom tabel
        $data = [
            'user_id'        => Auth::id(),
            'pelanggan_id'   => Auth::id(), // supaya relasi pelanggan() & user() konsisten
            'no_pelanggan'   => $validated['id_pelanggan'],
            'nama_pelanggan' => $validated['nama'],
            'no_telepon'     => $validated['telepon'],
            'alamat'         => $validated['alamat'],

            // simpan hasil normalisasi
            'lat'            => $lat,
            'lng'            => $lng,

            'judul'          => $validated['judul'],
            'kategori_kode'  => $validated['kategori_kode'],
            'deskripsi'      => $validated['deskripsi'],
            // status & nomor_tiket otomatis via Model booted()
        ];

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')
                ->store('pengaduan/foto', 'public');
        }

        $pengaduan = Pengaduan::create($data);

        return redirect()
            ->route('portal.pengaduan.mine')
            ->with('success', 'Pengaduan berhasil dikirim. Nomor Tiket: ' . $pengaduan->nomor_tiket);
    }

    /**
     * Daftar pengaduan milik user login (portal).
     */
    public function mine()
    {
        $items = Pengaduan::where('pelanggan_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('portal.pengaduan.mine', compact('items'));
    }

    /**
     * Halaman tracking (versi portal) + cari tiket via ?q=PD-XXXX.
     */
    public function tracking(Request $r)
    {
        $ticket = null;
        if ($r->filled('q')) {
            $ticket = Pengaduan::where('nomor_tiket', $r->q)->first();
        }
        return view('portal.pengaduan.tracking', compact('ticket'));
    }

    /**
     * Detail tiket berdasarkan nomor_tiket (untuk portal pelanggan).
     * Route: /portal-app/ticket/{nomor_tiket}  (name: portal.ticket.show)
     */
    public function showTicket(string $nomor_tiket)
    {
        $u = Auth::user();

        // cari pengaduan berdasarkan nomor_tiket
        $p = Pengaduan::where('nomor_tiket', $nomor_tiket)->firstOrFail();

        // Hanya pemilik pengaduan yang boleh melihat
        abort_unless($p->pelanggan_id === $u->id, 403);

        // load relasi tambahan untuk detail
        $p->load([
            'petugas',
            'photos' => fn ($q) => $q->orderBy('id'),
        ]);

        // 🔹 ambil log untuk timeline
        $logs = $p->logs()
            ->orderBy('created_at')   // dari paling awal ke terbaru
            ->get();

        // kirim juga $logs ke view
        return view('portal.pengaduan.show', [
            'p'        => $p,
            'pengaduan'=> $p,    // kalau view-mu ada yang pakai nama ini
            'logs'     => $logs,
        ]);
    }
}
