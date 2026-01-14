<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\PengaduanLog;
use App\Models\PengaduanPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Notifications\PengaduanChanged;
use App\Services\WhatsappNotifier;

class PengaduanController extends Controller
{
    // ===============================
    // Helpers
    // ===============================

    private function actorNameFor(Pengaduan $p): string
    {
        $u = auth()->user();
        if (!$u)
            return 'System';

        return $u->hasRole('Pelanggan')
            ? ($p->nama_pelanggan ?: $u->name)
            : $u->name;
    }

    private function buildLogMessage(
        Pengaduan $p,
        string $aksi,
        ?string $from,
        ?string $to,
        ?string $note
    ): string {
        $actor = $this->actorNameFor($p);

        return match ($aksi) {
            'create' => "$actor membuat pengaduan.",
            'update_status' => "$actor mengubah status pengaduan dari \"$from\" menjadi \"$to\".",
            'assign_trandis' => "$actor menugaskan pengaduan ke petugas “" . optional($p->petugas)->name . "”.",
            'set_eta' => "$actor menetapkan ETA keberangkatan: " . ($p->eta_berangkat?->timezone(config('app.timezone'))->format('d M Y H:i') ?? '-') . ".",
            'tunda' => "$actor menunda pengerjaan. Alasan: $note",
            'upload_foto' => trim($note ?? 'Mengunggah foto.'),
            default => trim($note ?? ''),
        };
    }

    private function logit(
        Pengaduan $p,
        string $aksi,
        ?string $from = null,
        ?string $to = null,
        ?string $note = null
    ): void {
        PengaduanLog::create([
            'pengaduan_id' => $p->id,
            'user_id' => auth()->id(),
            'actor_name' => $this->actorNameFor($p),
            'aksi' => $aksi,
            'dari_status' => $from,
            'ke_status' => $to,
            'catatan' => $note,
            'message' => $this->buildLogMessage($p, $aksi, $from, $to, $note),
        ]);
    }

    /**
     * Helper log status (wrapper untuk logit dengan aksi update_status)
     */
    protected function logStatus(Pengaduan $pengaduan, ?string $statusFrom, ?string $statusTo, ?string $note = null): void
    {
        $this->logit($pengaduan, 'update_status', $statusFrom, $statusTo, $note);
    }

    /**
     * Helper kirim notifikasi WA saat status berubah
     * (pakai App\Services\WhatsappNotifier)
     */
    protected function notifyStatusChanged(Pengaduan $pengaduan): void
    {
        try {
            app(WhatsappNotifier::class)->sendStatusUpdate($pengaduan);
        } catch (\Throwable $e) {
            \Log::warning('Gagal kirim WA: ' . $e->getMessage());
        }
    }

    /** Pastikan Trandis belum melebihi kuota tugas aktif. */
    private function ensureTrandisQuota(int $trandisId): void
    {
        $trandis = User::findOrFail($trandisId);
        if (!$trandis->hasRole('Trandis'))
            abort(422, 'User bukan Trandis.');

        $aktif = Pengaduan::where('petugas_id', $trandisId)
            ->whereIn('status', ['diproses', 'dikerjakan', 'ditunda'])
            ->count();

        if ($aktif >= (int) $trandis->trandis_quota) {
            abort(422, 'Kuota tugas Trandis penuh.');
        }
    }

    // ===============================
    // Notifikasi (fan-out)
    // ===============================

    private function notifyUsers($users, Pengaduan $p, string $message): void
    {
        collect($users)
            ->filter()
            ->unique('id')
            ->each(fn($u) => $u->notify(new PengaduanChanged($p, $message)));
    }


    private function admins()
    {
        return User::role('Admin')->get();
    }

    private function direkturs()
    {
        return User::role('Direktur')->get();
    }

