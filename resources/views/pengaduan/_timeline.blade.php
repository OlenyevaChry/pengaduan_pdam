{{-- resources/views/pengaduan/_timeline.blade.php --}}
<div class="card">
  <div class="card-header"><strong>Riwayat Status</strong></div>
  <div class="card-body" style="max-height:520px;overflow:auto">
    @forelse($pengaduan->logs as $log)
      <div class="border rounded p-3 mb-3">
        <div class="d-flex justify-content-between">
          <div class="font-weight-bold">
            {{-- Header = nama pelaku --}}
            {{ $log->actor_name ?? ($log->user?->name ?? 'System') }}
          </div>
          <small class="text-muted">
            {{ $log->created_at->timezone(config('app.timezone'))->format('d M Y H:i') }}
          </small>
        </div>
        <div class="mt-1">
          <div class="text-secondary small">{{ ucfirst(str_replace('_',' ', $log->aksi)) }}</div>
          @if($log->dari_status || $log->ke_status)
            <div class="mt-1">
              Status:
              <span class="badge badge-secondary">{{ $log->dari_status ?? '-' }}</span>
              <span class="mx-1">→</span>
              <span class="badge badge-info">{{ $log->ke_status ?? '-' }}</span>
            </div>
          @endif
          @if($log->message)
            <div class="mt-2">{{ $log->message }}</div>
          @elseif($log->catatan)
            <div class="mt-2">{{ $log->catatan }}</div>
          @endif
        </div>
      </div>
    @empty
      <p class="text-muted mb-0">Belum ada log.</p>
    @endforelse
  </div>
</div>