    /** Fanout sesuai status */
    private function fanoutByStatus(Pengaduan $p, string $actorRole = 'system', ?string $extra = null): void
    {
        $status = $p->status;
        $human = ucfirst($status);
        $msg = "Status pengaduan #{$p->nomor_tiket} telah {$human}.";
        if ($extra)
            $msg .= ' ' . $extra;

        switch ($status) {
            case 'baru':
                $this->notifyUsers(
                    $this->admins(),
                    $p,
                    'Pengaduan baru diajukan oleh ' . ($p->nama_pelanggan ?: 'Pelanggan') . '.'
                );
                break;

            case 'diterima':
                $targets = collect([$p->user])->merge($this->admins());
                $this->notifyUsers($targets, $p, $msg);
                break;


            case 'diproses':
                $targets = collect([$p->user, $p->petugas])->merge($this->admins());
                $this->notifyUsers($targets, $p, $msg);
                break;


            case 'dikerjakan':
            case 'ditunda':
            case 'selesai':
            case 'ditolak':
                $targets = collect([$p->user])->merge($this->admins());
                $this->notifyUsers($targets, $p, $msg);
                break;

        }

        // Setelah notifikasi internal, kirim WA juga
        $this->notifyStatusChanged($p);
    }

    // ===============================
    // Tracking publik
    // ===============================

    public function trackForm(): View
    {
        return view('pengaduan.tracking_form');
    }

    public function trackShow($id): View
    {
        $p = Pengaduan::with(['petugas', 'logs'])->findOrFail($id);
        return view('pengaduan.tracking_show', compact('p'));
    }

    // ===============================
    // Index (SUDAH DIOPTIMALKAN)
    // ===============================

    public function index(Request $r): View
    {
        $q = Pengaduan::query()
            ->with(['petugas'])
            ->withCount([
                'photos as foto_pelanggan_count' => fn($q) => $q->where('tipe', 'pelanggan'),
            ])
            ->latest('id');

        $user = $r->user();

        // Filter utama berdasarkan role
        if ($user->hasRole('Trandis')) {
            // Trandis: hanya tiket yang ditugaskan ke dia
            // dan status: diterima / diproses / dikerjakan / ditunda / selesai
            $q->where('petugas_id', $user->id)
                ->whereIn('status', [
                    Pengaduan::ST_DITERIMA,
                    Pengaduan::ST_DIPROSES,
                    Pengaduan::ST_DIKERJAKAN,
                    Pengaduan::ST_DITUNDA,
                    Pengaduan::ST_SELESAI,
                ]);
        } elseif ($user->hasRole('Pelanggan')) {
            // Pelanggan: hanya pengaduan miliknya sendiri
            $q->where('pelanggan_id', $user->id);
        }
        // Admin / Direktur: lihat semua

        // Filter tambahan dari form
        if ($r->filled('status')) {
            $q->where('status', $r->string('status'));
        }

        if ($r->filled('kategori')) {
            $kat = $r->string('kategori');
            $q->where(function ($qq) use ($kat) {
                $qq->where('kategori', $kat)->orWhere('kategori_kode', $kat);
            });
        }

        if ($r->filled('s')) {
            $s = '%' . $r->input('s') . '%';
            $q->where(function ($qq) use ($s) {
                $qq->where('alamat', 'like', $s)
                    ->orWhere('deskripsi', 'like', $s)
                    ->orWhere('nama_pelanggan', 'like', $s)
                    ->orWhere('nomor_tiket', 'like', $s);
            });
        }

        $items = $q->paginate(15)->withQueryString();

        return view('pengaduan.index', compact('items'));
    }

    // ===============================
    // Create
    // ===============================

    public function create(): View
    {
        $this->authorize('create', Pengaduan::class);
        $trandis = User::role('Trandis')->get();

        return view('pengaduan.create', compact('trandis'));
    }

    // ===============================
    // Store
    // ===============================

    public function store(Request $r): RedirectResponse
    {
        $this->authorize('create', Pengaduan::class);

        $rules = [
            'nama_pelanggan' => 'required|string|max:100',
            'no_pelanggan' => 'nullable|string|max:50',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'required|string|max:255',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'kategori' => ['required', Rule::in(['air_mati', 'pipa_bocor', 'meteran_rusak', 'tagihan', 'lainnya'])],
            'deskripsi' => 'nullable|string',

            'foto_bukti' => 'nullable|array|max:3',
            'foto_bukti.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ];

        $messages = [
            'foto_bukti.array' => 'Maksimal 3 foto.',
            'foto_bukti.max' => 'Maksimal unggah 3 foto.',
            'foto_bukti.*.image' => 'File bukti harus berupa gambar.',
            'foto_bukti.*.mimes' => 'Format harus JPG atau PNG.',
            'foto_bukti.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
        ];

        $data = $r->validate($rules, $messages);
        unset($data['foto_bukti']);

        $p = Pengaduan::create($data + [
            'pelanggan_id' => auth()->id(),
            'status' => Pengaduan::ST_BARU,
        ]);

        if ($r->hasFile('foto_bukti')) {
            foreach ($r->file('foto_bukti') as $file) {
                $path = $file->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $p->id,
                    'path' => $path,
                    'tipe' => 'pelanggan',
                ]);
            }
            $this->logit($p, 'upload_foto', '-', '-', 'Pelanggan mengunggah foto bukti.');
        }

        $this->logit($p, 'create', null, 'baru', 'Pengaduan dibuat');
        $this->fanoutByStatus($p, 'pelanggan');

        return redirect()
            ->route('daftar.pengaduan')
            ->with('ok', 'Pengaduan tersimpan.');
    }

    // ===============================
    // Show
    // ===============================
    public function show(Pengaduan $pengaduan): View
    {
        $this->authorize('view', $pengaduan);

        $pengaduan->load([
            'pelanggan',
            'petugas',
            'photos' => fn($q) => $q->orderBy('id'),
            'logs' => fn($q) => $q->latest(),
        ]);

        $trandis = auth()->user()->hasRole('Admin')
            ? User::role('Trandis')->get()
            : collect();

        return view('pengaduan.show', [
            'pengaduan' => $pengaduan,
            'p' => $pengaduan,
            'trandis' => $trandis,
        ]);
    }

    // ===============================
    // Edit
    // ===============================

    public function edit(Pengaduan $pengaduan): View
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            // ok
        } elseif ($user->hasRole('Pelanggan')) {
            abort_unless(
                $pengaduan->pelanggan_id === $user->id && $pengaduan->status === Pengaduan::ST_BARU,
                403
            );
        } elseif ($user->hasRole('Trandis')) {
            abort_unless(
                $pengaduan->petugas_id === $user->id &&
                in_array($pengaduan->status, [Pengaduan::ST_DIPROSES, Pengaduan::ST_DIKERJAKAN, Pengaduan::ST_DITUNDA]),
                403
            );
        } else {
            abort(403);
        }

        $trandis = User::role('Trandis')->get();

        return view('pengaduan.edit', compact('pengaduan', 'trandis'));
    }

    // ===============================
    // Update (lama, tetap dipertahankan)
    // ===============================

    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('update', $pengaduan);

        $user = $request->user();
        $fromStatus = $pengaduan->status;

        // ADMIN (lama)
        if ($user->hasRole('Admin')) {
            $data = $request->validate([
                'status' => ['required', Rule::in(['Diproses', 'Ditolak', 'diproses', 'ditolak'])],
                'petugas_id' => ['nullable', 'exists:users,id'],
                'alasan_ditolak' => ['nullable', 'string', 'max:1000'],
            ]);

            $status = strtolower($data['status']);

            if ($status === 'diproses') {
                if (empty($data['petugas_id'])) {
                    return back()->withErrors(['petugas_id' => 'Pilih Trandis untuk status Diproses.']);
                }

                if (!empty($data['petugas_id']) && $data['petugas_id'] != $pengaduan->petugas_id) {
                    $this->ensureTrandisQuota((int) $data['petugas_id']);
                    $pengaduan->petugas_id = (int) $data['petugas_id'];
                    $this->logit($pengaduan, 'assign_trandis', null, null, 'Ditugaskan ke: ' . optional(User::find($data['petugas_id']))->name);
                }

                $pengaduan->status = 'diproses';
                $pengaduan->rejection_note = null;
            } else {
                if (empty($data['alasan_ditolak'])) {
                    return back()->withErrors(['alasan_ditolak' => 'Alasan penolakan wajib diisi.']);
                }
                $pengaduan->status = 'ditolak';
                $pengaduan->rejection_note = $data['alasan_ditolak'];
                $pengaduan->petugas_id = null;
            }

            $pengaduan->save();

            $this->logit($pengaduan, 'update_status', $fromStatus, $pengaduan->status, $pengaduan->rejection_note);
            $this->fanoutByStatus($pengaduan, 'admin', $pengaduan->rejection_note ? 'Alasan: ' . $pengaduan->rejection_note : null);

            return back()->with('success', 'Perubahan disimpan.');
        }

        // TRANDIS (lama)
        if ($user->hasRole('Trandis')) {
            if ($pengaduan->petugas_id !== $user->id)
                abort(403);

            $data = $request->validate([
                'status' => ['required', Rule::in(['Dikerjakan', 'Ditunda', 'Selesai', 'dikerjakan', 'ditunda', 'selesai'])],
                'eta_petugas' => ['nullable', 'date'],
                'alasan_tunda' => ['nullable', 'string', 'max:1000'],
                'foto_sebelum' => ['nullable', 'image', 'max:4096'],
                'foto_sesudah' => ['nullable', 'image', 'max:4096'],
            ]);

            $status = strtolower($data['status']);

            if (!empty($data['eta_petugas'])) {
                $pengaduan->eta_berangkat = Carbon::parse($data['eta_petugas']);
                $this->logit($pengaduan, 'set_eta', null, null, 'ETA diatur.');
            }

            if ($status === 'dikerjakan') {
                if (!$request->hasFile('foto_sebelum')) {
                    return back()->withErrors(['foto_sebelum' => 'Foto sebelum dikerjakan wajib diunggah.']);
                }
                $path = $request->file('foto_sebelum')->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $pengaduan->id,
                    'path' => $path,
                    'tipe' => 'sebelum',
                ]);
                $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SEBELUM.');

                $pengaduan->jadwal_kerja = now();
                $pengaduan->alasan_penundaan = null;
                $pengaduan->status = 'dikerjakan';

            } elseif ($status === 'ditunda') {
                if (empty($data['alasan_tunda'])) {
                    return back()->withErrors(['alasan_tunda' => 'Alasan tunda wajib diisi.']);
                }
                $pengaduan->status = 'ditunda';
                $pengaduan->alasan_penundaan = $data['alasan_tunda'];
                $pengaduan->waktu_ditunda = now();

            } elseif ($status === 'selesai') {
                if (!$request->hasFile('foto_sesudah')) {
                    return back()->withErrors(['foto_sesudah' => 'Foto sesudah dikerjakan wajib diunggah.']);
                }
                $path = $request->file('foto_sesudah')->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $pengaduan->id,
                    'path' => $path,
                    'tipe' => 'sesudah',
                ]);
                $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SESUDAH.');

                $pengaduan->waktu_selesai = now();
                $pengaduan->status = 'selesai';
            }

            $pengaduan->save();

            $note = null;
            if ($pengaduan->status === 'ditunda')
                $note = $pengaduan->alasan_penundaan;

            $this->logit($pengaduan, 'update_status', $fromStatus, $pengaduan->status, $note);
            $this->fanoutByStatus($pengaduan, 'trandis', $note ? 'Alasan: ' . $note : null);

            return back()->with('success', 'Perubahan disimpan.');
        }

        abort(403);
    }

    // ===============================
    // 🔧 Ubah Status – LOGIKA BARU (Admin vs Trandis)
    // ===============================

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        // authorize berdasarkan PengaduanPolicy::updateStatus
        $this->authorize('updateStatus', $pengaduan);

        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            return $this->handleAdminStatus($request, $pengaduan);
        }

        if ($user->hasRole('Trandis')) {
            return $this->handleTrandisStatus($request, $pengaduan);
        }

        abort(403);
    }

    /**
     * 1. Admin: BARU → DITERIMA / DITOLAK
     */
    protected function handleAdminStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        if ($pengaduan->status !== Pengaduan::ST_BARU) {
            return back()->with('error', 'Pengaduan sudah diproses. Admin tidak bisa mengubah status.');
        }

        $data = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'petugas_id' => 'required_if:status,diterima|nullable|exists:users,id',
            'alasan_tolak' => 'required_if:status,ditolak|nullable|string|max:2000',
        ], [
            'petugas_id.required_if' => 'Pilih petugas saat status Diterima.',
            'alasan_tolak.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        $fromStatus = $pengaduan->status;
        $statusBaru = $data['status'];

        $pengaduan->status_admin_at = now();

        if ($statusBaru === Pengaduan::ST_DITERIMA) {
            $this->ensureTrandisQuota((int) $data['petugas_id']);

            $pengaduan->status = Pengaduan::ST_DITERIMA;
            $pengaduan->waktu_diterima = now();
            $pengaduan->petugas_id = (int) $data['petugas_id'];
            $pengaduan->rejection_note = null;

        } elseif ($statusBaru === Pengaduan::ST_DITOLAK) {
            $pengaduan->status = Pengaduan::ST_DITOLAK;
            $pengaduan->rejection_note = $data['alasan_tolak'] ?? null;
            $pengaduan->petugas_id = null;
        }

        $pengaduan->save();

        $note = $pengaduan->status === Pengaduan::ST_DITOLAK ? $pengaduan->rejection_note : null;
        // pakai helper baru
        $this->logStatus($pengaduan, $fromStatus, $pengaduan->status, $note);

        if ($pengaduan->status === Pengaduan::ST_DITERIMA && $pengaduan->petugas_id) {
            $this->logit(
                $pengaduan,
                'assign_trandis',
                null,
                null,
                'Ditugaskan ke: ' . optional($pengaduan->petugas)->name
            );
        }

        $this->fanoutByStatus(
            $pengaduan,
            'admin',
            $note ? 'Alasan: ' . $note : null
        );

        return back()->with('success', 'Status pengaduan diperbarui.');
    }

    /**
     * 2. Trandis: Diproses, Dikerjakan, Ditunda, Selesai
     */
    protected function handleTrandisStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        if ($pengaduan->petugas_id !== Auth::id()) {
            return back()->with('error', 'Anda bukan petugas untuk pengaduan ini.');
        }

        $data = $request->validate([
            'status' => 'required|in:diproses,dikerjakan,ditunda,selesai',
            'eta_petugas' => 'required_if:status,diproses|nullable|date',
            'alasan_tunda' => 'required_if:status,ditunda|nullable|string|max:2000',
            'foto_sebelum' => 'required_if:status,dikerjakan|nullable|image|max:4096',
            'foto_sesudah' => 'required_if:status,selesai|nullable|image|max:4096',
        ], [
            'eta_petugas.required_if' => 'ETA petugas wajib diisi saat status Diproses.',
            'alasan_tunda.required_if' => 'Alasan tunda wajib diisi.',
            'foto_sebelum.required_if' => 'Foto sebelum dikerjakan wajib diunggah.',
            'foto_sesudah.required_if' => 'Foto sesudah dikerjakan wajib diunggah.',
        ]);

        $fromStatus = $pengaduan->status;
        $statusBaru = $data['status'];

        if ($statusBaru === Pengaduan::ST_DIPROSES) {
            $pengaduan->status = Pengaduan::ST_DIPROSES;

            if (!empty($data['eta_petugas'])) {
                $eta = Carbon::parse($data['eta_petugas']);
                abort_if($eta->isPast(), 422, 'ETA tidak boleh waktu yang sudah lewat.');
                $pengaduan->eta_berangkat = $eta;
            }

            $this->logit($pengaduan, 'set_eta', null, null, 'ETA diatur.');
        }

        if ($statusBaru === Pengaduan::ST_DIKERJAKAN) {
            if ($request->hasFile('foto_sebelum')) {
                $path = $request->file('foto_sebelum')->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $pengaduan->id,
                    'path' => $path,
                    'tipe' => 'sebelum',
                ]);
                $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SEBELUM.');
            }

            $pengaduan->status = Pengaduan::ST_DIKERJAKAN;

            if (!$pengaduan->jadwal_kerja) {
                $pengaduan->jadwal_kerja = now();
            }

            $pengaduan->alasan_penundaan = null;
        }

        if ($statusBaru === Pengaduan::ST_DITUNDA) {
            $pengaduan->status = Pengaduan::ST_DITUNDA;
            $pengaduan->alasan_penundaan = $data['alasan_tunda'] ?? null;
            $pengaduan->waktu_ditunda = now();

            if (!empty($data['eta_petugas'])) {
                $eta = Carbon::parse($data['eta_petugas']);
                abort_if($eta->isPast(), 422, 'ETA tidak boleh waktu yang sudah lewat.');

                // ✅ update estimasi kedatangan (yang biasanya ditampilkan di kiri)
                $pengaduan->eta_berangkat = $eta;

                // opsional: simpan juga sebagai "ETA berikutnya" kalau memang kolom itu kamu pakai
                $pengaduan->eta_berikutnya = $eta;

                $this->logit($pengaduan, 'set_eta', null, null, 'ETA diatur.');
            }
        }


        if ($statusBaru === Pengaduan::ST_SELESAI) {
            if ($request->hasFile('foto_sesudah')) {
                $path = $request->file('foto_sesudah')->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $pengaduan->id,
                    'path' => $path,
                    'tipe' => 'sesudah',
                ]);
                $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SESUDAH.');
            }

            $pengaduan->status = Pengaduan::ST_SELESAI;
            $pengaduan->waktu_selesai = now();
        }

        $pengaduan->save();

        $note = null;
        if ($pengaduan->status === Pengaduan::ST_DITUNDA) {
            $note = $pengaduan->alasan_penundaan;
        }

        // pakai helper baru
        $this->logStatus($pengaduan, $fromStatus, $pengaduan->status, $note);
        $this->fanoutByStatus($pengaduan, 'trandis', $note ? 'Alasan: ' . $note : null);

        return back()->with('success', 'Status pengaduan diperbarui.');
    }

    // ===============================
    // ✅ Tambahan kompatibel form lama
    // ===============================

    public function updateCombined(Request $request, Pengaduan $pengaduan)
    {
        $this->authorize('update', $pengaduan);
        $user = $request->user();
        abort_if(!$user || !$user->hasAnyRole(['Admin', 'Trandis']), 403);

        if ($user->hasRole('Admin')) {
            $data = $request->validate([
                'status' => 'required|in:Diproses,Ditolak',
                'petugas_id' => 'required_if:status,Diproses|exists:users,id',
                'alasan_ditolak' => 'required_if:status,Ditolak|string|max:500',
            ], [], ['petugas_id' => 'petugas']);

            $from = $pengaduan->status;

            if ($data['status'] === 'Diproses') {
                $this->ensureTrandisQuota((int) $data['petugas_id']);
                $pengaduan->status = 'diproses';
                $pengaduan->petugas_id = (int) $data['petugas_id'];
                $pengaduan->rejection_note = null;

                $this->logit($pengaduan, 'assign_trandis', null, null, 'Ditugaskan ke: ' . optional(User::find($data['petugas_id']))->name);
                $this->logit($pengaduan, 'set_eta', null, null, 'ETA diatur.');
            } else {
                $pengaduan->status = 'ditolak';
                $pengaduan->rejection_note = $data['alasan_ditolak'];
                $pengaduan->petugas_id = null;
            }

            $pengaduan->save();
            $this->logStatus($pengaduan, $from, $pengaduan->status, $pengaduan->rejection_note ?? null);
            $this->fanoutByStatus($pengaduan, 'admin', $pengaduan->rejection_note ? 'Alasan: ' . $pengaduan->rejection_note : null);

            return back()->with('ok', 'Pengaduan diperbarui.');
        }

        if ($user->hasRole('Trandis')) {
            $data = $request->validate([
                'status' => 'required|in:Dikerjakan,Ditunda,Selesai',
                'eta_petugas' => 'nullable|date',
                'foto_sebelum' => 'required_if:status,Dikerjakan|image|max:4096',
                'alasan_tunda' => 'required_if:status,Ditunda|string|max:2000',
                'foto_sesudah' => 'required_if:status,Selesai|image|max:4096',
            ]);

            $from = $pengaduan->status;

            if (!empty($data['eta_petugas'])) {
                $pengaduan->eta_berangkat = Carbon::parse($data['eta_petugas']);
                $this->logit($pengaduan, 'set_eta', null, null, 'ETA diatur.');
            }

            if ($data['status'] === 'Dikerjakan') {
                $pengaduan->status = 'dikerjakan';
                $pengaduan->jadwal_kerja = now();

                if ($request->hasFile('foto_sebelum')) {
                    $path = $request->file('foto_sebelum')->store('pengaduan', 'public');
                    PengaduanPhoto::create([
                        'pengaduan_id' => $pengaduan->id,
                        'path' => $path,
                        'tipe' => 'sebelum',
                    ]);
                    $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SEBELUM.');
                }
            } elseif ($data['status'] === 'Ditunda') {
                $pengaduan->status = 'ditunda';
                $pengaduan->alasan_penundaan = $data['alasan_tunda'];
                $pengaduan->waktu_ditunda = now();
            } else {
                $pengaduan->status = 'selesai';
                $pengaduan->waktu_selesai = now();

                if ($request->hasFile('foto_sesudah')) {
                    $path = $request->file('foto_sesudah')->store('pengaduan', 'public');
                    PengaduanPhoto::create([
                        'pengaduan_id' => $pengaduan->id,
                        'path' => $path,
                        'tipe' => 'sesudah',
                    ]);
                    $this->logit($pengaduan, 'upload_foto', '-', '-', 'Trandis mengunggah foto SESUDAH.');
                }
            }

            $pengaduan->save();

            $note = null;
            if ($pengaduan->status === 'ditunda')
                $note = $pengaduan->alasan_penundaan;

            $this->logStatus($pengaduan, $from, $pengaduan->status, $note);
            $this->fanoutByStatus($pengaduan, 'trandis', $note ? 'Alasan: ' . $note : null);

            return back()->with('ok', 'Progress pengaduan diperbarui.');
        }

        abort(403);
    }

    // ===============================
    // FOTO SEBELUM/SESUDAH
    // ===============================

    public function fotoForm(Pengaduan $pengaduan): View
    {
        $this->authorize('uploadPhoto', $pengaduan);

        abort_unless(
            in_array($pengaduan->status, ['dikerjakan', 'selesai']),
            403,
            'Halaman ini hanya untuk pengaduan berstatus "dikerjakan" atau "selesai".'
        );

        $sebelum = $pengaduan->photos()->where('tipe', 'sebelum')->get();
        $sesudah = $pengaduan->photos()->where('tipe', 'sesudah')->get();

        return view('pengaduan.foto', compact('pengaduan', 'sebelum', 'sesudah'));
    }

    public function fotoUpdate(Request $r, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('uploadPhoto', $pengaduan);

        abort_unless(
            in_array($pengaduan->status, ['dikerjakan', 'selesai']),
            403,
            'Hanya bisa mengelola foto saat status "dikerjakan" atau "selesai".'
        );

        $data = $r->validate([
            'mode' => 'nullable|in:replace,append',
            'foto_sebelum' => 'nullable|array|max:6',
            'foto_sebelum.*' => 'image|mimes:jpg,jpeg,png|max:4096',
            'foto_sesudah' => 'nullable|array|max:6',
            'foto_sesudah.*' => 'image|mimes:jpg,jpeg,png|max:4096',
        ], [
            'foto_sebelum.*.image' => 'File SEBELUM harus berupa gambar.',
            'foto_sebelum.*.mimes' => 'Format SEBELUM harus JPG atau PNG.',
            'foto_sebelum.*.max' => 'Ukuran tiap foto SEBELUM maks. 2 MB.',
            'foto_sesudah.*.image' => 'File SESUDAH harus berupa gambar.',
            'foto_sesudah.*.mimes' => 'Format foto SESUDAH harus JPG atau PNG.',
            'foto_sesudah.*.max' => 'Ukuran tiap foto SESUDAH maksimal 2 MB.',
        ]);

        $mode = $data['mode'] ?? 'replace';

        $saveSet = function (string $tipe, array $files) use ($pengaduan, $mode) {
            if ($mode === 'replace') {
                $old = $pengaduan->photos()->where('tipe', $tipe)->get();
                foreach ($old as $o) {
                    Storage::disk('public')->delete($o->path);
                    $o->delete();
                }
            }
            foreach ($files as $file) {
                $path = $file->store('pengaduan', 'public');
                PengaduanPhoto::create([
                    'pengaduan_id' => $pengaduan->id,
                    'path' => $path,
                    'tipe' => $tipe,
                ]);
            }
            $this->logit($pengaduan, 'upload_foto', '-', '-', 'Upload foto ' . $tipe . '.');
        };

        if ($r->hasFile('foto_sebelum'))
            $saveSet('sebelum', $r->file('foto_sebelum'));
        if ($r->hasFile('foto_sesudah'))
            $saveSet('sesudah', $r->file('foto_sesudah'));

        return redirect()
            ->route('pengaduan.foto', $pengaduan)
            ->with('ok', 'Foto pekerjaan tersimpan.');
    }

    public function fotoDelete(Pengaduan $pengaduan, PengaduanPhoto $photo): RedirectResponse
    {
        $this->authorize('uploadPhoto', $pengaduan);

        abort_unless($photo->pengaduan_id === $pengaduan->id, 404);

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        $this->logit($pengaduan, 'upload_foto', '-', '-', 'Menghapus foto ' . $photo->tipe . '.');

        return back()->with('ok', 'Foto dihapus.');
    }

    // ===============================
    // Destroy
    // ===============================

    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('update', $pengaduan);
        $this->authorize('delete', $pengaduan);

        $this->logit($pengaduan, 'delete', $pengaduan->status, null, 'Pengaduan dihapus.');
        $pengaduan->delete();

        return redirect()
            ->route('daftar.pengaduan')
            ->with('ok', 'Pengaduan dihapus.');
    }
}
